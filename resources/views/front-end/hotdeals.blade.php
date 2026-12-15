@extends('front-end.master')

@section('title')
Hot Deals
@endsection

@section('content')

<section class="best_seller_product"  style="background-color: #fff;padding-bottom: 10px" id="main_content_area">


    <div class="container" >

            <div class="row" style="margin-top:20px">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    <h4 class="cat-title" style="margin-bottom: 7px !important;"> <a href="#"><img src="{{ asset('/') }}image/hot-eg-logo.gif"></a></h4>

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px; ;border: 3px solid #ECECEC;border-right:0;border-bottom:0"  id="Product_Ajax">

                          @foreach($products as $product)
                            <div class="col-sm-2 col-xs-6  product-hover-area" style="padding: 0">
                                <div class="col-sm-12 col-xs-12 padding-zero " style="background-color: #fff;padding: 0px;border-bottom: 3px solid #ECECEC;border-right: 3px solid #ECECEC;">
                                    @php
                                        if($product->rprice){
                                          $off = round((($product->rprice - $product->sprice)/$product->sprice)*100);
                                        }
                                    @endphp
                                    @if($off != 0)
                                        <span class="percentage-span-new" style="bottom: 124px !important;background-image: url({{ asset('image/flash-deal-percentage.png') }}) !important;"><font class="percentage-amount-new">{{ $off }}</font><font class="percentage-sign-new">%</font><font class="percentage-discount-amount-new">ছাড়</font></span>
                                    @endif
                                    <a  style="padding: 0px;height: 180px;overflow: hidden;" class="img-hover col-sm-12 padding-zero" href="{{ url('product') }}/{{ $product->id }}/{{ $product->slug }}"  id="1186" >
                                        <img class="img-responsive zoomEffect" style="margin: 0 auto;padding:5px" src="{{ asset('/') }}image/product_image/thumbnail/{{ $product->img1 }}" alt="{{ $product->title }}">
                                    </a>


                                    <span id="productPrice1186" class="col-sm-12  col-xs-12 text-center" style="background: #fff;padding: 0;display: block;line-height:18px;color: #D2691E;font-size: 14px;font-weight: bold;height: 38px">

                                         @if($product->rprice > $product->sprice)<del style="color:#b8b8b8;font-size:14px">৳{{ $product->rprice }}</del> @endif <br><label style="color:green;font-size: 20px;"> ৳ {{ $product->sprice }}</label>

                                    </span>

                                    <span id="productName1186" class="col-sm-12 text-center" style="background: #fff;padding: 2px;overflow: hidden;height: 38px;font-size: 12px;display: block;color:#525252;font-weight: bold;
                                          ">{{ $product->title }}</span>
                                    <!--
                                    <?php $has_option = App\ProductVariation::select('product_id')->where('product_id',$product->id)->count() ?>
                                    @if($has_option)
                                        <div class="btn col-xs-10 col-sm-10 col-md-10" style="background:#980647;color:#fff;font-size: 15px;margin:0 13px 12px;">
                                            <a href="{{url('/product')}}/{{ $product->id }}/{{ $product->slug }}" style="color:white;">Select Option</a>
                                        </div>
                                    @else
                                        <div class="{{$product->id}}add btn col-xs-10 col-sm-10 col-md-10" onclick="ProductAddTwoCart({{ $product->id }})" style="background:#980647;color:#fff;font-size: 15px;margin:0 13px 12px;">
                                            Add to Cart
                                        </div>
                                    @endif
                                    -->

                                </div>

                            </div>
                          @endforeach
                    </div>

                    <div class="col-md-12">
                      {{ $products->links() }}
                    </div>


                </div>


            </div>

    </div>
</section>

@endsection
