@extends('layouts.admin')@section('title','Orders')@section('content')
<h1 class="page">📦 Orders</h1><div class="formcard tablewrap"><table class="table">
<tr><th>Order</th><th>Customer</th><th>Items</th><th>Payment</th><th>Total</th><th>Status</th></tr>
@foreach($orders as $o)<tr><td><b>{{ $o->order_no }}</b><br><small>{{ $o->created_at->format('d M, h:i A') }}</small></td>
<td>{{ $o->customer_name }}<br><small>{{ $o->city }} {{ $o->pincode }}</small></td>
<td>@foreach($o->items as $i){{ $i->product_name }} ×{{ $i->qty }}<br>@endforeach</td>
<td>{{ $o->payment_method=='cod'?'COD':'UPI demo' }}</td><td>₹{{ number_format($o->total) }}</td>
<td><form method="post" action="{{ route('admin.orders.status',$o) }}" class="statusform">@csrf
<select name="status">@foreach(['placed','packed','shipped','delivered','cancelled'] as $s)<option @selected($o->status==$s)>{{ $s }}</option>@endforeach</select>
<button class="btn small">Save</button></form></td></tr>@endforeach</table>{{ $orders->links() }}</div>
@endsection
