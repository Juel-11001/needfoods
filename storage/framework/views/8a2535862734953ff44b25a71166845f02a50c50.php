
<div class="container" style="padding-right:0px">
    <div class="row">

        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mobile-padding-left-15px">
          <!--Similar Product-->
            <div class="panel panel-info ">
                <div class="panel-heading">

                    <h4 class="modal-title" id="gridSystemModalLabel" style="font-size: 22px;font-weight: bold;color: #525252">
                        <i style="color:#3B5998;font-size: 24px" class="fa fa-cart-arrow-down"></i>
                        SEARCH RESULTS
                    </h4>

                </div>
                <div class="panel-body mobile-padding-zero">
                <div class="col-lg-12 col-md-12 col-sm-12 " style="background: #fff;padding: 0px;margin-bottom: 20px; ;border: 3px solid #ECECEC;border-right:0;border-bottom:0">
                  <?php if(count($products)>0): ?>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    
                       
                                  <div class="col-sm-6 col-xs-6 col-md-4 col-lg-3 col-xl-2 " >
                                <div class="book_card" style="margin-top:30px;">
                                    
                                    
                                    <div class="book  product text-center" style="/* padding-bottom: 0%; */he;height: 100%;" >
                                        <div>
                                            <a href="<?php echo e(url('/product')); ?>/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  style="margin-bottom: 20px;/*height: 12vmax; overflow: hidden; */" class="img-hover col-sm-12 padding-zero" href="product/<?php echo e($product->id); ?>/<?php echo e($product->slug); ?>"  id="1186" >
                                        <?php if($product->discount != 0): ?>
                                            <span class="price_off_percentage">off&nbsp; <?php echo e($product->discount); ?> %</span>
                                           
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
            </div>
            <!--Similar Product End-->
        </div>
    </div>
</div>
<?php /**PATH /home/needdwfr/public_html/resources/views/front-end/searchproduct.blade.php ENDPATH**/ ?>