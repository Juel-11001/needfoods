<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Order;
use App\Product;
use App\OrderDetail;
use App\Customer;
use App\Http\Resources\OrdersCollection;
use App\Http\Resources\OrderDetailsCollection;
use App\Http\Resources\OrderProductCollection;
use Illuminate\Support\Facades\Validator;


class OrderController extends Controller{
    
    

    
public function ordersubmit(Request $request)
    {
        
        
 try{
            
    $validator= Validator::make($request->all(),[
        'payment_method' => 'required',
          'cart_orders'=>'required',
          'subTotal'=>'required',
          'deliver_cost'=>'required',
          'discount'=>'required',
        ]);

        if($validator->fails()){
            return response()->json([
                $validator->errors(),
                400
            ]);

        }
            
     
       

        $order_date = date('Y-m-d');
        $status = 'pending';
        $customer=$request->customer;
        
        $order = new Order();
        $order->order_date = $order_date;
        $order->customer_id = $customer->id;
        $order->customer_name = $customer->name;
        $order->customer_phone = $customer->phone;
        $order->customer_email = $customer->email;
        $order->customer_area =null;
        $order->payment_method = $request->payment_method;
        $order->payment_status = $request->payment_status??'unpaid';
        $order->subtotal_cost = $request->subTotal;
        $order->deliver_cost = $request->deliver_cost;
        $order->discount = $request->discount;
        $order->total_cost =$request->subTotal+$request->deliver_cost-$request->discount;
        $order->delivery_address =$request->delivery_address??$customer->address;
        $order->order_notes = $request->order_notes;
        $order->division = $customer->division;
        $order->district = $customer->district;
        $order->upazila = $customer->thana;
        $order->delivery_status = $status;
        $order->status = $status;
        
        $order->save();
        
      

        $order_id = $order->id;
        $tracking_no = $order_id.rand(1000000000,9999999999);

        $update_order = Order::find($order_id);
        $update_order->tracking_no = $tracking_no;

        $update_order->save();
        
        

        $cartItems = $request->cart_orders;
        
        
        foreach($cartItems as $item){
          $order_details = new OrderDetail();

          $product = Product::find($item['product_id']);
          $new_qty = $product->qty - $item['product_quantity'];
          $product->qty = $new_qty;
          $product->save();

          $order_details->order_id = $order_id;
          $order_details->product_id = $item['product_id'];
          $order_details->product_qty = $item['product_quantity'];
          $order_details->product_price = $item['product_price'];
          $order_details->total_price = $item['product_price']*$item['product_quantity'];
          $order_details->sts = 1;
          
          $order_details->save();
            
        }
        
        
        
        $order = $update_order;
        
       

        // $response=$this->orderDetails($order->id);
        // return $response;
        
        
        return response()->json(['success'=>'Order successfully placed','order_tracking_no'=>$order->tracking_no]);

            
        }catch(\Exception $e){
            
        return response()->json($e->getMessage());
            
        }
        
        


        
    }
    
    
    
    public function orderWithoutToken(Request $request){
        
 try{
            
    $validator= Validator::make($request->all(),[
         'customer_name' => 'required|min:3',
          'customer_mobile' => 'required|min:11',
          'customer_email' => 'sometimes|nullable|email',
        //   'customer_area' => 'required',
          'customer_address' => 'required',
            'payment_method' => 'required',
          'cart_orders'=>'required',
          'subTotal'=>'required',
          'deliver_cost'=>'required',
          'discount'=>'required',
        ]);

        if($validator->fails()){
            return response()->json([
                $validator->errors(),
                400
            ]);

        }
            
     
       

        $order_date = date('Y-m-d');
        $status = 'pending';
        
        $customer=$request->customer;
        
        $order = new Order();
        
        $order->order_date = $order_date;
        
        $order->customer_name = $request->customer_name;
        $order->customer_phone = $request->customer_mobile;
        $order->customer_email = $request->customer_email;
        // $order->customer_area = $request->customer_area;
        $order->customer_area =null;
        
        $order->payment_method = $request->payment_method;
        $order->payment_status = $request->payment_status??'unpaid';
        $order->subtotal_cost = $request->subTotal;
        $order->deliver_cost = $request->deliver_cost;
        $order->discount = $request->discount;
        $order->total_cost =$request->subTotal+$request->deliver_cost-$request->discount;
        $order->delivery_address =$request->customer_address;
        $order->order_notes = $request->order_notes;
        $order->division = $request->division;
        $order->district = $request->district;
        $order->upazila = $request->upazila;
        $order->delivery_status = $status;
        $order->status = $status;
        
        $order->save();
        
      

        $order_id = $order->id;
        $tracking_no = $order_id.rand(1000000000,9999999999);

        $update_order = Order::find($order_id);
        $update_order->tracking_no = $tracking_no;

        $update_order->save();
        
        

        $cartItems = $request->cart_orders;
        
        
        foreach($cartItems as $item){
          $order_details = new OrderDetail();

          $product = Product::find($item['product_id']);
          $new_qty = $product->qty - $item['product_quantity'];
          $product->qty = $new_qty;
          $product->save();

          $order_details->order_id = $order_id;
          $order_details->product_id = $item['product_id'];
          $order_details->product_qty = $item['product_quantity'];
          $order_details->product_price = $item['product_price'];
          $order_details->total_price = $item['product_price']*$item['product_quantity'];
          $order_details->sts = 1;
          
          $order_details->save();
            
        }
        
        
        
        $order = $update_order;
        
       

        // $response=$this->orderDetails($order->id);
        // return $response;
        
        
        return response()->json(['success'=>'Order successfully placed','order_tracking_no'=>$order->tracking_no]);

            
        }catch(\Exception $e){
            
        return response()->json($e->getMessage());
            
        }
        
    }
    
    
    public function orderHistory(Request $request){
        $customer=$request->customer;
         $orders =Order::where('customer_id',$customer->id)
        ->orWhere('customer_phone',$customer->phone)
        ->orWhere('customer_email',$customer->email)
        ->orderBy('id','DESC')
        ->get();
        
        
        if($orders){
         $allOrders = new OrdersCollection($orders);

        return  $allOrders;
        }else{
            
        return response()->json([
          'message' => 'No order found',
        ]); 
        
        }


    }
    
    
    
    
    public function orderTrack($track_no){
    $order_details =Order::where('tracking_no',$track_no)->first();
    $id=$order_details->id;
    $response=$this->orderDetails($id);
     
    return $response;
    
    }
    
    
    
    
    
    
      public function orderDetails($id)
    {
  
      $order_details =Order::findOrFail($id);
      if($order_details){
          
        $products = OrderDetail::join('products','products.id','order_details.product_id')
        ->where('order_details.order_id',$order_details->id)->get(array('products.title','products.id','products.img1','order_details.product_qty','order_details.product_price','order_details.total_price'));

        $order_detalis=new OrderDetailsCollection($order_details);

         $order_products=new OrderProductCollection($products);    
            
        return response()->json([
          'order_details' =>$order_detalis,
          'order_products' => $order_products
        ]);
        
      }else{

        return response()->json([
          'message' => 'No order found',
        ]); 
        
            
        }
      
   
       
    }
    
    

    
    
   
    
}