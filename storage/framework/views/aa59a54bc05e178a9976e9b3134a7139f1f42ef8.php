

<?php $__env->startSection('title'); ?>
View Order
<?php $__env->stopSection(); ?>


<?php $__env->startSection('content'); ?>
<section class="content">
  <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="callout callout-info">
          <!-- Main content -->
            <div class="invoice p-3 mb-3">
              <!-- title row -->
              <div class="row">
                <div class="col-3">
                  <h4><i class="fas fa-globe"></i> Order Details</h4>
                </div>
                <?php
                  $delivery_status = $order->first()->delivery_status;
                  $payment_status = $order->first()->payment_status;
                ?>
                <div class="col-3">
                    <form action="<?php echo e(url('admin/orders/'.$order->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <select name="delivery_status" class="form-control" onchange='this.form.submit()'>
                        <option value="pending" <?php if($order->delivery_status == 'pending'): ?> selected <?php endif; ?>>Pending</option>
                        <option value="processing" <?php if($order->delivery_status == 'processing'): ?> selected <?php endif; ?>>Processing</option>
                        <option value="hold" <?php if($order->delivery_status == 'hold'): ?> selected <?php endif; ?>>Hold </option>
                        <option value="cancel" <?php if($order->delivery_status == 'cancel'): ?> selected <?php endif; ?>>Cancel</option>
                        <option value="complete" <?php if($order->delivery_status == 'complete'): ?> selected <?php endif; ?>>Complete</option>
                        <option value="return" <?php if($order->delivery_status == 'return'): ?> selected <?php endif; ?>>Return</option>
                        <option value="shipping" <?php if($order->delivery_status == 'shipping'): ?> selected <?php endif; ?>>Shipping</option>
                        <option value="delivered" <?php if($order->delivery_status == 'delivered'): ?> selected <?php endif; ?>>Deliverd</option>
                    </select>
                    </form>
                </div>
                <div class="col-3">
                    <form action="<?php echo e(url('admin/orders/payment/'.$order->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <select name="payment_status" class="form-control" onchange='this.form.submit()'>
                        <option value="paid" <?php if($order->payment_status == 'paid'): ?> selected <?php endif; ?>>Paid</option>
                        <option value="unpaid" <?php if($order->payment_status == 'unpaid'): ?> selected <?php endif; ?>>Unpaid</option>
                    </select>
                    </form>
                </div>
                <div class="col-3">
                  <h4><small class="float-right">Date: <?php echo e($order->order_date); ?></small></h4>
                </div>
                <!-- /.col -->
              </div>
              <!-- info row -->
              <div class="row invoice-info">
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                  <b>Customer Info</b>
                  <form action="<?php echo e(url('admin/orders/customerinfo/'.$order->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div> <input name="customer_name" value="<?php echo e($order->customer_name); ?>" class="cusmerinput"> </div>
                    <div> Phone: <input name="customer_phone" value="<?php echo e($order->customer_phone); ?>" class="cusmerinput"> </div>
                    <div> Email: <input name="customer_email" value="<?php echo e($order->customer_email); ?>" class="cusmerinput"> </div>
                    <div> Address: <input name="delivery_address" value="<?php echo e($order->delivery_address); ?>" class="cusmerinput"> </div>
                    <button class="cbtn" type="submit">submit</button>
                  </form>
               
                </div>
                <!-- /.col -->
                <div class="col-sm-4 invoice-col">
                  <br>
                  <b>Order ID:</b> <?php echo e($order->tracking_no); ?><br>
                  <b>Payment:</b> <?php echo e(ucfirst($order->payment_method)); ?><br>
                  <b>Payment Status: </b><span style="color:;"><?php echo e(ucfirst($order->payment_status)); ?></span><br>
                  <b>Delivery Status: </b><span style="color:green;">Order <?php echo e(ucfirst($order->delivery_status)); ?></span><br>
                </div>
                
                <div class="col-sm-4 invoice-col">
                <br>
                  <b>Division : </b> <?php echo e((\App\Division::where('id', $order->division)->value('name'))); ?><br>
                  <b>District : </b> <?php echo e((\App\District::where('id', $order->district)->value('name'))); ?><br>
                  <b>Upazila : </b> <?php echo e((\App\Upazila::where('id', $order->upazila)->value('name'))); ?>

                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->

              <!-- Table row -->
              <div class="row">
                <div class="col-12 table-responsive">
                  <table class="table table-striped">
                    <thead>
                    <tr>
                      <th>SL#</th>
                      <th>Product</th>
                      <th>Qty</th>
                      <th>Price</th>
                      <th>Subtotal</th>
                    </tr>
                    </thead>
                    <tbody>
                      <?php ( $sl = 1 ); ?>
                      <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <td><?php echo e($sl); ?></td>
                        <td><img src="<?php echo e(url('image/product_image')); ?>/<?php echo e($product->img1); ?>" width="50"  /> &nbsp;<?php echo e($product->title); ?> <?php echo e($product->options); ?></td>
                        <td><?php echo e($product->product_qty); ?></td>
                        <td>৳ <?php echo e($product->product_price); ?></td>
                        <td>৳ <?php echo e($product->total_price); ?></td>
                      </tr>
                      <?php ($sl++); ?>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                  </table>
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->

              <div class="row">
                <!-- accepted payments column -->
                <div class="col-6">
                  <form action="<?php echo e(url('admin/orders/notes/'.$order->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <p class="lead">Note:</p>
                    <textarea class="form-control" name="order_notes" rows=""><?php echo e($order->order_notes); ?></textarea>
                    <button class="cbtn" type="submit">submit</button>
                   </form>
                </div>
                <!-- /.col -->
                <div class="col-6">
                  <div class="table-responsive">
                    <table class="table">
                      <tbody>
                      <tr>
                        <th style="width:50%">Subtotal:</th>
                        <td>৳ <?php echo e($order->subtotal_cost); ?></td>
                        <td></td>
                      </tr>
                      <tr>
                        <th>Delivery Cost:</th>
                        <td>৳ <?php echo e($order->deliver_cost); ?></td>
                        <td></td>
                      </tr>
                      <tr>
                        <form action="<?php echo e(url('admin/orders/discount/'.$order->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input name="subtotal_cost" type="hidden" value="<?php echo e($order->subtotal_cost); ?>">
                        <input name="deliver_cost" type="hidden" value="<?php echo e($order->deliver_cost); ?>">
                        <th>Discount ৳:</th>
                        <td><input name="discount" type="number" value="<?php echo e($order->discount); ?>" class="cusmerinput"></td>
                        <td><button class="cbtn" type="submit">submit</button></td>
                        </form>
                      </tr>
                      <tr>
                        <th>Total:</th>
                        <td>৳ <?php echo e($order->total_cost); ?></td>
                        <td></td>
                      </tr>
                    </tbody></table>
                  </div>
                  
                    
                </div>
                <!-- /.col -->
              </div>
              <!-- /.row -->

              <!-- this row will not appear when printing -->
              <div class="row no-print">
                <div class="col-12">
                  <a href="<?php echo e(url('admin/orders/print/'.$order->id)); ?>" target="_blank" class="btn btn-default"><i class="fas fa-print"></i> Print</a>
             
                </div>
              </div>
            </div>
          <!-- /.invoice -->
        </div>
      </div>
  </div><!--/. container-fluid -->


</section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
  <?php $__currentLoopData = ['success','error']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if(Session::has('msg-'.$type)): ?>
        toastr.<?php echo e($type); ?>('<?php echo e(Session::get('msg-'.$type)); ?>');
      <?php endif; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/back-end/vieworder.blade.php ENDPATH**/ ?>