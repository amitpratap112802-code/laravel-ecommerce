<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Product extends Model { protected $guarded=[]; protected $casts=['featured'=>'boolean','rating'=>'float'];
 public function category(){return $this->belongsTo(Category::class);}
 public function getDiscountAttribute(){ return $this->mrp && $this->mrp>$this->price ? round((1-$this->price/$this->mrp)*100) : 0; }
 public function getPriceFormattedAttribute(){ return '₹'.number_format($this->price); }
}
