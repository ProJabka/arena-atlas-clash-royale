@foreach($items as $item)
<a class="news-item" href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer">
  <div class="news-thumb">@if($item['image'])<img src="{{ $item['image'] }}" alt="" loading="lazy">@else<span>♛</span>@endif</div>
  <div class="news-text"><div class="meta"><span class="tag {{ $item['update']?'tag-purple':'tag-blue' }}">{{ $item['update']?'ПАТЧ / СЕЗОН':'НОВОСТЬ' }}</span><span>{{ $item['date'] }}</span></div>
    <strong>{{ $item['title'] }}</strong><small>Официальный источник · Supercell ↗</small></div><span class="news-arrow">↗</span>
</a>
@endforeach
