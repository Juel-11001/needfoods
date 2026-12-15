

<?php $__env->startSection('title'); ?>
Youtube Videos
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="content">
  <div class="container-fluid">
      <div class="row">
      
        
        
    <div class="col-md-8 col-offset-2">
    
    
     <div class="card">
              <div class="card-header">
                <h3 class="card-title">New Video Link</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
            
    <form  method="POST" action="<?php echo e(url('/admin/youtube_videos/store')); ?>" accept-charset="utf-8" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>    
        
 <div class="form-group">
    <label for="exampleFormControlFile1">Photo<span class="text-danger">*</span></label>
    
    
     <img src="<?php echo e(asset('/')); ?>image/product_img.png" id="img1" class="images">
     
    <input type="file" class="form-control-file" name="image" id="exampleFormControlFile1"  class="upload" onchange="readURL1(this);">
     <?php if ($errors->has('review_photo')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('review_photo'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
 </div>
  
  
  <div class="form-group">
    <label for="exampleInputPassword1">Youtube Video Linlk</label>
    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="link" name="link">
    <?php if ($errors->has('review_video_link')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('review_video_link'); ?>
        <span class="invalid-feedback" role="alert">
         <strong><?php echo e($message); ?></strong>
     </span>
    <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
  </div>
 
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
            
</div>
</div>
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


 function readURL1(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();

          reader.onload = function (e) {
              $('#img1')
                  .attr('src', e.target.result).width(185).height(185);
          };

          reader.readAsDataURL(input.files[0]);
      }
  }



  


<?php $__env->stopSection(); ?>
<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/back-end/videos/create.blade.php ENDPATH**/ ?>