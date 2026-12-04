@extends('portal.layout')
@section('title',$updatesOnly?'Обновления':'Новости')
@section('crumb',$updatesOnly?'Обновления':'Новости')
@section('content')
<div class="page-head"><div class="eyebrow"><span class="line"></span> {{ $updatesOnly?'ЗАМЕТКИ ОБ ОБНОВЛЕНИЯХ':'НОВОСТНАЯ ЛЕНТА' }}</div><h1>{{ $updatesOnly?'Обновления игры':'Новости арены' }}<span class="accent-dot">.</span></h1><p>{{ $updatesOnly?'Подтверждённые изменения и сезоны от Supercell. Будущие даты показываются только после официального анонса.':'Актуальные публикации из официального архива Clash Royale и материалы редакции.' }}</p></div>
<div class="tabs"><a class="{{ !$updatesOnly?'selected':'' }}" href="{{ route('news') }}">Все новости</a><a class="{{ $updatesOnly?'selected':'' }}" href="{{ route('updates') }}">Обновления и патчи</a></div>
<div class="panel full-news">
  @foreach($articles as $article)<article class="editor-article"><div class="meta"><span class="tag tag-yellow">{{ mb_strtoupper($article->category) }} · РЕДАКЦИЯ</span><span>{{ $article->created_at->format('d.m.Y') }}</span></div><h3>{{ $article->title }}</h3><p>{{ $article->body }}</p>@if($article->source_url)<a href="{{ $article->source_url }}" target="_blank" rel="noopener noreferrer">Первоисточник ↗</a>@endif</article>@endforeach
  @php($items = array_values(array_filter($feed['items'], fn($item) => !$updatesOnly || $item['update'])))
  @include('portal.partials.feed', ['items'=>$items])
  @if(!$items && $articles->isEmpty())<div class="empty">Лента временно недоступна. <a href="https://supercell.com/en/games/clashroyale/blog/" target="_blank" rel="noopener">Открыть официальный архив ↗</a></div>@endif
</div>
<p class="disclaimer">Источник: официальный архив Supercell. Проверено: {{ $feed['fetched_at'] ? date('d.m.Y H:i', $feed['fetched_at']) : 'нет соединения' }}. Лента обновляется раз в час; даты будущих обновлений не выдумываются. Показаны записи первой страницы архива.</p>
@endsection
