@extends('front-end.master')

@section('title')
Online Shopping In Bangladesh: Daily Commodities - kidoz.com.bd
@endsection

@section('content')

<section class="slider_area" id="slider_area"  style="background-color: #f6f6f6;padding-bottom: 10px;">
    <div class="container mobile-padding-top-0" style="padding: 0px;" >
        <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 " style="padding: 0px">
                    <div id="wrapper">
                        <div class="slider-wrapper theme-default">
                            <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                                <!-- Indicators -->
                                <ol class="carousel-indicators" >
                                  @foreach($sliders as $key => $slider)
                                    <li data-target="#carousel-example-generic" data-slide-to="{{$key}}" class="@if($key==0) active @endif"></li>
                                  @endforeach
                                 </ol>

                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox">
                                      @foreach($sliders as $key => $slider)
                                        <div class="item @if($key==0) active @endif">
                                           <a href="#">
                                                <img style="width: 100%;max-height: 480px;" src="{{$slider->img}}" alt="{{$slider->title}}">
                                            </a>
                                        </div>
                                      @endforeach
                                </div>

                                <!-- Controls -->
                                <a class="left carousel-control" href="#carousel-example-generic" role="button" data-slide="prev">
                                    <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
                                    <span class="sr-only">Previous</span>
                                </a>
                                <a class="right carousel-control" href="#carousel-example-generic" role="button" data-slide="next">
                                    <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
                                    <span class="sr-only">Next</span>
                                </a>
                                
                            </div>
                        </div>
                    </div>
                </div>


        </div>
    </div>

</section>

<!--content area start-->

<section class="best_seller_product"  style="background-color: #fff;padding-bottom: 10px" id="main_content_area">


    <div class="container">
                
                
            <div class="row" style="margin-top:20px">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    
                    
                    <a href="{{url('/categories')}}">
                         <div class="title_lines cat-title">All Categories</div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                  
                    
                    
                    
                        <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;padding-top: 15px  " >
                        <div class="slider">
                            <ul class="product-category owl-carousel nav">
                              @foreach($categories as $category)
                     <li class="">
                     <div class="tw-hotdeals mydivouter">
                    <a href="{{ url('category') }}/{{ $category->name }}/{{ $category->id }}">
                        @if($category->icon)
                        <img class="category_img" src="{{ asset('/') }}image/banner/{{ $category->icon }}" alt="{{ $category->name }}" title="{{ $category->name }}" style="margin: 0 auto;" />
                        @else
                        <img class="category_img" src="{{ asset('/images/No-image3.gif') }}" alt="{{ $category->name }}" style="margin: 0 auto; object-fit: fill;" />
                        @endif
                    </a>
                    <span id="productName1186" class="col-sm-12 text-center" style="background: #fff; padding: 2px; overflow: hidden; height: 38px; font-size: 12px; display: block; color: #525252; font-weight: bold;">{{ $category->name }}</span>
                </div>
                  </li>
                              @endforeach
                           </ul>
                        </div>
                    </div>
                </div>
            </div>
            
                

        
        
         @if(count($flashSales))
            <div class="row" style="margin-top:0px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    
                    
                      <a href="{{url('/flsahsale')}}">
                         <div class="title_lines cat-title">Flash Sale</div>
                          <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                   
                    
                    <!--<a href="{{url('/flsahsale')}}">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: left;">Flash Sale</h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">



                          @foreach($flashSales as $product)
                            <div class="col-sm-6 col-xs-6 col-md-4 col-lg-3 col-xl-2 mobile-border-of" >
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
                                            
                                            <h5 class="book_price"> ৳{{ $product->rprice }}</h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534;/* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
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
        @endif
        
        
        
        
        @if($home_options->section_5 && count($trending))
            <div class="row" style="margin-top: 10px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    
                       <a href="{{url('/trending')}}">
                         <div class="title_lines cat-title">{{$home_options->section_name_5}}</div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                    
                    <!--<a href="{{url('/trending')}}">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: left;">{{$home_options->section_name_5}}</h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">



                          @foreach($trending as $product)
                            <div class="col-sm-6 col-xs-6 col-md-4 col-lg-3 col-xl-2 mobile-border-of" >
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
                                            
                                            <h5 class="book_price"> ৳{{ $product->rprice }}</h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534;/* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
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
        @endif
        
        

        @if($home_options->section_1 && count($latest_products))
            <div class="row" style="margin-top: 10px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    
                    
                      <a href="{{url('/latest')}}">
                         <div class="title_lines cat-title">{{$home_options->section_name_1}}</div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                    
                    <!--<a href="{{url('/latest')}}">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important; padding: 6px;float: left;">{{$home_options->section_name_1}}</h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">



                          @foreach($latest_products as $product)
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
                                            
                                            <h5 class="book_price"> ৳{{ $product->rprice }}</h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534;/* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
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
        @endif

        {{-- section 1 ends --}}

        @if($home_options->section_2 && count($products_2))
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    @php
                        $ctg = App\Category::where('sts','=',1)->where('id',$home_options->section_ctg_2)->first();
                    @endphp
                    
                    
                     <a href="{{url('category')}}/{{$ctg->name}}/{{$ctg->id}}">
                         <div class="title_lines cat-title">{{$home_options->section_name_2}}</div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                    
                    <!--<a href="{{url('category')}}/{{$ctg->name}}/{{$ctg->id}}">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important;  padding: 6px;float: left;">{{$home_options->section_name_2}}</h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->


                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">


                        @foreach($products_2 as $product)
                        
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
                                            
                                            <h5 class="book_price"> ৳{{ $product->rprice }}</h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534;/* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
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
        @endif

        {{-- section 2 ends --}}

        @if($home_options->section_3 && count($products_3))
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    @php
                        $ctg = App\Category::where('sts','=',1)->where('id',$home_options->section_ctg_3)->first();
                    @endphp
                    
                    
                 <a href="{{url('category')}}/{{$ctg->name}}/{{$ctg->id}}">
                         <div class="title_lines cat-title">{{$home_options->section_name_3}}</div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                    
                    <!--<a href="{{url('category')}}/{{$ctg->name}}/{{$ctg->id}}">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: left;">{{$home_options->section_name_3}}</h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">

                        @foreach($products_3 as $product)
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
                                            <h5 class="book_price"> ৳{{ $product->rprice }}</h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534;/* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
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
        @endif

        {{-- section 3 ends --}}

        @if($home_options->section_4 && count($products_4))
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    @php
                        $ctg = App\Category::where('sts','=',1)->where('id',$home_options->section_ctg_4)->first();
                    @endphp
                    
                    <a href="{{url('category')}}/{{$ctg->name}}/{{$ctg->id}}">
                         <div class="title_lines cat-title">{{$home_options->section_name_4}}</div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                    
                    <!--<a href="{{url('category')}}/{{$ctg->name}}/{{$ctg->id}}">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: left;">{{$home_options->section_name_4}}</h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">

                        @foreach($products_4 as $product)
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
                                            
                                            <h5 class="book_price"> ৳{{ $product->rprice }}</h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534; /* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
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
        @endif
        
        {{-- testimonial section --}}
        
             <div class="row" style="margin-top:20px">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    
                    <a href="#">
                         <div class="title_lines cat-title">Testimonial</div>
                    </a>
                  
                    
                        <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;padding-top: 15px  " >
                        <div class="slider">
                            <div class="testimonial owl-carousel">
                              @foreach($yvideos as $video)
                             <div class="card col">
                              <!--<img class="card-img-top" src="{{ asset('/images/No-image3.gif') }}" alt="Card image cap">-->
                              <div class="card-body">
                                <iframe style="width:100%" height="230" src="{{$video->link}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                           
                              </div>
                            </div>
                              @endforeach
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            
        
        

    </div>
    <script src="{{ asset('/') }}slider-asset/js/jquery.min.js"></script>
    <script src="{{ asset('/') }}slider-asset/js/owl.carousel.min.js"></script>

    <script>
   $(document).ready(function () {

    if ($('.product-category').hasClass('owl-carousel')) {
        $('.product-category.owl-carousel').owlCarousel({
            loop: true,
            items: 7,
            margin: 10,
            nav: true,
            dots: false,
            autoplay: true,
            slideBy: 5,
            autoplayHoverPause: true,
            rewind: true,
           responsive: {
    0: { items: 5 },
    760: { items: 8 },
    960: { items: 8 },
    1170: { items: 8 }
}
        });
    }

    if ($('.testimonial').hasClass('owl-carousel')) {
        $('.testimonial.owl-carousel').owlCarousel({
            loop: true,
            items: 3,
            margin: 20,
            nav: true,
            dots: false,
            autoplay: true,
            slideBy: 3,
            autoplayHoverPause: true,
            rewind: true,
            responsive: {
                0: { items: 1 },
                760: { items: 2 },
                960: { items: 3 },
                1170: { items: 3 }
            }
        });
    }
});

    </script>
 
</section>
@endsection
