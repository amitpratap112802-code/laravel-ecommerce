@extends('layouts.app')@section('title',$product->name)@section('content')
<div class="detail"><div class="bigthumb" style="--c:{{ $product->color }}"><span>{{ $product->emoji }}</span>@if($product->discount)<i>-{{ $product->discount }}% OFF</i>@endif</div>
<div><small class="muted">{{ $product->category->icon }} {{ $product->category->name }}</small><h1>{{ $product->name }}</h1>
<div class="rating big">★ {{ $product->rating }} <span>{{ number_format($product->reviews) }} reviews</span></div>
<div class="price huge">{{ $product->price_formatted }} @if($product->mrp)<s>₹{{ number_format($product->mrp) }}</s>@endif</div>
<p class="desc">{{ $product->description }}</p>
<p>{{ $product->stock>0 ? '✅ In stock ('.$product->stock.' available)' : '❌ Out of stock' }} • 🚚 Free delivery over ₹999 • ↩️ 7-day easy returns</p>
<form method="post" action="{{ route('cart.add',$product) }}" class="buyrow">@csrf
<label>Qty <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}"></label>
<button class="btn big">🛒 Add to cart</button></form>
@auth<form method="post" action="{{ route('wishlist.toggle',$product) }}">@csrf<button class="btn ghost">❤️ Save to wishlist</button></form>@endauth
</div></div>
<h2 class="sec">You may also like</h2><div class="grid">@foreach($related as $p)@include('shop.card')@endforeach</div>
@endsection
