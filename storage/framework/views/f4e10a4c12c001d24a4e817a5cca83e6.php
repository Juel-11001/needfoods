

<?php $__env->startSection('title'); ?>
Sliders
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="content">
  <div class="container-fluid">
      <div class="row">
        <div class="col-md-5">

            <div class="card card-info">
                <div class="card-header">
                  <h3 class="card-title">Add Image</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form class="form-horizontal" method="POST" action="<?php echo e(url('admin/slider/save')); ?>" enctype="multipart/form-data">
                  <?php echo csrf_field(); ?>
                  <div class="card-body">
                    <div class="form-group row">
                      <label for="name" class="col-sm-3 control-label">Title</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="title" name="title" value="<?php echo e(old('title')); ?>" required placeholder="Enter title">
                        <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-sm-3 control-label">Image <span style="color:red;">(1200x500)*</span></label>
                      <div class="col-sm-9">
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" name="slider" class="custom-file-input <?php $__errorArgs = ['slider'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"  onchange="readURL(this);">
                            <label class="custom-file-label">Choose file</label>
                          </div>
                        </div>
                        <?php $__errorArgs = ['slider'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span style="color:red;color:red;display:block;clear: both;" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                      </div>
                    </div>
                    <div class="form-group">
                      <img id="img" src="" class="col-md-12 mt-4">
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
                <h3 class="card-title">All Images</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th style="width:80px;">SL#</th>
                      <th>Title</th>
                      <th>Image</th>
                      <th style="width:150px;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $sl = 1 ?>
                      <?php $__currentLoopData = $sliders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <td><?php echo e($sl); ?></td>
                        <td style="display:none;"><?php echo e($slider->id); ?></td>
                        <td style="display:none;"><?php echo e($slider->position); ?></td>
                        <td style="display:none;"><?php echo e($slider->sts); ?></td>
                        <td><?php echo e($slider->title); ?></td>
                        <td><img src="<?php echo e(url('/'.$slider->img)); ?>" alt="<?php echo e($slider->title); ?>" width="300" /></td>
                        <td>
                          <div class="col-md-12">
                            <button type="button" class="deletebtn btn btn-danger btn-xs" data-toggle="modal" data-target="#deleteModal">Delete</button>
                          </div>
                        </td>
                      </tr>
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
    <div class="modal fade" id="deleteModal" style="display: none;" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content bg-danger">
            <div class="modal-header">
              <h4 class="modal-title">Delete Image</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
            <div class="modal-body">
              <p>
                Are you sure to delete the image?
              </p>
            </div>
            <div class="modal-footer justify-content-between">
              <button type="button" class="btn btn-outline-light" data-dismiss="modal">No</button>
              <form role="form" action="<?php echo e(url('admin/slider/delete')); ?>" method="post">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <input type="hidden" class="form-control" id="delete_id" name="delete_id" value="<?php echo e(old('delete_id')); ?>" required>
                <button type="submit" class="btn btn-outline-light">Yes</button>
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
    $(".deletebtn").click(function() {           
      var currentRow=$(this).closest("tr");             
      var id = currentRow.find("td:eq(1)").text()         
                
       $("#delete_id").val(id);
    });
  });

  function readURL(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();

          reader.onload = function (e) {
              $('#img').attr('src', e.target.result);
          };

          reader.readAsDataURL(input.files[0]);
      }
  }

<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/agent47/Sites/needfoods/resources/views/back-end/sliders.blade.php ENDPATH**/ ?>