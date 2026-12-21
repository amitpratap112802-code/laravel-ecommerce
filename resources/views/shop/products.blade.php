@extends('layouts.app')@section('title','Shop')@section('content')
<h1 class="page">Shop products</h1>
<form class="filters" method="get">
<input name="q" value="{{ request('q') }}" placeholder="Search products…">
<select name="category"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->slug }}" @selected(request('category')==$c->slug)>{{ $c->icon }} {{ $c->name }}</option>@endforeach</select>
<select name="sort"><option value="">Newest</option><option value="price_low" @selected(request('sort')=='price_low')>Price: low → high</option><option value="price_high" @selected(request('sort')=='price_high')>Price: high → low</option><option value="rating" @selected(request('sort')=='rating')>Top rated</option></select>
<button class="btn">Apply</button><a class="btn ghost" href="{{ route('products') }}">Reset</a></form>
@if($products->isEmpty())<div class="empty">😕 No products found. Try another search.</div>
@else<div class="grid">@foreach($products as $p)@include('shop.card')@endforeach</div>{{ $products->links() }}@endif
@endsection
