<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
 
class ProductDetailsCollection extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
           $images = [];
                // Adding images to the array list
                if ($this->img1 != null) {
                    $images[] = ['url' => route('/') . '/image/product_image/thumbnail/' . $this->img1];
                }
                if ($this->img2 != null) {
                    $images[] = ['url' => route('/') . '/image/product_image/thumbnail/' . $this->img2];
                }
                if ($this->img3 != null) {
                    $images[] = ['url' => route('/') . '/image/product_image/thumbnail/' . $this->img3];
                }
                if ($this->img4 != null) {
                    $images[] = ['url' => route('/') . '/image/product_image/thumbnail/' . $this->img4];
                }
                
                return [
                    'id' => $this->id,
                    'product_code' => $this->pcode,
                    'title' => $this->title,
                    'short_description' => $this->short_description,
                    'long_description' =>$this->long_description,
            
                     'images' => $images,
                    
                    'regular_price' => (double) $this->rprice-(($this->rprice*$this->discount)/100),
                    'member_price' => (double)  $this->sprice-(($this->sprice*$this->discount)/100),
                    // 'discounted_price' => (double) $this->rprice-(($this->rprice*$this->discount)/100),
                    
                    'discount' => (integer) $this->discount,
                    'discount_type' => $this->discount_type,
                    
                    'quantity' => (integer) $this->qty,
                    'rating' => (double) $this->rating,
                 
                ];
    }
}