<footer class="navbar-fixed-bottom area-mobile-off" style="width: 100%;background: none;" >
    <a href="<?php echo e(url('/cart')); ?>">
        <!--Apps button start-->
        <div  style="height: auto;width: 80px;background: #fff ;position: absolute;z-index: 9999;bottom: 450px;right: 0;border-radius: 5px 0 0 5px;border: 1px solid #1D70BA;" class="cart_anchor">
         <span id="CartDetailsTotal"  style="padding: 8px 0;width:100%;display: inline-block;color:#000;font-size:14px;font-weight:bold;text-align:center"><?php echo e(Cart::total()); ?>   Tk.</span>
         <span  style="width:100%;display: inline-block; background: #7A3E2E; color: #fff;font-weight:bold;padding:2px;text-align:center;border-radius: 0 0 0 5px;">
            <i class="fa fa-shopping-cart " title="My Cart" style="    font-size: 30px;"> </i>
            <span id="totalCartItems2"><?php echo e(Cart::content()->count()); ?> Items</span>
          </span>
        </div>
    </a>
    <!--Apps button end-->
</footer>

<footer class="footer1" style="background-color:#7A3E2E">
    <div class="container">

        <div class="row"><!-- row -->
            
            <div class="col-lg-3 col-md-3"><!-- widgets column left -->
        
                <ul class="list-unstyled clear-margins"><!-- widgets -->
                	<li class="widget-container widget_nav_menu"><!-- widgets list -->
                        <h1 class="title-widget">Company</h1>
                        <ul>
     						
     						 <?php $__currentLoopData = App\Page::take(6)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        	<li><a  href="<?php echo e(url('page/'.$page->slug)); ?>" target="_blank"><?php echo e($page->title); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        </ul>
    				</li>
                </ul>
                  
            </div><!-- widgets column left end -->
            
            <div class="col-lg-3 col-md-3"><!-- widgets column center -->
        <ul class="list-unstyled clear-margins"><!-- widgets -->
        
        	<li class="widget-container widget_recent_news"><!-- widgets list -->
    
                <h1 class="title-widget">Contact Detail </h1>
                
                <!--<div class="footerp">-->
                <!--    <h2 class="title-median">Webenlance Pvt. Ltd.</h2>-->
                <!--    <p><b>Email id:</b> <a href="mailto:info@webenlance.com">info@webenlance.com</a></p>-->
                <!--    <p><b>Helpline Numbers </b>-->
                <!--    <b style="color:#ffc106;">(8AM to 10PM):</b>  +91-8130890090, +91-8130190010  </p>-->
                <!--    <p><b>Corp Office / Postal Address</b></p>-->
                <!--    <p><b>Phone Numbers : </b>7042827160, </p>-->
                <!--    <p> 011-27568832, 9868387223</p>-->
                <!--</div>-->
                <?php if($basic->footer_details): ?>
                    <div class="footer_details">
                        <?php echo $basic->footer_details; ?>

                    </div>
                <?php endif; ?>
                
                
    		</li>
         </ul>
    </div>
            
            <div class="col-lg-3 col-md-3"><!-- widgets column left -->
                <ul class="list-unstyled clear-margins"><!-- widgets -->
                	<li class="widget-container widget_nav_menu"><!-- widgets list -->
                        <h1 class="title-widget">Useful links</h1>
                        <ul>
                        <li><a  href="<?php echo e(url('latest')); ?>" target="_blank">Trending Product</a></li>
                        <li><a  href="<?php echo e(url('categories')); ?>" target="_blank">All Categories</a></li>
            
                        	 <?php $__currentLoopData = App\Page::take(6)->skip(6)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        	<li><a  href="<?php echo e(url('page/'.$page->slug)); ?>" target="_blank"><?php echo e($page->title); ?></a></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
					</li>
                </ul>
            </div><!-- widgets column left end -->
    
    
            <div class="col-lg-3 col-md-3"><!-- widgets column left -->
        
                <ul class="list-unstyled clear-margins"><!-- widgets -->
                	<li class="widget-container widget_nav_menu"><!-- widgets list -->
                        <h1 class="title-widget">Follow Us</h1>
                        <div class="social-icons">
                        	<ul class="nomargin">
                                <a href="<?php echo e($basic->fb_link); ?>"><i class="fa fa-facebook-square fa-3x social-fb" id="social"></i></a>
                                
                	            <a href="<?php echo e($basic->twitter_link); ?>"><i class="fa fa-twitter-square fa-3x social-tw" id="social"></i></a>
                	            
                	            <a href="<?php echo e($basic->insta_link); ?>"><i class="fa fa-instagram fa-3x"  id="social"></i></a>
                	            
                	            <a href="mailto:<?php echo e($basic->mail_link); ?>"><i class="fa fa-envelope-square fa-3x social-em" id="social"></i></a>
                	            
                	            <a href="<?php echo e($basic->youtube_link); ?>"><i class="fa fa-youtube-play fa-3x social-em" id="social"></i></a>
                            </ul>
                        </div>
                        
                            <button style="background:#FAEFDD;color:black;font-weight: bold;border-radius: 6px; padding:5px;" data-toggle="modal" data-target="#mySms" title="Track Your Order" class="font-color1 btn my-2">
                                  Order Tracking
                            </button>
					</li>
					
					
                </ul>
                     
                  
            </div><!-- widgets column left end -->
            
        </div>
        <div class="row">
               <div class="col-lg-12 mt-3">
                <img src="https://trustedhand.site/images/payment_2.jpg" class="img-fluid">
               </div>
            </div>
        
    </div>
</footer>


<div class="footer-bottom">

	<div class="container">

		<div class="row">

			<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">

				<div class="copyright">

					Copyright © <?php echo e(date('Y')); ?> | <?php echo e($basic->name); ?> , All rights reserved

				</div>

			</div>

			<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">

				<div class="design">

					 <p class="text-center" style="color:#fff;font-weight:bold;padding-top:8px;">| Development &amp; Maintenance by <a href="#" rel="nofollow">Sarkar It</a></p>

				</div>

			</div>

		</div>

	</div>

</div>

<div class="mobile-bar" style="display:none; ">
    <nav class="navbar-fixed-bottom">
       
  <a class="nav-item" href="<?php echo e(route('/')); ?>">
    <span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                    <g id="Group_24768" data-name="Group 24768" transform="translate(3495.144 -602)">
                      <path id="Path_2916" data-name="Path 2916" d="M15.3,5.4,9.561.481A2,2,0,0,0,8.26,0H7.74a2,2,0,0,0-1.3.481L.7,5.4A2,2,0,0,0,0,6.92V14a2,2,0,0,0,2,2H14a2,2,0,0,0,2-2V6.92A2,2,0,0,0,15.3,5.4M10,15H6V9A1,1,0,0,1,7,8H9a1,1,0,0,1,1,1Zm5-1a1,1,0,0,1-1,1H11V9A2,2,0,0,0,9,7H7A2,2,0,0,0,5,9v6H2a1,1,0,0,1-1-1V6.92a1,1,0,0,1,.349-.76l5.74-4.92A1,1,0,0,1,7.74,1h.52a1,1,0,0,1,.651.24l5.74,4.92A1,1,0,0,1,15,6.92Z" transform="translate(-3495.144 602)" fill="#ffff"></path>
                    </g>
                </svg></span>
  </a>
  

 <a class="nav-item" href="<?php echo e(route('all_categories')); ?>">
    <span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                    <g id="Group_25497" data-name="Group 25497" transform="translate(3373.432 -602)">
                      <path id="Path_2917" data-name="Path 2917" d="M126.713,0h-5V5a2,2,0,0,0,2,2h3a2,2,0,0,0,2-2V2a2,2,0,0,0-2-2m1,5a1,1,0,0,1-1,1h-3a1,1,0,0,1-1-1V1h4a1,1,0,0,1,1,1Z" transform="translate(-3495.144 602)" fill="#ffff"></path>
                      <path id="Path_2918" data-name="Path 2918" d="M144.713,18h-3a2,2,0,0,0-2,2v3a2,2,0,0,0,2,2h5V20a2,2,0,0,0-2-2m1,6h-4a1,1,0,0,1-1-1V20a1,1,0,0,1,1-1h3a1,1,0,0,1,1,1Z" transform="translate(-3504.144 593)" fill="#ffff"></path>
                      <path id="Path_2919" data-name="Path 2919" d="M143.213,0a3.5,3.5,0,1,0,3.5,3.5,3.5,3.5,0,0,0-3.5-3.5m0,6a2.5,2.5,0,1,1,2.5-2.5,2.5,2.5,0,0,1-2.5,2.5" transform="translate(-3504.144 602)" fill="#ffff"></path>
                      <path id="Path_2920" data-name="Path 2920" d="M125.213,18a3.5,3.5,0,1,0,3.5,3.5,3.5,3.5,0,0,0-3.5-3.5m0,6a2.5,2.5,0,1,1,2.5-2.5,2.5,2.5,0,0,1-2.5,2.5" transform="translate(-3495.144 593)" fill="#ffff"></path>
                    </g>
                </svg></span>
  </a>
  
   <a class="nav-item" href="<?php echo e(route('user.login.get')); ?>">
    <span><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16">
                        <g id="Group_8094" data-name="Group 8094" transform="translate(3176 -602)">
                          <path id="Path_2924" data-name="Path 2924" d="M331.144,0a4,4,0,1,0,4,4,4,4,0,0,0-4-4m0,7a3,3,0,1,1,3-3,3,3,0,0,1-3,3" transform="translate(-3499.144 602)" fill="#ffff"></path>
                          <path id="Path_2925" data-name="Path 2925" d="M332.144,20h-10a3,3,0,0,0,0,6h10a3,3,0,0,0,0-6m0,5h-10a2,2,0,0,1,0-4h10a2,2,0,0,1,0,4" transform="translate(-3495.144 592)" fill="#ffff"></path>
                        </g>
                    </svg></span>
  </a>
  
  
  

</nav>
   </div>

<script>
    $(window).scroll(function(){
    if ($(window).scrollTop() >=1) {
        $('area-mobile-off').addClass('fixed-header');
    }
    else {
        $('nav').removeClass('fixed-header');
    }
});
</script>

<?php /**PATH /home/agent47/Sites/needfoods/resources/views/front-end/includes/footer.blade.php ENDPATH**/ ?>