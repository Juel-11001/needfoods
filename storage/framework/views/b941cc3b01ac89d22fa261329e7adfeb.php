

<?php $__env->startSection('title'); ?>
Online Shopping In Bangladesh: Daily Commodities - kidoz.com.bd
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="slider_area" id="slider_area"  style="background-color: #f6f6f6;padding-bottom: 10px;">
    <div class="container mobile-padding-top-0" style="padding: 0px;" >
        <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 " style="padding: 0px">
                    <div id="wrapper">
                        <div class="slider-wrapper theme-default">
                            <div id="carousel-example-generic" class="carousel slide" data-ride="carousel">
                                <!-- Indicators -->
                                <ol class="carousel-indicators" >
                                  <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li data-target="#carousel-example-generic" data-slide-to="<?php echo e($key); ?>" class="<?php if($key==0): ?> active <?php endif; ?>"></li>
                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                 </ol>

                                <!-- Wrapper for slides -->
                                <div class="carousel-inner" role="listbox">
                                      <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="item <?php if($key==0): ?> active <?php endif; ?>">
                                           <a href="#">
                                                <img style="width: 100%;max-height: 480px;" src="<?php echo e($slider->img); ?>" alt="<?php echo e($slider->title); ?>">
                                            </a>
                                        </div>
                                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                    
                    
                    <a href="<?php echo e(url('/categories')); ?>">
                         <div class="title_lines cat-title">All Categories</div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                  
                    
                    
                    
                        <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;padding-top: 15px  " >
                        <div class="slider">
                            <ul class="product-category owl-carousel nav">
                              <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                     <li class="">
                     <div class="tw-hotdeals mydivouter">
                    <a href="<?php echo e(url('category')); ?>/<?php echo e($category->name); ?>/<?php echo e($category->id); ?>">
                        <?php if($category->icon): ?>
                        <img class="category_img" src="<?php echo e(asset('/')); ?>image/banner/<?php echo e($category->icon); ?>" alt="<?php echo e($category->name); ?>" title="<?php echo e($category->name); ?>" style="margin: 0 auto;" />
                        <?php else: ?>
                        <img class="category_img" src="<?php echo e(asset('/images/No-image3.gif')); ?>" alt="<?php echo e($category->name); ?>" style="margin: 0 auto; object-fit: fill;" />
                        <?php endif; ?>
                    </a>
                    <span id="productName1186" class="col-sm-12 text-center" style="background: #fff; padding: 2px; overflow: hidden; height: 38px; font-size: 12px; display: block; color: #525252; font-weight: bold;"><?php echo e($category->name); ?></span>
                </div>
                  </li>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                           </ul>
                        </div>
                    </div>
                </div>
            </div>
            
                

        
        
         <?php if(count($flashSales)): ?>
            <div class="row" style="margin-top:0px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    
                    
                      <a href="<?php echo e(url('/flsahsale')); ?>">
                         <div class="title_lines cat-title">Flash Sale</div>
                          <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                   
                    
                    <!--<a href="<?php echo e(url('/flsahsale')); ?>">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: left;">Flash Sale</h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">



                          <?php $__currentLoopData = $flashSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-sm-6 col-xs-6 col-md-4 col-lg-3 col-xl-2 mobile-border-of" >
                                <div class="book_card" style="margin-top:30px;">
                                    
                                    
                                    <div class="book  product text-center" style="/* padding-bottom: 0%; */he;height: 100%;" >
                                        <div>
                                            <a href="<?php echo e(url('/product')); ?>/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  style="margin-bottom: 20px;/*height: 12vmax; overflow: hidden; */" class="img-hover col-sm-12 padding-zero" href="product/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  id="1186" >
                                        <?php if($product->discount != 0): ?>
                                            <span class="price_off_percentage">off&nbsp; <?php echo e($product->discount); ?> %</span>
                                            <!--<span class="percentage-span-new" style="top: 45px !important;background-image: url(<?php echo e(asset('image/flash-deal-percentage.png')); ?>) !important;"><font class="percentage-amount-new"><?php echo e($product->discount); ?></font><font class="percentage-sign-new">%</font><font class="percentage-discount-amount-new">ছাড়</font></span>-->
                                        <?php endif; ?>
                                        <img class=" img-responsive zoomEffect " src="<?php echo e(asset('/')); ?>image/product_image/thumbnail/<?php echo e($product->img1); ?>" alt="<?php echo e($product->title); ?>" style="object-fit: fill;object-position: center;width: 46vmin;margin: 0 auto;height: 80%;">
                                    </a>
                                        </div>
                                        <div style="height: 80%;" >
                                            <h5 class="book_title " style="width:100%;height: 29px;overflow:hidden;"> <strong><?php echo e($product->title); ?></strong> </h5>
                                    <p class="mb-0"><?php echo e($product->unit); ?></p>
                                            
                                            <h5 class="book_price"> ৳<?php echo e($product->rprice); ?></h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534;/* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                            </div>
                                            
                                            
                                            <?php $has_option = App\ProductVariation::select('product_id')->where('product_id',$product->id)->count() ?>
                                            
                                            
                                         <div class="d-flex" style="margin-bottom:10px;">

                                            

                                            <div class="<?php echo e($product->id); ?>add btn" onclick="ProductAddTwoCart(<?php echo e($product->id); ?>)" style="width: auto;background: #4287c4 !important;color:#fff;margin: 2px;border-radius: 5px !important;">
                                               Add to Cart
                                            </div>
                                            
                                            <div class="btn" style="width:auto;background: #f57224;color:#fff;border-radius: 5px !important;">
                                                <input type="button"  onclick="buyNow(<?php echo e($product->id); ?>)" value="Buy Now" style="background: transparent;border: none;/* margin: 0; *//* padding: 0; */">
                                            </div>
                                            
                                        </div>
                                          
                                        
                                        </div>
                                        
                                    </div>    
                                </div>
                            </div>

                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                </div>

            </div>
        <?php endif; ?>
        
        
        
        
        <?php if($home_options->section_5 && count($trending)): ?>
            <div class="row" style="margin-top: 10px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    
                       <a href="<?php echo e(url('/trending')); ?>">
                         <div class="title_lines cat-title"><?php echo e($home_options->section_name_5); ?></div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                    
                    <!--<a href="<?php echo e(url('/trending')); ?>">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: left;"><?php echo e($home_options->section_name_5); ?></h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">



                          <?php $__currentLoopData = $trending; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-sm-6 col-xs-6 col-md-4 col-lg-3 col-xl-2 mobile-border-of" >
                                <div class="book_card" style="margin-top:30px;">
                                    
                                    
                                    <div class="book  product text-center" style="/* padding-bottom: 0%; */he;height: 100%;" >
                                        <div>
                                            <a href="<?php echo e(url('/product')); ?>/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  style="margin-bottom: 20px;/*height: 12vmax; overflow: hidden; */" class="img-hover col-sm-12 padding-zero" href="product/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  id="1186" >
                                        <?php if($product->discount != 0): ?>
                                            <span class="price_off_percentage">off&nbsp; <?php echo e($product->discount); ?> %</span>
                                            <!--<span class="percentage-span-new" style="top: 45px !important;background-image: url(<?php echo e(asset('image/flash-deal-percentage.png')); ?>) !important;"><font class="percentage-amount-new"><?php echo e($product->discount); ?></font><font class="percentage-sign-new">%</font><font class="percentage-discount-amount-new">ছাড়</font></span>-->
                                        <?php endif; ?>
                                        <img class=" img-responsive zoomEffect " src="<?php echo e(asset('/')); ?>image/product_image/thumbnail/<?php echo e($product->img1); ?>" alt="<?php echo e($product->title); ?>" style="object-fit: fill;object-position: center;width: 46vmin;margin: 0 auto;height: 80%;">
                                    </a>
                                        </div>
                                        <div style="height: 80%;" >
                                            <h5 class="book_title " style="width:100%;height: 29px;overflow:hidden;"> <strong><?php echo e($product->title); ?></strong> </h5>
                                        <p class="mb-0"><?php echo e($product->unit); ?></p>
                                            
                                            <h5 class="book_price"> ৳<?php echo e($product->rprice); ?></h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534;/* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                            </div>
                                            
                                            
                                            <?php $has_option = App\ProductVariation::select('product_id')->where('product_id',$product->id)->count() ?>
                                            
                                                 <div class="d-flex" style="margin-bottom:10px;">

                                            

                                            <div class="<?php echo e($product->id); ?>add btn" onclick="ProductAddTwoCart(<?php echo e($product->id); ?>)" style="width: auto;background: #4287c4 !important;color:#fff;margin: 2px;border-radius: 5px !important;">
                                               Add to Cart
                                            </div>
                                            
                                            <div class="btn" style="width:auto;background: #f57224;color:#fff;border-radius: 5px !important;">
                                                <input type="button"  onclick="buyNow(<?php echo e($product->id); ?>)" value="Buy Now" style="background: transparent;border: none;/* margin: 0; *//* padding: 0; */">
                                            </div>
                                            
                                        </div>
                                         
                                        </div>
                                        
                                    </div>    
                                </div>
                            </div>

                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                </div>

            </div>
        <?php endif; ?>
        
        

        <?php if($home_options->section_1 && count($latest_products)): ?>
            <div class="row" style="margin-top: 10px;">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    
                    
                      <a href="<?php echo e(url('/latest')); ?>">
                         <div class="title_lines cat-title"><?php echo e($home_options->section_name_1); ?></div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                    
                    <!--<a href="<?php echo e(url('/latest')); ?>">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important; padding: 6px;float: left;"><?php echo e($home_options->section_name_1); ?></h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">



                          <?php $__currentLoopData = $latest_products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-sm-6 col-xs-6 col-md-4 col-lg-3 col-xl-2 " >
                                <div class="book_card" style="margin-top:30px;">
                                    
                                    
                                    <div class="book  product text-center" style="/* padding-bottom: 0%; */he;height: 100%;" >
                                        <div>
                                            <a href="<?php echo e(url('/product')); ?>/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  style="margin-bottom: 20px;/*height: 12vmax; overflow: hidden; */" class="img-hover col-sm-12 padding-zero" href="product/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  id="1186" >
                                        <?php if($product->discount != 0): ?>
                                            <span class="price_off_percentage">off&nbsp; <?php echo e($product->discount); ?> %</span>
                                            <!--<span class="percentage-span-new" style="top: 45px !important;background-image: url(<?php echo e(asset('image/flash-deal-percentage.png')); ?>) !important;"><font class="percentage-amount-new"><?php echo e($product->discount); ?></font><font class="percentage-sign-new">%</font><font class="percentage-discount-amount-new">ছাড়</font></span>-->
                                        <?php endif; ?>
                                        <img class=" img-responsive zoomEffect " src="<?php echo e(asset('/')); ?>image/product_image/thumbnail/<?php echo e($product->img1); ?>" alt="<?php echo e($product->title); ?>" style="object-fit: fill;object-position: center;width: 46vmin;margin: 0 auto;height: 80%;">
                                    </a>
                                        </div>
                                        <div style="height: 80%;" >
                                            <h5 class="book_title " style="width:100%;height: 29px;overflow:hidden;"> <strong><?php echo e($product->title); ?></strong> </h5>
                             <p class="mb-0"><?php echo e($product->unit); ?></p>
                                            
                                            <h5 class="book_price"> ৳<?php echo e($product->rprice); ?></h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534;/* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                            </div>
                                            
                                            
                                            <?php $has_option = App\ProductVariation::select('product_id')->where('product_id',$product->id)->count() ?>
                                            
                                                 <div class="d-flex" style="margin-bottom:10px;">

                                            

                                            <div class="<?php echo e($product->id); ?>add btn" onclick="ProductAddTwoCart(<?php echo e($product->id); ?>)" style="width: auto;background: #4287c4 !important;color:#fff;margin: 2px;border-radius: 5px !important;">
                                               Add to Cart
                                            </div>
                                            
                                            <div class="btn" style="width:auto;background: #f57224;color:#fff;border-radius: 5px !important;">
                                                <input type="button"  onclick="buyNow(<?php echo e($product->id); ?>)" value="Buy Now" style="background: transparent;border: none;/* margin: 0; *//* padding: 0; */">
                                            </div>
                                            
                                        </div>
                                            
                                          
                                        </div>
                                        
                                    </div>  
                                    
                                    
                                    
                                </div>
                            </div>

                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                </div>

            </div>
        <?php endif; ?>

        

        <?php if($home_options->section_2 && count($products_2)): ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    <?php
                        $ctg = App\Category::where('sts','=',1)->where('id',$home_options->section_ctg_2)->first();
                    ?>
                    
                    
                     <a href="<?php echo e(url('category')); ?>/<?php echo e($ctg->name); ?>/<?php echo e($ctg->id); ?>">
                         <div class="title_lines cat-title"><?php echo e($home_options->section_name_2); ?></div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                    
                    <!--<a href="<?php echo e(url('category')); ?>/<?php echo e($ctg->name); ?>/<?php echo e($ctg->id); ?>">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important;  padding: 6px;float: left;"><?php echo e($home_options->section_name_2); ?></h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->


                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">


                        <?php $__currentLoopData = $products_2; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        
                            <div class="col-sm-6 col-xs-6 col-md-4 col-lg-3 col-xl-2 " >
                                <div class="book_card" style="margin-top:30px;">
                                    
                                    
                                    <div class="book  product text-center" style="/* padding-bottom: 0%; */he;height: 100%;" >
                                        <div>
                                            <a href="<?php echo e(url('/product')); ?>/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  style="margin-bottom: 20px;/*height: 12vmax; overflow: hidden; */" class="img-hover col-sm-12 padding-zero" href="product/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  id="1186" >
                                        <?php if($product->discount != 0): ?>
                                            <span class="price_off_percentage">off&nbsp; <?php echo e($product->discount); ?> %</span>
                                            <!--<span class="percentage-span-new" style="top: 45px !important;background-image: url(<?php echo e(asset('image/flash-deal-percentage.png')); ?>) !important;"><font class="percentage-amount-new"><?php echo e($product->discount); ?></font><font class="percentage-sign-new">%</font><font class="percentage-discount-amount-new">ছাড়</font></span>-->
                                        <?php endif; ?>
                                        <img class=" img-responsive zoomEffect " src="<?php echo e(asset('/')); ?>image/product_image/thumbnail/<?php echo e($product->img1); ?>" alt="<?php echo e($product->title); ?>" style="object-fit: fill;object-position: center;width: 46vmin;margin: 0 auto;height: 80%;">
                                    </a>
                                        </div>
                                        <div style="height: 80%;" >
                                            <h5 class="book_title " style="width:100%;height: 29px;overflow:hidden;"> <strong><?php echo e($product->title); ?></strong> </h5>
                            <p class="mb-0"><?php echo e($product->unit); ?></p>
                                            
                                            <h5 class="book_price"> ৳<?php echo e($product->rprice); ?></h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534;/* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                            </div>
                                            
                                            
                                            <?php $has_option = App\ProductVariation::select('product_id')->where('product_id',$product->id)->count() ?>
                                            
                                                 <div class="d-flex" style="margin-bottom:10px;">

                                            

                                            <div class="<?php echo e($product->id); ?>add btn" onclick="ProductAddTwoCart(<?php echo e($product->id); ?>)" style="width: auto;background: #4287c4 !important;color:#fff;margin: 2px;border-radius: 5px !important;">
                                               Add to Cart
                                            </div>
                                            
                                            <div class="btn" style="width:auto;background: #f57224;color:#fff;border-radius: 5px !important;">
                                                <input type="button"  onclick="buyNow(<?php echo e($product->id); ?>)" value="Buy Now" style="background: transparent;border: none;/* margin: 0; *//* padding: 0; */">
                                            </div>
                                            
                                        </div>
                                            
                                        </div>
                                        
                                    </div>    
                                </div>
                            </div>
                            
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                </div>

            </div>
        <?php endif; ?>

        

        <?php if($home_options->section_3 && count($products_3)): ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    <?php
                        $ctg = App\Category::where('sts','=',1)->where('id',$home_options->section_ctg_3)->first();
                    ?>
                    
                    
                 <a href="<?php echo e(url('category')); ?>/<?php echo e($ctg->name); ?>/<?php echo e($ctg->id); ?>">
                         <div class="title_lines cat-title"><?php echo e($home_options->section_name_3); ?></div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                    
                    <!--<a href="<?php echo e(url('category')); ?>/<?php echo e($ctg->name); ?>/<?php echo e($ctg->id); ?>">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: left;"><?php echo e($home_options->section_name_3); ?></h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">

                        <?php $__currentLoopData = $products_3; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-sm-6 col-xs-6 col-md-4 col-lg-3 col-xl-2 " >
                                <div class="book_card" style="margin-top:30px;">
                                    
                                    
                                    <div class="book  product text-center" style="/* padding-bottom: 0%; */he;height: 100%;" >
                                        <div>
                                            <a href="<?php echo e(url('/product')); ?>/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  style="margin-bottom: 20px;/*height: 12vmax; overflow: hidden; */" class="img-hover col-sm-12 padding-zero" href="product/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  id="1186" >
                                        <?php if($product->discount != 0): ?>
                                            <span class="price_off_percentage">off&nbsp; <?php echo e($product->discount); ?> %</span>
                                            <!--<span class="percentage-span-new" style="top: 45px !important;background-image: url(<?php echo e(asset('image/flash-deal-percentage.png')); ?>) !important;"><font class="percentage-amount-new"><?php echo e($product->discount); ?></font><font class="percentage-sign-new">%</font><font class="percentage-discount-amount-new">ছাড়</font></span>-->
                                        <?php endif; ?>
                                        <img class=" img-responsive zoomEffect " src="<?php echo e(asset('/')); ?>image/product_image/thumbnail/<?php echo e($product->img1); ?>" alt="<?php echo e($product->title); ?>" style="object-fit: fill;object-position: center;width: 46vmin;margin: 0 auto;height: 80%;">
                                    </a>
                                        </div>
                                        <div style="height: 80%;" >
                                            <h5 class="book_title " style="width:100%;height: 29px;overflow:hidden;"> <strong><?php echo e($product->title); ?></strong> </h5>
                             <p class="mb-0"><?php echo e($product->unit); ?></p>
                                            <h5 class="book_price"> ৳<?php echo e($product->rprice); ?></h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534;/* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                            </div>
                                            
                                            
                                            <?php $has_option = App\ProductVariation::select('product_id')->where('product_id',$product->id)->count() ?>
                                            
                                                 <div class="d-flex" style="margin-bottom:10px;">

                                            

                                            <div class="<?php echo e($product->id); ?>add btn" onclick="ProductAddTwoCart(<?php echo e($product->id); ?>)" style="width: auto;background: #4287c4 !important;color:#fff;margin: 2px;border-radius: 5px !important;">
                                               Add to Cart
                                            </div>
                                            
                                            <div class="btn" style="width:auto;background: #f57224;color:#fff;border-radius: 5px !important;">
                                                <input type="button"  onclick="buyNow(<?php echo e($product->id); ?>)" value="Buy Now" style="background: transparent;border: none;/* margin: 0; *//* padding: 0; */">
                                            </div>
                                            
                                        </div>
                                    
                                        </div>
                                        
                                    </div>    
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        

        <?php if($home_options->section_4 && count($products_4)): ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    <?php
                        $ctg = App\Category::where('sts','=',1)->where('id',$home_options->section_ctg_4)->first();
                    ?>
                    
                    <a href="<?php echo e(url('category')); ?>/<?php echo e($ctg->name); ?>/<?php echo e($ctg->id); ?>">
                         <div class="title_lines cat-title"><?php echo e($home_options->section_name_4); ?></div>
                         <h4 class="cat-title" style="margin-top: -60px !important;padding: 6px;float: right;">See all</h4>
                    </a>
                    
                    <!--<a href="<?php echo e(url('category')); ?>/<?php echo e($ctg->name); ?>/<?php echo e($ctg->id); ?>">-->
                    <!--    <h3 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: left;"><?php echo e($home_options->section_name_4); ?></h3>-->
                    <!--    <h4 class="cat-title" style="margin-bottom: -3px !important;padding: 6px;float: right;">See all</h4>-->
                    <!--</a>-->

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;/*border-top: 3px solid #4287c4;*/border-right:0;border-bottom:0;"  id="Product_Ajax">

                        <?php $__currentLoopData = $products_4; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-sm-6 col-xs-6 col-md-4 col-lg-3 col-xl-2 " >
                                <div class="book_card" style="margin-top:30px;">
                                    
                                    
                                    <div class="book  product text-center" style="/* padding-bottom: 0%; */he;height: 100%;" >
                                        <div>
                                            <a href="<?php echo e(url('/product')); ?>/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  style="margin-bottom: 20px;/*height: 12vmax; overflow: hidden; */" class="img-hover col-sm-12 padding-zero" href="product/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  id="1186" >
                                        <?php if($product->discount != 0): ?>
                                            <span class="price_off_percentage">off&nbsp; <?php echo e($product->discount); ?> %</span>
                                            <!--<span class="percentage-span-new" style="top: 45px !important;background-image: url(<?php echo e(asset('image/flash-deal-percentage.png')); ?>) !important;"><font class="percentage-amount-new"><?php echo e($product->discount); ?></font><font class="percentage-sign-new">%</font><font class="percentage-discount-amount-new">ছাড়</font></span>-->
                                        <?php endif; ?>
                                        <img class=" img-responsive zoomEffect " src="<?php echo e(asset('/')); ?>image/product_image/thumbnail/<?php echo e($product->img1); ?>" alt="<?php echo e($product->title); ?>" style="object-fit: fill;object-position: center;width: 46vmin;margin: 0 auto;height: 80%;">
                                    </a>
                                        </div>
                                        <div style="height: 80%;" >
                                            <h5 class="book_title " style="width:100%;height: 29px;overflow:hidden;"> <strong><?php echo e($product->title); ?></strong> </h5>
                                            
                             <p class="mb-0"><?php echo e($product->unit); ?></p>
                                            
                                            <h5 class="book_price"> ৳<?php echo e($product->rprice); ?></h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534; /* height: 67vh; */padding-bottom: 15px;">
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                                <i class="fa fa-star"></i>  
                                            </div>
                                            
                                            
                                            <?php $has_option = App\ProductVariation::select('product_id')->where('product_id',$product->id)->count() ?>
                                            
                                            
                                                 <div class="d-flex" style="margin-bottom:10px;">

                                            

                                            <div class="<?php echo e($product->id); ?>add btn" onclick="ProductAddTwoCart(<?php echo e($product->id); ?>)" style="width: auto;background: #4287c4 !important;color:#fff;margin: 2px;border-radius: 5px !important;">
                                               Add to Cart
                                            </div>
                                            
                                            <div class="btn" style="width:auto;background: #f57224;color:#fff;border-radius: 5px !important;">
                                                <input type="button"  onclick="buyNow(<?php echo e($product->id); ?>)" value="Buy Now" style="background: transparent;border: none;/* margin: 0; *//* padding: 0; */">
                                            </div>
                                            
                                        </div>
                                          
                                        </div>
                                        
                                    </div>    
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        
        
             <div class="row" style="margin-top:20px">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    
                    <a href="#">
                         <div class="title_lines cat-title">Testimonial</div>
                    </a>
                  
                    
                        <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;padding-top: 15px  " >
                        <div class="slider">
                            <div class="testimonial owl-carousel">
                              <?php $__currentLoopData = $yvideos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                             <div class="card col">
                              <!--<img class="card-img-top" src="<?php echo e(asset('/images/No-image3.gif')); ?>" alt="Card image cap">-->
                              <div class="card-body">
                                <iframe style="width:100%" height="230" src="<?php echo e($video->link); ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                           
                              </div>
                            </div>
                              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
            
        
        

    </div>
    <script src="<?php echo e(asset('/')); ?>slider-asset/js/jquery.min.js"></script>
    <script src="<?php echo e(asset('/')); ?>slider-asset/js/owl.carousel.min.js"></script>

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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front-end.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/agent47/Sites/needfoods/resources/views/front-end/home.blade.php ENDPATH**/ ?>