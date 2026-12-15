<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Customer;
use App\Wishlist;
use App\Feedback;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\ProductDetailsCollection;


class CustomerController extends Controller{
    
    
    public function login(Request $request)
{
    
     $validator= Validator::make($request->all(),[
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if($validator->fails()){
            return response()->json([
                $validator->errors(),
                400
            ]);

        }
    
    
    $credentials = $request->only('email', 'password');
    // Validate credentials here...

    $customer = Customer::where('email', $credentials['email'])->first();

    if (!$customer || !Hash::check($credentials['password'], $customer->password)) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }


        
    $token = Str::random(60);
    $customer->update(['api_token' =>hash('sha256', $token)]);
     return response()->json([
         'token' => $token,
         'customer' =>  $customer
         
     ]);

    
    // if($customer->api_token==null){
   
    // }
   
    
    // if($customer){
    //     return response()->json([
    //         'api_token' => $customer->api_token,
    //         'customer' =>  $customer
    //         ]);
    // }

    
}




  public function register(Request $request)
    {
        $validator= Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'phone' => 'required|min:11|unique:customers',
            'password' => 'required|string|min:6',
        ]);


      if ($validator->fails()) {
    return response()->json($validator->errors(), 400);
}
        
     
        
        
        $customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'address' => $request->address,
            'thana' => $request->thana,
            'district' => $request->district,
            'division' => $request->division,
        ]);

        return response()->json([
            'message' => 'Customer registered successfully',
            'customer' => $customer
        ]);
    }



   
   
   public function profile(Request $request){
       
       
       $customer=$request->customer;
       
    //   $customer['is_member']=$customer['is_member']==0?false:true;
    //   $customer['area']=$customer['area']==1?'Inside City':'Outside City';
       
       return response()->json($customer);
       
   }
   
   
    public function updateProfile(Request $request,$id){
       
       $validator= Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers,email,'.$id,
            'phone' => 'required|min:11|unique:customers,phone,'.$id,
        ]);

    if ($validator->fails()) {
    return response()->json($validator->errors(), 400);
    }
       
       $customer=Customer::find($id);
       $customer->name=$request->name;
       $customer->email=$request->email;
       $customer->phone=$request->phone;
       $customer->address=$request->address;
       $customer->thana=$request->thana;
       $customer->district=$request->district;
       $customer->division=$request->division;
       $customer->update();
     
       return response()->json($customer);
       
   } 
   
   
   
   public function feedback(Request $request){
       
         $customer=$request->customer;
         
          $validator= Validator::make($request->all(),[
            'comment' => 'required|string|max:255',
        ]);


      if ($validator->fails()) {
    return response()->json($validator->errors(), 400);
}
       
      $feedback= new Feedback();
      $feedback->customer_id=$customer->id;
      $feedback->customer_name=$customer->name;
      $feedback->comment=$request->comment;
      $feedback->save();
      
        return response()->json([
            'message'=>'  Your Feedback saved successfully',
    ],200);
       
       
       
   }
   
   
   
   
 public function addToWishlist(Request $request,$productId){
        
        try{
        $customer=$request->customer;
        
         $WhislistExist=Wishlist::where('customer_id',$customer->id)
                            ->where('product_id',$productId)
                            ->count();
                            
        if($WhislistExist>0){
            return response()->json([
            'message'=>'Product already in whislist',
            ],200);
            
        }else{
        $newWhislist=new Wishlist();
        $newWhislist->customer_id=$customer->id;
        $newWhislist->product_id=$productId;
        $newWhislist->save();
        return response()->json([
            'message'=>'product added to whislist successfully',
    ],200);
    }                    
        
        

    }catch(\Exception $e){
        return response()->json([
            'message'=>'Something went wrong',
    ],500);

}
    
}

   public function removeFromWishlist(Request $request,$wishListId){
        try{
            
        $customer=$request->customer;
        $Whislist=Wishlist::where('id',$wishListId)
                            ->where('customer_id',$customer->id)
                            ->first();
        
           if($Whislist){
               
               $Whislist->delete();
               
                return response()->json([
            'message'=>'Product remove from whislist successfully',
            ],200);
        }else{
        return response()->json([
            'message'=>'Product not found in your whislist',
        ],404);
        }              
        
    }catch(\Exception $e){
        return response()->json([
            'message'=>'Something went wrong',
    ],500);

}
    
}


public function wishlist(Request $request){

    try{
        $customer=$request->customer;
        $whislist=Wishlist::with('product')->where('customer_id',$customer->id)->get();
        
        
          $jsonWishlist = $whislist->map(function ($item) {
            return [
                'wishlist_id' => $item->id,
                'product' =>new ProductDetailsCollection($item->product)
            ];
        });
        
        $data=[];
        
        $data['customer']=$customer;
        $data['wishlist']=$jsonWishlist;
        
    
        if(count($whislist)>0){
            return response()->json([
                'data'=>$data,
        ],200);
        }else{
            return response()->json([
                'message'=>'No Product in your whislist',
        ],404);
        }
    }catch(\Exception $e){
        return response()->json([
            'message'=>'something went wrong',
    ],500);

    }

   }
   
  
    
}


