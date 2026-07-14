<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>ログイン</title>
	<link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
	@include('partials.site-header')

	<main class="login-page">
		<section class="login-card" aria-label="ログインフォーム">
			<h1 class="login-card__title">ログイン</h1>

			<form class="login-form" action="{{ route('login.store') }}" method="post" novalidate>
				@csrf

				<div class="login-form__field">
					<label class="login-form__label" for="email">メールアドレス</label>
					<input class="login-form__input" id="email" type="email" name="email" value="{{ old('email') }}">
					@error('email')
						<p class="login-form__error">{{ $message }}</p>
					@enderror
				</div>

				<div class="login-form__field">
					<label class="login-form__label" for="password">パスワード</label>
					<input class="login-form__input" id="password" type="password" name="password">
					@error('password')
						<p class="login-form__error">{{ $message }}</p>
					@enderror
				</div>

				<div class="login-form__actions">
					<button class="login-form__submit" type="submit">ログインする</button>
				</div>

				<div class="login-form__register">
					<a href="{{ route('register') }}">会員登録はこちら</a>
				</div>
			</form>
		</section>
	</main>
</body>
</html>