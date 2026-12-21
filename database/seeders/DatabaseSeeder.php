<?php
namespace Database\Seeders;
use App\Models\{Category,Product,User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  User::updateOrCreate(['email'=>'admin@apstore.test'],['name'=>'Amit Admin','password'=>Hash::make('admin12345'),'is_admin'=>true]);
  User::updateOrCreate(['email'=>'customer@apstore.test'],['name'=>'Demo Customer','password'=>Hash::make('customer12345'),'is_admin'=>false]);
  $cats=[['Electronics','📱'],['Fashion','👕'],['Home & Living','🏠'],['Fitness','🏋️']];
  $catIds=[];
  foreach($cats as [$n,$i]) $catIds[$n]=Category::updateOrCreate(['slug'=>Str::slug($n)],['name'=>$n,'icon'=>$i])->id;
  $p=[
   ['Electronics','Wireless Noise-Cancel Headphones',4999,7999,'🎧','#111827',4.8,2314,1,'40-hour battery, deep bass, Bluetooth 5.3 and plush ear cushions.'],
   ['Electronics','Smart Watch Series X',6999,10999,'⌚','#FF2D20',4.7,1890,1,'AMOLED display, SpO2, heart-rate, sleep tracking and 10-day battery.'],
   ['Electronics','Mechanical RGB Keyboard',3499,5499,'⌨️','#7C3AED',4.6,964,0,'Hot-swappable switches, aluminium body and per-key RGB lighting.'],
   ['Electronics','4K Action Camera',8999,13999,'📷','#0EA5E9',4.5,731,1,'4K60 video, waterproof to 10m, dual screen and stabilisation.'],
   ['Fashion','Premium Cotton Hoodie',1499,2499,'🧥','#F59E0B',4.7,1420,1,'400 GSM brushed cotton, relaxed fit and kangaroo pocket.'],
   ['Fashion','Running Shoes AirFlex',2799,4599,'👟','#16A34A',4.6,2055,1,'Breathable mesh, responsive foam sole and all-day cushioning.'],
   ['Fashion','Classic Leather Wallet',999,1799,'👛','#92400E',4.8,860,0,'Full-grain leather, RFID protection and 8 card slots.'],
   ['Fashion','Polarized Sunglasses',1299,2199,'🕶️','#334155',4.4,512,0,'UV400 polarized lenses in a lightweight matte frame.'],
   ['Home & Living','Ceramic Dinner Set 16pc',1899,2999,'🍽️','#DB2777',4.7,640,0,'Chip-resistant glazed ceramic, microwave and dishwasher safe.'],
   ['Home & Living','Smart LED Lamp',1199,1999,'💡','#EAB308',4.5,433,1,'16M colours, app + voice control and sunrise wake mode.'],
   ['Fitness','Adjustable Dumbbell 24kg',5999,8999,'🏋️','#DC2626',4.8,1120,1,'One dumbbell, 10 weights. Space-saving steel plates with lock dial.'],
   ['Fitness','Pro Yoga Mat 6mm',899,1499,'🧘','#059669',4.6,978,0,'Anti-skid TPE, extra cushioning and carry strap included.'],
  ];
  foreach($p as [$c,$n,$price,$mrp,$e,$col,$r,$rev,$f,$d]) Product::updateOrCreate(['slug'=>Str::slug($n)],['category_id'=>$catIds[$c],'name'=>$n,'price'=>$price,'mrp'=>$mrp,'emoji'=>$e,'color'=>$col,'rating'=>$r,'reviews'=>$rev,'featured'=>(bool)$f,'description'=>$d,'stock'=>60]);
 }
}
