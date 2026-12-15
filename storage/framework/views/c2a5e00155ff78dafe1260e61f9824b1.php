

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
                  <h3 class="card-title">Add Category</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form class="form-horizontal" method="POST" action="<?php echo e(url('admin/category/save')); ?>" enctype="multipart/form-data">
                  <?php echo csrf_field(); ?>
                  <div class="card-body">
                      
                    <div class="form-group row">
                        
                      <label for="name" class="col-sm-3 control-label">Category Name</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name" name="name" value="<?php echo e(old('name')); ?>" required placeholder="Enter category name">
                        <?php $__errorArgs = ['name'];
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
                      
                      
                       <label for="name" class="col-sm-3 control-label">Category Position</label>
                      <div class="col-sm-9 mt-1">
                          
                        
                           
                        <input type="text" class="form-control <?php $__errorArgs = ['pos'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="pos" name="pos" value="<?php echo e(old('pos')); ?>" required placeholder="Enter category position">
                        
                        <?php $__errorArgs = ['name'];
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
                      <label class="col-sm-3 control-label">Banner(1200x350) <span style="color:red;"></span></label>
                      <div class="col-sm-9">
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" name="photo" class="custom-file-inpu">
                          </div>
                        </div>
                      </div>
                    </div>
                    
                     <div class="form-group row">
                      <label class="col-sm-3 control-label">Icon(250x250) <span style="color:red;"></span></label>
                      <div class="col-sm-9">
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" name="icon" class="custom-file-inpu">
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    
                   
                    <div class="form-group row">
                      <div class="col-sm-offset-2 col-sm-10">
                        <div class="form-check">
                          <input type="checkbox" name="sts" class="form-check-input" id="sts" <?php if( old('sts') ): ?> checked <?php endif; ?>>
                          <label class="form-check-label" for="sts">Display as Menu</label>
                        </div>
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

            <div class="card card-info">
                <div class="card-header">
                  <h3 class="card-title">Add Sub Category</h3>
                </div>
                <!-- /.card-header -->
                <!-- form start -->
                <form class="form-horizontal" method="POST" action="<?php echo e(url('admin/category/savesub')); ?>" enctype="multipart/form-data">
                  <?php echo csrf_field(); ?>
                  <div class="card-body">
                    <div class="form-group row">
                      <label for="name" class="col-sm-3 control-label">Category Name</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php $__errorArgs = ['subname'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="subname" name="subname" value="<?php echo e(old('subname')); ?>" required placeholder="Enter category name">
                        <?php $__errorArgs = ['subname'];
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
                    
                     <div class="form-group row" style="display:none;">
                      <label class="col-sm-3 control-label">Banner(1200x350) <span style="color:red;">*</span></label>
                      <div class="col-sm-9">
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" name="photo" class="custom-file-inpu">
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    
                     <div class="form-group row" style="display:none;">
                      <label class="col-sm-3 control-label">Icon(250x250) <span style="color:red;">*</span></label>
                      <div class="col-sm-9">
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" name="icon" class="custom-file-inpu">
                          </div>
                        </div>
                      </div>
                    </div>
                   
                    <div class="form-group row">
                      <label for="name" class="col-sm-3 control-label">Main Category</label>
                      <div class="col-sm-9">
                        <select class="form-control <?php $__errorArgs = ['mctg'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" name="mctg" required>
                          <option disabled selected value="">Select</option>
                          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['mctg'];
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
                          <input type="checkbox" name="substs" class="form-check-input" id="substs" <?php if( old('substs') ): ?> checked <?php endif; ?>>
                          <label class="form-check-label" for="substs">Display as Sub-Menu</label>
                        </div>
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
                <h3 class="card-title">All Categories</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                  <thead>
                    <tr>
                      <th style="width:80px;">SL#</th>
                      <th>Name</th>
                      <th>Banner</th>
                      <th>Icon</th>
                      <th style="width:150px;">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $sl = 1 ?>
                      <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                      <tr>
                        <!--<td><?php echo e($sl); ?></td>-->
                        <td><?php echo e($category->position); ?></td>
                        <td style="display:none;"><?php echo e($category->id); ?></td>
                        <td style="display:none;"><?php echo e($category->position); ?></td>
                        <td style="display:none;"><?php echo e($category->sts); ?></td>
                        <td><?php echo e($category->name); ?></td>
                        <td>
                         <?php if($category->photo): ?>
                        <img src="<?php echo e(asset('/')); ?>/image/banner/<?php echo e($category->photo); ?>" height="100" width="100" />
                        <?php else: ?>
                        --
                        <?php endif; ?>
                        </td>
                        
                          <td>
                         <?php if($category->icon): ?>
                        <img src="<?php echo e(asset('/')); ?>/image/banner/<?php echo e($category->icon); ?>" height="100" width="100" />
                        <?php else: ?>
                        --
                        <?php endif; ?>
                        </td>
                        
                        <td>
                          <div class="col-md-12">
                            <button type="button" class="editmctg btn btn-success btn-xs" data-toggle="modal" data-target="#editModal">Edit</button>
                            
                            <?php if($category->photo): ?>
                             <a href="<?php echo e(route('category.image.remove',$category->id)); ?>" class="dsub btn btn-warning btn-xs ">Remove Banner</a>
                             <?php endif; ?>
                             
                             <?php if($category->icon): ?>
                             <a href="<?php echo e(route('category.icon.remove',$category->id)); ?>" class="dsub btn btn-primary btn-xs ">Remove Icon</a>
                             <?php endif; ?>
                             
                            <a href="<?php echo e(route('category.delete',$category->id)); ?>" class="dmctg btn btn-danger btn-xs">Delete</a>
                          </div>
                        </td>
                      </tr>
                        <?php $__currentLoopData = App\Category::where('mctg',$category->id)->orderBy('id')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subctg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                          <td></td>
                          <td style="display:none;"><?php echo e($subctg->id); ?></td>
                          <td style="display:none;"><?php echo e($subctg->name); ?></td>
                          <td style="display:none;"><?php echo e($subctg->mctg); ?></td>
                          <td style="display:none;"><?php echo e($subctg->sts); ?></td>
                          <td><i class="fas fa-arrow-right"></i> <?php echo e($subctg->name); ?></td>
                          <td>
                        <!--<?php if($subctg->photo): ?>-->
                        <!--<img src="<?php echo e(asset('/')); ?>/image/banner/<?php echo e($subctg->photo); ?>" height="100" width="100" />-->
                        <!--<?php else: ?>-->
                        <!------>
                        <!--<?php endif; ?>-->
                        </td>
                        
                          <td>
                        <!-- <?php if($subctg->icon): ?>-->
                        <!--<img src="<?php echo e(asset('/')); ?>/image/banner/<?php echo e($subctg->icon); ?>" height="100" width="100" />-->
                        <!--<?php else: ?>-->
                        <!------>
                        <!--<?php endif; ?>-->
                        </td>
                        
                        
                          <td>
                            <div class="col-md-12">
                              <button type="button" class="editsub btn btn-success btn-xs" data-toggle="modal" data-target="#editsubModal">Edit</button>
                              <a href="<?php echo e(route('category.delete',$subctg->id)); ?>" class="dsub btn btn-danger btn-xs ">Delete</a>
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
    <div class="modal fade" id="editModal" style="display: none;" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Edit Category</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
              </button>
            </div>
            <div class="modal-body">
              <!-- form start -->
              <form role="form" action="<?php echo e(url('admin/category/edit')); ?>" method="post" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="card-body">
                  <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" class="form-control <?php $__errorArgs = ['edit_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="edit_name" name="edit_name" value="<?php echo e(old('edit_name')); ?>" autocomplete="off" required>
                    <input type="hidden" class="form-control" id="edit_id" name="edit_id" value="<?php echo e(old('edit_id')); ?>" required>
                    <?php $__errorArgs = ['edit_name'];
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
                    
                     <label>Category Position</label>
                    <input type="number" class="form-control" id="edit_pos" name="edit_pos" value="<?php echo e(old('edit_pos')); ?>" required>
                     <?php $__errorArgs = ['edit_pos'];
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
                  
                    <div class="form-group row">
                      <label class="col-sm-3 control-label">Banner (1200x350)<span style="color:red;">*</span></label>
                      <div class="col-sm-9">
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" name="photo" class="custom-file-inpu">
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    
                       <div class="form-group row">
                      <label class="col-sm-3 control-label">Icon (250x250)<span style="color:red;">*</span></label>
                      <div class="col-sm-9">
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" name="icon" class="custom-file-inpu">
                          </div>
                        </div>
                      </div>
                    </div>
                    
                    
                  <div class="form-check">
                    <label class="form-check-label"><input class="form-check-input" id="edit_sts" name="edit_sts" <?php if( old('edit_sts') ): ?> checked <?php endif; ?> type="checkbox"> Display as Menu</label>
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

    <!----  edit Model ----->
      <div class="modal fade" id="editsubModal" style="display: none;" aria-hidden="true">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h4 class="modal-title">Edit Sub-Category</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
                </button>
              </div>
              <div class="modal-body">
                <!-- form start -->
                <form role="form" action="<?php echo e(url('admin/category/editsub')); ?>" method="post">
                  <?php echo csrf_field(); ?>
                  <?php echo method_field('PUT'); ?>
                  <div class="card-body">
                    <div class="form-group">
                      <label>Category Name</label>
                      <input type="text" class="form-control <?php $__errorArgs = ['edit_sub_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="edit_sub_name" name="edit_sub_name" value="<?php echo e(old('edit_sub_name')); ?>" autocomplete="off" required>
                      <input type="hidden" class="form-control" id="edit_sub_id" name="edit_sub_id" value="<?php echo e(old('edit_sub_id')); ?>" required>
                      <?php $__errorArgs = ['edit_sub_name'];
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
                    <div class="form-group">
                      <label>Main-Category</label>
                        <select class="form-control <?php $__errorArgs = ['edit_mctg'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="edit_mctg" name="edit_mctg" required>
                          <option disabled selected value="">Select</option>
                          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>"><?php echo e($category->name); ?></option>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['edit_mctg'];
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
                    <div class="form-check">
                      <label class="form-check-label"><input class="form-check-input" id="edit_sub_sts" name="edit_sub_sts" <?php if( old('edit_sub_sts') ): ?> checked <?php endif; ?> type="checkbox"> Display as Menu</label>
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
      
       <div class="modal fade" id="deleteModal">
    <div class="modal-dialog">
      <div class="modal-content bg-danger">
        <div class="modal-header">
          <h4 class="modal-title">Delete Confirm</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Are you sure to delete the item?</p>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-outline-light" data-dismiss="modal">No</button>
          <form action="" method="post" id="deleteform">
            <?php echo csrf_field(); ?>
            <?php echo method_field('delete'); ?>
            <button type="submit" class="btn btn-outline-light">Yes</button>
          </form>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->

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
      var photo = currentRow.find("td:eq(5)").text();     

       console.log(photo);
       $("#edit_id").val(id);
       $("#edit_name").val(name);
       $("#edit_photo").val(photo);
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
    
    
    
     $('#products tbody').on( 'click', '.delete', function () {
        var id = $(this).attr('data-id');
        var action = "<?php echo e(url('admin/product/delete')); ?>/"+id;
        $("#deleteform").attr("action",action);
    });
    
    
  });

<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/agent47/Sites/needfoods/resources/views/back-end/categories.blade.php ENDPATH**/ ?>