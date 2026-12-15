

<?php $__env->startSection('title'); ?>
Page:: <?php echo e($page->title); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('style'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="content">
  <div class="container-fluid">
  <!-- form start -->
  <form class="form-horizontal" method="POST" action="<?php echo e(url('admin/pages/'.$page->id)); ?>" accept-charset="utf-8" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('put'); ?>
      <div class="row">
        <div class="col-md-9">

            <div class="card card-info">
                <div class="card-header">
                  <h3 class="card-title">Update Page info</h3>
                </div>
                <!-- /.card-header -->
                  <div class="card-body">
                    <div class="form-group row">
                      <label for="name" class="col-sm-3 control-label">Page Title <span style="color:red;">*</span></label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php if ($errors->has('title')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('title'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="title" name="title" value="<?php echo e($page->title); ?>" required placeholder="Enter page title">
                        <?php if ($errors->has('title')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('title'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="pcode" class="col-sm-3 control-label">Slug <span style="color:red;">*</span></label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php if ($errors->has('slug')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('slug'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="slug" name="slug" value="<?php echo e($page->slug); ?>" required placeholder="Enter page slug">
                        <?php if ($errors->has('slug')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('slug'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                    <label for="pcode" class="col-sm-3 control-label">Description </label>
                    <div class="form-group row">
                      <div class="col-sm-12">
                          <textarea class="textarea" name="description" placeholder="Place some text here" style="width: 100%; height: 400px; font-size: 14px; line-height: 18px; border: 1px solid rgb(221, 221, 221); padding: 10px; display: none;"></textarea>
                      </div>
                    </div>
                    <textarea id="des" style="display:none;"><?php echo e($page->description); ?></textarea>

                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer">
                    <button type="submit" class="btn btn-info">Save</button>
                  </div>
            </div>

        </div>

      </div>
    </form>
  </div><!--/. container-fluid -->

</section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
  <?php $__currentLoopData = ['success','error']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if(Session::has('msg-'.$type)): ?>
        toastr.<?php echo e($type); ?>('<?php echo e(Session::get('msg-'.$type)); ?>');
      <?php endif; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  $(document).ready(function() {
    $(function () {
      // Summernote
      var des = $("#des").val();
      $('.textarea').summernote({
        height: 500
      });
      $('.textarea').summernote('code', des);
    });

  });

<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/back-end/updatepage.blade.php ENDPATH**/ ?>