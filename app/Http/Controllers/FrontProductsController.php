<?php

namespace App\Http\Controllers;

use App\HomePageSection;
use App\ProductVariation;
use App\VariationsOption;
use Illuminate\Http\Request;
use App\Product;
use App\Hotdeal;
use App\Category;
use App\Products_categories;
use App\Slider;
use DB;

class FrontProductsController extends Controller
{
    public function index() {
        $home_options = HomePageSection::latest()->first();

        if($home_options->hotdeals){
            $hotdeals1 = Hotdeal::join('products', 'hotdeals.product_id','products.id')->select('products.*')->where('products.status','publish')->orderBy('products.id', 'DESC')->take(12)->inRandomOrder()->get();
            $hotdeals2 = Hotdeal::join('products', 'hotdeals.product_id','products.id')->select('products.*')->where('products.status','publish')->orderBy('products.id', 'DESC')->skip(12)->take(12)->inRandomOrder()->get();
        } else {
            $hotdeals1 = array();
            $hotdeals2 = array();
        }
        
        
        
        $flashSales=Hotdeal::join('products', 'hotdeals.product_id','products.id')
        ->select('products.*')
        ->where('products.status','publish')
        ->whereNotNull('products.position') // Filter products with position value
        ->orderBy('products.position', 'asc') // Order by position in ascending order
        ->take(12)
        ->get();
        
        

        if($home_options->section_1){
            $latest_products = Product::join('products_categories', 'products_categories.product_id','products.id')->select('products.*')->where('products.status','publish')->orderBy('products.id', 'DESC')->groupBy('products.id')->take(8)->get();
        } else {
            $latest_products = array();
        }

        if($home_options->section_2){
            // $products_2 = Product::join('products_categories', 'products_categories.product_id','products.id')->select('products.*')->where('products.status','publish')->where('products_categories.category_id',$home_options->section_ctg_2)->orderBy('products.id', 'DESC')->groupBy('products.id')->take(8)->get();
            
              $products_2 = Product::join('products_categories', 'products_categories.product_id', 'products.id')
            ->select('products.*')
            ->where('products.status', 'publish')
            ->where('products_categories.category_id', $home_options->section_ctg_2)
            ->whereNotNull('products.position') // Filter products with position value
            ->orderBy('products.position', 'asc') // Order by position in ascending order
            ->groupBy('products.id')
            ->take(12)
            ->get();
            
        } else {
            $products_2 = array();
        }

        if($home_options->section_3){
            
            // $products_3 = Product::join('products_categories', 'products_categories.product_id','products.id')->select('products.*')->where('products.status','publish')->where('products_categories.category_id',$home_options->section_ctg_3)->orderBy('products.id', 'DESC')->groupBy('products.id')->take(8)->get();
            
             $products_3 = Product::join('products_categories', 'products_categories.product_id', 'products.id')
            ->select('products.*')
            ->where('products.status', 'publish')
            ->where('products_categories.category_id', $home_options->section_ctg_3)
            ->whereNotNull('products.position') // Filter products with position value
            ->orderBy('products.position', 'asc') // Order by position in ascending order
            ->groupBy('products.id')
            ->take(12)
            ->get();
    
        } else {
            $products_3 = array();
        }
        if($home_options->section_4){
            
            // $products_4 = Product::join('products_categories', 'products_categories.product_id','products.id')->select('products.*')->where('products.status','publish')->where('products_categories.category_id',$home_options->section_ctg_4)->orderBy('products.id', 'DESC')->groupBy('products.id')->take(8)->get();
            
            $products_4 = Product::join('products_categories', 'products_categories.product_id', 'products.id')
            ->select('products.*')
            ->where('products.status', 'publish')
            ->where('products_categories.category_id', $home_options->section_ctg_4)
            ->whereNotNull('products.position') // Filter products with position value
            ->orderBy('products.position', 'asc') // Order by position in ascending order
            ->groupBy('products.id')
            ->take(12)
            ->get();
            
            
            
            
        } else {
            $products_4 = array();
        }
        if($home_options->section_5){
            $trending = Product::join('products_categories', 'products_categories.product_id','products.id')->select('products.*')->where('products.status','publish')->where('products.trending',1)->orderBy('products.id', 'DESC')->groupBy('products.id')->take(8)->get();
        } else {
            $trending = array();
        }
        //dd($products_2);

        $categories = Category::where('sts','=',1)->where('position','!=',null)->orderBy('position','ASC')->limit(12)->get();

        $sliders = Slider::orderBy('id','DESC')->get();
        
        $yvideos=DB::table('youtube_videos')->orderBy('id','DESC')->get();

        return view('front-end.home', [
            'latest_products' => $latest_products,
            'products_2' => $products_2,
            'products_3' => $products_3,
            'products_4' => $products_4,
            'flashSales' => $flashSales,
            'categories' => $categories,
            'sliders' => $sliders,
            'home_options' => $home_options,
            'trending' => $trending,
            'yvideos'=>$yvideos
        ]);
    }
    
    

    public function hotdeals(){
      $products = Hotdeal::join('products', 'hotdeals.product_id','products.id')->select('products.*')->where('products.status','publish')->orderBy('products.id', 'DESC')->paginate(36);
      return view('front-end.hotdeals', [
        'products' => $products
      ]);
    }
    
    public function all_categories(){
      $all_categories = Category::where('sts','=',1)->where('mctg',null)->orderBy('id','ASC')->get();
      return view('front-end.all_category', [
        'categories' => $all_categories
      ]);
    }
    


    public function single($id,$slug){

      $product = Product::where('id',$id)->first();
      $category = Products_categories::select('categories.id')->join('categories','categories.id','products_categories.category_id')
                          ->where('products_categories.product_id',$id)->first();
      $more = Product::select('products.*')
                      ->join('products_categories','products_categories.product_id','products.id')
                      ->where('products.status','publish')->where('products_categories.category_id',$category->id)->orderBy('products.id', 'DESC')->take(30)->get();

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
                                
                                
     $weights = ProductVariation::select('variations_options.id','variations_options.variation_id','variations_options.option')
                                ->join('variations_options','variations_options.id','product_variations.variation_id')
                                ->where('product_variations.product_id',$id)
                                ->where('variations_options.variation_id',3)
                                ->get();                            
                                
                                
                                
      //dd($product->title);
      //return $more;
      return view('front-end.product', [
        'product' => $product,
        'colors' => $colors,
        'sizes' => $sizes,
        'weights' => $weights,
        'related' => $more
      ]);
    }

    public function productsearch($words){
      if($words == "null"){
        $products = Product::orderBy('id','DESC')->take(30)->get();
      } else {
        $products = Product::where('title','LIKE',"%{$words}%")->orderBy('id','DESC')->get();
      }

      return view('front-end.searchproduct', [
        'products' => $products
      ]);
    }

    public function itemsbyctg($name,$id){
      $products = Product::select('products.*')
                      ->join('products_categories','products_categories.product_id','products.id')
                      ->where('products.status','publish')->where('products_categories.category_id',$id)->orderBy('products.id', 'DESC')->groupBy('products.id')->paginate(36);
      $category = Category::find($id);
      return view('front-end.itemsbyctg', [
        'products' => $products,
        'category' => $category
      ]);
    }
    public function latest(){
        $products = Product::join('products_categories', 'products_categories.product_id','products.id')
            ->select('products.*')
            ->where('products.status','publish')
            ->orderBy('products.id', 'DESC')->groupBy('products.id')->paginate(36);
      return view('front-end.latest_items', [
        'products' => $products,
      ]);
    }
    
      public function all_products(){
           $products = Product::join('products_categories', 'products_categories.product_id','products.id')
            ->select('products.*')
            ->where('products.status','publish')
            ->orderBy('products.id', 'DESC')->groupBy('products.id')->paginate(36);
              return view('front-end.all_items', [
                'products' => $products,
              ]);
          
      }
    
    
    
     public function trending(){
        $products = Product::join('products_categories', 'products_categories.product_id','products.id')
            ->select('products.*')
            ->where('products.status','publish')
            ->where('products.trending',1)
            ->orderBy('products.id', 'DESC')->groupBy('products.id')->paginate(36);
      return view('front-end.trending_products', [
        'products' => $products,
      ]);
    }
    
    
    
     public function flashSale(){
        $products =Hotdeal::join('products', 'hotdeals.product_id','products.id')->select('products.*')->where('products.status','publish')->orderBy('products.id', 'DESC')->paginate(36);
      return view('front-end.flash_products', [
        'products' => $products,
      ]);
    }
    
    
    
    public function varaint_price(Request $request){
        $variaton_id=$request->variation_id;
        $product_id=$request->product_id;
        
        $variant=ProductVariation::where('product_id',$product_id)->where('variation_id',$variaton_id)->first();
        return $variant->variant_price;
    }
    
    
    
}
