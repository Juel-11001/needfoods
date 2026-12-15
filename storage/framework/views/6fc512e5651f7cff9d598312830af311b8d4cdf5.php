

<?php $__env->startSection('title'); ?>
Categories
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="content">
  <div class="container-fluid">
      <div class="row">
        <div class="col-md-5">

            <div class="card card-info">
                <div class="card-header">
                  <h3 class="card-title">Add Variation Option</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form class="form-horizontal" method="POST" action="<?php echo e(url('admin/variation/save_option')); ?>">
                  <?php echo csrf_field(); ?>
                  <div class="card-body">
                    <div class="form-group row">
                      <label for="option" class="col-sm-3 control-label">Option Name</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php if ($errors->has('option')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('option'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="option" name="option" value="<?php echo e(old('option')); ?>" required placeholder="Enter option name">
                        <?php if ($errors->has('option')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('option'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="variation_id" class="col-sm-3 control-label">Variation Name</label>
                      <div class="col-sm-9">
                        <select class="form-control <?php if ($errors->has('variation_id')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('variation_id'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" name="variation_id" required>
                          <option disabled selected value="">Select</option>
                          <?php $__currentLoopData = $variations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($variation->id); ?>"><?php echo e($variation->name); ?></option>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php if ($errors->has('variation_id')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('variation_id'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer">
                    <button type="submit" class="btn btn-info">Save</button>
                  </div>
                  <!-- /.card-footer -->
                </form>
            </div>

        </div>

        <div class="col-md-7">

          <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Variations</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th style="width:80px;">SL#</th>
                      <th>Name</th>
                      <th style="width:150px;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $sl = 1 ?>
                      <?php $__currentLoopData = $variations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <td><?php echo e($sl); ?></td>
                        <td style="display:none;"><?php echo e($variation->id); ?></td>
                        <td><?php echo e($variation->name); ?></td>
                        <td>

                        </td>
                      </tr>
                        <?php $__currentLoopData = App\VariationsOption::where('variation_id',$variation->id)->orderBy('id')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                          <td></td>
                          <td style="display:none;"><?php echo e($option->id); ?></td>
                          <td style="display:none;"><?php echo e($option->option); ?></td>
                          <td style="display:none;"><?php echo e($option->variation_id); ?></td>
                          <td><i class="fas fa-arrow-right"></i> <?php echo e($option->option); ?></td>
                          <td>
                            <div class="col-md-12">
                              <button type="button" class="editsub btn btn-success btn-xs col-sm-12" data-toggle="modal" data-target="#editsubModal">Edit</button>
                            </div>
                          </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <?php $sl++ ?>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>

        </div>
      </div>
  </div><!--/. container-fluid -->

    <!----  edit Model ----->
    <div class="modal fade" id="editsubModal" style="display: none;" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Edit Variation Option</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- form start -->
                    <form role="form" action="<?php echo e(url('admin/variation/editsub')); ?>" method="post">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Option Name</label>
                                <input type="text" class="form-control <?php if ($errors->has('edit_opt_name')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('edit_opt_name'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="edit_opt_name" name="edit_opt_name" value="<?php echo e(old('edit_opt_name')); ?>" autocomplete="off" required>
                                <input type="hidden" class="form-control" id="edit_opt_id" name="edit_opt_id" value="<?php echo e(old('edit_opt_id')); ?>" required>
                                <?php if ($errors->has('edit_opt_name')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('edit_opt_name'); ?>
                                <span class="invalid-feedback" role="alert">
                              <strong><?php echo e($message); ?></strong>
                          </span>
                                <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                            </div>
                            <div class="form-group">
                                <label>Variation Name</label>
                                <select class="form-control <?php if ($errors->has('edit_var')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('edit_var'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="edit_var" name="edit_var" required>
                                    <option disabled selected value="">Select</option>
                                    <?php $__currentLoopData = $variations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($variation->id); ?>"><?php echo e($variation->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php if ($errors->has('edit_var')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('edit_var'); ?>
                                <span class="invalid-feedback" role="alert">
                                    <strong><?php echo e($message); ?></strong>
                                </span>
                                <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                            </div>
                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <!----- end models ----->


</section>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
  <?php $__currentLoopData = ['success','error']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <?php if(Session::has('msg-'.$type)): ?>
        toastr.<?php echo e($type); ?>('<?php echo e(Session::get('msg-'.$type)); ?>');
      <?php endif; ?>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  $(document).ready(function() {

    <?php if($errors->has('edit_name')): ?>
      $('#editModal').modal('show');
    <?php endif; ?>
    <?php if($errors->has('edit_opt_name') || $errors->has('edit_var')): ?>
      $('#editsubModal').modal('show');
      var mctg = <?php echo e(old('edit_var')); ?>;
      $("#edit_var").val(mctg);
    <?php endif; ?>

    $(".editsub").click(function() {           
      var currentRow=$(this).closest("tr");             
      var id = currentRow.find("td:eq(1)").text();           
      var name = currentRow.find("td:eq(2)").text();     
      var mctg = currentRow.find("td:eq(3)").text();          
            
       $("#edit_opt_id").val(id);           
       $("#edit_opt_name").val(name);           
       $("#edit_var").val(mctg);
           

    });
  });

<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/back-end/variations.blade.php ENDPATH**/ ?>