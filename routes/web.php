<?php
use App\Http\Controllers\{AuthController,ShopController};
use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/',[ShopController::class,'home'])->name('home');
Route::get('/products',[ShopController::class,'products'])->name('products');
Route::get('/product/{product:slug}',[ShopController::class,'product'])->name('product');
Route::get('/cart',[ShopController::class,'cart'])->name('cart');
Route::post('/cart/add/{product}',[ShopController::class,'addCart'])->name('cart.add');
Route::post('/cart/update',[ShopController::class,'updateCart'])->name('cart.update');
Route::post('/cart/remove/{product}',[ShopController::class,'removeCart'])->name('cart.remove');
Route::get('/checkout',[ShopController::class,'checkout'])->name('checkout');
Route::post('/checkout',[ShopController::class,'placeOrder'])->name('checkout.place');
Route::get('/order/{orderNo}/success',[ShopController::class,'orderSuccess'])->name('order.success');
Route::middleware('auth')->group(function(){
 Route::get('/my-orders',[ShopController::class,'myOrders'])->name('orders.mine');
 Route::get('/wishlist',[ShopController::class,'wishlist'])->name('wishlist');
 Route::post('/wishlist/{product}',[ShopController::class,'toggleWishlist'])->name('wishlist.toggle');
 Route::prefix('admin')->name('admin.')->group(function(){
  Route::get('/',[AdminController::class,'dashboard'])->name('dashboard');
  Route::get('/products',[AdminController::class,'products'])->name('products');
  Route::get('/products/create',[AdminController::class,'createProduct'])->name('products.create');
  Route::post('/products',[AdminController::class,'storeProduct'])->name('products.store');
  Route::get('/products/{product}/edit',[AdminController::class,'editProduct'])->name('products.edit');
  Route::put('/products/{product}',[AdminController::class,'updateProduct'])->name('products.update');
  Route::delete('/products/{product}',[AdminController::class,'deleteProduct'])->name('products.delete');
  Route::get('/orders',[AdminController::class,'orders'])->name('orders');
  Route::post('/orders/{order}/status',[AdminController::class,'orderStatus'])->name('orders.status');
 });
});
Route::middleware('guest')->group(function(){
 Route::get('/login',[AuthController::class,'loginForm'])->name('login');
 Route::post('/login',[AuthController::class,'login']);
 Route::get('/register',[AuthController::class,'registerForm'])->name('register');
 Route::post('/register',[AuthController::class,'register']);
});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');

Route::get('/health', fn () => response()->json(['status' => 'ok']));
