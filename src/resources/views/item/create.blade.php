<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>商品の出品</title>
	<link rel="stylesheet" href="{{ asset('css/sell.css') }}">
</head>
<body>
	@include('partials.site-header', ['showSearch' => true, 'showNav' => true])

	<main class="sell-page">
		<section class="sell-card" aria-label="商品の出品フォーム">
			<h1 class="sell-card__title">商品の出品</h1>

			<form class="sell-form" action="{{ route('items.store') }}" method="post" enctype="multipart/form-data">
				@csrf

				<div class="sell-form__section">
					<label class="sell-form__section-label" for="image">商品画像</label>
					<div class="sell-form__image-box">
						<img class="sell-form__image-preview is-hidden" id="image-preview" src="" alt="選択した商品画像のプレビュー">
						<p class="sell-form__image-filename is-hidden" id="image-filename"></p>
						<label class="sell-form__image-button" for="image">画像を選択する</label>
						<input class="sell-form__image-input" id="image" type="file" name="image" accept="image/jpeg,image/png">
					</div>
					@error('image')
						<p class="sell-form__error">{{ $message }}</p>
					@enderror
				</div>

				<div class="sell-form__group">
					<h2 class="sell-form__heading">商品の詳細</h2>

					<div class="sell-form__field">
						<p class="sell-form__label">カテゴリー</p>
						<div class="sell-form__category-list">
							@foreach ($categories as $category)
								<label class="sell-form__category-chip">
									<input type="checkbox" name="category_ids[]" value="{{ $category->id }}" {{ in_array($category->id, old('category_ids', [])) ? 'checked' : '' }}>
									<span>{{ $category->name }}</span>
								</label>
							@endforeach
						</div>
						@error('category_ids')
							<p class="sell-form__error">{{ $message }}</p>
						@enderror
					</div>

					<div class="sell-form__field">
						<label class="sell-form__label" for="condition_id">商品の状態</label>
						<select class="sell-form__select" id="condition_id" name="condition_id">
							<option value="">選択してください</option>
							@foreach ($conditions as $condition)
								<option value="{{ $condition->id }}" {{ (string) old('condition_id') === (string) $condition->id ? 'selected' : '' }}>{{ $condition->name }}</option>
							@endforeach
						</select>
						@error('condition_id')
							<p class="sell-form__error">{{ $message }}</p>
						@enderror
					</div>
				</div>

				<div class="sell-form__group">
					<h2 class="sell-form__heading">商品名と説明</h2>

					<div class="sell-form__field">
						<label class="sell-form__label" for="name">商品名</label>
						<input class="sell-form__input" id="name" type="text" name="name" value="{{ old('name') }}">
						@error('name')
							<p class="sell-form__error">{{ $message }}</p>
						@enderror
					</div>

					<div class="sell-form__field">
						<label class="sell-form__label" for="brand_name">ブランド名</label>
						<input class="sell-form__input" id="brand_name" type="text" name="brand_name" value="{{ old('brand_name') }}">
						@error('brand_name')
							<p class="sell-form__error">{{ $message }}</p>
						@enderror
					</div>

					<div class="sell-form__field">
						<label class="sell-form__label" for="description">商品の説明</label>
						<textarea class="sell-form__textarea" id="description" name="description" rows="5">{{ old('description') }}</textarea>
						@error('description')
							<p class="sell-form__error">{{ $message }}</p>
						@enderror
					</div>

					<div class="sell-form__field">
						<label class="sell-form__label" for="price">販売価格</label>
						<div class="sell-form__price-wrap">
							<span class="sell-form__yen">¥</span>
							<input class="sell-form__input sell-form__input--price" id="price" type="number" name="price" value="{{ old('price') }}">
						</div>
						@error('price')
							<p class="sell-form__error">{{ $message }}</p>
						@enderror
					</div>
				</div>

				<div class="sell-form__actions">
					<button class="sell-form__submit" type="submit">出品する</button>
				</div>
			</form>
		</section>
	</main>

	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const input = document.getElementById('image');
			const preview = document.getElementById('image-preview');
			const fileName = document.getElementById('image-filename');
			const picker = document.querySelector('.sell-form__image-button');
			let objectUrl = null;

			if (!input || !preview || !fileName || !picker) {
				return;
			}

			input.addEventListener('change', function (event) {
				const file = event.target.files && event.target.files[0] ? event.target.files[0] : null;

				if (objectUrl) {
					URL.revokeObjectURL(objectUrl);
					objectUrl = null;
				}

				if (!file) {
					preview.classList.add('is-hidden');
					fileName.classList.add('is-hidden');
					preview.removeAttribute('src');
					fileName.textContent = '';
					picker.textContent = '画像を選択する';
					return;
				}

				objectUrl = URL.createObjectURL(file);
				preview.src = objectUrl;
				preview.classList.remove('is-hidden');
				fileName.textContent = file.name;
				fileName.classList.remove('is-hidden');
				picker.textContent = '画像を選び直す';
			});
		});
	</script>
</body>
</html>