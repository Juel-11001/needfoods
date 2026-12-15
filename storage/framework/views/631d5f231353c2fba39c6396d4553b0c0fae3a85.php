

<?php $__env->startSection('title'); ?>
<?php echo e($page->title); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="best_seller_product" style="background-color: #fff;padding-bottom: 10px" id="main_content_area">

    <div class="container" style="padding-right:0px">
        <div class="row">

            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="padding-left: 0px">
                <div class="panel panel-success">
                    <div class="panel-heading"><strong style="font-size: 22px;color: #3c763d"><i class="fa fa-info-circle" style="color: #3c763d"> </i> <?php echo e($page->title); ?> </strong></div>
                    <div class="panel-body" style="padding-left: 30px;padding-right: 30px">
                        <?php echo $page->description; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('front-end.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/front-end/page.blade.php ENDPATH**/ ?>