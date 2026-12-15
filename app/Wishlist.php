<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Product;

class Wishlist extends Model
{
    protected $fillable = [
      'customer_id',
      '	product_id',
    ];
    
    
    protected $hidden = [
       'created_at','updated_at'
    ];
    
    
    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }
}
