@extends('layouts.admin')@section('title','Products')@section('content')
<div class="sechead"><h1 class="page">🛍️ Products</h1><a class="btn" href="{{ route('admin.products.create') }}">+ Add product</a></div>
<div class="formcard tablewrap"><table class="table"><tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Rating</th><th>Actions</th></tr>
@foreach($products as $p)<tr><td>{{ $p->emoji }} <b>{{ $p->name }}</b></td><td>{{ $p->category->name }}</td><td>{{ $p->price_formatted }}</td><td>{{ $p->stock }}</td><td>★ {{ $p->rating }}</td>
<td class="rowactions"><a class="btn ghost small" href="{{ route('admin.products.edit',$p) }}">Edit</a>
<form method="post" action="{{ route('admin.products.delete',$p) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="btn danger small">Delete</button></form></td></tr>@endforeach</table>{{ $products->links() }}</div>
@endsection
