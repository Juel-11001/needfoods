<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use App\Basic;



class HomeController extends Controller{
    
    

public function notice(){
    
 $data=[];
 
 
$info = Basic::latest()->first();
$status=$info->notice_enabled;
if($status==1){
$data['notice']=$info->notice_text;
}


return response()->json($data);
    
}    
    
    

public function BasicInfo(){

$basic=Basic::first();

$data=[];

$data['name']=$basic->name;
$data['contact_no']=$basic->contact_no;
$data['help_line']=$basic->phone;
$data['bkash_no']=$basic->bkas;
$data['logo']=route('/').'/'.$basic->logo;
$data['address']=$basic->address;
$data['email_address']=$basic->email_address;
$data['notice_text']=$basic->notice_text;
$data['delivery_cost_inside_city']=$basic->delivery_cost1;
$data['delivery_cost_outside_city']=$basic->delivery_cost2;
$data['inside_details']=$basic->inside_details;
$data['outside_details	']=$basic->outside_details	;

return response()->json($data);
    
    
}     
    
    
    
    
    
    
}