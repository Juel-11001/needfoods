<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Slider;
use App\Http\Resources\SliderCollection;

class SliderController extends Controller
{
  public function allSlider() {
     return new SliderCollection(Slider::get());
     
  }
  
}
