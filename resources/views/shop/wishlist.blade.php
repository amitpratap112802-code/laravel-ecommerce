@extends('layouts.app')@section('title','Wishlist')@section('content')
<h1 class="page">❤️ My wishlist</h1>
@if($products->isEmpty())<div class="empty">Nothing saved yet.</div>@else<div class="grid">@foreach($products as $p)@include('shop.card')@endforeach</div>@endif
@endsection
