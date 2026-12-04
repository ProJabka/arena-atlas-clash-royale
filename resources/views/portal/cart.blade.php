@extends('portal.layout')
@section('title','Корзина')
@section('crumb','Корзина')
@section('content')
<div class="page-head"><div class="eyebrow"><span class="line"></span> ТВОЙ ВЫБОР</div><h1>Корзина<span class="accent-dot">.</span></h1><p>Собери подборку товаров из демонстрационного магазина.</p></div>
@if($items)
<div class="cart-layout"><div class="panel cart-list">@foreach($items as $key=>$item)<div class="cart-line"><span class="cart-icon">{{ $item['product']['icon'] }}</span><div><h3>{{ $item['product']['name'] }}</h3><small>{{ $item['quantity'] }} шт. × {{ $item['product']['price'] }} ₽</small></div><strong>{{ $item['quantity']*$item['product']['price'] }} ₽</strong><form method="post" action="{{ route('cart.remove',$key) }}">@csrf<button class="text-button" type="submit" aria-label="Удалить {{ $item['product']['name'] }}">Удалить ×</button></form></div>@endforeach</div><aside class="panel cart-summary"><h2>Итого</h2><div class="summary-row"><span>Товаров</span><b>{{ array_sum(array_column($items,'quantity')) }}</b></div><div class="summary-row total"><span>Сумма</span><b>{{ array_sum(array_map(fn($i)=>$i['quantity']*$i['product']['price'],$items)) }} ₽</b></div><p>Это макет. Оформление и оплата отключены: реальные деньги не списываются.</p><a class="btn btn-yellow" href="{{ route('shop') }}">Продолжить покупки →</a></aside></div>
@else<div class="panel empty-cart"><span>🛒</span><h2>Пока пусто</h2><p>Загляни в магазин и добавь что-нибудь интересное.</p><a href="{{ route('shop') }}" class="btn btn-yellow">В магазин ↗</a></div>@endif
@endsection
