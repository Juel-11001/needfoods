<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;


class OrderProductCollection extends ResourceCollection
{
    public function toArray($request)
    {
         return $this->collection->map(function ($product) {
            return [
                'id' => $product->id,
                'title' => $product->title,
                'image' => route('/') .'/image/product_image/thumbnail/'.$product->img1,
                'product_qty' => $product->product_qty,
                'product_price' => $product->product_price,
                'total_price' => $product->total_price,
            ];
        });
    }
}