<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Product;
use App\Hotdeal;
use App\Category;
use App\ProductVariation;
use App\VariationsOption;
use App\Products_categories;
use App\Http\Resources\ProductCollection;
use App\Http\Resources\CategoryCollection;

class ProductController extends Controller
{
    
    
  public function alProducts() {
    return new ProductCollection(Product::where('products.status','publish')->orderBy('products.id', 'DESC')->paginate(10));
     
 }
  
  
   public function single($id){

      $product = new ProductCollection(Product::where('id',$id)->get());
      
      
      
      $category = Products_categories::select('categories.id','categories.name')->join('categories','categories.id','products_categories.category_id')
                          ->where('products_categories.product_id',$id)->first();
     

      $colors = ProductVariation::select('variations_options.id','variations_options.variation_id','variations_options.option')
                                 ->join('variations_options','variations_options.id','product_variations.variation_id')
                                 ->where('product_variations.product_id',$id)
                                 ->where('variations_options.variation_id',1)
                                 ->get();
                                 
      $sizes = ProductVariation::select('variations_options.id','variations_options.variation_id','variations_options.option')
                                ->join('variations_options','variations_options.id','product_variations.variation_id')
                                ->where('product_variations.product_id',$id)
                                ->where('variations_options.variation_id',2)
                                ->get();
                                
    
    $data=[];
    $data['product']= $product;
    $data['category']=$category;
    $data['colors']=$colors;
    $data['sizes']=$sizes;
  
    return $data;
    }
    
    
 public function newArrival() {
     
    return new ProductCollection(Product::where('products.status','publish')->orderBy('products.id', 'DESC')->paginate(12));
   
 }
 
 
   public function trendingProduct() {
    return new ProductCollection(
    Product::where('products.status','publish')
    ->where('products.trending',1)
    ->orderBy('products.id', 'DESC')
    ->paginate(6));
     
 }
 
 
 
   public function clearanceSale() {
      return new ProductCollection(
     Product::where('products.status','publish')
    ->where('products.clearance',1)
    ->orderBy('products.id', 'DESC')
    ->paginate(10));
     
 }
 
 
 
   public function flashSale() {
    return new ProductCollection(Hotdeal::join('products', 'hotdeals.product_id','products.id')->select('products.*')->where('products.status','publish')->orderBy('products.id', 'DESC')->paginate(10));
     
 }
 
 
 
   public function productsearch(){
       
      
        

      $words = request('key');
      
     
      
      if($words == "null" || $words == ""){
        return new ProductCollection(Product::orderBy('id','DESC')->take(30)->get());
      }
      
      else {
          
        return new ProductCollection(Product::where('title','LIKE',"%{$words}%")->orderBy('id','DESC')->get());
       
      }

       
    }
    
    
     public function itemsbyctg($id){
      $products = Product::select('products.*')
                      ->join('products_categories','products_categories.product_id','products.id')
                      ->where('products.status','publish')->where('products_categories.category_id',$id)->orderBy('products.id', 'DESC')->groupBy('products.id')->paginate(10);
                      
      $category = Category::where('id',$id)->get();
      return ([
        'products' =>new ProductCollection($products),
        'category' =>  new CategoryCollection($category)
      ]);
    }
    
  
  
}
