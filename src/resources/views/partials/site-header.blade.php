@php
	$showSearch = $showSearch ?? false;
	$showNav = $showNav ?? false;
	$searchAction = $searchAction ?? route('items.index');
	$searchKeyword = $searchKeyword ?? '';
	$searchTab = $searchTab ?? null;
@endphp

<header class="site-header">
	<div class="site-header__inner">
		@include('partials.logo')

		@if ($showSearch)
			<form class="site-search" action="{{ $searchAction }}" method="get">
				@if (!is_null($searchTab))
					<input type="hidden" name="tab" value="{{ $searchTab }}">
				@endif
				<input
					class="site-search__input"
					type="text"
					name="keyword"
					value="{{ $searchKeyword }}"
					placeholder="なにをお探しですか？"
					aria-label="商品検索"
				>
			</form>
		@endif

		@if ($showNav)
			<nav class="site-nav">
				@auth
					<form action="{{ route('logout') }}" method="post" class="site-nav__logout-form">
						@csrf
						<button type="submit" class="site-nav__link site-nav__link--button">ログアウト</button>
					</form>
					<a class="site-nav__link" href="{{ route('mypage.index') }}">マイページ</a>
					<a class="site-nav__button" href="{{ route('items.create') }}">出品</a>
				@else
					<a class="site-nav__link" href="{{ route('login') }}">ログイン</a>
				@endauth
			</nav>
		@endif
	</div>
</header>