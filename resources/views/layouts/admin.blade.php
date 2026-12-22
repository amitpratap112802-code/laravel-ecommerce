<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Admin') — AP Store</title><meta name="theme-color" content="#BE123C"><link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2"></head><body class="adminbody">
<aside class="sidebar"><a class="logo light" href="{{ route('admin.dashboard') }}"><span class="logo-mark">A</span> AP<span>Admin</span></a>
<nav><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard')?'active':'' }}">📊 Dashboard</a>
<a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*')?'active':'' }}">🛍️ Products</a>
<a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders')?'active':'' }}">📦 Orders</a>
<a href="{{ route('home') }}">🏪 View store</a></nav>
<div class="sideuser"><b>{{ auth()->user()->name }}</b><small>Administrator</small>
<form method="post" action="{{ route('logout') }}">@csrf<button class="linkbtn light">Logout</button></form></div></aside>
<main class="adminmain">
@if(session('success'))<div class="flash ok">{{ session('success') }}</div>@endif
@if($errors->any())<div class="flash err">{{ $errors->first() }}</div>@endif
@yield('content')</main>
<script src="{{ asset('js/app.js') }}"></script></body></html>
