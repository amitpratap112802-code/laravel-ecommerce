@extends('layouts.app')@section('title','Cart')@section('content')
<h1 class="page">🛒 Your cart</h1>
@if($items->isEmpty())<div class="empty">Cart is empty.<br><a class="btn" href="{{ route('products') }}">Start shopping</a></div>
@else<form method="post" action="{{ route('cart.update') }}">@csrf
<div class="cartlist">@foreach($items as $i)<div class="cartrow">
<div class="minithumb" style="--c:{{ $i['product']->color }}">{{ $i['product']->emoji }}</div>
<div class="grow"><b>{{ $i['product']->name }}</b><small>{{ $i['product']->price_formatted }} each</small></div>
<input type="number" name="qty[{{ $i['product']->id }}]" value="{{ $i['qty'] }}" min="0" max="{{ $i['product']->stock }}">
<b>₹{{ number_format($i['product']->price*$i['qty']) }}</b></div>@endforeach</div>
@php $sub=$items->sum(fn($i)=>$i['product']->price*$i['qty']); @endphp
<div class="summary"><span>Subtotal <b>₹{{ number_format($sub) }}</b></span><span>Delivery <b>{{ $sub>=999?'FREE':'₹79' }}</b></span><span class="total">Total <b>₹{{ number_format($sub+($sub>=999?0:79)) }}</b></span></div>
<div class="actions"><button class="btn ghost">Update cart</button><a class="btn big" href="{{ route('checkout') }}">Checkout →</a></div></form>@endif
@endsection
