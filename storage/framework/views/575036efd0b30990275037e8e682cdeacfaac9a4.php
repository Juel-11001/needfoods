

<?php $__env->startSection('title'); ?>
Order Confirmation
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<section class="best_seller_product" style="background-color: #fff;padding-bottom: 10px" id="main_content_area">
    <section class="details_section">
      <div class="container" style="padding-right: 0  !important;;">
        <div class="row" style="margin-right: 0">
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12 col-sm-offset-2  col-md-offset-2  col-xl-offset-2" style="padding-left: 5px;padding-right: 5px; ">
                    <div class="btn btn-success" style="width: 100%; margin-bottom: 10px;border-radius: 5px;font-size: 18px;font-weight: bold;">Thank You. Your order has been received.</div>
                    <div class="panel panel-info">
                        <div class="panel-heading"><strong style="font-size: 16px;color: #000;"> Order Information  </strong></div>
                        <div class="panel-body " style="padding: 0">
                            <table class="table table-bordered" style="margin-top: 0px;margin-bottom: 0px;">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody id="CustomerOrderData">
                                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr style="cursor: pointer">
                                            <td>
                                                <img style="width: 60px;float:left;margin-right:10px;" class="img-responsive" src="<?php echo e(asset('/')); ?>image/product_image/<?php echo e($product->img1); ?>">
                                                <?php echo e($product->title); ?><?php echo e($product->options); ?> <br>
                                                <strong>৳ <?php echo e($product->product_price); ?> ✖ <?php echo e($product->product_qty); ?></strong>
                                            </td>
                                            <td><strong>৳ <?php echo e($product->total_price); ?></strong></td>
                                        </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                          <td style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold"> Delivery Cost</td>
                                          <td style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold">  ৳ <?php echo e($order_details->deliver_cost); ?></td>
                                        </tr>
                                        <tr>
                                            <td style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold"> Total</td>
                                            <td style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold">  ৳ <?php echo e($order_details->total_cost); ?></td>
                                        </tr>
                                        <tr>
                                            <td style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold"> Order Number</td>
                                            <td style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold"> <?php echo e($order_details->tracking_no); ?> </td>
                                        </tr>
                                        <tr>
                                            <td style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold"> Payment Method</td>
                                            <td style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold"> Cash On Delivery </td>
                                        </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 5px;padding-right: 5px;padding-bottom: 100px;padding-top: 20px">
                    <center>
                        <a href="<?php echo e(url('/')); ?>" class="btn btn-info" style="background: #f2f2f2;color:#000;font-weight: bold"> Shop more </a>
                    </center>
                </div>
        </div>
    </div>
    </section>
</section>
<script>
fbq('track', 'Purchase', {
    value: <?php echo e((float) $order_details->total_cost); ?>,
    currency: 'BDT'
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front-end.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/front-end/orderconfirm.blade.php ENDPATH**/ ?>