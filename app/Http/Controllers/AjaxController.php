<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Product;

class AjaxController extends Controller
{
    public function change_product_sts(Request $request){
        if(Auth::check()){
            $product = Product::find($request->id);
            $status = "Publish";
            $sts = 1;
            if($product->sts == 1){
                $status = "Deactive";
                $sts = 2;
            }

            if($product){
                $product->status = $status;
                $product->sts = $sts;
                $product->save();

                return 1;
            } else {
                return 0;
            }
        } else {
            return 0;
        }
    }
}
