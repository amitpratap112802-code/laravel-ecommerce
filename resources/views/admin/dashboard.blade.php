@extends('layouts.admin')@section('title','Dashboard')@section('content')
<h1 class="page">📊 Dashboard <small class="muted">— changed &amp; upgraded</small></h1>
<div class="statgrid">
<div class="stat"><span>💰</span><div><small>Total revenue</small><b>₹{{ number_format($revenue) }}</b></div></div>
<div class="stat"><span>📦</span><div><small>Orders</small><b>{{ $orders }}</b></div></div>
<div class="stat"><span>🛍️</span><div><small>Products</small><b>{{ $products }}</b></div></div>
<div class="stat"><span>👥</span><div><small>Users</small><b>{{ $users }}</b></div></div></div>
<div class="twocol">
<div class="formcard"><h3>Revenue by month</h3><canvas id="salesChart" height="220"></canvas>
<script>window.salesData=@json($sales);</script></div>
<div class="formcard"><h3>⭐ Top products</h3>@foreach($top as $p)<div class="sumrow"><span>{{ $p->emoji }} {{ $p->name }}</span><b>★ {{ $p->rating }}</b></div>@endforeach
<h3>⚠️ Low stock</h3>@forelse($low as $p)<div class="sumrow"><span>{{ $p->name }}</span><b>{{ $p->stock }} left</b></div>@empty<p class="muted">All stocked up ✅</p>@endforelse</div></div>
<div class="formcard"><div class="sechead"><h3>Recent orders</h3><a href="{{ route('admin.orders') }}">All orders →</a></div>
<table class="table"><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr>
@foreach($recent as $o)<tr><td>{{ $o->order_no }}</td><td>{{ $o->customer_name }}</td><td>₹{{ number_format($o->total) }}</td><td><span class="badge">{{ ucfirst($o->status) }}</span></td></tr>@endforeach</table></div>
@endsection
