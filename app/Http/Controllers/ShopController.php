<?php
namespace App\Http\Controllers;
use App\Models\{Category,Product,Order};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class ShopController extends Controller {
 public function home(){ return view('shop.home',['categories'=>Category::withCount('products')->get(),'featured'=>Product::where('featured',1)->with('category')->take(8)->get(),'latest'=>Product::latest()->with('category')->take(8)->get()]); }
 public function products(Request $r){
  $q=Product::with('category');
  if($r->q) $q->where('name','like','%'.$r->q.'%');
  if($r->category) $q->whereHas('category',fn($c)=>$c->where('slug',$r->category));
  match($r->sort){'price_low'=>$q->orderBy('price'),'price_high'=>$q->orderByDesc('price'),'rating'=>$q->orderByDesc('rating'),default=>$q->latest()};
  return view('shop.products',['products'=>$q->paginate(12)->withQueryString(),'categories'=>Category::all()]);
 }
 public function product(Product $product){ $product->load('category'); return view('shop.product',['product'=>$product,'related'=>Product::where('category_id',$product->category_id)->where('id','!=',$product->id)->take(4)->get()]); }
 public function cart(){ return view('shop.cart',['items'=>$this->cartItems()]); }
 public function addCart(Request $r,Product $product){ $cart=session('cart',[]); $qty=max(1,(int)$r->input('qty',1)); $cart[$product->id]=min($product->stock,($cart[$product->id]??0)+$qty); session(['cart'=>$cart]); return back()->with('success',$product->name.' added to cart 🛒'); }
 public function updateCart(Request $r){ $cart=[]; foreach((array)$r->qty as $id=>$qty){ if((int)$qty>0) $cart[(int)$id]=(int)$qty; } session(['cart'=>$cart]); return back()->with('success','Cart updated'); }
 public function removeCart(Product $product){ $cart=session('cart',[]); unset($cart[$product->id]); session(['cart'=>$cart]); return back()->with('success','Removed from cart'); }
 public function checkout(){ if(empty(session('cart'))) return redirect()->route('cart')->with('error','Cart is empty'); return view('shop.checkout',['items'=>$this->cartItems()]); }
 public function placeOrder(Request $r){
  $data=$r->validate(['customer_name'=>'required|max:80','email'=>'required|email','phone'=>'required|max:15','address'=>'required|max:300','city'=>'required|max:60','pincode'=>'required|max:10','payment_method'=>'required|in:cod,upi_demo']);
  $items=$this->cartItems(); if($items->isEmpty()) return back()->with('error','Cart is empty');
  $subtotal=$items->sum(fn($i)=>$i['product']->price*$i['qty']); $delivery=$subtotal>=999?0:79;
  $order=DB::transaction(function()use($data,$items,$subtotal,$delivery){
   $o=Order::create($data+['user_id'=>Auth::id(),'order_no'=>'AP'.now()->format('ymd').Str::upper(Str::random(5)),'status'=>'placed','subtotal'=>$subtotal,'delivery'=>$delivery,'total'=>$subtotal+$delivery]);
   foreach($items as $i){ $o->items()->create(['product_id'=>$i['product']->id,'product_name'=>$i['product']->name,'price'=>$i['product']->price,'qty'=>$i['qty']]); $i['product']->decrement('stock',$i['qty']); }
   return $o;
  });
  session()->forget('cart');
  return redirect()->route('order.success',$order->order_no);
 }
 public function orderSuccess(string $orderNo){ return view('shop.success',['order'=>Order::with('items')->where('order_no',$orderNo)->firstOrFail()]); }
 public function myOrders(){ return view('shop.orders',['orders'=>Order::with('items')->where('user_id',Auth::id())->latest()->get()]); }
 public function wishlist(){ $ids=DB::table('wishlists')->where('user_id',Auth::id())->pluck('product_id'); return view('shop.wishlist',['products'=>Product::whereIn('id',$ids)->get()]); }
 public function toggleWishlist(Product $product){ $exists=DB::table('wishlists')->where('user_id',Auth::id())->where('product_id',$product->id)->exists();
  if($exists){DB::table('wishlists')->where('user_id',Auth::id())->where('product_id',$product->id)->delete();$m='Removed from wishlist';}
  else{DB::table('wishlists')->insert(['user_id'=>Auth::id(),'product_id'=>$product->id,'created_at'=>now(),'updated_at'=>now()]);$m='Saved to wishlist ❤️';}
  return back()->with('success',$m); }
 private function cartItems(){ $cart=session('cart',[]); return Product::whereIn('id',array_keys($cart))->get()->map(fn($p)=>['product'=>$p,'qty'=>$cart[$p->id]]); }
}
