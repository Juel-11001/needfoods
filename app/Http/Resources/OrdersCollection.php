<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;


class OrdersCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => $this->collection->map(function($data) {
                
                return [
                    'id' => $data->id,
                    'order_date' => $data->order_date,
                    'tracking_no' => $data->tracking_no,
                    'delivery_address' => $data->delivery_address,
                    'delivery_status' => $data->delivery_status,
                    'payment_status' =>$data->payment_status,
                    'total_cost' => (double) $data->total_cost,
                    'customer_name'=>$data->customer_name,
                    'customer_email'=>$data->customer_email,
                    'customer_phone'=>$data->customer_phone,
                 
                ];
            })
        ];
    }

    public function with($request)
    {
        return [
            'success' => true,
            'status' => 200
        ];
    }
}
