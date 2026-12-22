@extends('layouts.app')@section('title','Home')@section('content')
<section class="hero"><div><span class="eyebrow">AP Store · Est. for India</span><span class="pill">🔥 Festive Sale — up to 40% off</span>
<h1>Shop smarter.<br>Live <em>brighter.</em></h1><p>Electronics, fashion, home & fitness — premium picks, honest prices, fast delivery across India.</p>
<div class="herocta"><a class="btn big" href="{{ route('products') }}">Shop now →</a><a class="btn ghost big" href="{{ route('products',['sort'=>'rating']) }}">⭐ Top rated</a></div>
<div class="herostats"><span><b>12+</b> curated products</span><span><b>4.7★</b> avg rating</span><span><b>COD</b> available</span></div></div>
<div class="heroart"><div class="orb o1">🎧</div><div class="orb o2">⌚</div><div class="orb o3">👟</div><div class="orb o4">🛍️</div></div></section>

<section><h2 class="sec">Shop by category</h2><div class="catgrid">
@foreach($categories as $c)<a class="catcard" href="{{ route('products',['category'=>$c->slug]) }}"><span>{{ $c->icon }}</span><b>{{ $c->name }}</b><small>{{ $c->products_count }} products</small></a>@endforeach
</div></section>

<section><div class="sechead"><h2 class="sec">⭐ Featured products</h2><a href="{{ route('products') }}">View all →</a></div>
<div class="grid">@foreach($featured as $p)@include('shop.card')@endforeach</div></section>

<section class="banner"><div><h2>Admin dashboard, completely changed ✨</h2><p>Revenue, orders, charts, product CRUD — login as admin to see the new command center.</p></div><a class="btn light" href="{{ route('admin.dashboard') }}">Open dashboard →</a></section>

<section><h2 class="sec">🆕 Latest arrivals</h2><div class="grid">@foreach($latest as $p)@include('shop.card')@endforeach</div></section>
@endsection
