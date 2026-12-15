<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Session;
use Illuminate\Support\Str;
use App\YoutubeVideo;
use DB;
use Image;


class YoutubeVideoController extends Controller
{
    
    
    
    public function index(){
        
        $videos= DB::table('youtube_videos')->get();
        
        return view('back-end.videos.index',compact('videos'));
        
    }
    
    
    public function videoApi(){
        
        $videos=  DB::table('youtube_videos')->select('id','image','link')->latest()->paginate(3);
        
    $formatted = $videos->map(function($video) {
    return [
        'id' => $video->id,
        'image' => $video->image? route('/').'/image/video_image/'.$video->image:null,
        'link' => $video->link,
        // Add more fields as needed
    ];
});

        
        
        return $formatted;
        
        
    }
    
    
    
    
    

    public function video_create(){
        
        return view('back-end.videos.create');
        
    }
    
    
    
    
       public function video_save(Request $request){
           
    
   
        
        $request->validate([
            'image'=>'image|mimes:jpeg,jpg,png,gif,svg,webp|max:2048',
            'link'=>'required',
            
            ]);
            
            
        if($request->file('image')){
            $video_photo = $request->file('image');
            $video_photoUrl = $this->save_image($video_photo);
          } else {
            $video_photoUrl = null;
          }
            
            DB::table('youtube_videos')->insert([
                'image' => $video_photoUrl,
                'link' => $request->link,
            ]);
            
            
            return back()->with('msg-success', 'Success!! video has been inserted successfully.');
           
        
    }
    
    public function video_destroy($id){
        
        $video_photo= DB::table('youtube_videos')->where('id',$id)->first();
        
         if($video_photo->image){
          $img = "image/video_image/".$video_photo->image;
          if (file_exists($img)) {
              unlink($img);
          }
          
          DB::table('youtube_videos')->where('id',$id)->delete();
        
        return back()->with('msg-success', 'Success!! video has been deleted successfully.');
        }else{
            
            return back()->with('msg-error', 'Not Found');
        }
        
        
       
          
    }
    
    
     public function save_image($img) {
      $image = $img;

      $image_name = "item_".rand(100,999)."_".time().".".$image->getClientOriginalExtension();

      $folder = 'image/video_image/';
      
      $new_img = Image::make($image->getRealPath());
      
      $new_img->save($folder.$image_name);


      return $image_name;
    }
    
    


}
