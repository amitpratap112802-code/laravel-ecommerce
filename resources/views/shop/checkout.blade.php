@extends('layouts.app')@section('title','Checkout')@section('content')
<h1 class="page">Checkout</h1>
<div class="demo-banner" role="alert"><b>⚠️ Demo Payment — Not Real</b><span>This is a demo store. The UPI option is demo-labelled only — no real payment is taken and no money moves. Cash on Delivery orders are saved as records in the database.</span></div>
<div class="twocol">
<form method="post" action="{{ route('checkout.place') }}" class="formcard">@csrf
<label>Full name<input name="customer_name" required value="{{ auth()->user()->name ?? '' }}"></label>
<label>Email<input type="email" name="email" required value="{{ auth()->user()->email ?? '' }}"></label>
<label>Phone<input name="phone" required placeholder="98XXXXXXXX"></label>
<label>Address<textarea name="address" required rows="3"></textarea></label>
<div class="row2"><label>City<input name="city" required></label><label>Pincode<input name="pincode" required></label></div>
<h3>Payment</h3>
<label class="pay"><input type="radio" name="payment_method" value="cod" checked> 💵 Cash on Delivery</label>
<label class="pay"><input type="radio" name="payment_method" value="upi_demo"> 📱 UPI <small>(DEMO PAYMENT — NOT REAL, no payment is taken)</small></label>
<button class="btn big full">Place order →</button></form>
<aside class="formcard"><h3>Order summary</h3>
@foreach($items as $i)<div class="sumrow"><span>{{ $i['product']->emoji }} {{ $i['product']->name }} × {{ $i['qty'] }}</span><b>₹{{ number_format($i['product']->price*$i['qty']) }}</b></div>@endforeach
@php $sub=$items->sum(fn($i)=>$i['product']->price*$i['qty']); @endphp
<div class="sumrow"><span>Delivery</span><b>{{ $sub>=999?'FREE':'₹79' }}</b></div>
<div class="sumrow total"><span>Total</span><b>₹{{ number_format($sub+($sub>=999?0:79)) }}</b></div></aside></div>
@endsection
