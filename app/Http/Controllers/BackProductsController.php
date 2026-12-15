<?php

namespace App\Http\Controllers;

use App\ProductVariation;
use App\Variation;
use App\VariationsOption;
use Illuminate\Http\Request;
use App\Category;
use App\Product;
use App\Hotdeal;
use App\Products_categories;
use Auth;
use Image;
use DB;
use Yajra\DataTables\Facades\DataTables;

class BackProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(request()->ajax()){
            $records = DB::select('SELECT products.id as id, products.pcode as pcode, products.slug as slug, products.title as title, products.rprice as rprice, products.sprice as sprice, products.qty as qty, 
                                    products.img1 as img1,products.pdate as pdate, products.sts as sts,
                                    (SELECT sum(order_details.product_qty) FROM order_details WHERE product_id = products.id) as sold_qty FROM products');
          return datatables()->of($records)
          ->addColumn('action',function($data){
            $button = '<button type="button" name="view" data-id="'.$data->id.'" data-slug="'.$data->slug.'" class="view btn btn-primary btn-sm">View</button>';
            $button .= '<button type="button" name="edit" data-id="'.$data->id.'" class="edit btn btn-warning btn-sm">Edit</button>';
            $button .= '<button type="button" name="delete" data-id="'.$data->id.'" class="delete btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-delete">Delete</button>';
            if($data->sts == 1){
                $button .= '<button type="button" name="delete" data-id="'.$data->id.'" class="sts_a btn btn-secondary btn-sm mt-1 col-12">Deactive</button>';
            } else {
                $button .= '<button type="button" name="delete" data-id="'.$data->id.'" class="sts_d btn btn-success btn-sm mt-1 col-12">Active</button>';
            }
            return $button;
          })
          ->rawColumns(['action'])
          ->addIndexColumn()
          ->make(true);
        }
        return view('back-end.products');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::whereNull('mctg')->get();
        $variations = Variation::all();

        return view('back-end.addproduct', [
          'categories' => $categories,
          'variations' => $variations
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if(Auth::check()){

          // $title_slug = str_replace(" ","-",$request->name);
          // dd($title_slug);
          //dd(str_random(32));

          request()->validate([
            'name' => 'required|min:3',
            'img1' => 'required|image',
            'img2' => 'nullable|image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048',
            'img3' => 'nullable|image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048',
            'img4' => 'nullable|image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048',
            'rprice' => 'numeric'
          ]);

          $pdate = date('Y-m-d');
          $title_slug = str_replace(" ","-",$request->name);

          if($request->img1){
            $img1 = $request->file('img1');
            $imgUrl1 = $this->save_image2($img1,1);
          } else {
            $imgUrl1 = null;
          }

          if($request->img2){
            $img2 = $request->file('img2');
            $imgUrl2 = $this->save_image($img2,0);
          } else {
            $imgUrl2 = null;
          }

          if($request->img3){
            $img3 = $request->file('img3');
            $imgUrl3 = $this->save_image($img3,0);
          } else {
            $imgUrl3 = null;
          }

          if($request->img4){
            $img4 = $request->file('img4');
            $imgUrl4 = $this->save_image($img4,0);
          } else {
            $imgUrl4 = null;
          }
          
          
           //  $last_position_product_id = Products_categories::where('category_id',1)->orderBy('position','DESC')->first();

          $product = new Product();

          $product->title = $request->name;
          $product->unit = $request->unit;
          $product->pcode = $request->pcode;
          $product->slug = $title_slug;
          $product->phone = $request->phone;
          $product->bkash = $request->bkash;
          $product->long_description = $request->long_description;
          $product->rprice = $request->rprice;
          $product->sprice = $request->rprice;
          $product->discount = $request->discount;
          $product->qty = $request->qty;
          $product->img1 = $imgUrl1;
          $product->img2 = $imgUrl2;
          $product->img3 = $imgUrl3;
          $product->img4 = $imgUrl4;
          $product->video = $request->video;
          $product->pdate = $pdate;
          $product->status = $request->action;
          $product->sts = 1;
          $product->clearance = $request->clearance;
          $product->trending = $request->trending;
          $product->rating = $request->rating;
          $product->position = $request->position;
          $product->fb_link = $request->fb_link;
          $product->meta_title = $request->meta_title;
          $product->meta_description = $request->meta_description;
          $product->meta_tags = $request->meta_tags;
          
          $product->save();

          $product_id = $product->id;

          $ctgs = $request->pr_ctg;
          $totalctg = count($ctgs);

          $variations = $request->variations;
          $variation_prices = $request->variation_prices;
            
             // Remove null values and reindex the array
            $filteredPrices = array_values(array_filter($variation_prices, function ($price) {
                return !is_null($price); // Keep only non-null values
            }));

   
          $total_options = $request->has('variations') ? count($variations) : 0;


          if($request->has('hot')){
            $hotdeal = new Hotdeal();
            $hotdeal->product_id = $product_id;
            $hotdeal->sts = 1;

            $hotdeal->save();
          }

          for($i=0;$i<$totalctg;$i++){
            $product_ctg = new Products_categories();

            $product_ctg->product_id = $product_id;
            $product_ctg->category_id = $ctgs[$i];

            $product_ctg->save();
          }
          if($total_options){
              for($i=0;$i<$total_options;$i++){
                  $product_options = new ProductVariation();

                  $product_options->product_id = $product_id;
                  $product_options->variation_id = $variations[$i];
                   $product_options->variant_price = $filteredPrices[$i];

                  $product_options->save();
              }
          }

          return back()->with('msg-success', 'Success!! New Product added successfully.');
        }
        return back()->with('msg-error', 'Opps!! Something wrong, please try again.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function save_image($img,$thumbnail) {
      $image = $img;

      $image_name = "item_".rand(100,999)."_".time().".".$image->getClientOriginalExtension();

      $folder = 'image/product_image/';

      $new_img = Image::make($image->getRealPath());

      $new_img->resize(800,800, function($constraint){
        $constraint->aspectRatio();
      })->save($folder.$image_name);

      if($thumbnail){
        $folder = 'image/product_image/thumbnail/';

        $new_img->resize(200,200, function($constraint){
          $constraint->aspectRatio();
        })->save($folder.$image_name);
      }

      return $image_name;
    }
    
    
    
public function save_image2($img, $thumbnail = false){
    $image = $img;
    $image_name = "item_" . rand(100, 999) . "_" . time() . "." . $image->getClientOriginalExtension();
    $folder = base_path('image/product_image/'); // This is the absolute path to your desired directory

    $image->move($folder, $image_name);

    if ($thumbnail) {
        // Create thumbnail folder if it doesn't exist
        $thumbnailFolder = base_path('image/product_image/thumbnail/');
        if (!file_exists($thumbnailFolder)) {
            mkdir($thumbnailFolder, 0755, true);
        }
        
        // Copy the image to the thumbnail folder
        $thumbnailPath = $thumbnailFolder . $image_name;
        copy($folder . $image_name, $thumbnailPath);
        
        // You may need to resize the thumbnail here if required
    }

    return $image_name;
}


    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $product = Product::where('id',$id)->first();
        $hotdeal = Hotdeal::where('product_id',$id)->first();
        $categories = Category::whereNull('mctg')->get();
        $variations = Variation::all();

        $hot = null;

        if($hotdeal){
          $hot = 1;
        }

        $category = Products_categories::select('categories.id')->join('categories','categories.id','products_categories.category_id')
            ->where('products_categories.product_id',$id)->get();

        $ctgs = array();
        foreach($category as $key=>$ctg){
          $ctgs[$key] = $ctg->id;
        }

        $variation = ProductVariation::where('product_id',$id)->get();

        $ops = array();
        foreach($variation as $key=>$option){
            $ops[$key] = $option->variation_id;
        }
        //dd($ops);

        return view('back-end.editproduct', [
          'product' => $product,
          'hotdeal' => $hot,
          'ctgs' => $ctgs,
          'ops' => $ops,
          'variations' => $variations,
          'categories' => $categories
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
      if(Auth::check()){

        // $title_slug = str_replace(" ","-",$request->name);
        // dd($title_slug);
        //dd(str_random(32));

        request()->validate([
          'name' => 'required|min:3',
          'img1' => 'image',
          'img2' => 'nullable|image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048',
          'img3' => 'nullable|image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048',
          'img4' => 'nullable|image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048',
          'rprice' => 'numeric'
        ]);

        $title_slug = str_replace(" ","-",$request->name);

        $folder = "image/product_image/";

        if($request->img1){
          $img1 = $request->file('img1');
          $imgUrl1 = $this->save_image2($img1,1);
          if($request->preimg1){
            $preimg1 = "image/product_image/".$request->preimg1;
            $prethumb = "image/product_image/thumbnail/".$request->preimg1;
            if(file_exists($preimg1)){
              unlink($preimg1);
            }
            if(file_exists($prethumb)){
              unlink($prethumb);
            }
          }
        } else {
          $imgUrl1 = null;
          if($request->preimg1){
            $imgUrl1 = $request->preimg1;
          }
        }

        if($request->img2){
          $img2 = $request->file('img2');
          $imgUrl2 = $this->save_image($img2,0);
          if($request->preimg2){
            $preimg2 = "image/product_image/".$request->preimg2;
            if(file_exists($preimg2)){
              unlink($preimg2);
            }
          }
        } else {
          $imgUrl2 = null;
          if($request->preimg2){
            $imgUrl2 = $request->preimg2;
          }
        }
        if($request->img3){
          $img3 = $request->file('img3');
          $imgUrl3 = $this->save_image($img3,0);
          if($request->preimg3){
            $preimg3 = "image/product_image/".$request->preimg3;
            if(file_exists($preimg3)){
              unlink($preimg3);
            }
          }
        } else {
          $imgUrl3 = null;
          if($request->preimg3){
            $imgUrl3 = $request->preimg3;
          }
        }

        if($request->img4){
          $img4 = $request->file('img4');
          $imgUrl4 = $this->save_image($img4,0);
          if($request->preimg4){
            $preimg4 = "image/product_image/".$request->preimg4;
            if(file_exists($preimg4)){
              unlink($preimg4);
            }
          }
        } else {
          $imgUrl4 = null;
          if($request->preimg4){
            $imgUrl4 = $request->preimg4;
          }
        }

        $product = Product::find($id);

        $product->title = $request->name;
        $product->unit = $request->unit;
        $product->pcode = $request->pcode;
        $product->slug = $title_slug;
        $product->phone = $request->phone;
        $product->bkash = $request->bkash;
        $product->long_description = $request->long_description;
        $product->rprice = $request->rprice;
        $product->sprice = $request->rprice;
        $product->discount = $request->discount;
        $product->qty = $request->qty;
        $product->img1 = $imgUrl1;
        $product->img2 = $imgUrl2;
        $product->img3 = $imgUrl3;
        $product->img4 = $imgUrl4;
        $product->clearance = $request->clearance;
        $product->trending = $request->trending;
        $product->rating = $request->rating;
        $product->position = $request->position;
        $product->fb_link = $request->fb_link;
        $product->meta_title = $request->meta_title;
        $product->meta_description = $request->meta_description;
        $product->meta_tags = $request->meta_tags;
        
        $product->video = $request->video;
        $product->save();
        $product_id = $product->id;

        Products_categories::where('product_id',$id)->delete();
        ProductVariation::where('product_id',$id)->delete();
        Hotdeal::where('product_id',$id)->delete();

        $ctgs = $request->pr_ctg;
        $totalctg = count($ctgs);

        $variations = $request->variations;
          $variation_prices = $request->variation_prices;
            
             // Remove null values and reindex the array
            $filteredPrices = array_values(array_filter($variation_prices, function ($price) {
                return !is_null($price); // Keep only non-null values
            }));

        
        
        
        $total_options = $request->has('variations') ? count($variations) : 0;

        if($request->has('hot')){
          $hotdeal = new Hotdeal();
          $hotdeal->product_id = $product_id;
          $hotdeal->sts = 1;

          $hotdeal->save();
        }

        for($i=0;$i<$totalctg;$i++){
          $product_ctg = new Products_categories();

          $product_ctg->product_id = $product_id;
          $product_ctg->category_id = $ctgs[$i];

          $product_ctg->save();
        }

        if($total_options>0){
          for($i=0;$i<$total_options;$i++){
              $product_options = new ProductVariation();

              $product_options->product_id = $product_id;
              $product_options->variation_id = $variations[$i];
              $product_options->variant_price = $filteredPrices[$i];

              $product_options->save();
          }
        }


        return back()->with('msg-success', 'Success!! Product info updated successfully.');
      }
      return back()->with('msg-error', 'Opps!! Something wrong, please try again.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
      if(Auth::check()){
        $product = Product::find($id);

        $imgUrl1 = $product->img1;
        $imgUrl2 = $product->img2;
        $imgUrl3 = $product->img3;
        $imgUrl4 = $product->img4;

        if($imgUrl1){
          $img = "image/product_image/".$imgUrl1;
          $thumbnail = "image/product_image/thumbnail/".$imgUrl1;
          if (file_exists($img)) {
              unlink($img);
          }
          if(file_exists($thumbnail)){
             unlink($thumbnail);
          }
          //dd($thumbnail);
        }
        if($imgUrl2){
          $imgUrl2 = "image/product_image/".$imgUrl2;
          if (file_exists($imgUrl2)) {
              unlink($imgUrl2);
          }
        }
        if($imgUrl3){
          $imgUrl3 = "image/product_image/".$imgUrl3;
          if (file_exists($imgUrl3)) {
              unlink($imgUrl3);
          }
        }
        if($imgUrl4){
          $imgUrl4 = "image/product_image/".$imgUrl4;
          if (file_exists($imgUrl4)) {
              unlink($imgUrl4);
          }
        }
        $dctg = Products_categories::where('product_id',$id)->delete();
        $dhot = Hotdeal::where('product_id',$id)->delete();
        $product->delete();
        return back()->with('msg-success', 'Success!! Product info updated successfully.');
      }
      return back()->with('msg-error', 'Opps!! Something wrong, please try again.');
    }
}
