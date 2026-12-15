

<?php $__env->startSection('title'); ?>
<?php echo e($category->name); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="best_seller_product"  style="background-color: #fff;padding-bottom: 10px" id="main_content_area">


    <div class="container" >

            <div class="row" style="margin-top:0px">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    
                    <?php if($category->photo != NUll): ?>
                     <div><img src="https://kidoz.com.bd/image/banner/<?php echo e($category->photo); ?>" width="100%"  class="img-fluid" style="max-height:350px;"> </div>  </br>
                    <?php endif; ?>
                   
                    <a href="<?php echo e(url('/latest')); ?>">
                        <h4 class="cat-title" style="margin-bottom: -3px !important;background: #f57224;color: #fff !important;padding: 6px;float: left;">
                            <i style="color:#fff;font-size: 24px" class="fa fa-cart-arrow-down"></i>
                            <?php echo e($category->name); ?>

                        </h4>
                    </a>
                    
                    <div class="panel-body" style="padding: 0;">
                        <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px;border-top: 3px solid #f57224;border-right:0;border-bottom:0;"  id="Product_Ajax">
                            <?php if($products->count() >0 ): ?>
                                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                
                                
                                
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
                                            
                                            <h5 class="book_price">৳<?php echo e($product->rprice); ?></h5>
                                            
                                            
                                            <div class="d-flex-inline star" style=" color:#ffa534;/* height: 67vh; */padding-bottom: 15px;">
                                               <i class="fa fa-star" style=" color:#ffa534 !important;"></i>  
                                                <i class="fa fa-star" style=" color:#ffa534 !important;"></i>  
                                                <i class="fa fa-star" style=" color:#ffa534 !important;"></i>  
                                                <i class="fa fa-star" style=" color:#ffa534 !important;"></i>  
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
                          <?php else: ?>
                            <h3 style="padding:20px;text-align:center;">No items found!!</h3>
                          <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-12">
                      <?php echo e($products->links()); ?>

                    </div>


                </div>


            </div>

    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('front-end.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/front-end/itemsbyctg.blade.php ENDPATH**/ ?>