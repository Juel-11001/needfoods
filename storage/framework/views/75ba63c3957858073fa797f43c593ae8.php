

<?php $__env->startSection('title'); ?>
Deshboard
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="content">
  <div class="container-fluid">
    <!-- Info boxes -->
    <div class="row">
      <div class="col-12 col-sm-6 col-md-3">
        <a href="<?php echo e(url('/admin/products')); ?>" style="color:#000 !important;">
          <div class="info-box">
            <span class="info-box-icon bg-info elevation-1"><i class="fab fa-product-hunt"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Total Products</span>
              <span class="info-box-number">
                <?php echo e($totalproduct); ?>

              </span>
            </div>
            <!-- /.info-box-content -->
          </div>
        </a>
        <!-- /.info-box -->
      </div>
      <!-- /.col -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-success elevation-1"><i class="fas fa-users"></i></span>

          <div class="info-box-content">
            <span class="info-box-text">Total Customers</span>
            <span class="info-box-number"><?php echo e($totalcustomer); ?></span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>
      <!-- /.col -->

      <!-- fix for small devices only -->
      <div class="clearfix hidden-md-up"></div>

      <div class="col-12 col-sm-6 col-md-3">
        <a href="<?php echo e(url('admin/categories')); ?>" style="color:#000 !important;">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Categories</span>
              <span class="info-box-number"><?php echo e($totalctg); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </a>
      </div>
      <!-- /.col -->
      <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Available Qty</span>
              <span class="info-box-number"><?php echo e($totalqty); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->

    <!-- Info boxes -->
    <div class="row">
      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

          <div class="info-box-content">
            <span class="info-box-text">Total Sales</span>
            <span class="info-box-number">৳ <?php echo e($totalsales); ?></span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>
      <!-- /.col -->
      <div class="col-12 col-sm-6 col-md-3">
        <a href="<?php echo e(url('/admin/orders')); ?>" style="color:#000 !important;">
          <div class="info-box">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Total Orders</span>
              <span class="info-box-number">
                <?php echo e(\App\Order::all()->count()); ?>

              </span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </a>
      </div>
      <!-- /.col -->
      <div class="col-12 col-sm-6 col-md-3">
        <a href="<?php echo e(url('/admin/orders/filter/pending')); ?>" style="color:#000 !important;">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-shopping-cart"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Pending Orders</span>
              <span class="info-box-number"><?php echo e(\App\Order::where('delivery_status', 'pending')->count()); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </a>
      </div>
      <!-- /.col -->

      <div class="col-12 col-sm-6 col-md-3">
        <a href="<?php echo e(url('/admin/orders/filter/processing')); ?>" style="color:#000 !important;">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-shopping-cart"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Processing Orders</span>
              <span class="info-box-number"><?php echo e(\App\Order::where('delivery_status', 'processing')->count()); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </a>
      </div>
      <!-- /.col -->
      
       <div class="col-12 col-sm-6 col-md-3">
        <a href="<?php echo e(url('/admin/orders/filter/hold')); ?>" style="color:#000 !important;">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-shopping-cart"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Hold Orders</span>
              <span class="info-box-number"><?php echo e(\App\Order::where('delivery_status', 'hold')->count()); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </a>
      </div>

      <!-- fix for small devices only -->
      <div class="clearfix hidden-md-up"></div>

      <div class="col-12 col-sm-6 col-md-3">
        <a href="<?php echo e(url('/admin/orders/filter/delivered')); ?>" style="color:#000 !important;">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Delivered Orders</span>
              <span class="info-box-number"><?php echo e(\App\Order::where('delivery_status', 'delivered')->count()); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </a>
      </div>
      <!-- /.col -->
      
      <div class="col-12 col-sm-6 col-md-3">
        <a href="<?php echo e(url('/admin/orders/filter/complete')); ?>" style="color:#000 !important;">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-shopping-cart"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Complete Orders</span>
              <span class="info-box-number"><?php echo e(\App\Order::where('delivery_status', 'complete')->count()); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </a>
      </div>
      
      
      <div class="col-12 col-sm-6 col-md-3">
        <a href="<?php echo e(url('/admin/orders/filter/cancel')); ?>" style="color:#000 !important;">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-shopping-cart"></i></span>

            <div class="info-box-content">
              <span class="info-box-text">Canceled Orders</span>
              <span class="info-box-number"><?php echo e(\App\Order::where('delivery_status', 'cancel')->count()); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </a>
      </div>
      
      
        <div class="col-12 col-sm-6 col-md-3">
        <a href="<?php echo e(url('/admin/orders/filter/shipping')); ?>" style="color:#000 !important;">
          <div class="info-box mb-3">
            <span class="info-box-icon bg-info elevation-1"><i class="fas fa-shopping-cart"></i></span>
            <div class="info-box-content">
              <span class="info-box-text">Shipping Orders</span>
              <span class="info-box-number"><?php echo e(\App\Order::where('delivery_status', 'shipping')->count()); ?></span>
            </div>
            <!-- /.info-box-content -->
          </div>
          <!-- /.info-box -->
        </a>
      </div>
      
      <!-- /.col -->
    </div>
    <!-- /.row -->

    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class="card-header">
            <h5 class="card-title">Monthly Orders Report</h5>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <div class="row">
              <div class="col-md-12">
                <canvas id="monthlyOrdersChart" height="100"></canvas>
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->
          </div>
          <!-- ./card-body -->

        </div>
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->

    <!-- Main row -->

    <!-- /.row -->
  </div><!--/. container-fluid -->
</section>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('links'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var ctx = document.getElementById('monthlyOrdersChart').getContext('2d');
  new Chart(ctx, {
    type: 'line',
    data: {
      labels: <?php echo json_encode($chartLabels, 15, 512) ?>,
      datasets: [{
        label: 'Daily Orders',
        data: <?php echo json_encode($chartData, 15, 512) ?>,
        borderColor: 'rgb(255, 99, 132)',
        backgroundColor: 'rgb(255, 99, 132)',
        fill: false,
        lineTension: 0.1
      }]
    },
    options: {
      responsive: true
    }
  });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/agent47/Sites/needfoods/resources/views/back-end/deshboard.blade.php ENDPATH**/ ?>