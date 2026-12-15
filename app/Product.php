<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
      'pcode',
      'title',
      'slug',
      'short_description',
      'long_description',
      'rprice',
      'discount',
      'discount_type',
      'sprice',
      'video',
      'img1',
      'img2',
      'img3',
      'img4',
      'pdate',
      'status',
      'sts',
      'clearance',
      'trending',
      'rating',
      'position',
      'fb_link',
      'meta_title',
      'meta_description',
      'meta_tags',
    ];
}
