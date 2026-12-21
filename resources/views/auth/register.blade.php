@extends('layouts.app')@section('title','Register')@section('content')
<div class="authcard"><h1>Create account 🎉</h1>
<form method="post" action="{{ route('register') }}">@csrf
<label>Full name<input name="name" required value="{{ old('name') }}"></label>
<label>Email<input type="email" name="email" required value="{{ old('email') }}"></label>
<label>Password<input type="password" name="password" required></label>
<label>Confirm password<input type="password" name="password_confirmation" required></label>
<button class="btn big full">Register</button></form>
<p>Already have an account? <a href="{{ route('login') }}">Login</a></p></div>
@endsection
