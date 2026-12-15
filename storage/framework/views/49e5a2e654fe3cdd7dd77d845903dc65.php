<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="x-ua-compatible" content="ie=edge">

  <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?></title>

  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?php echo e(asset('/')); ?>back-end/plugins/fontawesome-free/css/all.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="<?php echo e(asset('/')); ?>back-end/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?php echo e(asset('/')); ?>back-end/dist/css/adminlte.min.css">
  <!-- Toastr -->
  <link rel="stylesheet" href="<?php echo e(asset('/')); ?>back-end/plugins/toastr/toastr.min.css">
  <!-- summernote -->
  <link rel="stylesheet" href="<?php echo e(asset('/')); ?>back-end/plugins/summernote/summernote-bs4.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="<?php echo e(asset('/')); ?>back-end/plugins/datatables-bs4/css/dataTables.bootstrap4.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

  <style>
      <?php echo $__env->yieldContent('style'); ?>
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar elevation-4 sidebar-light-warning">
    <!-- Brand Logo -->
    <a href="<?php echo e(route('admin')); ?>" class="brand-link">
      <img src="<?php echo e(asset('/')); ?>back-end/dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light"><?php echo e($basic->name); ?></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->

      <!-- Sidebar Menu -->
      <?php echo $__env->make('back-end.includes.left-menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row">
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <?php echo $__env->yieldContent('content'); ?>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <strong>Copyright &copy; <?= date('Y'); ?> | <?php echo e($basic->name); ?> | All rights reserved.
    </strong>
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="<?php echo e(asset('/')); ?>back-end/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="<?php echo e(asset('/')); ?>back-end/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="<?php echo e(asset('/')); ?>back-end/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="<?php echo e(asset('/')); ?>back-end/dist/js/adminlte.js"></script>

<!-- OPTIONAL SCRIPTS -->
<script src="<?php echo e(asset('/')); ?>back-end/dist/js/demo.js"></script>
<!-- Toastr -->
<script src="<?php echo e(asset('/')); ?>back-end/plugins/toastr/toastr.min.js"></script>

<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
<script src="<?php echo e(asset('/')); ?>back-end/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="<?php echo e(asset('/')); ?>back-end/plugins/raphael/raphael.min.js"></script>
<script src="<?php echo e(asset('/')); ?>back-end/plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="<?php echo e(asset('/')); ?>back-end/plugins/jquery-mapael/maps/world_countries.min.js"></script>
<!-- ChartJS -->
<script src="<?php echo e(asset('/')); ?>back-end/plugins/chart.js/Chart.min.js"></script>

<!-- PAGE SCRIPTS -->
<script src="<?php echo e(asset('/')); ?>back-end/dist/js/pages/dashboard2.js"></script>
<!-- Summernote -->
<script src="<?php echo e(asset('/')); ?>back-end/plugins/summernote/summernote-bs4.min.js"></script>
<!-- DataTables -->
<script src="<?php echo e(asset('/')); ?>back-end/plugins/datatables/jquery.dataTables.js"></script>
<script src="<?php echo e(asset('/')); ?>back-end/plugins/datatables-bs4/js/dataTables.bootstrap4.js"></script>
<!--- currency formate--->
<script src="//cdnjs.cloudflare.com/ajax/libs/numeral.js/2.0.6/numeral.min.js"></script>
<?php echo $__env->yieldContent('links'); ?>
<script>
  <?php echo $__env->yieldContent('script'); ?>
</script>

</body>
</html>
<?php /**PATH /home/agent47/Sites/needfoods/resources/views/back-end/admin.blade.php ENDPATH**/ ?>