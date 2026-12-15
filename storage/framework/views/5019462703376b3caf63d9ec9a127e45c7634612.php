

<?php $__env->startSection('title'); ?>
Categories
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="best_seller_product"  style="background-color: #fff;padding-bottom: 10px" id="main_content_area">


    <div class="container" >

            <div class="row" style="margin-top:20px">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12  mobile-border-of" style="background: #fff;padding: 5px;">
                    <h4 class="cat-title" style="margin-bottom: 7px !important;"> Categories</h4>

                    <div class="col-lg-12 col-md-12 col-sm-12  col-xs-12" style="background: #fff;padding: 0px;margin-bottom: 20px; ;border: 3px solid #ECECEC;border-right:0;border-bottom:0"  >

                          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-sm-2 col-xs-6  product-hover-area" style="padding: 0">
                                <div class="col-sm-12 col-xs-12 padding-zero " style="background-color: #fff;padding: 0px;border-bottom: 3px solid #ECECEC;border-right: 3px solid #ECECEC;">
                                    <?php if($category->icon): ?>
                                        <a  style="padding: 0px;height: 180px;overflow: hidden;" class="img-hover col-sm-12 padding-zero" href="<?php echo e(url('category')); ?>/<?php echo e($category->name); ?>/<?php echo e($category->id); ?>"  id="1186" >
                                            <img class="img-responsive zoomEffect" style="margin: 0 auto;padding:5px; height:150px;" src="<?php echo e(asset('/')); ?>image/banner/<?php echo e($category->icon); ?>" alt="<?php echo e($category->name); ?>">
                                        </a>
                                    <?php else: ?>
                                        <a  style="padding: 0px;height: 180px;overflow: hidden;" class="img-hover col-sm-12 padding-zero" href="<?php echo e(url('category')); ?>/<?php echo e($category->name); ?>/<?php echo e($category->id); ?>"  id="1186" >
                                            <img class="img-responsive zoomEffect" style="margin: 0 auto;padding:5px;height:150px;" src="<?php echo e(asset('/images/No-image1.gif')); ?>" alt="<?php echo e($category->name); ?>">
                                        </a>
                                    <?php endif; ?>
                                    <span id="productName1186" class="col-sm-12 text-center" style="background: #fff;padding: 2px;overflow: hidden;height: 38px;font-size: 12px;display: block;color:#525252;font-weight: bold;">
                                        <?php echo e($category->name); ?>

                                    </span>
                             
                                </div>

                            </div>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>



                </div>


            </div>

    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('front-end.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/front-end/all_category.blade.php ENDPATH**/ ?>