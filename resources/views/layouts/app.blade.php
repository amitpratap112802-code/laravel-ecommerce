<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','AP Store') — Laravel E-Commerce</title><meta name="theme-color" content="#BE123C"><link rel="stylesheet" href="{{ asset('css/app.css') }}?v=2"></head>
<body>
<div class="topstrip">🚚 Free delivery over ₹999 &nbsp;•&nbsp; COD available &nbsp;•&nbsp; Built with Laravel {{ app()->version() }}</div>
<header class="header"><div class="wrap nav">
<a class="logo" href="{{ route('home') }}"><span class="logo-mark">A</span> AP<span>Store</span></a>
<form class="search" action="{{ route('products') }}"><input name="q" value="{{ request('q') }}" placeholder="Search headphones, shoes, watches…"><button>🔍</button></form>
<nav class="navlinks">
<a href="{{ route('products') }}">Shop</a>
@auth <a href="{{ route('wishlist') }}">❤️ Wishlist</a><a href="{{ route('orders.mine') }}">📦 Orders</a>
@if(auth()->user()->is_admin)<a class="adminlink" href="{{ route('admin.dashboard') }}">⚙️ Admin</a>@endif
<form method="post" action="{{ route('logout') }}">@csrf<button class="linkbtn">Logout ({{ auth()->user()->name }})</button></form>
@else <a href="{{ route('login') }}">Login</a><a class="btn small" href="{{ route('register') }}">Register</a>@endauth
<a class="cartbtn" href="{{ route('cart') }}">🛒 Cart <b>{{ collect(session('cart',[]))->sum() }}</b></a>
</nav></div></header>
<main class="wrap">
@if(session('success'))<div class="flash ok">{{ session('success') }}</div>@endif
@if(session('error'))<div class="flash err">{{ session('error') }}</div>@endif
@if($errors->any())<div class="flash err">{{ $errors->first() }}</div>@endif
@yield('content')
</main>
<footer class="footer"><div class="wrap footgrid">
<div><b>AP Store</b><p>Premium e-commerce built with Laravel Blade, Eloquent & SQLite.</p></div>
<div><b>Shop</b><a href="{{ route('products') }}">All products</a><a href="{{ route('products',['sort'=>'rating']) }}">Top rated</a></div>
<div><b>Account</b><a href="{{ route('login') }}">Login</a><a href="{{ route('register') }}">Register</a><a href="{{ route('cart') }}">Cart</a></div>
<div><b>Demo note</b><p>UPI option is a labelled demo — no real payment is taken. COD orders are real records in the database.</p></div>
</div><div class="wrap copy">© {{ date('Y') }} AP Store • Made by Amit Pratap Singh</div></footer>
<script src="{{ asset('js/app.js') }}"></script></body></html>
