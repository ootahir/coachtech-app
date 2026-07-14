<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>会員登録</title>
	<link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
	@include('partials.site-header')

	<main class="register-page">
		<section class="register-card" aria-label="会員登録フォーム">
			<h1 class="register-card__title">会員登録</h1>

			<form class="register-form" action="{{ route('register.store') }}" method="post" novalidate>
				@csrf

				<div class="register-form__field">
					<label class="register-form__label" for="name">ユーザー名</label>
					<input class="register-form__input" id="name" type="text" name="name" value="{{ old('name') }}">
					@error('name')
						<p class="register-form__error">{{ $message }}</p>
					@enderror
				</div>

				<div class="register-form__field">
					<label class="register-form__label" for="email">メールアドレス</label>
					<input class="register-form__input" id="email" type="email" name="email" value="{{ old('email') }}">
					@error('email')
						<p class="register-form__error">{{ $message }}</p>
					@enderror
				</div>

				<div class="register-form__field">
					<label class="register-form__label" for="password">パスワード</label>
					<input class="register-form__input" id="password" type="password" name="password">
					@error('password')
						<p class="register-form__error">{{ $message }}</p>
					@enderror
				</div>

				<div class="register-form__field">
					<label class="register-form__label" for="password_confirmation">確認用パスワード</label>
					<input class="register-form__input" id="password_confirmation" type="password" name="password_confirmation">
					@error('password_confirmation')
						<p class="register-form__error">{{ $message }}</p>
					@enderror
				</div>

				<div class="register-form__actions">
					<button class="register-form__submit" type="submit">登録する</button>
				</div>

				<div class="register-form__login">
					<a href="{{ route('login') }}">ログインはこちら</a>
				</div>
			</form>
		</section>
	</main>
</body>
</html>
