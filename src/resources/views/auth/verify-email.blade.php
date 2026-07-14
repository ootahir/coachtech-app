<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>メール認証</title>
	<link rel="stylesheet" href="{{ asset('css/verify-email.css') }}">
</head>
<body>
	@include('partials.site-header')

	<main class="verify-page">
		<section class="verify-card" aria-label="メール認証案内">
			<p class="verify-card__message">
				登録していただいたメールアドレスに認証メールを送付しました。<br>
				メール認証を完了してください。
			</p>

			<a class="verify-card__primary" href="http://localhost:8025" target="_blank" rel="noopener noreferrer" aria-label="メール認証画面を開く">
				認証はこちらから
			</a>

			@if (session('status') === 'verification-link-sent')
				<p class="verify-card__status">認証メールを再送しました</p>
			@endif

			<form class="verify-card__resend-form" method="post" action="{{ route('verification.send') }}">
				@csrf
				<button class="verify-card__resend" type="submit">認証メールを再送する</button>
			</form>
		</section>
	</main>
</body>
</html>