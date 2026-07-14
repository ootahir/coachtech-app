<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Item;
use App\Models\Purchase;
use App\Models\PurchaseAddress;
use Illuminate\Http\Request;
use Stripe\Checkout\Session as CheckoutSession;
use Stripe\Stripe;

trait HandlesItemPurchase
{
    public function purchase($item_id)
    {
        $item = Item::query()->with('purchase')->findOrFail($item_id);

        if ((int) $item->user_id === (int) auth()->id()) {
            return redirect()->route('items.show', ['item_id' => $item->id]);
        }

        if ($item->purchase) {
            return redirect()->route('mypage.index', ['tab' => 'buy']);
        }

        $shippingAddress = $this->resolveShippingAddress(request(), $item_id);

        return view('purchase.index', [
            'item' => $item,
            'shippingAddress' => $shippingAddress,
        ]);
    }

    public function storePurchase(Request $request, $item_id)
    {
        $item = Item::query()->with('purchase')->findOrFail($item_id);

        if ((int) $item->user_id === (int) $request->user()->id) {
            return redirect()->route('mypage.index', ['tab' => 'buy']);
        }

        if ($item->purchase) {
            return redirect()->route('mypage.index', ['tab' => 'buy']);
        }

        $validated = $request->validate(
            [
                'payment_method' => ['required', 'string', 'in:convenience,card'],
            ],
            [
                'payment_method.required' => '支払い方法を選択してください。',
                'payment_method.in' => '支払い方法の選択が不正です。',
            ],
            [
                'payment_method' => '支払い方法',
            ]
        );

        if (! config('services.stripe.secret')) {
            return back()
                ->withInput()
                ->withErrors(['stripe' => 'Stripeのシークレットキーが設定されていません。']);
        }

        $shippingAddress = $this->resolveShippingAddress($request, $item_id);

        try {
            Stripe::setApiKey(config('services.stripe.secret'));

            $checkoutSession = CheckoutSession::create([
                'mode' => 'payment',
                'payment_method_types' => [$this->resolveStripePaymentMethod($validated['payment_method'])],
                'customer_email' => $request->user()->email,
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'jpy',
                        'product_data' => [
                            'name' => $item->name,
                        ],
                        'unit_amount' => (int) $item->price,
                    ],
                    'quantity' => 1,
                ]],
                'success_url' => route('items.purchase.success', ['item_id' => $item->id]) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('items.purchase.cancel', ['item_id' => $item->id]),
                'metadata' => [
                    'item_id' => (string) $item->id,
                    'user_id' => (string) $request->user()->id,
                    'payment_method' => $validated['payment_method'],
                    'postal_code' => (string) ($shippingAddress['postal_code'] ?? ''),
                    'address' => (string) ($shippingAddress['address'] ?? ''),
                    'building' => (string) ($shippingAddress['building'] ?? ''),
                ],
            ]);
        } catch (\Throwable $exception) {
            return back()
                ->withInput()
                ->withErrors(['stripe' => 'Stripe決済画面の生成に失敗しました。']);
        }

        return redirect()->away($checkoutSession->url);
    }

    public function purchaseSuccess(Request $request, $item_id)
    {
        $item = Item::query()->with('purchase')->findOrFail($item_id);

        if ($item->purchase) {
            $request->session()->forget($this->purchaseAddressSessionKey($item_id));

            return redirect()->route('mypage.index', ['tab' => 'buy']);
        }

        $sessionId = (string) $request->query('session_id', '');

        if ($sessionId === '' || ! config('services.stripe.secret')) {
            return redirect()
                ->route('items.purchase', ['item_id' => $item_id])
                ->withErrors(['stripe' => '決済情報を確認できませんでした。']);
        }

        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            $checkoutSession = CheckoutSession::retrieve($sessionId);
        } catch (\Throwable $exception) {
            return redirect()
                ->route('items.purchase', ['item_id' => $item_id])
                ->withErrors(['stripe' => 'Stripe決済情報の取得に失敗しました。']);
        }

        if (
            $checkoutSession->status !== 'complete'
            || (string) data_get($checkoutSession, 'metadata.item_id') !== (string) $item->id
            || (string) data_get($checkoutSession, 'metadata.user_id') !== (string) $request->user()->id
        ) {
            return redirect()
                ->route('items.purchase', ['item_id' => $item_id])
                ->withErrors(['stripe' => 'Stripe決済の完了を確認できませんでした。']);
        }

        $purchase = Purchase::query()->firstOrCreate(
            ['item_id' => $item->id],
            [
                'user_id' => $request->user()->id,
                'payment_method' => (string) data_get($checkoutSession, 'metadata.payment_method', 'card'),
            ]
        );

        PurchaseAddress::query()->updateOrCreate(
            ['purchase_id' => $purchase->id],
            [
                'postal_code' => (string) data_get($checkoutSession, 'metadata.postal_code', ''),
                'address' => (string) data_get($checkoutSession, 'metadata.address', ''),
                'building' => (string) data_get($checkoutSession, 'metadata.building', ''),
            ]
        );

        $request->session()->forget($this->purchaseAddressSessionKey($item_id));

        return redirect()->route('mypage.index', ['tab' => 'buy']);
    }

    public function purchaseCancel($item_id)
    {
        Item::findOrFail($item_id);

        return redirect()
            ->route('items.purchase', ['item_id' => $item_id])
            ->withErrors(['stripe' => '決済をキャンセルしました。']);
    }

    public function editPurchaseAddress(Request $request, $item_id)
    {
        Item::findOrFail($item_id);

        return view('purchase.address', [
            'itemId' => $item_id,
            'address' => $this->resolveShippingAddress($request, $item_id),
        ]);
    }

    public function updatePurchaseAddress(Request $request, $item_id)
    {
        Item::findOrFail($item_id);

        $data = $request->validate([
            'postal_code' => ['required', 'string', 'size:8', 'regex:/^\d{3}-\d{4}$/'],
            'address' => ['required', 'string', 'max:255'],
            'building' => ['nullable', 'string', 'max:255'],
        ]);

        $request->session()->put($this->purchaseAddressSessionKey($item_id), $data);

        return redirect()->route('items.purchase', ['item_id' => $item_id]);
    }

    private function resolveShippingAddress(Request $request, $item_id)
    {
        $saved = $request->session()->get($this->purchaseAddressSessionKey($item_id), []);
        $user = $request->user();

        return [
            'postal_code' => $saved['postal_code'] ?? $user->postal_code,
            'address' => $saved['address'] ?? $user->address,
            'building' => $saved['building'] ?? $user->building,
        ];
    }

    private function purchaseAddressSessionKey($item_id)
    {
        return 'purchase_address.' . $item_id;
    }

    private function resolveStripePaymentMethod($paymentMethod)
    {
        return $paymentMethod === 'convenience' ? 'konbini' : 'card';
    }
}