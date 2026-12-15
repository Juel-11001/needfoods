<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Category;
use App\Http\Resources\CategoryCollection;

class CategoryController extends Controller
{
  public function allCategory() {
     return new CategoryCollection(Category::latest()->get());
     
  }
  
  
    public function categorysearch($words){
      if($words == "null"){
        return new CategoryCollection(Category::orderBy('id','DESC')->take(10)->get());
      } else {
          
        return new CategoryCollection(Category::where('name','LIKE',"%{$words}%")->orderBy('id','DESC')->get());
       
      }

       
    }
    
    
}
