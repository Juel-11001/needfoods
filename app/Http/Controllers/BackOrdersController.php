<?php

namespace App\Http\Controllers;
use Auth;
use Illuminate\Http\Request;
use App\Order;
use App\OrderDetail;
use App\Product;

class BackOrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(request()->ajax()){
          return datatables()->of(Order::latest()->get())
          ->addColumn('action',function($data){
            $button = '<button type="button" name="edit" id="'.$data->id.'" class="view btn btn-primary btn-sm">View</button>';
            if($data->delivery_status == "Pending" || $data->delivery_status == "Processing" ){
              $button .= '<button type="button" name="cancel" data-id="'.$data->id.'" class="cancel btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-cancel">Cancel</button>';
            }
            if($data->status == "Canceled"){
              $button .= '<button type="button" name="delete" data-id="'.$data->id.'" class="delete btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-delete">Delete</button>';
            }
            return $button;
          })
          ->rawColumns(['action'])
          ->addIndexColumn()
          ->make(true);
        }
        return view('back-end.orders');
    }

    public function pendingorders()
    {
        if(request()->ajax()){
          return datatables()->of(Order::where('delivery_status','pending')->orderBy('id','DESC')->get())
          ->addColumn('action',function($data){
            $button = '<button type="button" name="edit" id="'.$data->id.'" class="view btn btn-primary btn-sm">View</button>';
              if($data->delivery_status == "pending" || $data->delivery_status == "processing" ){
                  $button .= '<button type="button" name="cancel" data-id="'.$data->id.'" class="cancel btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-cancel">Cancel</button>';
              }
              if($data->status == "Canceled"){
                  $button .= '<button type="button" name="delete" data-id="'.$data->id.'" class="delete btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-delete">Delete</button>';
              }
            return $button;
          })
          ->rawColumns(['action'])
          ->addIndexColumn()
          ->make(true);
        }
        return view('back-end.pendingorders');
    }

    public function processingorders()
    {
        if(request()->ajax()){
          return datatables()->of(Order::where('delivery_status','processing')->orderBy('id','DESC')->get())
          ->addColumn('action',function($data){
            $button = '<button type="button" name="edit" id="'.$data->id.'" class="view btn btn-primary btn-sm">View</button>';
              if($data->delivery_status == "pending" || $data->delivery_status == "processing" ){
                  $button .= '<button type="button" name="cancel" data-id="'.$data->id.'" class="cancel btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-cancel">Cancel</button>';
              }
              if($data->status == "Canceled"){
                  $button .= '<button type="button" name="delete" data-id="'.$data->id.'" class="delete btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-delete">Delete</button>';
              }
            return $button;
          })
          ->rawColumns(['action'])
          ->addIndexColumn()
          ->make(true);
        }
        return view('back-end.processingorders');
    }
    
    public function holdingorders()
    {
        if(request()->ajax()){
          return datatables()->of(Order::where('delivery_status','hold')->orderBy('id','DESC')->get())
          ->addColumn('action',function($data){
            $button = '<button type="button" name="edit" id="'.$data->id.'" class="view btn btn-primary btn-sm">View</button>';
              if($data->delivery_status == "pending" || $data->delivery_status == "hold" ){
                  $button .= '<button type="button" name="cancel" data-id="'.$data->id.'" class="cancel btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-cancel">Cancel</button>';
              }
              if($data->status == "Canceled"){
                  $button .= '<button type="button" name="delete" data-id="'.$data->id.'" class="delete btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-delete">Delete</button>';
              }
            return $button;
          })
          ->rawColumns(['action'])
          ->addIndexColumn()
          ->make(true);
        }
        return view('back-end.holdingorders');
    }

    public function deliveredorders()
    {
        if(request()->ajax()){
          return datatables()->of(Order::where('delivery_status','delivered')->orderBy('id','DESC')->get())
          ->addColumn('action',function($data){
            $button = '<button type="button" name="edit" id="'.$data->id.'" class="view btn btn-primary btn-sm">View</button>';
            if($data->delivery_status == "pending" || $data->delivery_status == "processing" ){
              $button .= '<button type="button" name="delete" id="'.$data->id.'" class="delete btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-delete">Cancel</button>';
            }
            return $button;
          })
          ->rawColumns(['action'])
          ->addIndexColumn()
          ->make(true);
        }
        return view('back-end.deliveredorders');
    }
    
    public function completeorders()
    {
        if(request()->ajax()){
          return datatables()->of(Order::where('delivery_status','complete')->orderBy('id','DESC')->get())
          ->addColumn('action',function($data){
            $button = '<button type="button" name="edit" id="'.$data->id.'" class="view btn btn-primary btn-sm">View</button>';
            if($data->delivery_status == "pending" || $data->delivery_status == "processing" ){
              $button .= '<button type="button" name="delete" id="'.$data->id.'" class="delete btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-delete">Cancel</button>';
            }
            return $button;
          })
          ->rawColumns(['action'])
          ->addIndexColumn()
          ->make(true);
        }
        return view('back-end.completeorders');
    }
    
    public function shippingorders()
    {
        if(request()->ajax()){
          return datatables()->of(Order::where('delivery_status','shipping')->orderBy('id','DESC')->get())
          ->addColumn('action',function($data){
            $button = '<button type="button" name="edit" id="'.$data->id.'" class="view btn btn-primary btn-sm">View</button>';
            if($data->delivery_status == "pending" || $data->delivery_status == "processing" ){
              $button .= '<button type="button" name="delete" id="'.$data->id.'" class="delete btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-delete">Cancel</button>';
            }
            return $button;
          })
          ->rawColumns(['action'])
          ->addIndexColumn()
          ->make(true);
        }
        return view('back-end.shippingorders');
    }

    public function canceledorders()
    {
        if(request()->ajax()){
          return datatables()->of(Order::where('delivery_status','cancel')->orderBy('id','DESC')->get())
          ->addColumn('action',function($data){
            $button = '<button type="button" name="edit" id="'.$data->id.'" class="view btn btn-primary btn-sm">View</button>';
              if($data->delivery_status == "Pending" || $data->delivery_status == "processing" ){
                  $button .= '<button type="button" name="cancel" data-id="'.$data->id.'" class="cancel btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-cancel">Cancel</button>';
              }
              if($data->status == "cancel"){
                  $button .= '<button type="button" name="delete" data-id="'.$data->id.'" class="delete btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-delete">Delete</button>';
              }
            return $button;
          })
          ->rawColumns(['action'])
          ->addIndexColumn()
          ->make(true);
        }
        return view('back-end.canceledorders');
    }
    
    
    public function filterOrder($status)
    {
      
        if(request()->ajax()){
          return datatables()->of(Order::where('delivery_status', $status)->orderBy('id','DESC')->get())
          ->addColumn('action',function($data){
            $button = '<button type="button" name="edit" id="'.$data->id.'" class="view btn btn-primary btn-sm">View</button>';
              if($data->delivery_status == "Pending" || $data->delivery_status == "Processing" ){
                  $button .= '<button type="button" name="cancel" data-id="'.$data->id.'" class="cancel btn btn-warning btn-sm" data-toggle="modal" data-target="#modal-cancel">Cancel</button>';
              }
              if($data->status == "cancel"){
                  $button .= '<button type="button" name="delete" data-id="'.$data->id.'" class="delete btn btn-danger btn-sm" data-toggle="modal" data-target="#modal-delete">Delete</button>';
              }
            return $button;
          })
          ->rawColumns(['action'])
          ->addIndexColumn()
          ->make(true);
        }

        return view('back-end.filter_order', [
          'order' => $status,
        ]);
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
      $order_details = Order::find($id);
      $products = OrderDetail::join('products','products.id','order_details.product_id')
                  ->where('order_details.order_id',$id)->get(array('products.title','products.img1','order_details.product_qty','order_details.product_price','order_details.total_price','order_details.options'));
        //return $products;
        return view('back-end.vieworder', [
          'order' => $order_details,
          'products' => $products
        ]);
    }
    public function order_print($id)
    {
      $order_details = Order::find($id);
      $products = OrderDetail::join('products','products.id','order_details.product_id')
                  ->where('order_details.order_id',$id)->get(array('products.title','products.img1','order_details.product_qty','order_details.product_price','order_details.total_price','order_details.options'));
        //return $products;
        return view('back-end.invoice_print', [
          'order' => $order_details,
          'products' => $products
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
    }
    
    public function orderaccept(Request $request, $id)
    {
        $order = Order::find($id);
       
        $order->status = $request->delivery_status;
        $order->delivery_status = $request->delivery_status;
        $order->save();
        return back()->with('msg-success', 'Order has been successfully updated');
        
    }
    
    
    public function updatePaymentstatus(Request $request, $id)
    {
        if (Auth::user()->id == 1){
            
        $order = Order::find($id);
        $order->payment_status = $request->payment_status;
        $order->save();
        return back()->with('msg-success', 'Order has been successfully updated');
        
        }else{
        
            return back()->with('msg-error', 'Your are not eligible for edit');
        
        }
        
    }
    
    public function updateCustomer(Request $request, $order_id)
    {
        
        if (Auth::user()->id == 1){  
            
        $order = Order::find($order_id);
        $order->customer_name = $request->customer_name;
        $order->customer_email = $request->customer_email;
        $order->customer_phone = $request->customer_phone;
        $order->delivery_address = $request->delivery_address;
        $order->save();
        return back()->with('msg-success', 'Customer info successfully updated');
       
        }else{
        
        $order = Order::find($order_id);
        $order->customer_name = $request->customer_name;
        $order->customer_email = $request->customer_email;
        $order->save();
        return back()->with('msg-success', 'Customer info successfully updated');
        
        }
        
    }
    
    public function updateDiscount(Request $request, $id)
    {
        
        $order = Order::find($id);
        $after_discount = $request->subtotal_cost + $request->deliver_cost - $request->discount;
        $order->total_cost = $after_discount;
        $order->discount = $request->discount;
        $order->save();
        return back()->with('msg-success', 'Discount successfully updated');
        
    }
    
    public function updateNotes(Request $request, $id)
    {
            
        $order = Order::find($id);
        $order->order_notes = $request->order_notes;
        $order->save();
        return back()->with('msg-success', 'Order notes successfully updated');
        
    }
    

    public function orderdelivered(Request $request, $id)
    {
        $order = Order::find($id);

        $order->delivery_status = "Delivered";

        $order->save();

        return back()->with('msg-success', 'Order has been delivered successfully.');
    }

    public function ordercanceled(Request $request, $id)
    {
        $order = Order::find($id);
        $products = OrderDetail::where('order_id',$id)->get();
        foreach($products as $product){
            $p = Product::find($product->product_id);
            $p->qty = $p->qty + $product->product_qty;
            $p->save();
        }

        $order->status = "Canceled";
        $order->delivery_status = "Canceled";

        $order->save();

        return back()->with('msg-success', 'Order has been Canceled successfully.');
    }
    public function orderdelete(Request $request, $id)
    {
        Order::find($id)->delete();
        OrderDetail::where('order_id',$id)->delete();
        return back()->with('msg-success', 'Order has been deleted successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
