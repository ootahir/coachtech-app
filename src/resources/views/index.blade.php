<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>商品一覧</title>
	<link rel="stylesheet" href="{{ asset('css/index.css') }}">
</head>
<body>
	@include('partials.site-header', ['showSearch' => true, 'showNav' => true, 'searchKeyword' => $keyword, 'searchTab' => $activeTab])

	<main class="content">
		<section class="product-listing" aria-label="商品一覧">
			<div class="listing-tabs" role="tablist" aria-label="商品フィルター">
				<a class="listing-tabs__item {{ $activeTab === 'recommend' ? 'is-active' : '' }}" href="{{ route('items.index', ['tab' => 'recommend', 'keyword' => $keyword]) }}" role="tab" aria-selected="{{ $activeTab === 'recommend' ? 'true' : 'false' }}">おすすめ</a>
				@auth
					<a class="listing-tabs__item {{ $activeTab === 'mylist' ? 'is-active' : '' }}" href="{{ route('items.index', ['tab' => 'mylist', 'keyword' => $keyword]) }}" role="tab" aria-selected="{{ $activeTab === 'mylist' ? 'true' : 'false' }}">マイリスト</a>
				@endauth
			</div>

			<div class="product-grid">
				@foreach ($items as $item)
					<article class="product-card">
						<a class="product-card__link" href="{{ route('items.show', ['item_id' => $item->id]) }}" aria-label="{{ $item->name }}の詳細を見る">
							<div class="product-card__image-wrap">
							@if ($item->purchase)
								<span class="product-card__sold">Sold</span>
							@endif

							@if (!empty($item->image))
								<img class="product-card__image" src="{{ asset('storage/' . ltrim($item->image, '/')) }}" alt="{{ $item->name }}">
							@else
								<div class="product-card__image product-card__image--placeholder">商品画像</div>
							@endif
							</div>
							<p class="product-card__name">{{ $item->name }}</p>
						</a>
					</article>
				@endforeach
			</div>
		</section>
	</main>
</body>
</html>
