<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $item->name }} | 商品購入</title>
	<link rel="stylesheet" href="{{ asset('css/purchase.css') }}">
</head>
<body>
	@include('partials.site-header', ['showSearch' => true, 'showNav' => true])

	<main class="purchase-page">
		@php
			$selectedPayment = old('payment_method', 'convenience');
			$paymentLabelMap = [
				'convenience' => 'コンビニ払い',
				'card' => 'カード払い',
			];
		@endphp

		@if ($errors->has('stripe'))
			<p class="purchase-address__text">{{ $errors->first('stripe') }}</p>
		@endif

		<form class="purchase-layout" action="{{ route('items.purchase.store', ['item_id' => $item->id]) }}" method="post">
			@csrf
			<section class="purchase-main" aria-label="購入情報入力">
				<div class="purchase-item">
					@if (!empty($item->image))
						<img class="purchase-item__image" src="{{ asset('storage/' . ltrim($item->image, '/')) }}" alt="{{ $item->name }}">
					@else
						<div class="purchase-item__image purchase-item__image--placeholder">商品画像</div>
					@endif

					<div class="purchase-item__meta">
						<h1 class="purchase-item__name">{{ $item->name }}</h1>
						<p class="purchase-item__price">¥ {{ number_format($item->price) }}</p>
					</div>
				</div>

				<section class="purchase-section" aria-label="支払い方法">
					<h2 class="purchase-section__title">支払い方法</h2>
					<div class="purchase-section__body">
						<select class="purchase-select" name="payment_method" aria-label="支払い方法">
							<option value="">選択してください</option>
							<option value="convenience" @selected($selectedPayment === 'convenience')>コンビニ払い</option>
							<option value="card" @selected($selectedPayment === 'card')>カード払い</option>
						</select>
						@error('payment_method')
							<p class="purchase-address__text">{{ $message }}</p>
						@enderror
					</div>
				</section>

				<section class="purchase-section" aria-label="配送先">
					<div class="purchase-section__head">
						<h2 class="purchase-section__title">配送先</h2>
						<a class="purchase-section__edit" href="{{ route('purchase.address.edit', ['item_id' => $item->id]) }}">変更する</a>
					</div>

					<div class="purchase-section__body">
						<p class="purchase-address__postal">〒 {{ $shippingAddress['postal_code'] ?: 'XXX-YYYY' }}</p>
						<p class="purchase-address__text">{{ $shippingAddress['address'] ?: 'ここには住所と建物が入ります' }}</p>
						@if (!empty($shippingAddress['building']))
							<p class="purchase-address__text">{{ $shippingAddress['building'] }}</p>
						@endif
					</div>
				</section>
			</section>

			<aside class="purchase-summary" aria-label="購入内容">
				<div class="purchase-summary__table">
					<div class="purchase-summary__row">
						<p class="purchase-summary__label">商品代金</p>
						<p class="purchase-summary__value">¥ {{ number_format($item->price) }}</p>
					</div>

					<div class="purchase-summary__row">
						<p class="purchase-summary__label">支払い方法</p>
						<p class="purchase-summary__value">{{ $paymentLabelMap[$selectedPayment] ?? '未選択' }}</p>
					</div>
				</div>

				<button class="purchase-summary__submit" type="submit">購入する</button>
			</aside>
		</form>
	</main>
</body>
</html>
