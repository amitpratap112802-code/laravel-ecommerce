@extends('layouts.admin')@section('title','Product')@section('content')
<h1 class="page">{{ $product->exists?'Edit':'Add' }} product</h1>
<form method="post" action="{{ $product->exists?route('admin.products.update',$product):route('admin.products.store') }}" class="formcard">@csrf
@if($product->exists)@method('PUT')@endif
<label>Name<input name="name" required value="{{ old('name',$product->name) }}"></label>
<label>Category<select name="category_id">@foreach($categories as $c)<option value="{{ $c->id }}" @selected($product->category_id==$c->id)>{{ $c->icon }} {{ $c->name }}</option>@endforeach</select></label>
<label>Description<textarea name="description" rows="3" required>{{ old('description',$product->description) }}</textarea></label>
<div class="row2"><label>Price ₹<input type="number" name="price" required value="{{ old('price',$product->price) }}"></label>
<label>MRP ₹<input type="number" name="mrp" value="{{ old('mrp',$product->mrp) }}"></label></div>
<div class="row2"><label>Stock<input type="number" name="stock" required value="{{ old('stock',$product->stock ?? 50) }}"></label>
<label>Emoji<input name="emoji" value="{{ old('emoji',$product->emoji ?? '📦') }}"></label></div>
<label>Tile colour<input type="color" name="color" value="{{ old('color',$product->color ?? '#FF2D20') }}"></label>
<label class="check"><input type="checkbox" name="featured" value="1" @checked($product->featured)> Featured on home page</label>
<button class="btn big">Save product</button></form>
@endsection
