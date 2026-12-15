@extends('front-end.master')

@section('title')
{{ $product->title }}
@endsection

@section('metatags')
        <meta name="keywords" content="{{ $product->title }}" />

        <meta name="distribution" content="Global"/>

        <meta name="description" content="{{ $product->title }}"/>

        <meta name="robots" content="ALL"/>

        <meta name="robots" content="index, follow"/>

        <meta name="googlebot" content="index, follow"/>

        <link rel="image_src" href="{{ asset('/') }}image/product_image/{{ $product->img1 }}" />
        
        <meta property="og:site_name" content="Kidoz"/>
        <meta property="og:title" content="{{ $product->meta_title }}" />
        <meta property="og:tags" content="{{ $product->meta_tags }}" />
        <meta property="og:description" content="{{ $product->meta_description}}" />
        <meta property="og:type" content="website"/>
        <meta property="og:url" content="https://www.kidoz.com.bd"/>
        <meta property="og:image" content="{{ asset('/') }}image/product_image/{{ $product->img1 }}"/>
@endsection

@section('content')

<section class="best_seller_product" style="background-color: #fff;padding-bottom: 10px" id="main_content_area">
  <style>
    #ListStyle1 li{
       list-style-type: none !important;
    background: url(../../image/right-arrow.png) no-repeat;
    padding-left: 25px;
    margin-bottom: 10px;
    font-size: 16px;
    }
    #ListStyle2 li{
        list-style-type: none !important;
    background: url(../../image/right-arrow.png) no-repeat;
    padding-left: 25px;
    margin-bottom: 10px;
    font-size: 16px;
    }
    .slider{
        width: auto;
        margin: auto;
    }
    .product {
        /*border: 1px solid #ddd;*/
    }
    .owl-nav {
        position: absolute;
        top: 39%;
        height: 0;
        font-size: 29px;
        width: 100%;
    }

    .owl-next{
        position: absolute;
        right: 0
    }
    .owl-prev {
     float: left;
     /*margin-left: -25px !important;*/
    }



.slideshow-items {
  width: 100%;
}
.slideshow-thumbnails {
  width: 100px;
}
#slideshow-items-container { display: inline-block; position: relative; }

#lens { background-color: rgba( 233, 233, 233, 0.4 ) }
#lens, #result { position: absolute; display: none; z-index: 1; }
.slideshow-items { display: none; }
.slideshow-items.active { display: block; }
.slideshow-thumbnails { opacity: 0.5; }
.slideshow-thumbnails.active { opacity: 1; }
#lens, .slideshow-items, .slideshow-thumbnails, #result { border: solid var(--light-grey-2) 1px; }



 .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
    }
    .star-rating input {
        display: none;
    }
    .star-rating label {
        font-size: 24px;
        color: gray;
        cursor: pointer;
    }
    .star-rating input:checked ~ label {
        color: gold;
    }
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: gold;
    }


</style>
 <link rel="stylesheet" href="{{ asset('/') }}slider-asset/css/owl.carousel.min.css">
 <link rel="stylesheet" href="{{ asset('/') }}slider-asset/css/owl.theme.default.min.css">
<div class="container" style="padding-right:0px">
    <div class="row">

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mobile-padding-left-15px">
            <div class="panel panel-info ">

                <div class="panel-body mobile-padding-zero" style="padding:15px 0 ">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="col-lg-12 col-md-12  col-sm-12 col-xs-12 details_whole" style="padding-left: 0px">
                                @php
                                    if($product->rprice){
                                      $off = round((($product->rprice - $product->sprice)/$product->sprice)*100);
                                    }
                                @endphp
                                @if($off != 0)
                                    <!--<span class="percentage-span-new" style="top: 0px !important;background-image: url({{ asset('image/flash-deal-percentage.png') }}) !important;"><font class="percentage-amount-new">{{ $off }}</font><font class="percentage-sign-new">%</font><font class="percentage-discount-amount-new">ছাড়</font></span>-->
                                @endif
                                
                                <div class="tab-design-product mobile-padding-zero mobile-padding-10px col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-left: 0;">
                                    
                                    
                                    
                                        <div id='lens'></div>
                                        
                                        <div id='slideshow-items-container'>
                                         @if($product->img1)
                                          <img class='slideshow-items active' src='{{ asset('/') }}image/product_image/{{ $product->img1 }}' alt="{{ $product->title }}">
                                          @endif
                                           @if($product->img2)
                                          <img class='slideshow-items' src='{{ asset('/') }}image/product_image/{{ $product->img2 }}' alt="{{ $product->title }}">
                                           @endif
                                           
                                            @if($product->img3)
                                          <img class='slideshow-items' src='{{ asset('/') }}image/product_image/{{ $product->img3 }}' alt="{{ $product->title }}">
                                         @endif
                                         
                                         
                                           @if($product->img4)
                                          <img class='slideshow-items' src='{{ asset('/') }}image/product_image/{{ $product->img4 }}' alt="{{ $product->title }}">
                                         @endif
                                         
                                         
                                         
                                        </div>
                                        
                                        <div id='result'></div>
                                        
                                        <div class='row'>
                                            @if($product->img1)
                                          <img class='slideshow-thumbnails active' src='{{ asset('/') }}image/product_image/{{ $product->img1 }}' alt="{{ $product->title }}">
                                          @endif
                                          
                                          @if($product->img2)
                                          <img class='slideshow-thumbnails' src='{{ asset('/') }}image/product_image/{{ $product->img2 }}' alt="{{ $product->title }}">
                                           @endif
                                           
                                            @if($product->img3)
                                          <img class='slideshow-thumbnails' src='{{ asset('/') }}image/product_image/{{ $product->img3 }}' alt="{{ $product->title }}">
                                           @endif
                                           
                                            @if($product->img4)
                                          <img class='slideshow-thumbnails' src='{{ asset('/') }}image/product_image/{{ $product->img4 }}' alt="{{ $product->title }}">
                                           @endif
                                          
                                        </div>



                                    <!--<div class="slider">-->
                                    <!--  <ul class="product-category owl-carousel owl-theme nav owl-loaded owl-drag">-->
                                    <!--    @if($product->img1)-->
                                    <!--    <li class="product">-->
                                    <!--        <img src="{{ asset('/') }}image/product_image/{{ $product->img1 }}" alt="{{ $product->title }}">-->
                                    <!--    </li>-->
                                    <!--    @endif-->
                                    <!--    @if($product->img2)-->
                                    <!--    <li class="product">-->
                                    <!--        <img src="{{ asset('/') }}image/product_image/{{ $product->img2 }}" alt="{{ $product->title }}">-->
                                    <!--    </li>-->
                                    <!--    @endif-->
                                    <!--    @if($product->img3)-->
                                    <!--    <li class="product">-->
                                    <!--        <a href="#">-->
                                    <!--            <img src="{{ asset('/') }}image/product_image/{{ $product->img3 }}" alt="{{ $product->title }}">-->
                                    <!--        </a>-->
                                    <!--    </li>-->
                                    <!--    @endif-->
                                    <!--    @if($product->img4)-->
                                    <!--    <li class="product">-->
                                    <!--        <a href="#">-->
                                    <!--            <img src="{{ asset('/') }}image/product_image/{{ $product->img4 }}" alt="{{ $product->title }}">-->
                                    <!--        </a>-->
                                    <!--    </li>-->
                                    <!--    @endif-->
                                    <!--  </ul>-->
                                    <!--</div>-->
                            </div>

                                <div class="mobile-margin-left-zero mobile-margin-bottom-45 col-lg-6 col-md-6 col-sm-6 col-xs-12  right" style="padding:0;min-height: 300px">
                                    <div class="col-sm-12" id="P_UserOrderForm1186" style="padding:0">

                                         <h4 class="modal-title" id="gridSystemModalLabel" style="font-size: 22px;font-weight: bold;color: #525252">{{ $product->title }}</h4>

                                       <div class="col-xs-12 col-sm-6 col-md-6 " style="padding: 0px;">

                                           <p style="margin: 20px 0;color: #525252;font-size: 25px">
                                             Price :  <strong> ৳ <span id="price">{{ $product->rprice }}</span> </strong>
                                            
                                            
                                           
                                             
                                             
                                             <!--@auth('customer')-->
                                             <!--<small><del>৳ {{ $product->rprice }}</del></small><strong> ৳ {{ $product->sprice }} </strong>  -->
                                             <!--@else-->
                                             <!--<strong> ৳ {{ $product->rprice }} </strong>-->
                                             <!--@endauth-->
                                             </p>
                                             
                                              <p style="margin: 20px 0;color: #525252;font-size: 25px">
                                             Weight :<strong>{{ $product->unit }} </strong> 
                                             
                                             </p>

                                            @if($product->pcode)
                                            <p style="font-size: 16px;background: #f16e52;color: #fff; display: inline-block;padding: 1px 8px;border-radius: 20px;">Product Code {{ $product->pcode }}</p>
                                            @endif
                                          <input type="hidden" name="QtnLimitPerUserHiddenField" id="QtnLimitPerUserHiddenField" value="15">
                                          
                                          <input type="hidden" name="product_id" id="product_id" value="{{$product->id}}">
                                          

                                          <!--<div class="col-xs-12 col-sm-12 col-md-12 deal-quantity" style="padding-left: 0px;margin-top: 10px">-->
                                          <!--    <div id="Quantity">-->
                                          <!--        <span style="float: left;margin-top: 5px">পরিমান : </span>-->

                                          <!--        <div style="float: left; border: solid 1px #24b193; width: 150px; height: 36px;margin-left:5px">-->
                                          <!--            <div style="color:orangered;font-size: 25px;text-align: center; width: 50px; float: left; cursor: pointer;font-weight: bold;" onclick="DecrementFunction();">-->
                                          <!--                --->
                                          <!--            </div>-->

                                          <!--            <span style="font-size: 25px;text-align: center;color: gray; width: 50px; float: left; cursor: pointer;border-right: 1px solid #24b193;border-left: 1px solid #24b193;font-weight: bold;" id="quantity-value">1</span>-->

                                          <!--            <div onclick="IncrementFunction()" style="font-weight: bold;color:orangered;font-size: 25px;text-align: center; width: 40px; float: left;-->
                                          <!--                 cursor: pointer;">-->
                                          <!--                +-->
                                          <!--            </div>-->

                                          <!--        </div>-->

                                          <!--    </div>-->
                                          <!--</div>-->
                                          
                                        {{--       @if(count($colors))
                                           <div class="col-xs-12 col-sm-12 col-md-12 deal-quantity" style="padding-left: 0px;margin-top: 10px">
                                               <div id="Quantity">
                                                   <span style="float: left;margin-top: 5px">Color : &nbsp; </span>

                                                   <div style="float: left; border: solid 1px #24b193; width: 150px; height: 36px;margin-left:5px">
                                                       <select name="color" class="variant" id="var_color" style="padding: 8px 5px;width: 146px;border: none;">
                                                            <option>Select Color</option>
                                                           @foreach($colors as $color)
                                                                <option value="{{$color->id}}">{{$color->option}}</option>
                                                           @endforeach
                                                       </select>
                                                   </div>

                                               </div>
                                           </div>
                                           @endif
                                           
                                           
                                           @if(count($sizes))
                                           <div class="col-xs-12 col-sm-12 col-md-12 deal-quantity" style="padding-left: 0px;margin-top: 10px">
                                               <div id="Quantity">
                                                   <span style="float: left;margin-top: 5px">Size : &nbsp;&nbsp; </span>

                                                   <div style="float: left; border: solid 1px #24b193; width: 150px; height: 36px;margin-left:5px">
                                                       <select name="size" class="variant" id="var_size" style="padding: 8px 5px;width: 146px;border: none;">
                                                            <option>Select Size</option>
                                                           @foreach($sizes as $size)
                                                               <option value="{{$size->id}}">{{$size->option}}</option>
                                                           @endforeach
                                                       </select>
                                                   </div>

                                               </div>
                                           </div>
                                           @endif --}}
                                           
                                           
                                         @if(count($weights))
                                           <div class="col-xs-12 col-sm-12 col-md-12 deal-quantity" style="padding-left: 0px;margin-top: 10px">
                                               <div id="Quantity">
                                                   <span style="float: left;margin-top: 5px">Weight : &nbsp;&nbsp; </span>

                                                   <div style="float: left; border: solid 1px #24b193; width: 150px; height: 36px;margin-left:5px">
                                                       <select name="weight" class="variant" id="var_weight" style="padding: 8px 5px;width: 146px;border: none;" required>
                                                           <option value="">Select Weight</option>

@foreach($weights as $key => $weight)
    <option value="{{$weight->id}}" @if($key == 0) selected @endif>
        {{$weight->option}}
    </option>
@endforeach
                                                       </select>
                                                   </div>

                                               </div>
                                           </div>
                                           @endif
                                           
                                           
                                           
                                        </div>
                                        <br/>
                                        <div class="col-xs-12 col-sm-6 col-md-6 " style="padding: 0px;display: inline-block;width: 100%; margin-bottom: 20px; margin-top: 20px; ">

                                            

                                            <div class="{{$product->id}}add btn col-xs-12 col-sm-12 col-md-12" onclick="ProductAddTwoCart({{ $product->id }})" style="width: auto;background: #4287c4 !important;color:#fff;font-size: 21px;border-radius: 5px; margin-right: 10px;">
                                               Add to Cart
                                            </div>
                                            
                                            <div class="btn col-xs-12 col-sm-12 col-md-12" style="width:auto;font-size: 20px;background: #f57224;color:#fff;border-radius: 5px !important;">
                                                <input type="button"  onclick="buyNow({{ $product->id }})" value="Buy Now" style="background: transparent;border: none;/* margin: 0; *//* padding: 0; */">
                                            </div>
                                            
                                        </div>
                                        <div class="col-sm-12 col-xs-12" style="padding:0">
                                            @if($product->phone)
                                              @php
                                                $numbers = explode(',',$product->phone);
                                                $total = count($numbers);
                                              @endphp
                                              <h4 style="font-weight:bold;color:red"><i class="fa fa-address-book"> </i> ফোনে অর্ডারের জন্য ডায়াল করুন</h4>
                                                <div class="col-sm-6 col-xs-12" style="padding:0">
                                                  <h4 style="font-size:25px;margin: 15px 0 15px 0;text-align:center;color:red;font-weight:900;text-align: left">
                                                     @foreach($numbers as $number)
                                                     <i class="fa fa-phone-square" style="padding-left:20px;color: green;">   </i> {{$number}} <br>
                                                     @endforeach
                                                 </h4>
                                                </div>
                                            @endif
                                                <div class="col-sm-12 col-md-12  col-xs-12" style="padding: 0">
                                                        <img style="width: 60px;padding: 10px" class="img-responsive pull-left mobile-icon" src="https://new.gheespecial.com/front_asset/d.png" alt="Call azibto" title="Call azibto"><h3 class="font-size-title-mobile" style="font-weight: bold;font-size: 18px;text-align:left">   সিটির ভিতরে ডেলিভারি খরচ: ৳ {{$basic->delivery_cost1}}</h3>
                                                    </div>
                                                    <div class="col-sm-12 col-md-12 col-xs-12" style="padding:0">
                                                        <img style="width: 60px;padding: 10px" class="img-responsive pull-left  mobile-icon" src="https://new.gheespecial.com/front_asset/od.png" alt="Call azibto" title="Call azibto"><h3 class="font-size-title-mobile" style="font-weight: bold;font-size: 18px;text-align:left">
                                                            সিটির বাইরের ডেলিভারি খরচ: ৳ {{$basic->delivery_cost2}}
                                                        </h3>
                                                    </div>
                                                    @if($product->bkash)
                                                    <div class="col-sm-12 col-md-12 col-xs-12" style="padding:0">
                                                        <img style="width: 60px;padding: 10px" class="img-responsive pull-left  mobile-icon" src="https://new.gheespecial.com/front_asset/bk.png" alt="Call azibto" title="Azibto  "><h3 class="font-size-title-mobile" style="font-weight: bold;font-size: 18px;text-align:left">
                                                            বিকাশ মার্চেন্ট নাম্বার: {{$product->bkash}}
                                                        </h3>
                                                    </div>
                                                    @endif
                                                     <div class="col-sm-12 col-md-12 col-xs-12" style="padding:0">
                                                        {{-- <div class="sharethis-inline-share-buttons"></div> --}}
                                                    </div>
                                              </div>

                                        <div class="col-xs-12 col-sm-12 col-md-12 "><br></div>


                                    </div>




                                </div>


                            </div>
                        </div>


                    </div>
                </div>
            </div>
            
            <div class="panel panel-info">
                <div class="panel-heading"><strong style="font-size: 22px;font-weight: bold;color: #525252"><i class="fa fa-bar-chart" style="color: #000"> </i> পন্যের বিবরণ	</strong></div>
                <div class="panel-body" style="padding-left: 30px;padding-right: 30px">
                     <div class="row">
                        <div class=" col-lg-12 col-sm-12 brand text-center" style="background-color: #fff;padding: 0">

                            <div id="my-tab-content" class="tab-content" style="padding-left: 0px;padding-right: 0px;">
                                <!-- top category tab -->
                                <div class="tab-pane active" id="course-detail1186">

                                    <div class="tab-content panel-body" style="padding: 0">



                                         <div class="tab-content panel-body" style="padding: 0">

                                         <div id="ListStyle2" class="col-sm-12 text-left product-dynamic-details" style="padding: 0px;">
                                            <div id="description" class="tab-pane active">
                                            <div class="tabbox-container">
                                                {!! $product->long_description !!}
                                            </div>
                                            </div>
                                        </div>


                                    </div>


                                    </div>
                                </div>



                            </div>
                        </div>

                    </div>
                </div>
            </div>
            
            @if($product->video)
            <div class="panel panel-info ">
                <div class="panel-heading"><strong style="font-size: 22px;font-weight: bold;color: #525252"><i class="fa fa-play" style="color: #000"> </i> ভিডিও </strong></div>
                <div class="panel-body mobile-padding-zero" style="padding-left: 30px;padding-right: 30px">
                    <div class="col-sm-12">
                        {!! $product->video !!}
                    </div>
                </div>
            </div>
            @endif
            
            
             @auth('customer') 
             
             
              <div class="panel panel-info ">
                <div class="panel-heading"><strong style="font-size: 22px;font-weight: bold;color: #525252"><i class="fa fa-comments" style="color: #000"> </i>Review</strong></div>
                <div class="panel-body mobile-padding-zero" style="padding-left: 30px;padding-right: 30px">
                    <div class="col-sm-12">
                         <form action="{{route('product_review')}}" method="post">
                         @csrf

                         <input type="hidden" name="customer_id" value="{{ auth('customer')->user()->id}}">
                         <input type="hidden" name="product_id" value="{{$product->id}}">
                         
                            <div class="form-group">
                            <label for="rating" style="color:#000;">Your Rating</label>
                            <div class="star-rating">
                                <input type="radio" name="rating" value="5" id="5-stars">
                                <label for="5-stars" class="star">&#9733;</label>
                                
                                <input type="radio" name="rating" value="4" id="4-stars">
                                <label for="4-stars" class="star">&#9733;</label>
                                
                                <input type="radio" name="rating" value="3" id="3-stars">
                                <label for="3-stars" class="star">&#9733;</label>
                                
                                <input type="radio" name="rating" value="2" id="2-stars">
                                <label for="2-stars" class="star">&#9733;</label>
                                
                                <input type="radio" name="rating" value="1" id="1-star">
                                <label for="1-star" class="star">&#9733;</label>
                            </div>
                        </div>

                         
                         
                          <div class="form-group">
                            <label for="comment" style="color:#000;">Your Comment</label>
                            <textarea class="form-control" name="comment"  id="comment" rows="3"  placehoder="Give your review"></textarea>
                          </div>
                          
                          <button type="submit" class="btn  mt-2" style="background-color:green;color:white; ">Send</button>
                        </form>
                    </div>
                    
                    
                    <div class="mt-3 col-sm-12" style="margin-top:30px;">
                      
                        @php
                        $reviews=\App\Review::where('product_id',$product->id)->where('status',1)->get();
                
                        @endphp
                        
                        @isset($reviews)
                        
                         <h4>Customer All Comments </h4>
                        @foreach($reviews as $index =>$review)
                        <div style="margin-top:10px;" >
                        <h6><b>{{$index+1}}. {{$review->customer->name?? "Unknown"}}</b></h6>
                          <div class="star-rating" style="margin-top:5px !important; margin-botton:5px !important;">
                              @php
                              $stars=$review->star_rating;
                              @endphp
                              
                              @for($i=0;$i<$stars;$i++)
                                <label for="5-stars" class="star" style="color:gold;">&#9733;</label>
                                @endfor
                            </div>
                        
                        <p style="font-size:14px; line-height:5px;margin-top:5px;">{{$review->comment}}</p>
                        </div>
                        @endforeach
                        @endisset
                        
                    </div>
                    
                    
                    
                </div>
            </div>
             @endauth
            
            
            <div class="panel panel-info ">
                <div class="panel-heading"><strong style="font-size: 22px;font-weight: bold;color: #525252"><i class="fa fa-bus" style="color: #000"> </i> ডেলিভারি এন্ড পেমেন্ট </strong></div>
                <div class="panel-body mobile-padding-zero" style="padding-left: 30px;padding-right: 30px">
                    <div class="col-sm-6">
                        {!! $basic->inside_details !!}
                    </div>
                    <div class="col-sm-6">
                        {!! $basic->outside_details !!}
                    </div>
                </div>
            </div>

            <!--Similar Product-->
            <div class="panel panel-info ">
                <div class="panel-heading">

                    <h4 class="modal-title" id="gridSystemModalLabel" style="font-size: 22px;font-weight: bold;color: #525252">
                        <i class="fa fa-link" style="color: #000"> </i>
                     Related Products
                    </h4>

                </div>
                <div class="panel-body mobile-padding-zero">
                <div class="col-lg-12 col-md-12 col-sm-12 " style="background: #fff;padding: 0px;margin-bottom: 20px; ;border: 3px solid #ECECEC;border-right:0;border-bottom:0">
                    @foreach($related as $product)
                      <div class="col-sm-6 col-xs-6 col-md-4 col-lg-3 col-xl-2 " >
                                <div class="book_card" style="margin-top:30px;">
                                    
                                    
                                    <div class="book  product text-center" style="/* padding-bottom: 0%; */he;height: 100%;" >
                                        <div>
                                            <a href="{{ url('/product') }}/{{ $product->id }}/{{ $product->slug }}"  style="margin-bottom: 20px;/*height: 12vmax; overflow: hidden; */" class="img-hover col-sm-12 padding-zero" href="product/{{ $product->id }}/{{ $product->slug }}"  id="1186" >
                                        @if($product->discount != 0)
                                            <span class="price_off_percentage">off&nbsp; {{ $product->discount }} %</span>
                                            <!--<span class="percentage-span-new" style="top: 45px !important;background-image: url({{ asset('image/flash-deal-percentage.png') }}) !important;"><font class="percentage-amount-new">{{ $product->discount }}</font><font class="percentage-sign-new">%</font><font class="percentage-discount-amount-new">ছাড়</font></span>-->
                                        @endif
                                        <img class=" img-responsive zoomEffect " src="{{ asset('/') }}image/product_image/thumbnail/{{ $product->img1 }}" alt="{{ $product->title }}" style="object-fit: fill;object-position: center;width: 46vmin;margin: 0 auto;height: 80%;">
                                    </a>
                                        </div>
                                        <div style="height: 80%;" >
                                            <h5 class="book_title " style="width:100%;height: 29px;overflow:hidden;"> <strong>{{ $product->title }}</strong> </h5>
                                                 <p class="mb-0">{{ $product->unit }}</p>
                                            
                                            <h5 class="book_price">Price: ৳{{ $product->rprice }}</h5>
                                            
                                            
                                          
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534 !important;/* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star" style=" color:#ffa534 !important;"></i>  
                                                <i class="fa fa-star" style=" color:#ffa534 !important;"></i>  
                                                <i class="fa fa-star" style=" color:#ffa534 !important;"></i>  
                                                <i class="fa fa-star" style=" color:#ffa534 !important;"></i>  
                                            </div>
                                            
                                            
                                            <?php $has_option = App\ProductVariation::select('product_id')->where('product_id',$product->id)->count() ?>
                                            
                                                 <div class="d-flex" style="margin-bottom:10px;">

                                            

                                            <div class="{{$product->id}}add btn" onclick="ProductAddTwoCart({{ $product->id }})" style="width: auto;background: #4287c4 !important;color:#fff;margin: 2px;border-radius: 5px !important;">
                                               Add to Cart
                                            </div>
                                            
                                            <div class="btn" style="width:auto;background: #f57224;color:#fff;border-radius: 5px !important;">
                                                <input type="button"  onclick="buyNow({{ $product->id }})" value="Buy Now" style="background: transparent;border: none;/* margin: 0; *//* padding: 0; */">
                                            </div>
                                            
                                        </div>
                                           
                                        </div>
                                        
                                    </div>    
                                </div>
                            </div>

                      @endforeach
                  </div>
                </div>
            </div>
            <!--Similar Product End-->
        </div>
    </div>
</div>


<script src="{{ asset('/') }}slider-asset/js/jquery.min.js"></script>
<script src="{{ asset('/') }}slider-asset/js/owl.carousel.min2.js"></script>
<script src="{{ asset('/') }}slider-asset/js/zoom.js"></script>

<script>
    $(document).ready(function () {
        //owl carousel
        if ($('.product-category').hasClass('owl-carousel')) {

            $('.owl-carousel').owlCarousel({
                items: 1,
                nav:true,
                dots: true,
                autoplay: false,
                slideBy: 1,
                loop: true

            })
        }
    });
    
   $('.variant').on('change', function () {
       
     var product_id=$('#product_id').val();
     var variation_id=$(this).val();
     var token = '{{ csrf_token() }}';
     
        $.post( "{{ url('/product/variant_price') }}", { _token: token, product_id: product_id, variation_id: variation_id})
        .done(function( data ) {
        data = JSON.parse(data);
        $("#price").text(data);
        });
     
    console.log($(this).val());
});
    
    function IncrementFunction(){
      var quantity = parseInt($("#quantity-value").text())+1;
      $("#quantity-value,#product_buy_item").text(quantity);
    }
    function DecrementFunction(){
      var quantity = parseInt($("#quantity-value").text())-1;
      if(quantity<=0) quantity = 1;
      $("#quantity-value,#product_buy_item").text(quantity);
    }
    
</script>
</section>
@endsection
