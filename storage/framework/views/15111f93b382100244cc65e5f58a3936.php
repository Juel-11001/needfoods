

<?php $__env->startSection('title'); ?>
HomePage Setup
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="content">
  <div class="container-fluid">
      <div class="row">
          <div class="col-md-12">
              <div class="card card-info">
                  <div class="card-header">
                      <h3 class="card-title">Manage Home Page Sections</h3>
                  </div>
                  <!-- /.card-header -->
                  <!-- form start -->
                  <form class="form-horizontal" method="POST" action="<?php echo e(url('admin/home_setup/save')); ?>">
                      <?php echo csrf_field(); ?>
                      <div class="card-body">
                          <div class="col-md-5">

                              <!--<div class="card card-info">-->
                                  <!-- form start -->
                              <!--        <div class="card-body">-->
                              <!--            <div class="form-group row">-->
                              <!--                <div class="col-sm-offset-2 col-sm-10">-->
                              <!--                    <div class="form-check">-->
                              <!--                        <input type="checkbox" name="hotdeal" class="form-check-input" id="hotdeals" <?php if( $options->hotdeals ): ?> checked <?php endif; ?>>-->
                              <!--                        <label class="form-check-label" for="hotdeals">Show Hotdeal section</label>-->
                              <!--                    </div>-->
                              <!--                </div>-->
                              <!--            </div>-->

                              <!--        </div>-->
                                      <!-- /.card-body -->
                              <!--</div>-->

                              <div class="card card-info">
                                  <div class="card-header">
                                      <h3 class="card-title">Section 1 <small>(This is the latest items section)</small></h3>
                                  </div>
                                  <!-- /.card-header -->
                                  <!-- form start -->
                                      <div class="card-body">
                                          <div class="form-group row">
                                              <label for="section_name_1" class="col-sm-6 control-label">Section Title</label>
                                              <div class="col-sm-6">
                                                  <input type="text" class="form-control <?php $__errorArgs = ['section_name_1'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="section_name_1" name="section_name_1" value="<?php echo e($options->section_name_1); ?>">
                                                  <?php $__errorArgs = ['section_name_1'];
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
                                              <div class="col-sm-offset-2 col-sm-10">
                                                  <div class="form-check">
                                                      <input type="checkbox" name="section_1" class="form-check-input" id="section_1" <?php if( $options->section_1 ): ?> checked <?php endif; ?>>
                                                      <label class="form-check-label" for="section_1">Yes, show this section on homepage.</label>
                                                  </div>
                                              </div>
                                          </div>

                                      </div>
                                      <!-- /.card-body -->
                              </div>

                              <div class="card card-info">
                                  <div class="card-header">
                                      <h3 class="card-title">Section 2</h3>
                                  </div>
                                  <!-- /.card-header -->
                                  <!-- form start -->
                                  <div class="card-body">
                                      <div class="form-group row">
                                          <label for="section_name_2" class="col-sm-6 control-label">Section Title</label>
                                          <div class="col-sm-6">
                                              <input type="text" class="form-control <?php $__errorArgs = ['section_name_2'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="section_name_2" name="section_name_2" value="<?php echo e($options->section_name_2); ?>">
                                              <?php $__errorArgs = ['section_name_2'];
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
                                          <label for="section_ctg_2" class="col-sm-6 control-label">Select Category</label>
                                          <div class="col-sm-6">
                                              <select class="form-control <?php $__errorArgs = ['section_ctg_2'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="section_ctg_2">
                                                  <option disabled selected value="">Select</option>
                                                  <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                      <?php if($category->id == $options->section_ctg_2): ?>
                                                          <option selected value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                                      <?php else: ?>
                                                          <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                                      <?php endif; ?>
                                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                              </select>
                                              <?php $__errorArgs = ['section_ctg_2'];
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
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <div class="form-check">
                                                  <input type="checkbox" name="section_2" class="form-check-input" id="section_2" <?php if( $options->section_2 ): ?> checked <?php endif; ?>>
                                                  <label class="form-check-label" for="section_2">Yes, show this section on homepage.</label>
                                              </div>
                                          </div>
                                      </div>

                                  </div>
                                  <!-- /.card-body -->
                              </div>

                              <div class="card card-info">
                                  <div class="card-header">
                                      <h3 class="card-title">Section 3</h3>
                                  </div>
                                  <!-- /.card-header -->
                                  <!-- form start -->
                                  <div class="card-body">
                                      <div class="form-group row">
                                          <label for="section_name_3" class="col-sm-6 control-label">Section Title</label>
                                          <div class="col-sm-6">
                                              <input type="text" class="form-control <?php $__errorArgs = ['section_name_3'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="section_name_3" name="section_name_3" value="<?php echo e($options->section_name_3); ?>">
                                              <?php $__errorArgs = ['section_name_3'];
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
                                          <label for="section_ctg_3" class="col-sm-6 control-label">Select Category</label>
                                          <div class="col-sm-6">
                                              <select class="form-control <?php $__errorArgs = ['section_ctg_3'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="section_ctg_3">
                                                  <option disabled selected value="">Select</option>
                                                  <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                      <?php if($category->id == $options->section_ctg_3): ?>
                                                          <option selected value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                                      <?php else: ?>
                                                          <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                                      <?php endif; ?>
                                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                              </select>
                                              <?php $__errorArgs = ['section_ctg_3'];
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
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <div class="form-check">
                                                  <input type="checkbox" name="section_3" class="form-check-input" id="section_3" <?php if( $options->section_3 ): ?> checked <?php endif; ?>>
                                                  <label class="form-check-label" for="section_3">Yes, show this section on homepage.</label>
                                              </div>
                                          </div>
                                      </div>

                                  </div>
                                  <!-- /.card-body -->
                              </div>

                              <div class="card card-info">
                                  <div class="card-header">
                                      <h3 class="card-title">Section 4</h3>
                                  </div>
                                  <!-- /.card-header -->
                                  <!-- form start -->
                                  <div class="card-body">
                                      <div class="form-group row">
                                          <label for="section_name_4" class="col-sm-6 control-label">Section Title</label>
                                          <div class="col-sm-6">
                                              <input type="text" class="form-control <?php $__errorArgs = ['section_name_4'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="section_name_4" name="section_name_4" value="<?php echo e($options->section_name_4); ?>">
                                              <?php $__errorArgs = ['section_name_4'];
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
                                          <label for="section_ctg_4" class="col-sm-6 control-label">Select Category</label>
                                          <div class="col-sm-6">
                                              <select class="form-control <?php $__errorArgs = ['section_ctg_4'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="section_ctg_4">
                                                  <option disabled selected value="">Select</option>
                                                  <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                      <?php if($category->id == $options->section_ctg_4): ?>
                                                          <option selected value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                                      <?php else: ?>
                                                          <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                                                      <?php endif; ?>
                                                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                              </select>
                                              <?php $__errorArgs = ['section_ctg_4'];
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
                                          <div class="col-sm-offset-2 col-sm-10">
                                              <div class="form-check">
                                                  <input type="checkbox" name="section_4" class="form-check-input" id="section_4" <?php if( $options->section_4 ): ?> checked <?php endif; ?>>
                                                  <label class="form-check-label" for="section_4">Yes, show this section on homepage.</label>
                                              </div>
                                          </div>
                                      </div>

                                  </div>
                                  <!-- /.card-body -->
                              </div>
                              
                                <div class="card card-info">
                                  <div class="card-header">
                                      <h3 class="card-title">Section  <small>(This is the trending items section)</small></h3>
                                  </div>
                                  <!-- /.card-header -->
                                  <!-- form start -->
                                      <div class="card-body">
                                          <div class="form-group row">
                                              <label for="section_name_5" class="col-sm-6 control-label">Section 5 Title</label>
                                              <div class="col-sm-6">
                                                  <input type="text" class="form-control <?php $__errorArgs = ['section_name_5'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="section_name_5" name="section_name_5" value="<?php echo e($options->section_name_5); ?>">
                                                  <?php $__errorArgs = ['section_name_1'];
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
                                              <div class="col-sm-offset-2 col-sm-10">
                                                  <div class="form-check">
                                                      <input type="checkbox" name="section_5" class="form-check-input" id="section_5" <?php if( $options->section_5 ): ?> checked <?php endif; ?>>
                                                      <label class="form-check-label" for="section_5">Yes, show this section on homepage.</label>
                                                  </div>
                                              </div>
                                          </div>

                                      </div>
                                      <!-- /.card-body -->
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

  $(document).ready(function() {

    <?php if($errors->has('edit_name')): ?>
      $('#editModal').modal('show');
    <?php endif; ?>
    <?php if($errors->has('edit_sub_name') || $errors->has('edit_mctg')): ?>
      $('#editsubModal').modal('show');
      var mctg = <?php echo e(old('edit_mctg')); ?>;
      $("#edit_mctg").val(mctg);
    <?php endif; ?>

    $(".editmctg").click(function() {           
      var currentRow=$(this).closest("tr");             
      var id = currentRow.find("td:eq(1)").text();           
      var position = currentRow.find("td:eq(2)").text();           
      var sts = currentRow.find("td:eq(3)").text();           
      var name = currentRow.find("td:eq(4)").text();     

       console.log(id);               
       $("#edit_id").val(id);           
       $("#edit_name").val(name);           
       $("#edit_pos").val(position);

       if(sts == 1){
            $("#edit_sts").prop("checked", true);
        } else if(sts == 0){
            $("#edit_sts").prop("checked", false);
        }           

    });

    $(".editsub").click(function() {           
      var currentRow=$(this).closest("tr");             
      var id = currentRow.find("td:eq(1)").text();           
      var name = currentRow.find("td:eq(2)").text();     
      var mctg = currentRow.find("td:eq(3)").text();           
      var sts = currentRow.find("td:eq(4)").text();           
            
       $("#edit_sub_id").val(id);           
       $("#edit_sub_name").val(name);           
       $("#edit_mctg").val(mctg);

       if(sts == 1){
            $("#edit_sub_sts").prop("checked", true);
        } else if(sts == 0){
            $("#edit_sub_sts").prop("checked", false);
        }           

    });
  });

<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/agent47/Sites/needfoods/resources/views/back-end/home_page_setup.blade.php ENDPATH**/ ?>