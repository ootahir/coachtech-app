<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>住所の変更</title>
	<link rel="stylesheet" href="{{ asset('css/purchase-address.css') }}">
</head>
<body>
	@include('partials.site-header', ['showSearch' => true, 'showNav' => true])

	<main class="purchase-address-page">
		<section class="purchase-address-card" aria-label="配送先住所の変更">
			<h1 class="purchase-address-card__title">住所の変更</h1>

			<form class="purchase-address-form" action="{{ route('purchase.address.update', ['item_id' => $itemId]) }}" method="post">
				@csrf
				@method('PUT')

				<div class="purchase-address-form__field">
					<label class="purchase-address-form__label" for="postal_code">郵便番号</label>
					<input class="purchase-address-form__input" id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $address['postal_code']) }}">
					@error('postal_code')
						<p class="purchase-address__text">{{ $message }}</p>
					@enderror
				</div>

				<div class="purchase-address-form__field">
					<label class="purchase-address-form__label" for="address">住所</label>
					<input class="purchase-address-form__input" id="address" type="text" name="address" value="{{ old('address', $address['address']) }}">
					@error('address')
						<p class="purchase-address__text">{{ $message }}</p>
					@enderror
				</div>

				<div class="purchase-address-form__field">
					<label class="purchase-address-form__label" for="building">建物名</label>
					<input class="purchase-address-form__input" id="building" type="text" name="building" value="{{ old('building', $address['building']) }}">
					@error('building')
						<p class="purchase-address__text">{{ $message }}</p>
					@enderror
				</div>

				<div class="purchase-address-form__actions">
					<button class="purchase-address-form__submit" type="submit">更新する</button>
				</div>
			</form>
		</section>
	</main>
</body>
</html>
