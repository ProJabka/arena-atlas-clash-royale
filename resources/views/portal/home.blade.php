@extends('portal.layout')
@section('title', 'Главная')
@section('content')
<section class="hero">
    <div class="hero-copy">
        <span class="hero-chip">👑 ФАН-ПОРТАЛ ПО CLASH ROYALE</span>
        <h1>Всё для твоей<br><span>следующей победы!</span></h1>
        <p>Смотри, что нового в игре. Изучай карты. Собирай колоду и проверяй её силу — всё в одном месте.</p>
        <div class="hero-actions">
            <a class="btn btn-yellow" href="{{ route('decks') }}">⚔️ Собрать колоду <span>→</span></a>
            <a class="btn btn-outline" href="{{ route('cards') }}">Посмотреть карты</a>
        </div>
        <div class="hero-note">✦ Бесплатно · Без привязки игрового аккаунта</div>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="hero-halo"></div>
        <span class="hero-spark spark-one">✦</span><span class="hero-spark spark-two">✧</span>
        @foreach(array_slice($featured, 0, 3) as $card)
            <div class="hero-playing-card hero-playing-card-{{ $loop->iteration }}">
                <span class="hero-elixir">◈ {{ $card['elixir'] }}</span>
                <img src="https://cdn.royaleapi.com/static/img/cards-150/{{ $card['key'] }}.png" alt="">
                <strong>{{ $card['name'] }}</strong>
            </div>
        @endforeach
        <div class="hero-sticker">ПОРА<br>НА АРЕНУ! ⚡</div>
    </div>
</section>

<section class="quick-section" aria-labelledby="quick-title">
    <div class="section-heading simple-heading"><div><span class="eyebrow">ВЫБИРАЙ, С ЧЕГО НАЧАТЬ</span><h2 id="quick-title">Что будем делать?</h2></div></div>
    <div class="quick-grid">
        <a class="quick-card quick-news" href="{{ route('news') }}"><span class="quick-icon">📰</span><span><strong>Узнать новости</strong><small>Что происходит в игре?</small></span><b>↗</b></a>
        <a class="quick-card quick-cards" href="{{ route('cards') }}"><span class="quick-icon">🃏</span><span><strong>Смотреть карты</strong><small>{{ $cardCount }} карт в каталоге</small></span><b>↗</b></a>
        <a class="quick-card quick-decks" href="{{ route('decks') }}"><span class="quick-icon">⚔️</span><span><strong>Собрать колоду</strong><small>Оцени атаку и защиту</small></span><b>↗</b></a>
    </div>
</section>

<section class="home-news" aria-labelledby="news-title">
    <div class="section-heading"><div><span class="eyebrow">ПРЯМО С АРЕНЫ</span><h2 id="news-title">Свежие новости <span class="accent-dot">✦</span></h2><p>Заголовки из официального блога Clash Royale</p></div><a class="all-link" href="{{ route('news') }}">Все новости →</a></div>
    <div class="home-grid">
        <div class="panel news-panel">
            @if(count($feed['items']))
                @include('portal.partials.feed', ['items' => array_slice($feed['items'], 0, 4)])
            @else
                <div class="empty">Лента временно недоступна. <a href="https://supercell.com/en/games/clashroyale/blog/" target="_blank" rel="noopener noreferrer">Открыть официальный блог ↗</a></div>
            @endif
            @foreach($articles as $article)
                <div class="news-item">
                    <div class="news-thumb thumb-local">✦</div>
                    <div class="news-text"><div class="meta"><span class="tag tag-yellow">ОТ РЕДАКЦИИ</span><span>{{ $article->created_at->format('d.m.Y') }}</span></div><strong>{{ $article->title }}</strong><small>{{ \Illuminate\Support\Str::limit($article->body, 110) }}</small></div>
                </div>
            @endforeach
        </div>
        <div class="feature-col">
            <a class="feature-card feature-purple" href="{{ route('updates') }}"><span class="feature-symbol">✨</span><span class="feature-overline">НЕ ПРОПУСТИ</span><h3>Обновления<br>и сезоны</h3><p>Что изменилось? Смотри подтверждённые новости от Supercell.</p><span class="feature-link">Читать обновления →</span></a>
            <a class="feature-card feature-dark" href="{{ route('shop') }}"><span class="feature-symbol">🎁</span><span class="feature-overline">ДЛЯ ФАНАТОВ</span><h3>Магазин<br>арены</h3><p>Загляни в наш вымышленный магазин с акциями.</p><span class="feature-link">Открыть витрину →</span></a>
        </div>
    </div>
</section>

<section class="home-cards" aria-labelledby="cards-title">
    <div class="section-heading"><div><span class="eyebrow">ЗНАКОМЬСЯ С ГЕРОЯМИ</span><h2 id="cards-title">Карты арены <span class="accent-dot">✦</span></h2><p>Первые карты из нашей коллекции</p></div><a class="all-link" href="{{ route('cards') }}">Все карты →</a></div>
    <div class="card-preview-grid">
        @foreach($featured as $card)
            <a href="{{ route('cards', ['q' => $card['name']]) }}" class="preview-card">
                <div class="preview-image"><img src="https://cdn.royaleapi.com/static/img/cards-150/{{ $card['key'] }}.png" alt="{{ $card['name'] }}" loading="lazy"></div>
                <div class="preview-card-info"><strong>{{ $card['name'] }}</strong><small>{{ $card['type_label'] }} · {{ $card['rarity_label'] }}</small></div>
                <span class="elixir">◈ {{ $card['elixir'] }}</span>
            </a>
        @endforeach
    </div>
</section>
@endsection
