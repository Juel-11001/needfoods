@extends('front-end.master')

@section('title')
Categories
@endsection

@section('content')

<section class="best_seller_product"  style="background-color: #fff;padding-bottom: 10px" id="main_content_area">


    <div class="container" >

            <div class="row" style="margin-top:20px">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    <h4 class="cat-title" style="margin-bottom: 7px !important;"> Categories</h4>

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px; ;border: 3px solid #ECECEC;border-right:0;border-bottom:0"  >

                          @foreach($categories as $category)
                            <div class="col-sm-2 col-xs-6  product-hover-area" style="padding: 0">
                                <div class="col-sm-12 col-xs-12 padding-zero " style="background-color: #fff;padding: 0px;border-bottom: 3px solid #ECECEC;border-right: 3px solid #ECECEC;">
                                    @if($category->icon)
                                        <a  style="padding: 0px;height: 180px;overflow: hidden;" class="img-hover col-sm-12 padding-zero" href="{{ url('category') }}/{{ $category->name }}/{{ $category->id }}"  id="1186" >
                                            <img class="img-responsive zoomEffect" style="margin: 0 auto;padding:5px; height:150px;" src="{{ asset('/') }}image/banner/{{ $category->icon }}" alt="{{ $category->name }}">
                                        </a>
                                    @else
                                        <a  style="padding: 0px;height: 180px;overflow: hidden;" class="img-hover col-sm-12 padding-zero" href="{{ url('category') }}/{{ $category->name }}/{{ $category->id }}"  id="1186" >
                                            <img class="img-responsive zoomEffect" style="margin: 0 auto;padding:5px;height:150px;" src="{{ asset('/images/No-image1.gif') }}" alt="{{ $category->name }}">
                                        </a>
                                    @endif
                                    <span id="productName1186" class="col-sm-12 text-center" style="background: #fff;padding: 2px;overflow: hidden;height: 38px;font-size: 12px;display: block;color:#525252;font-weight: bold;">
                                        {{ $category->name }}
                                    </span>
                             
                                </div>

                            </div>
                          @endforeach
                    </div>



                </div>


            </div>

    </div>
</section>

@endsection
