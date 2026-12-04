@extends('portal.layout')
@section('title','Магазин')
@section('crumb','Магазин')
@section('content')
<div class="page-head"><div class="eyebrow"><span class="line"></span> ФАНАТСКАЯ ВИТРИНА</div><h1>Магазин арены<span class="accent-dot">.</span></h1><p>Пример интернет-магазина с акциями и корзиной. Всё здесь вымышлено — реальных покупок нет.</p></div>
<div class="shop-notice">✦ ДЕМОНСТРАЦИЯ · Товары и скидки придуманы. Оплаты, доставки и получения предметов в игре нет.</div>
<div class="product-grid">@foreach($products as $key=>$product)<article class="product-card"><div class="product-visual product-{{ $key }}"><span class="sale-tag">{{ $product['label'] }}</span><span class="product-icon">{{ $product['icon'] }}</span><span class="product-lines">✦ &nbsp; АРЕНА АТЛАС &nbsp; ✦</span></div><div class="product-body"><small>ФАН-КОЛЛЕКЦИЯ / ДЕМОВЕРСИЯ</small><h2>{{ $product['name'] }}</h2><p>{{ $product['description'] }}</p><div class="product-bottom"><div><strong>{{ $product['price'] }} ₽</strong><del>{{ $product['old'] }} ₽</del></div><form action="{{ route('cart.add',$key) }}" method="post">@csrf<button type="submit" class="btn btn-dark">В корзину ↗</button></form></div></div></article>@endforeach</div>
@endsection
