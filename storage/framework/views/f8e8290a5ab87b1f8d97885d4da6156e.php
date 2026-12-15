<section class="area-mobile-off" style="box-shadow: 0 3px 5px rgba(57, 63, 72, 0.3);z-index:999;top:0;width:100%;" id="menuTar">
    
        <section style="background-color:#7A3E2E; ">
            <div class="container" style="">
                <div class="row d-flex justify-content-between">

                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <div style="float: left">
                            <a href="<?php echo e(route('/')); ?>"><img src="<?php echo e(asset('/')); ?><?php echo e($basic->logo); ?>" style="float: right" alt="Logo" title="<?php echo e($basic->name); ?>"></a>
                        </div>
                    </div>

                    <div class="col-lg-7 col-md-7 col-sm-7 col-xs-12" style="/* border-radius: 20px 20px 0 0; *//* padding-top: 8px; */margin-top: 1%;">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" >
                            
            
            
                    <div class="form-group has-feedback has-search" style="top: 6px;left: 39px;">
                        <span class="glyphicon glyphicon-search form-control-feedback"></span>
                        <input type="text" id="searchpro" class="form-control" placeholder="Search">
                    </div>
                            <!--<div class="form-group" >-->
                            <!--    <div class="input-group"  style="border: 2px solid #7A3E2E!important; border-radius: 4px;">-->
                            <!--        <input type="search" id="searchpro" class="form-control" placeholder="Search product....." style="border:0  !important;box-shadow: none !important;padding: 2px 10px;">-->

                            <!--        <span style="background: #7A3E2E;-->
                            <!--              color: #fff;border: 0;border-radius: 0;font-size: 20px;" class="input-group-addon"> &nbsp;<i class="fa fa-search"></i></span>-->
                            <!--    </div>-->
                            <!--</div>-->
                        </div>
                    </div>

                    <div style="margin-top: 1%;padding-right:0%" class="col-lg-3 col-md-3 col-sm-3 col-xs-12 form-group " >
                        <ul class="navbar-nav  " style="float:right !important;display: flex;justify-content: space-between;">

                            <li class="top-menu-padding" style="/* background:#7A3E2E; */color: #fff;font-weight: bold;/* padding-left: 10px; *//* padding-right: 10px; *//* border-radius: 6px; */" >
                                      
                                      
                                <a style="color: #fff;font-weight: bold;/* padding-left: 10px; */padding-right: 10px;/* border-radius: 6px; */" href="<?php echo e(url('/cart')); ?>" class="font-color1">
                                    
                                       <span class="fa-stack fa has-badge d-none d-lg-inline-block" id="topCartCount" data-count="<?php echo e(Cart::content()->count()); ?>">
                                           
                                          <i class="fa fa-circle fa-stack-2x fa-inverse" aria-hidden="true"></i>
                                          <i class="fa fa-shopping-cart fa-stack-2x red-cart" aria-hidden="true"></i>
                                          
                                        </span>
                                        <b style="margin-left:8px;">Cart</b>
                                        
                                </a>
                                        
                                        
                                        

                            </li>
                                
                                
                                
                                

                                 <?php if(Route::has('login')): ?>
                                    <li   class="top-menu-padding" style="/*padding-top: 20px;*/">
                                        <?php if(auth()->guard('customer')->check()): ?>
                                    <!--<a style="color: #fff;font-weight: bold;padding-left: 10px;padding-right: 10px;border-radius: 6px;" class="font-color1" href="<?php echo e(url('/home')); ?>"><i class="fa fa-user" style="padding-right:5px;font-size: 24px;"> </i>Home</a>-->
                                            
                                    <a class="dropdown-item font-color1" href="<?php echo e(route('logout')); ?>"
                                    style="color: #fff;font-weight: bold;padding-left: 10px;padding-right: 10px;border-radius: 6px;"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                       <i class="fa fa-user" style="padding-right:5px;font-size: 24px;"> </i> <?php echo e(__('Logout')); ?>

                                    </a>

                                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                                        <?php echo csrf_field(); ?>
                                    </form>
                                        <?php else: ?>
                                        <div class="d-flex">
                                            <i class="fa fa-user" style="color: #fff;font-weight: bold;padding-left: 10px;border-radius: 6px;font-size: 24px;"> </i>
                                            <a style="color: #fff;font-weight: bold;border-radius: 6px;" class="font-color1" href="<?php echo e(url('customer/login')); ?>">Login |</a>
                                            <a style="color: #fff;font-weight: bold;padding-right: 10px;border-radius: 6px;" class="font-color1" href="<?php echo e(url('customer/register')); ?>">Register</a>
                                        </div>
                                            
                    
                                            <!--<?php if(Route::has('register')): ?>-->
                                            <!--    <a style="background:#7A3E2E;color: #fff;font-weight: bold;padding-left: 10px;padding-right: 10px;border-radius: 6px;" class="font-color1" href="<?php echo e(route('register')); ?>"><i class="fa fa-phone-square"> </i></a>-->
                                            <!--<?php endif; ?>-->
                                        <?php endif; ?>
                                    </li>
                                    
                                    
                                    
                                    
                                <?php endif; ?>
   
                        </ul>

                    </div>
                </div>
            </div>
        </section>
        
        
        <nav class="navbar navbar-default lightHeader navmenu" role="navigation" style="height: auto;top: 0;box-shadow: none;background: #ffff;border-bottom: solid 1px #e0d4d4; padding-top:5px; padding-bottom:5px;">
            
            <div class="container" style="justify-content: center;display: flex;">

                
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header">

                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>

                </div>

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse navbar-ex1-collapse" style="padding:0; width:100%">
                  <nav id="menu" style="overflow-x: auto; height: 40px; min-width:0px;">
                      
                    <label for="tm" id="toggle-menu"><i class="fa fa-list"></i> <span class="drop-icon">▾</span></label>
                    <input type="checkbox" id="tm">
                    
                    <ul class=" main-menu clearfix"; >
                                                
                                                 
                                                
                                <li class=" "><a href="<?php echo e(url('/')); ?>">Home</a></li>
                                <li class=" "><a href="<?php echo e(url('/all_products')); ?>">All Products</a></li>
                    
                      
                    <?php
                                // Fetch the first set of menus
                                $menus = App\Category::where('sts', 1)->whereNull('mctg')->orderBy('position', 'ASC')->take(10)->get();
                                $totalMenu = count($menus);
                            ?>
                            
                            <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="">
                                    <a href="<?php echo e(url('category')); ?>/<?php echo e($menu->name); ?>/<?php echo e($menu->id); ?>"><?php echo e($menu->name); ?></a>
                                    
                                    <?php
                                        $subCtg = App\Category::where('sts', 1)->where('mctg', $menu->id)->orderBy('id', 'ASC')->get();
                                        $rowCount = $subCtg->count();
                                        if ($rowCount > 0) {
                                    ?>
                                        <span class="drop-icon">▾</span>
                                        <label title="Toggle Drop-down" class="drop-icon" for="sm<?php echo e($menu->id); ?>">▾</label>
                                        <input type="checkbox" id="sm<?php echo e($menu->id); ?>">
                                        <ul class="sub-menu" style="padding-left: 12px;">
                                            <?php $__currentLoopData = $subCtg; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <li><a href="<?php echo e(url('category')); ?>/<?php echo e($submenu->name); ?>/<?php echo e($submenu->id); ?>"><?php echo e($submenu->name); ?></a></li>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </ul>
                                    <?php
                                        } else {
                                            echo "</li>";
                                        }
                                    ?>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            
                            <?php
                                
                                $otherMenus = App\Category::where('sts', 1)->whereNull('mctg')->orderBy('position', 'ASC')->take(30)->skip(10)->get();

                            ?>
                            
                            <?php if(count($otherMenus)>0): ?>
                            <li class="">
                                <a href="">Others</a>
                                <span class="drop-icon">▾</span>
                                <label title="Toggle Drop-down" class="drop-icon" for="smOthers">▾</label>
                                <input type="checkbox" id="smOthers">
                                <ul class="sub-menu" style="padding-left: 12px;">
                                    <?php $__currentLoopData = $otherMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><a href="<?php echo e(url('category')); ?>/<?php echo e($menu->name); ?>/<?php echo e($menu->id); ?>"><?php echo e($menu->name); ?></a></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </li>
                            <?php endif; ?>
                                                             
                                                
                            </ul> 


                  </nav>
                </div>


            </div>
        </nav>
 </section>
 
 







<!--this is sidebar hamburger navbar-->
<nav id="menuBar" class="navbar navbar-default lightHeader" role="navigation" style="height: auto;top:0;background-color:#7A3E2E;" >
    <div class="container"> 
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header" >
            <div style="width:100%;">
                <div style="width:20%;float:left;">
                    
                    <div class="nav-container" tabindex="0">
                        <div class="toggle-nav-wrap">
                            
                            <div class="nav-toggle"></div>
                            
                        </div>
                        <nav class="nav-items">
                            <ul class="nav navbar-nav navbar-left mobile-menu border-top" style="height:100%;">
                                                
                                <!--<li class="nav-item"><a style="color:#000" href="<?php echo e(url('/')); ?>"><b>Home</b></a></li>-->
                                
                                
                                <?php 
                                    // Fetch the first set of menus
                                    $menus = App\Category::where('sts', 1)->whereNull('mctg')->orderBy('position', 'ASC')->get();
                                    $totalMenu = count($menus);
                                ?>
                                
                                <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="nav-item">
                                    <?php
                                        $subCtg = App\Category::where('sts', 1)->where('mctg', $menu->id)->orderBy('id', 'ASC')->get();
                                        $rowCount = $subCtg->count();
                                        if ($rowCount > 0) {
                                    ?>
                                        
                                     <div style="display:flex;justify-content: space-between;">
                                    <a style="color:#000" href="<?php echo e(url('category')); ?>/<?php echo e($menu->name); ?>/<?php echo e($menu->id); ?>"><b><?php echo e($menu->name); ?></b></a>
                                    <a type="button" class="btn"  data-toggle="collapse" data-target="#<?php echo e($menu->id); ?>"><i class="fa fa-plus" aria-hidden="true"></i></a>
                                      </div>  
                                    <div id="<?php echo e($menu->id); ?>" class="collapse">
                                        
                                        
                                         <?php $__currentLoopData = $subCtg; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $submenu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <a class="mobile-sub" href="<?php echo e(url('category')); ?>/<?php echo e($submenu->name); ?>/<?php echo e($submenu->id); ?>"><b><?php echo e($submenu->name); ?></b></a><br>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        
                                    <!--<a style="color:#000" href="">Sub Menu</a>-->
                                    
                                    
                                    
                                  </div>
                                  <?php }else{ ?>
                                    <a style="color:#000" href="<?php echo e(url('category')); ?>/<?php echo e($menu->name); ?>/<?php echo e($menu->id); ?>"><b><?php echo e($submenu->name); ?></b></a>
                                    <?php }?>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                
                                 <li  class="nav-item"  style="padding-top: 10px;">
                                    <?php if(auth()->guard('customer')->check()): ?>
                                    <!--<a style="color: #fff;font-weight: bold;padding-left: 10px;padding-right: 10px;border-radius: 6px;" class="font-color1" href="<?php echo e(url('/home')); ?>"><i class="fa fa-user" style="padding-right:5px;font-size: 24px;"> </i>Home</a>-->
                                    <a   class="font-color1" href="<?php echo e(route('logout')); ?>"
                                   style="background:#7A3E2E;color: #fff;font-weight: bold;border-radius: 6px;"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>

                                    <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                                        <?php echo csrf_field(); ?>
                                    </form>
                                    
                        <?php endif; ?>
                        </li>
                                
                                <li  data-toggle="modal" data-target="#mySms" class="top-menu-padding" style="padding-top: 10px;"><a style="background:#7A3E2E;color: #fff;font-weight: bold;border-radius: 6px;" href="#" title="Track Your Order" class="font-color1">
                                  Order Tracking</a>
                                </li>
                                
                                
                
                
                            </ul> 
                        </nav>
                    </div>
                    
                </div>
                
                
                
                <div style="width:60%;float:left;margin-bottom:5px;">
                    <a href="<?php echo e(url('/')); ?>" style="float: left;padding-left: 5px;padding-top: 3px;">
                      <img src="<?php echo e(asset('/')); ?><?php echo e($basic->logo); ?>" style="width:100%;margin:0 auto;" alt="Logo" title="<?php echo e($basic->name); ?>">
                    </a>
                </div>
                <div style="width:20%;float:left;">
                    <a href="<?php echo e(url('/cart')); ?>"  style="float: right;padding-right: 18px; padding-top:15px;">
                        
                          <span class="fa-stack fa has-badge d-inline-block" id="MtotalCartItems" data-count="<?php echo e(Cart::content()->count()); ?>">
                                           
                                          <i class="fa fa-circle fa-stack-2x fa-inverse" aria-hidden="true"></i>
                                          <i class="fa fa-shopping-cart fa-stack-2x  text-white" aria-hidden="true" style="color:white;"></i>
                                          
                                        </span>
                        
                        
                        
                        <!--<span class="badge" style="position: absolute;background: red;color: #fff;top: 10px;right: 13px;" id="MtotalCartItems"><?php echo e(Cart::content()->count()); ?></span>-->
                        <!--<img class="img-responsive" src="<?php echo e(asset('/')); ?>image/manufacturer_logo/cart-icon.png" alt="<?php echo e($basic->name); ?>" style=" padding-top: 8px;width: 38px;;">-->
                        <!--<i class="fa fa-shopping-cart" style="color: #fff; font-size: 22px; font-weight: bold; padding-top: 11px;"></i>-->
                    </a>
                </div>
            </div>
            <div class="col-xs-12" style="padding-right: 0;padding-left: 28px !important;padding-right: 15px;">
                <form action="#" method="post" class="form" role="search">
                    <div class="form-group" >
                        <div class="input-group">
                            <input type="search" id="msearchpro" class="form-control" placeholder="Search Product" style="border-radius: 4px 0 0 4px !important;border-color: limegreen;margin-left: 8px;padding-left: 10px">
    
                             <span style="color: #fff; background:green; border: 1px;" class="input-group-addon"> &nbsp;<i class="fa fa-search"></i></span>
                        </div>
                    </div>
                </form>
            </div>


        </div>

        <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse navbar-ex1-collapse" >
            <ul class="nav navbar-nav navbar-left">
              <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li style="padding-left: 10px;" class=" dropdown megaDropMenu color-2" >
                        <a href="<?php echo e(url('category')); ?>/<?php echo e($menu->name); ?>/<?php echo e($menu->id); ?>" >
                            <span style="font-weight: normal;color: #000"><?php echo e($menu->name); ?></span>
                        </a>
                    </li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              <li  data-toggle="modal" data-target="#mySms" class="top-menu-padding" style="padding-top: 20px;padding-left: 23px;padding-right: 14px;"><a style="background:#7A3E2E;color: #fff;font-weight: bold;padding-left: 10px;padding-right: 10px;border-radius: 6px;" href="#" title="Track Your Order" class="font-color1">
                       অর্ডার ট্র্যাকিং
                </a></li>
            </ul>
        </div>

    </div>
</nav>


<div class="modal fade" id="mySms" role="dialog">
    <div class="modal-dialog">
        <form action="<?php echo e(url('order/track')); ?>" method="post">
          <?php echo csrf_field(); ?>
            <!-- Modal content-->
            <div class="modal-content" style="border: 3px solid green;">
                <div class="modal-header" style="border-bottom: 1px solid #35A3D3;">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title"> <strong>Track Order Record</strong></h4>
                </div>
                <div class="modal-body">


        <div class="col-sm-12 col-md-12 col-lg-12 col-xs-12 form-group">
               <!--<input style="width:100% !important;padding: 20px;" required type="number" class="form-control" name="phone" placeholder="Please Type Your Mobile Number">-->
               <input style="width:100% !important;padding: 20px;" required type="number" class="form-control" name="orderID" placeholder="Please Type Your Order Number">
        </div>

                </div>
                <div class="modal-footer" style="border:0;padding: 50px 30px 30px 30px;">
                    <input style="color:#fff;font-weight:bold;padding: 5px;width:100% !important;background:#7A3E2E"  type="submit" class="btn  pull-right" value="Search">
                </div>
            </div>
        </form>

    </div>
</div>




<!--<div class="sidebar" style="display:none;">-->
    
    
<!--    <ul class="list-group">-->
        
<!--         <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>-->
<!--  <li class="list-group-item d-flex justify-content-between align-items-center">-->
<!--    Cras justo odio-->
<!--    <span class="badge badge-primary badge-pill">14</span>-->
<!--  </li>-->
<!--   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>-->
<!--            <li  data-toggle="modal" data-target="#mySms" class="top-menu-padding" style="padding-top: 20px;padding-left: 23px;padding-right: 14px;"><a style="background:#7A3E2E;color: #fff;font-weight: bold;padding-left: 10px;padding-right: 10px;border-radius: 6px;" href="#" title="Track Your Order" class="font-color1">-->
<!--                       অর্ডার ট্র্যাকিং-->
<!--             </a></li>-->
  
 
<!--</ul>-->
    
    
<!--</div>-->
<?php /**PATH /home/agent47/Sites/needfoods/resources/views/front-end/includes/header.blade.php ENDPATH**/ ?>