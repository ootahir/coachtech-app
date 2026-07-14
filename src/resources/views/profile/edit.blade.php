<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>プロフィール設定</title>
	<link rel="stylesheet" href="{{ asset('css/profile-edit.css') }}">
</head>
<body>
	@include('partials.site-header', ['showSearch' => true, 'showNav' => true, 'searchAction' => '#'])

	<main class="profile-page">
		<section class="profile-card" aria-label="プロフィール設定">
			<h1 class="profile-card__title">プロフィール設定</h1>

			<form class="profile-form" action="{{ route('profile.update') }}" method="post" enctype="multipart/form-data">
				@csrf
				@method('PUT')

				<div class="profile-form__image-row">
					@if (!empty($user->profile_image))
						<img class="profile-form__image" src="{{ asset('storage/' . $user->profile_image) }}" alt="プロフィール画像">
					@else
						<span class="profile-form__image" aria-hidden="true"></span>
					@endif

					<label class="profile-form__image-button" for="profile_image">画像を選択する</label>
					<input class="profile-form__image-input" id="profile_image" type="file" name="profile_image" accept="image/jpeg,image/png">
				</div>

				<div class="profile-form__field">
					<label class="profile-form__label" for="name">ユーザー名</label>
					<input class="profile-form__input" id="name" type="text" name="name" value="{{ old('name', $user->name) }}">
				</div>

				<div class="profile-form__field">
					<label class="profile-form__label" for="postal_code">郵便番号</label>
					<input class="profile-form__input" id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}">
				</div>

				<div class="profile-form__field">
					<label class="profile-form__label" for="address">住所</label>
					<input class="profile-form__input" id="address" type="text" name="address" value="{{ old('address', $user->address) }}">
				</div>

				<div class="profile-form__field">
					<label class="profile-form__label" for="building">建物名</label>
					<input class="profile-form__input" id="building" type="text" name="building" value="{{ old('building', $user->building) }}">
				</div>

				<div class="profile-form__actions">
					<button class="profile-form__submit" type="submit">更新する</button>
				</div>
			</form>
		</section>
	</main>
</body>
</html>