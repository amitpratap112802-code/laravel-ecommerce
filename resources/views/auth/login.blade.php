@extends('layouts.app')@section('title','Login')@section('content')
<div class="authcard"><h1>Welcome back 👋</h1><p class="muted">Login to shop, track orders and manage your wishlist.</p>
<form method="post" action="{{ route('login') }}">@csrf
<label>Email<input type="email" name="email" required value="{{ old('email') }}"></label>
<label>Password<input type="password" name="password" required></label>
<label class="check"><input type="checkbox" name="remember"> Remember me</label>
<button class="btn big full">Login</button></form>
<p>New here? <a href="{{ route('register') }}">Create account</a></p>
<div class="demo">Demo admin: admin@apstore.test / admin12345<br>Demo customer: customer@apstore.test / customer12345</div></div>
@endsection
