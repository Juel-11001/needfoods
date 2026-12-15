<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Str;
use App\CustomerReview;
use App\Review;
use App\OrderDetail;
use Image;


class CustomerReviewController extends Controller
{
    
    
    //get product review comment from customer--------------
    
    public function product_review_comment_save(Request $request){
        $request->validate([
                'product_id' => 'required',
                'customer_id' => 'required',
                'rating' => 'required',
                'comment'    => 'required|string|max:500', 
            ]);
            
            
            //confirm customer product purchase-------
            $checkBuy=OrderDetail::where('product_id',$request->product_id)->where('customer_id',$request->customer_id)->first();
            
            $checkPreviousComment=Review::where('product_id',$request->product_id)->where('customer_id',$request->customer_id)->first();
            
            if(!$checkBuy ||  $checkPreviousComment){
                return back()->with('msg-error', ' You can not review this product.');
            }
            
            $review=new Review();
            $review->customer_id=$request->customer_id;
            $review->product_id=$request->product_id;
            $review->star_rating=$request->rating;
            $review->comment=$request->comment;
            $review->status=1;
            $review->save();
            return back()->with('msg-success', 'Success!! Review has been inserted successfully.');
           
        
    }
    
    
    
     public function product_reviews_list(){
        $reviews=Review::latest()->get();
        return view('back-end.customer_reviews.product_review_list',compact('reviews'));
        
    }
    
    
    
    public function product_review_destroy($id){
        $review=Review::where('id',$id)->first();
        $review->delete();
        return back()->with('msg-success', 'Success!! Review has been deleted successfully.');
    }
    
    
    
    //product get from facebook image and youtube video-------------------------
    public function index(){
        
        $reviews=CustomerReview::latest()->get();
        
        return view('back-end.customer_reviews.index',compact('reviews'));
        
    }
    public function reviewApi(){
        
        $reviews=CustomerReview::select('id','review_photo','review_video_link')->latest()->paginate(3);
        
    $formatted = $reviews->map(function($review) {
    return [
        'id' => $review->id,
        'review_photo' => $review->review_photo? route('/').'/image/review_image/'.$review->review_photo:null,
        'review_video_link' => $review->review_video_link,
        // Add more fields as needed
    ];
});

        
        
        return $formatted;
        
        
    }
    
    public function customer_review_create(){
        
        return view('back-end.customer_reviews.create');
        
    }
    
    public function customer_review_save(Request $request){
           
    
   
        
        $request->validate([
            'review_photo'=>'image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048'
            
            ]);
            
            
        if($request->file('review_photo')){
            $review_photo = $request->file('review_photo');
            $review_photoUrl = $this->save_image($review_photo);
          } else {
            $review_photoUrl = null;
          }
            
            $review_photo=new CustomerReview();
            $review_photo->review_photo=$review_photoUrl;
            $review_photo->review_video_link=$request->review_video_link;
            
            
            $review_photo->save();
            
            
            return back()->with('msg-success', 'Success!! Review has been inserted successfully.');
           
        
    }
    
    public function customer_review_destroy($id){
        
        $review_photo=CustomerReview::where('id',$id)->first();
        
         if($review_photo->review_photo){
          $img = "image/review_image/".$review_photo->review_photo;
          if (file_exists($img)) {
              unlink($img);
          }
          
           $review_photo->delete();
        
        return back()->with('msg-success', 'Success!! Review has been deleted successfully.');
        }else{
            
            return back()->with('msg-error', 'Not Found');
        }
        
        
       
          
    }
    public function save_image($img) {
      $image = $img;

      $image_name = "item_".rand(100,999)."_".time().".".$image->getClientOriginalExtension();

      $folder = 'image/review_image/';
      
      $new_img = Image::make($image->getRealPath());
      
      $new_img->save($folder.$image_name);


      return $image_name;
    }
    
}
