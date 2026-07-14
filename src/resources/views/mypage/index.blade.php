<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>マイページ</title>
	<link rel="stylesheet" href="{{ asset('css/mypage.css') }}">
</head>
<body>
	@include('partials.site-header', ['showSearch' => true, 'showNav' => true])

	<main class="mypage">
		<section class="mypage-profile" aria-label="プロフィール">
			<div class="mypage-profile__inner">
				<div class="mypage-profile__left">
					@if (!empty($user->profile_image))
						<img class="mypage-profile__avatar" src="{{ asset('storage/' . ltrim($user->profile_image, '/')) }}" alt="プロフィール画像">
					@else
						<span class="mypage-profile__avatar" aria-hidden="true"></span>
					@endif

					<p class="mypage-profile__name">{{ $user->name }}</p>
				</div>

				<a class="mypage-profile__edit" href="{{ route('profile.edit') }}">プロフィールを編集</a>
			</div>

			<div class="mypage-tabs" role="tablist" aria-label="商品一覧タブ">
				<a
					class="mypage-tabs__item {{ $activeTab === 'sell' ? 'is-active' : '' }}"
					href="{{ route('mypage.index', ['tab' => 'sell']) }}"
					role="tab"
					aria-selected="{{ $activeTab === 'sell' ? 'true' : 'false' }}"
				>出品した商品</a>
				<a
					class="mypage-tabs__item {{ $activeTab === 'buy' ? 'is-active' : '' }}"
					href="{{ route('mypage.index', ['tab' => 'buy']) }}"
					role="tab"
					aria-selected="{{ $activeTab === 'buy' ? 'true' : 'false' }}"
				>購入した商品</a>
			</div>
		</section>

		<section class="mypage-products" aria-label="商品一覧">
			<div class="mypage-grid">
				@if ($items->isNotEmpty())
					@foreach ($items as $item)
						<article class="mypage-card">
							<a class="mypage-card__link" href="{{ route('items.show', ['item_id' => $item->id]) }}" aria-label="{{ $item->name }}の詳細を見る">
								@if (!empty($item->image))
									<img class="mypage-card__image" src="{{ asset('storage/' . ltrim($item->image, '/')) }}" alt="{{ $item->name }}">
								@endif
								<p class="mypage-card__name">{{ $item->name }}</p>
							</a>
						</article>
					@endforeach
				@endif
			</div>
		</section>
	</main>
</body>
</html>
