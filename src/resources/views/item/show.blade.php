<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $item->name }} | 商品詳細</title>
	<link rel="stylesheet" href="{{ asset('css/item-show.css') }}">
</head>
<body>
	@include('partials.site-header', ['showSearch' => true, 'showNav' => true])

	<main class="item-detail-page">
		@php
			$isSold = (bool) $item->purchase;
			$isOwner = $isOwnItem ?? false;
		@endphp
		<div class="item-detail">
			<section class="item-detail__image-area" aria-label="商品画像">
				<div class="item-detail__image-wrap">
					@if ($isSold)
						<span class="product-card__sold">Sold</span>
					@endif

					@if (!empty($item->image))
						<img class="item-detail__image" src="{{ asset('storage/' . ltrim($item->image, '/')) }}" alt="{{ $item->name }}">
					@else
						<div class="item-detail__image item-detail__image--placeholder">商品画像</div>
					@endif
				</div>
			</section>

			<section class="item-detail__info-area" aria-label="商品情報">
				<h1 class="item-detail__name">{{ $item->name }}</h1>
				<p class="item-detail__brand">{{ $item->brand_name ?: 'ブランド名' }}</p>
				<p class="item-detail__price">¥{{ number_format($item->price) }} <span>(税込)</span></p>

				<div class="item-detail__meta-icons">
					@if (Auth::check())
						@if (! $isOwner)
							<form class="item-detail__meta-form" action="{{ route('items.like', ['item_id' => $item->id]) }}" method="post">
								@csrf
								<button class="item-detail__meta-icon item-detail__meta-icon--button" type="submit" aria-label="いいね">
									<span class="item-detail__icon item-detail__icon--heart {{ $isLiked ? 'is-liked' : '' }}" aria-hidden="true"></span>
									<span class="item-detail__count">{{ $item->likes_count }}</span>
								</button>
							</form>
						@else
							<div class="item-detail__meta-icon" aria-label="自身の商品にはいいねできません">
								<span class="item-detail__icon item-detail__icon--heart" aria-hidden="true"></span>
								<span class="item-detail__count">{{ $item->likes_count }}</span>
							</div>
						@endif
					@else
						<a class="item-detail__meta-icon" href="{{ route('login') }}" aria-label="ログインしていいねする">
							<span class="item-detail__icon item-detail__icon--heart" aria-hidden="true"></span>
							<span class="item-detail__count">{{ $item->likes_count }}</span>
						</a>
					@endif
					<div class="item-detail__meta-icon">
						<span class="item-detail__icon item-detail__icon--comment" aria-hidden="true"></span>
						<span class="item-detail__count">{{ $item->comments_count }}</span>
					</div>
				</div>
				@error('like')
					<p class="item-detail__comment-error">{{ $message }}</p>
				@enderror

				@if ($isSold || $isOwner)
					<button class="item-detail__purchase item-detail__purchase--disabled" type="button" disabled aria-disabled="true">購入手続きへ</button>
				@else
					<a class="item-detail__purchase" href="{{ Auth::check() ? route('items.purchase', ['item_id' => $item->id]) : route('login') }}">購入手続きへ</a>
				@endif

				<h2 class="item-detail__section-title">商品説明</h2>
				<p class="item-detail__description">{{ $item->description }}</p>

				<h2 class="item-detail__section-title">商品の情報</h2>
				<div class="item-detail__spec-row">
					<p class="item-detail__spec-label">カテゴリー</p>
					<div class="item-detail__category-list">
						@foreach ($item->categories as $category)
							<span class="item-detail__category-chip">{{ $category->name }}</span>
						@endforeach
					</div>
				</div>

				<div class="item-detail__spec-row">
					<p class="item-detail__spec-label">商品の状態</p>
					<p class="item-detail__spec-value">{{ optional($item->condition)->name ?: '-' }}</p>
				</div>

				<h2 class="item-detail__section-title">コメント({{ $item->comments_count }})</h2>
				@foreach ($item->comments as $comment)
					<div class="item-detail__comment-card">
						<div class="item-detail__comment-user">
							<span class="item-detail__comment-avatar" aria-hidden="true"></span>
							<p class="item-detail__comment-name">{{ optional($comment->user)->name ?: 'user' }}</p>
						</div>
						<p class="item-detail__comment-text">{{ $comment->comment }}</p>
					</div>
				@endforeach

				@if ($item->comments_count === 0)
					<p class="item-detail__comment-empty">コメントはまだありません。</p>
				@endif

				<p class="item-detail__comment-input-label">商品へのコメント</p>
				@if (Auth::check() && ! $isOwner)
					<form action="{{ route('items.comment', ['item_id' => $item->id]) }}" method="post" class="item-detail__comment-form">
						@csrf
						<textarea class="item-detail__comment-input" name="comment" rows="5">{{ old('comment') }}</textarea>
						@error('comment')
							<p class="item-detail__comment-error">{{ $message }}</p>
						@enderror
						<button class="item-detail__comment-submit" type="submit">コメントを送信する</button>
					</form>
				@elseif (Auth::check())
					<p class="item-detail__comment-error">自身が出品した商品にはコメントできません。</p>
				@else
					<a class="item-detail__login-link" href="{{ route('login') }}">ログインしてコメントする</a>
				@endif
			</section>
		</div>
	</main>
</body>
</html>

