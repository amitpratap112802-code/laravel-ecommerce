@extends('layouts.app')@section('title','Order placed')@section('content')
<div class="successbox"><div class="tick">✓</div><h1>Order placed successfully!</h1>
<p>Order <b>{{ $order->order_no }}</b> • {{ ucfirst($order->status) }} • {{ $order->payment_method=='cod'?'Cash on Delivery':'UPI (demo — no payment taken)' }}</p>
@foreach($order->items as $i)<div class="sumrow"><span>{{ $i->product_name }} × {{ $i->qty }}</span><b>₹{{ number_format($i->price*$i->qty) }}</b></div>@endforeach
<div class="sumrow total"><span>Total</span><b>₹{{ number_format($order->total) }}</b></div>
<p class="muted">Deliver to: {{ $order->customer_name }}, {{ $order->address }}, {{ $order->city }} — {{ $order->pincode }}</p>
<a class="btn big" href="{{ route('products') }}">Continue shopping</a></div>
@endsection
