<?php

namespace Tests\Feature;

use App\Models\Condition;
use App\Models\Item;
use App\Models\Purchase;
use App\Models\PurchaseAddress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class PurchaseCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_purchase_post_redirects_to_stripe_checkout()
    {
        config(['services.stripe.secret' => 'dummy_stripe_secret']);

        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $condition = Condition::query()->create(['name' => '良好']);
        $item = Item::factory()->create([
            'user_id' => $seller->id,
            'condition_id' => $condition->id,
            'price' => 3200,
        ]);

        Mockery::mock('alias:Stripe\\Stripe')
            ->shouldReceive('setApiKey')
            ->once()
            ->with('dummy_stripe_secret');

        Mockery::mock('alias:Stripe\\Checkout\\Session')
            ->shouldReceive('create')
            ->once()
            ->andReturn((object) ['url' => 'https://checkout.stripe.test/session']);

        $response = $this->actingAs($buyer)->post(route('items.purchase.store', ['item_id' => $item->id]), [
            'payment_method' => 'card',
        ]);

        $response->assertRedirect('https://checkout.stripe.test/session');
    }

    public function test_purchase_success_creates_purchase_and_shipping_address()
    {
        config(['services.stripe.secret' => 'dummy_stripe_secret']);

        $seller = User::factory()->create();
        $buyer = User::factory()->create();
        $condition = Condition::query()->create(['name' => '良好']);
        $item = Item::factory()->create([
            'user_id' => $seller->id,
            'condition_id' => $condition->id,
            'price' => 3200,
        ]);

        Mockery::mock('alias:Stripe\\Stripe')
            ->shouldReceive('setApiKey')
            ->once()
            ->with('dummy_stripe_secret');

        Mockery::mock('alias:Stripe\\Checkout\\Session')
            ->shouldReceive('retrieve')
            ->once()
            ->with('cs_test_success')
            ->andReturn((object) [
                'status' => 'complete',
                'metadata' => (object) [
                    'item_id' => (string) $item->id,
                    'user_id' => (string) $buyer->id,
                    'payment_method' => 'convenience',
                    'postal_code' => '123-4567',
                    'address' => '東京都渋谷区1-2-3',
                    'building' => 'テストビル402',
                ],
            ]);

        $response = $this->actingAs($buyer)->get(route('items.purchase.success', [
            'item_id' => $item->id,
            'session_id' => 'cs_test_success',
        ]));

        $response->assertRedirect(route('mypage.index', ['tab' => 'buy']));

        $purchase = Purchase::query()->where('item_id', $item->id)->first();

        $this->assertNotNull($purchase);

        $this->assertDatabaseHas('purchases', [
            'id' => $purchase->id,
            'user_id' => $buyer->id,
            'item_id' => $item->id,
            'payment_method' => 'convenience',
        ]);

        $this->assertDatabaseHas('purchase_addresses', [
            'purchase_id' => $purchase->id,
            'postal_code' => '123-4567',
            'address' => '東京都渋谷区1-2-3',
            'building' => 'テストビル402',
        ]);
    }
}