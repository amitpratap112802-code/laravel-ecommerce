@extends('layouts.app')@section('title','My Orders')@section('content')
<h1 class="page">📦 My orders</h1>
@forelse($orders as $o)<div class="formcard"><div class="sumrow"><b>{{ $o->order_no }}</b><span class="badge">{{ ucfirst($o->status) }}</span></div>
@foreach($o->items as $i)<div class="sumrow"><span>{{ $i->product_name }} × {{ $i->qty }}</span><span>₹{{ number_format($i->price*$i->qty) }}</span></div>@endforeach
<div class="sumrow total"><span>{{ $o->created_at->format('d M Y, h:i A') }}</span><b>₹{{ number_format($o->total) }}</b></div></div>
@empty<div class="empty">No orders yet. <a href="{{ route('products') }}">Shop now</a></div>@endforelse
@endsection
