<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('users', fn(Blueprint $t)=>$t->boolean('is_admin')->default(false));
  Schema::create('categories', function(Blueprint $t){$t->id();$t->string('name');$t->string('slug')->unique();$t->string('icon')->default('🛍️');$t->timestamps();});
  Schema::create('products', function(Blueprint $t){$t->id();$t->foreignId('category_id')->constrained()->cascadeOnDelete();$t->string('name');$t->string('slug')->unique();$t->text('description');$t->unsignedInteger('price');$t->unsignedInteger('mrp')->nullable();$t->unsignedInteger('stock')->default(50);$t->decimal('rating',2,1)->default(4.5);$t->unsignedInteger('reviews')->default(0);$t->string('emoji')->default('📦');$t->string('color')->default('#FF2D20');$t->boolean('featured')->default(false);$t->timestamps();});
  Schema::create('orders', function(Blueprint $t){$t->id();$t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();$t->string('order_no')->unique();$t->string('customer_name');$t->string('email');$t->string('phone');$t->text('address');$t->string('city');$t->string('pincode',10);$t->string('payment_method')->default('cod');$t->string('status')->default('placed');$t->unsignedInteger('subtotal');$t->unsignedInteger('delivery')->default(0);$t->unsignedInteger('total');$t->timestamps();});
  Schema::create('order_items', function(Blueprint $t){$t->id();$t->foreignId('order_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();$t->string('product_name');$t->unsignedInteger('price');$t->unsignedInteger('qty');$t->timestamps();});
  Schema::create('wishlists', function(Blueprint $t){$t->id();$t->foreignId('user_id')->constrained()->cascadeOnDelete();$t->foreignId('product_id')->constrained()->cascadeOnDelete();$t->unique(['user_id','product_id']);$t->timestamps();});
 }
 public function down(): void { Schema::dropIfExists('wishlists');Schema::dropIfExists('order_items');Schema::dropIfExists('orders');Schema::dropIfExists('products');Schema::dropIfExists('categories'); Schema::table('users', fn(Blueprint $t)=>$t->dropColumn('is_admin')); }
};
