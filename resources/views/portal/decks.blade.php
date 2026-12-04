@extends('portal.layout')
@section('title','Конструктор колод')
@section('crumb','Конструктор колод')
@section('content')
<div class="page-head"><div class="eyebrow"><span class="line"></span> СТРАТЕГИЯ РЕШАЕТ ВСЁ</div><h1>Конструктор колод<span class="accent-dot">.</span></h1><p>Выбери ровно 8 разных карт. Мы покажем среднюю стоимость и оценку стиля игры.</p></div>
<div class="deck-layout"><div class="deck-main">
  <div class="panel build-panel"><div class="panel-title"><h2>Твоя колода</h2><span id="deck-count">0 / 8 КАРТ</span></div><div id="slots" class="deck-slots"></div>
    <form id="deck-form" method="post" action="{{ route('decks.save') }}">@csrf<div id="card-inputs"></div><div class="save-row"><input name="name" maxlength="80" placeholder="Название колоды" required aria-label="Название колоды"><button id="save-button" class="btn btn-yellow" type="submit" disabled>Сохранить колоду ↗</button></div>@guest<small class="hint">Для сохранения <a href="{{ route('login') }}">войдите в аккаунт</a>. Анализ доступен без регистрации.</small>@endguest</form>
  </div>
  <div class="section-heading compact"><div><h2>Выбери карты<span class="accent-dot">.</span></h2><p>Нажми на карту, чтобы добавить её в колоду</p></div></div>
  <div class="filter-row deck-filter"><label class="search-field"><span>⌕</span><input id="card-search" type="search" placeholder="Найти карту..." aria-label="Найти карту"></label><select id="card-type" aria-label="Тип карты"><option value="">Все типы</option><option value="Troop">Войска</option><option value="Spell">Заклинания</option><option value="Building">Здания</option></select></div>
  <div class="deck-catalog" id="deck-catalog">@foreach($cards as $card)<button type="button" class="deck-option" data-key="{{ $card['key'] }}" data-name="{{ $card['name'] }}" data-type="{{ $card['type'] }}" data-cost="{{ $card['elixir'] }}" title="{{ $card['name'] }} — {{ $card['elixir'] }} эликсира"><img src="{{ $catalog->image($card) }}" alt="" loading="lazy" onerror="this.style.display='none'"><span>{{ $card['name'] }}</span><b>◈ {{ $card['elixir'] }}</b></button>@endforeach</div>
</div><aside class="deck-aside"><div class="panel analysis-panel"><div class="panel-title"><h2>Анализ колоды</h2><span>✦ В РЕАЛЬНОМ ВРЕМЕНИ</span></div><div class="big-cost"><span id="avg">0.0</span><div>◈<small>СР. ЭЛИКСИР</small></div></div>
  <div class="metric"><div><span>Атака</span><b id="attack-value">0%</b></div><div class="meter"><i id="attack-bar"></i></div></div><div class="metric"><div><span>Защита</span><b id="defense-value">0%</b></div><div class="meter"><i id="defense-bar"></i></div></div><div class="metric"><div><span>Баланс</span><b id="balance-value">0%</b></div><div class="meter"><i id="balance-bar"></i></div></div>
  <div class="analysis-note" id="deck-advice">Добавь карты, чтобы увидеть анализ своей колоды.</div><div class="sum-cost">ОБЩАЯ СТОИМОСТЬ <b id="total">0 ◈</b></div>
  <p class="disclaimer">Оценки условные: основаны только на типе и стоимости карт, а не на уроне, мете или уровне.</p>
</div></aside></div>
@auth
<div class="section-heading"><div><div class="eyebrow"><span class="line"></span> ТВОЙ АРСЕНАЛ</div><h2>Сохранённые колоды<span class="accent-dot">.</span></h2></div></div>
<div class="saved-grid">@forelse($saved as $deck)@php($deckCards = array_values(array_filter(array_map(fn($key) => $catalog->find($key), $deck->cards))))@php($stats = $catalog->stats($deckCards))<div class="panel saved-deck"><div class="saved-heading"><div><h3>{{ $deck->name }}</h3><small>{{ $deck->created_at->format('d.m.Y') }} · ср. {{ $stats['average'] }} ◈</small></div><form method="post" action="{{ route('decks.delete', $deck) }}">@csrf @method('DELETE')<button type="submit" class="text-button" aria-label="Удалить колоду {{ $deck->name }}">Удалить ×</button></form></div><div class="saved-cards">@foreach($deckCards as $card)<img src="{{ $catalog->image($card) }}" alt="{{ $card['name'] }}" title="{{ $card['name'] }}"></img>@endforeach</div><div class="saved-stats">АТАКА {{ $stats['attack'] }}% <span>ЗАЩИТА {{ $stats['defense'] }}%</span> БАЛАНС {{ $stats['balance'] }}%</div></div>@empty<div class="empty">Пока нет сохранённых колод. Создай первую!</div>@endforelse</div>
@endauth
@endsection
@push('scripts')
<script>
(() => {
 const chosen = new Map(), options = [...document.querySelectorAll('.deck-option')];
 const slots = document.getElementById('slots'), search = document.getElementById('card-search'), type = document.getElementById('card-type');
 const escape = s => { const d = document.createElement('div'); d.textContent = s; return d.innerHTML; };
 function render() {
  let cards = [...chosen.values()], total = cards.reduce((sum,c)=>sum+c.cost,0), n=cards.length;
  slots.innerHTML = cards.map(c=>`<button type="button" class="deck-slot filled" data-remove="${escape(c.key)}" title="Убрать ${escape(c.name)}"><img src="https://cdn.royaleapi.com/static/img/cards-150/${encodeURIComponent(c.key)}.png" alt="${escape(c.name)}"><b>×</b></button>`).join('') +
   Array.from({length:8-n},(_,i)=>`<div class="deck-slot empty-slot"><span>＋</span><small>${String(n+i+1).padStart(2,'0')}</small></div>`).join('');
  document.getElementById('card-inputs').innerHTML = cards.map(c=>`<input type="hidden" name="cards[]" value="${escape(c.key)}">`).join('');
  document.getElementById('deck-count').textContent = `${n} / 8 КАРТ`;
  document.getElementById('save-button').disabled = n !== 8;
  let attack = n ? Math.min(100,Math.round(cards.reduce((s,c)=>s+(c.type==='Spell'?8:c.type==='Building'?3:6+Math.min(c.cost,6)),0)/n*9)) : 0;
  let defense = n ? Math.min(100,Math.round(cards.reduce((s,c)=>s+(c.type==='Building'?14:c.type==='Spell'?7:6+Math.max(0,5-c.cost)),0)/n*9)) : 0;
  let balance = n ? Math.max(0,100-Math.abs(attack-defense)*2) : 0;
  document.getElementById('avg').textContent = n ? (total/n).toFixed(1) : '0.0';
  document.getElementById('total').textContent = `${total} ◈`;
  for (const [key,value] of Object.entries({attack, defense, balance})) {
   document.getElementById(key+'-value').textContent = value+'%';
   document.getElementById(key+'-bar').style.width = value+'%';
  }
  document.getElementById('deck-advice').textContent = n < 8 ? `Выбери ещё ${8-n} карт, чтобы завершить колоду.` : (total/n > 4.2 ? 'Тяжёлая колода: продумай защиту на старте.' : total/n < 3 ? 'Быстрый цикл: делай ставку на постоянное давление.' : 'Универсальный темп: чередуй атаку и защиту.');
  options.forEach(o=>o.classList.toggle('chosen',chosen.has(o.dataset.key)));
 }
 options.forEach(o=>o.addEventListener('click',()=>{ if(chosen.has(o.dataset.key)) chosen.delete(o.dataset.key); else if(chosen.size<8) chosen.set(o.dataset.key,{key:o.dataset.key,name:o.dataset.name,type:o.dataset.type,cost:Number(o.dataset.cost)}); render(); }));
 slots.addEventListener('click',e=>{ const key=e.target.closest('[data-remove]')?.dataset.remove; if(key) {chosen.delete(key);render();} });
 function filter(){ const q=search.value.toLocaleLowerCase(); options.forEach(o=>o.hidden=!o.dataset.name.toLocaleLowerCase().includes(q)||(type.value&&o.dataset.type!==type.value)); }
 search.addEventListener('input',filter); type.addEventListener('change',filter); render();
})();
</script>
@endpush
