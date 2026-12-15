<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\OrderProductCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderDetailsCollection extends JsonResource
{
    public function toArray($request)
    {
        return [
                'order_id' => $this->id,
                'order_date' => $this->order_date,
                'tracking_no' => $this->tracking_no,
                'delivery_address' => $this->delivery_address,
                'delivery_status' => $this->delivery_status,
                'payment_status' => $this->payment_status,
                'deliver_cost' => $this->deliver_cost,
                'total_cost' => $this->total_cost,
                'customer_name' => $this->customer_name,
                'customer_email' => $this->customer_email,
                'customer_phone' => $this->customer_phone,
        
        ];
    }
}