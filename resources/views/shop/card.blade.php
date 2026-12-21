<article class="card">
<a class="thumb" href="{{ route('product',$p->slug) }}" style="--c:{{ $p->color }}"><span>{{ $p->emoji }}</span>@if($p->discount)<i>-{{ $p->discount }}%</i>@endif</a>
<div class="cardbody"><small>{{ $p->category->name }}</small>
<a class="pname" href="{{ route('product',$p->slug) }}">{{ $p->name }}</a>
<div class="rating">★ {{ $p->rating }} <span>({{ number_format($p->reviews) }})</span></div>
<div class="price">{{ $p->price_formatted }} @if($p->mrp)<s>₹{{ number_format($p->mrp) }}</s>@endif</div>
<div class="cardactions"><form method="post" action="{{ route('cart.add',$p) }}">@csrf<button class="btn">Add to cart</button></form>
@auth<form method="post" action="{{ route('wishlist.toggle',$p) }}">@csrf<button class="iconbtn" title="Wishlist">❤️</button></form>@endauth</div>
</div></article>
