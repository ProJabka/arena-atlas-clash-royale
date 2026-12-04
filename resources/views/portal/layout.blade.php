<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f6f0">
    <meta name="description" content="Арена Атлас — новости Clash Royale, карты, колоды и демонстрационный магазин.">
    <title>@yield('title', 'Арена Атлас') — Clash Royale</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}?v=2">
    @stack('head')
</head>
<body>
    <div class="site-shell">
        <div class="announcement"><span>✦</span> Твоя база по Clash Royale: новости, карты и колоды <span>✦</span></div>
        <header class="site-header">
            <div class="header-inner">
                <a class="brand" href="{{ route('home') }}" aria-label="Arena Atlas — на главную">
                    <span class="brand-mark">♛</span>
                    <span class="brand-name">АРЕНА <span>АТЛАС</span><small>фан-портал Clash Royale</small></span>
                </a>
                <nav class="main-nav" aria-label="Основная навигация">
                    <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Главная</a>
                    <a class="{{ request()->routeIs('news', 'updates') ? 'active' : '' }}" href="{{ route('news') }}">Новости</a>
                    <a class="{{ request()->routeIs('cards') ? 'active' : '' }}" href="{{ route('cards') }}">Карты</a>
                    <a class="{{ request()->routeIs('decks') ? 'active' : '' }}" href="{{ route('decks') }}">Колоды</a>
                    <a class="{{ request()->routeIs('shop') ? 'active' : '' }}" href="{{ route('shop') }}">Магазин</a>
                </nav>
                <div class="header-actions">
                    @auth
                        @if(auth()->user()->is_admin)<a class="admin-link" href="{{ route('admin') }}">Админка</a>@endif
                        <span class="user-pill">♟ {{ auth()->user()->login }}</span>
                        <form method="post" action="{{ route('logout') }}">@csrf<button type="submit" class="logout-link">Выйти</button></form>
                    @else
                        <a class="login-link" href="{{ route('login') }}">Войти</a>
                    @endauth
                    <a class="cart-link" href="{{ route('cart') }}" aria-label="Корзина: {{ array_sum(session('cart', [])) }} товаров">
                        🛒 <span class="cart-count">{{ array_sum(session('cart', [])) }}</span>
                    </a>
                </div>
                <details class="mobile-menu">
                    <summary aria-label="Открыть меню"><span></span><span></span><span></span></summary>
                    <nav aria-label="Мобильная навигация">
                        <a href="{{ route('home') }}">🏠 Главная</a>
                        <a href="{{ route('news') }}">📰 Новости</a>
                        <a href="{{ route('updates') }}">✨ Обновления</a>
                        <a href="{{ route('cards') }}">🃏 Карты</a>
                        <a href="{{ route('decks') }}">⚔️ Колоды</a>
                        <a href="{{ route('shop') }}">🎁 Магазин</a>
                        <a href="{{ route('cart') }}">🛒 Корзина ({{ array_sum(session('cart', [])) }})</a>
                        @auth
                            @if(auth()->user()->is_admin)<a href="{{ route('admin') }}">⚙️ Админка</a>@endif
                            <form method="post" action="{{ route('logout') }}">@csrf<button type="submit">Выйти ({{ auth()->user()->login }})</button></form>
                        @else
                            <a href="{{ route('login') }}">👤 Войти</a>
                            <a href="{{ route('register') }}">Создать аккаунт</a>
                        @endauth
                    </nav>
                </details>
            </div>
        </header>

        <main class="content" id="main">
            @if(session('success'))<div class="notice success" role="status">{{ session('success') }}</div>@endif
            @if($errors->any())
                <div class="notice error" role="alert">
                    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif
            @yield('content')
        </main>

        <footer class="footer">
            <div><strong>♛ АРЕНА АТЛАС</strong><p>Учебный фан-проект. Не связан с Supercell. Покупки на сайте вымышленные.</p></div>
            <div class="footer-links"><a href="{{ route('news') }}">Новости</a><a href="{{ route('updates') }}">Обновления</a><a href="{{ route('cards') }}">Карты</a><a href="{{ route('decks') }}">Колоды</a></div>
            <small>© {{ date('Y') }} Арена Атлас · Новости: Supercell · Карты: RoyaleAPI</small>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>
