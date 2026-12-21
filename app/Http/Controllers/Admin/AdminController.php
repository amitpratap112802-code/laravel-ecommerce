<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Category,Order,Product,User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class AdminController extends Controller {
 private function guard(){ abort_unless(auth()->user()?->is_admin,403); }
 public function dashboard(){ $this->guard();
  $sales=Order::selectRaw("strftime('%Y-%m',created_at) m, SUM(total) t")->groupBy('m')->orderBy('m')->get();
  return view('admin.dashboard',['revenue'=>Order::sum('total'),'orders'=>Order::count(),'products'=>Product::count(),'users'=>User::count(),'recent'=>Order::latest()->take(6)->get(),'top'=>Product::orderByDesc('reviews')->take(5)->get(),'sales'=>$sales,'low'=>Product::where('stock','<',20)->get()]); }
 public function products(){ $this->guard(); return view('admin.products.index',['products'=>Product::with('category')->latest()->paginate(15)]); }
 public function createProduct(){ $this->guard(); return view('admin.products.form',['categories'=>Category::all(),'product'=>new Product]); }
 public function storeProduct(Request $r){ $this->guard(); $d=$this->validated($r); $d['slug']=Str::slug($d['name']).'-'.Str::lower(Str::random(4)); Product::create($d); return redirect()->route('admin.products')->with('success','Product created'); }
 public function editProduct(Product $product){ $this->guard(); return view('admin.products.form',['categories'=>Category::all(),'product'=>$product]); }
 public function updateProduct(Request $r,Product $product){ $this->guard(); $product->update($this->validated($r)); return redirect()->route('admin.products')->with('success','Product updated'); }
 public function deleteProduct(Product $product){ $this->guard(); $product->delete(); return back()->with('success','Product deleted'); }
 public function orders(){ $this->guard(); return view('admin.orders.index',['orders'=>Order::with('items')->latest()->paginate(15)]); }
 public function orderStatus(Request $r,Order $order){ $this->guard(); $order->update(['status'=>$r->validate(['status'=>'required|in:placed,packed,shipped,delivered,cancelled'])['status']]); return back()->with('success','Order '.$order->order_no.' → '.$order->status); }
 private function validated(Request $r){ return $r->validate(['name'=>'required|max:120','category_id'=>'required|exists:categories,id','description'=>'required|max:1000','price'=>'required|integer|min:1','mrp'=>'nullable|integer|min:1','stock'=>'required|integer|min:0','emoji'=>'nullable|max:8','color'=>'nullable|max:20','featured'=>'boolean']) + ['featured'=>$r->boolean('featured'),'emoji'=>$r->emoji?:'📦','color'=>$r->color?:'#FF2D20']; }
}
