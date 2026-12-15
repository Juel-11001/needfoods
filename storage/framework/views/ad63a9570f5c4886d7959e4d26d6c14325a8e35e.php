

<?php $__env->startSection('title'); ?>
User Profile
<?php $__env->stopSection(); ?>



<?php $__env->startSection('content'); ?>
<div class="container">
<div class="row" style="margin-top:15px;">
 <div class="col-3 col-md-3">
<div class="" style="background:#EB1383!important;color:#fff;margin-top:5px;text-align:center;font-size:24px;">
    <span style="font-size:60px;"><i class="fa fa-user p-5" aria-hidden="true"></i></span>
    <p style="color:#fff;font-weight:bold;background:black;padding:5px;margin-bottom:0px;"><?php echo e(auth('customer')->user()->name??null); ?></p>
</div>     
<div class="card">
  <ul class="list-group list-group-flush">
    <!--<li class="list-group-item"> <a class="nav-link active" id="v-pills-home-tab" data-toggle="pill" href="#v-pills-home" role="tab" aria-controls="v-pills-home" aria-selected="true">Dashboard</a></li>-->
    <li class="list-group-item"> <a class="nav-link active" id="v-pills-messages-tab" data-toggle="pill" href="#v-pills-messages" role="tab" aria-controls="v-pills-messages" aria-selected="false">Address</a></li>
    <li class="list-group-item"><a class="nav-link" id="v-pills-settings-tab" data-toggle="pill" href="#v-pills-settings" role="tab" aria-controls="v-pills-settings" aria-selected="false">Purchase History</a></li>
  </ul>
</div>
  </div>
  <div class="col-md-9" style="width:75%;">
    <div class="tab-content" id="v-pills-tabContent">
      <!--<div class="tab-pane fade" id="v-pills-home" role="tabpanel" aria-labelledby="v-pills-home-tab"></div>-->
      <div class="tab-pane fade show active" id="v-pills-messages" role="tabpanel" aria-labelledby="v-pills-messages-tab">
        <b>Name: <?php echo e(auth('customer')->user()->name??null); ?> </b><br>
        <b>Email: <?php echo e(auth('customer')->user()->email??null); ?> </b><br>
        <b>Phone: <?php echo e(auth('customer')->user()->phone??null); ?> </b><br>
        <b>Address: <?php echo e(auth('customer')->user()->address??null); ?> </b><br>
      </div>
      <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">
          
        <?php
        $customer=auth('customer')->user();
         $orders =\App\Order::where('customer_id',$customer->id)
        ->orWhere('customer_phone',$customer->phone)
        ->orWhere('customer_email',$customer->email)
        ->orderBy('id','DESC')
        ->get();
        ?>
        
        
<table class="table table-striped ml-auto">
  <thead>
    <tr>
      <th>Order Date</th>
      <th>tracking_no</th>
      <th>Total</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
      <?php if(isset($orders)): ?>
      <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
      <td><?php echo e($order->created_at); ?></td>
      <td><?php echo e($order->tracking_no); ?></td>
      <td>&#2547; <?php echo e($order->total_cost); ?></td>
      <td><?php echo e($order->status); ?></td>
    </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
  </tbody>
</table>

      </div>
    </div>
  </div>
</div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('front-end.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/front-end/auth/profile.blade.php ENDPATH**/ ?>