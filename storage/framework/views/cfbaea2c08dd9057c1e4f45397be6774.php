<nav class="mt-2">
  <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
    <!-- Add icons to the links using the .nav-icon class
         with font-awesome or any other icon font library -->
     <li class="nav-item">
       <a href="<?php echo e(route('admin')); ?>" class="nav-link">
         <i class="nav-icon fas fa-tachometer-alt"></i>
         <p>
           Dashboard
         </p>
       </a>
     </li>
    <li class="nav-item has-treeview">
      <a href="#" class="nav-link">
        <i class="nav-icon fas fa-th"></i>
        <p>
          Products
          <i class="right fas fa-angle-left"></i>
        </p>
      </a>
      <ul class="nav nav-treeview">
        <li class="nav-item">
          <a href="<?php echo e(url('admin/product/add')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Add New</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(url('/admin/products')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>View Products</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(url('/admin/variations')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Variations</p>
          </a>
        </li>
      </ul>
    </li>
    <li class="nav-item has-treeview">
      <a href="#" class="nav-link">
        <i class="nav-icon fas fa-th"></i>
        <p>
          Orders
          <i class="right fas fa-angle-left"></i>
        </p>
      </a>
      <ul class="nav nav-treeview">
        <li class="nav-item">
          <a href="<?php echo e(url('/admin/orders')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>All Orders</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(url('/admin/orders/filter/pending')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Pending Orders</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(url('/admin/orders/filter/processing')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Processing Orders</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(url('/admin/orders/filter/delivered')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Delivered Orders</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(url('/admin/orders/filter/cancel')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Canceled Orders</p>
          </a>
        </li>
      </ul>
    </li>
    <li class="nav-item">
      <a href="<?php echo e(url('admin/categories')); ?>" class="nav-link">
        <i class="nav-icon fas fa-th"></i>
        <p>
          Categories
        </p>
      </a>
    </li>
    
    <li class="nav-item">
      <a href="<?php echo e(url('admin/sliders')); ?>" class="nav-link">
        <i class="nav-icon fas fa-th"></i>
        <p>
          Slider
        </p>
      </a>
    </li>
    
    
    
    
    <li class="nav-item has-treeview">
      <a href="#" class="nav-link">
        <i class="nav-icon fas fa-th"></i>
        <p>
          Pages
          <i class="right fas fa-angle-left"></i>
        </p>
      </a>
      <ul class="nav nav-treeview">
          
     <li class="nav-item">
      <a href="<?php echo e(route('page.create')); ?>" class="nav-link">
        <i class="nav-icon far fa-circle"></i>
        <p>
          Add New Page
        </p>
      </a>
    </li>
        <?php $__currentLoopData = App\Page::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="nav-item">
          <a href="<?php echo e(url('admin/pages/'.$page->slug)); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p><?php echo e($page->title); ?></p>
          </a>
        </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </ul>
    </li>
    
    <!--<li class="nav-item">-->
    <!--  <a href="<?php echo e(url('admin/notice')); ?>" class="nav-link">-->
    <!--    <i class="nav-icon fas fa-th"></i>-->
    <!--    <p>-->
    <!--      Notice Board-->
    <!--    </p>-->
    <!--  </a>-->
    <!--</li>-->
    
    
    <li class="nav-item has-treeview">
      <a href="#" class="nav-link">
        <i class="nav-icon fas fa-th"></i>
        <p>
          Settings
          <i class="right fas fa-angle-left"></i>
        </p>
      </a>
      <ul class="nav nav-treeview">
        <li class="nav-item">
          <a href="<?php echo e(url('admin/info/update')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Basic info</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(url('admin/home_setup')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Homepage Setup</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(url('admin/mail/settings')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Email Settings</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(url('admin/delivery/update')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Delivery Details</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?php echo e(url('admin/code/update')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Custom Code</p>
          </a>
        </li>
        
        <!--<li class="nav-item">-->
        <!--  <a href="<?php echo e(url('admin/cutomer_reviews')); ?>" class="nav-link">-->
        <!--    <i class="far fa-circle nav-icon"></i>-->
        <!--    <p>Customer  Review</p>-->
        <!--  </a>-->
        <!--</li>-->
        
        
         <li class="nav-item">
          <a href="<?php echo e(url('admin/product_reviews')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Customer Review</p>
          </a>
        </li>
        
          <li class="nav-item">
          <a href="<?php echo e(url('admin/youtube_videos')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Youtube Videos</p>
          </a>
        </li>
        
        <li class="nav-item">
          <a href="<?php echo e(url('admin/changepass')); ?>" class="nav-link">
            <i class="far fa-circle nav-icon"></i>
            <p>Change Password</p>
          </a>
        </li>
      </ul>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="<?php echo e(route('logout')); ?>"
         onclick="event.preventDefault();
                       document.getElementById('logout-form').submit();">
        <i class="nav-icon far fa-circle text-info"></i>
        <p>Logout</p>
      </a>
      <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
          <?php echo csrf_field(); ?>
      </form>
    </li>
  </ul>
</nav>
<?php /**PATH /home/agent47/Sites/needfoods/resources/views/back-end/includes/left-menu.blade.php ENDPATH**/ ?>