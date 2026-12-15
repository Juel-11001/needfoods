<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;


class ProductCollection extends ResourceCollection
{
    public function toArray($request)
    {
        return [
            'data' => $this->collection->map(function($data) {
                
             $images = [];
                // Adding images to the array list
                if ($data->img1 != null) {
                    $images[] = ['url' => route('/') . '/image/product_image/thumbnail/' . $data->img1];
                }
                if ($data->img2 != null) {
                    $images[] = ['url' => route('/') . '/image/product_image/' . $data->img2];
                }
                if ($data->img3 != null) {
                    $images[] = ['url' => route('/') . '/image/product_image/' . $data->img3];
                }
                if ($data->img4 != null) {
                    $images[] = ['url' => route('/') . '/image/product_image/' . $data->img4];
                }
                
                return [
                    'id' => $data->id,
                    'product_code' => $data->pcode,
                    'title' => $data->title,
                    'short_description' => $data->short_description,
                    'long_description' =>$data->long_description,
            
                     'images' => $images,
                    
                    'regular_price' => (double) $data->rprice-(($data->rprice*$data->discount)/100),
                    'member_price' => (double)  $data->sprice-(($data->sprice*$data->discount)/100),
                    // 'discounted_price' => (double) $data->rprice-(($data->rprice*$data->discount)/100),
                    
                    'discount' => (integer) $data->discount,
                    'discount_type' => $data->discount_type,
                    
                    'quantity' => (integer) $data->qty,
                    'rating' => (double) $data->rating,
                 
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
