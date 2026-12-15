

<?php $__env->startSection('title'); ?>
Delivery Info
<?php $__env->stopSection(); ?>

<?php $__env->startSection('style'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="content">
  <div class="container-fluid">
  <!-- form start -->
  <form class="form-horizontal" method="POST" action="<?php echo e(url('admin/delivery/update')); ?>" accept-charset="utf-8" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('put'); ?>
      <div class="row">
        <div class="col-md-9">

            <div class="card card-info">
                <div class="card-header">
                  <h3 class="card-title">Update Delivery info</h3>
                </div>
                <!-- /.card-header -->
                  <div class="card-body">
                    <div class="form-group row">
                      <label for="name" class="col-sm-3 control-label">Inside City Cost <span style="color:red;">*</span></label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php if ($errors->has('delivery_cost1')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('delivery_cost1'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="delivery_cost1" name="delivery_cost1" value="<?php echo e($info->delivery_cost1); ?>" required>
                        <?php if ($errors->has('delivery_cost1')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('delivery_cost1'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="pcode" class="col-sm-3 control-label">Outside City Cost <span style="color:red;">*</span></label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php if ($errors->has('delivery_cost2')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('delivery_cost2'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="delivery_cost2" name="delivery_cost2" value="<?php echo e($info->delivery_cost2); ?>" required>
                        <?php if ($errors->has('delivery_cost2')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('delivery_cost2'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                    <label for="pcode" class="col-sm-3 control-label">Description(Inside City) </label>
                    <div class="form-group row">
                      <div class="col-sm-12">
                          <textarea id="inside_details" name="inside_details" placeholder="Place some text here" style="width: 100%; height: 400px; font-size: 14px; line-height: 18px; border: 1px solid rgb(221, 221, 221); padding: 10px; display: none;"></textarea>
                      </div>
                    </div>
                    <textarea id="des1" style="display:none;"><?php echo e($info->inside_details); ?></textarea>

                    <label for="pcode" class="col-sm-3 control-label">Description(Outside City) </label>
                    <div class="form-group row">
                      <div class="col-sm-12">
                          <textarea id="outside_details" name="outside_details" placeholder="Place some text here" style="width: 100%; height: 400px; font-size: 14px; line-height: 18px; border: 1px solid rgb(221, 221, 221); padding: 10px; display: none;"></textarea>
                      </div>
                    </div>
                    <textarea id="des2" style="display:none;"><?php echo e($info->outside_details); ?></textarea>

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
      var des1 = $("#des1").val();
      var des2 = $("#des2").val();
      $('#inside_details,#outside_details').summernote({
        height: 300
      });
      $('#inside_details').summernote('code', des1);
      $('#outside_details').summernote('code', des2);
    });

  });

<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/back-end/delivery.blade.php ENDPATH**/ ?>