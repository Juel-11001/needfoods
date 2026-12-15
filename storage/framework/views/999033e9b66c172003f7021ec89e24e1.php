

<?php $__env->startSection('title'); ?>
New Product
<?php $__env->stopSection(); ?>

<?php $__env->startSection('style'); ?>
.imgDiv {
    width:195px; height:195px;
}
.images {
    width:195px; height:195px; padding:5px;
}
.upload {
    width:145px; height:33px;opacity:0;position:relative;left: 0;top:0;z-index: 20;
}
::-webkit-scrollbar {
  width: 15px;
}

/* Track */
::-webkit-scrollbar-track {
  box-shadow: inset 0 0 5px grey;
  border-radius: 5px;
}

/* Handle */
::-webkit-scrollbar-thumb {
  background: #bec3bf;
  border-radius: 5px;
}

/* Handle on hover */
::-webkit-scrollbar-thumb:hover {
  background: #9fa2a0;
}
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="content">
  <div class="container-fluid">
  <!-- form start -->
  <form class="form-horizontal" method="POST" action="<?php echo e(url('admin/product/save')); ?>" accept-charset="utf-8" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
      <div class="row">
        <div class="col-md-9">

            <div class="card card-info">
                <div class="card-header">
                  <h3 class="card-title">Add Product</h3>
                </div>
                <!-- /.card-header -->
                  <div class="card-body">
                      
                    <div class="form-group row">
                      <label for="name" class="col-sm-3 control-label">Product Name <span style="color:red;">*</span></label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="name" name="name" value="<?php echo e(old('name')); ?>" required placeholder="Enter product name">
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
                      <label for="unit" class="col-sm-3 control-label">Product Weight</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php $__errorArgs = ['unit'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="unit" name="unit" value="<?php echo e(old('unit')); ?>"  placeholder="Enter product unit">
                        <?php $__errorArgs = ['unit'];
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
                      <label for="pcode" class="col-sm-3 control-label">Product Code</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php $__errorArgs = ['pcode'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="pcode" name="pcode" value="<?php echo e(old('pcode')); ?>" placeholder="Enter product code">
                        <?php $__errorArgs = ['pcode'];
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
                      <label for="phone" class="col-sm-3 control-label">Phone number(s)</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="phone" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="Enter phone number(s) separated by commas(,)">
                        <?php $__errorArgs = ['phone'];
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
                      <label for="bkash" class="col-sm-3 control-label">Bkash Marchent</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php $__errorArgs = ['bkash'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="bkash" name="bkash" value="<?php echo e(old('bkash')); ?>" placeholder="Enter bkash Marchent number">
                        <?php $__errorArgs = ['bkash'];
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
                      <label for="bkash" class="col-sm-3 control-label">Rating</label>
                      <div class="col-sm-9">
                        <input type="number" class="form-control" id="rating" name="rating" value="5" placeholder="Enter initial rating" max="5"  min="1">
                      </div>
                    </div>
                    
                    
                    <div class="form-group row">
                      <label for="bkash" class="col-sm-3 control-label">Display Position</label>
                      <div class="col-sm-9">
                        <input type="number" class="form-control" id="position" name="position"  placeholder="Enter initial display position">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label for="pcode" class="col-sm-3 control-label">Flash Sale</label>
                      <div class="col-sm-offset-2 col-sm-9">
                        <div class="form-check">
                          <input type="checkbox" name="hot" class="form-check-input" id="hot" <?php if( old('hot') ): ?> checked <?php endif; ?>>
                          <label class="form-check-label" for="hot">Add as Flash Sale item</label>
                        </div>
                      </div>
                    </div>
                    
                    
                         <div class="form-group row">
                      <label for="pcode" class="col-sm-3 control-label">Top Selling</label>
                      <div class="col-sm-offset-2 col-sm-9">
                        <div class="form-check">
                          <input type="checkbox" name="trending" class="form-check-input" id="trending" <?php if( old('trending') ): ?> checked <?php endif; ?> value="1">
                          <label class="form-check-label" for="trending">Add as Top Selling Product</label>
                        </div>
                      </div>
                    </div>
                    
                    
                    
                    <div class="form-group row">
                      <label for="pcode" class="col-sm-3 control-label">Mega Offer</label>
                      <div class="col-sm-offset-2 col-sm-9">
                        <div class="form-check">
                          <input type="checkbox" name="clearance" class="form-check-input" id="clearance" <?php if( old('clearance') ): ?> checked <?php endif; ?> value="1">
                          <label class="form-check-label" for="clearance">Add as Mega Offer item</label>
                        </div>
                      </div>
                    </div>
                    
                    
                 
                    
                    <label for="usr">Upload Images(750X750):</label>
                    <div class="form-group row">
                      <div class="col-md-3" style="padding:0;">
                          <div class="border imgDiv">
                                  <img src="<?php echo e(asset('/')); ?>image/product_img.png" id="img1" class="images">
                                  <input type="file" name="img1" id="valueImg1" value="product_img.png" class="upload" onchange="readURL1(this);">
                          </div>
                          <input type="button" style="float:left;margin-left:5px;width: 140px;" class="btn btn-sm btn-info" value="Add">
                          <input type="button" style="float:left;margin-left:15px;padding: 4px 13px;" class="btn btn-sm btn-warning" value="x" id="r1">
                          <?php $__errorArgs = ['img1'];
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
                      <div class="col-md-3" style="padding:0;">
                          <div class="border imgDiv">
                                  <img src="<?php echo e(asset('/')); ?>image/product_img.png" id="img2" class="images">
                                  <input type="file" name="img2" id="valueImg2" class="upload" onchange="readURL2(this);">
                          </div>
                          <input type="button" style="float:left;margin-left:5px;width: 140px;" class="btn btn-sm btn-info" value="Add">
                          <input type="button" style="float:left;margin-left:15px;padding: 4px 13px;" class="btn btn-sm btn-warning" value="x" id="r2">
                          <?php $__errorArgs = ['img2'];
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

                      <div class="col-md-3" style="padding:0;">
                          <div class="border imgDiv">
                                  <img src="<?php echo e(asset('/')); ?>image/product_img.png" id="img3" class="images">
                                  <input type="file" name="img3" id="valueImg3" class="upload" onchange="readURL3(this);">
                          </div>
                          <input type="button" style="float:left;margin-left:5px;width: 140px;" class="btn btn-sm btn-info" value="Add">
                          <input type="button" style="float:left;margin-left:15px;padding: 4px 13px;" class="btn btn-sm btn-warning" value="x" id="r3">
                          <?php $__errorArgs = ['img3'];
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
                      <div class="col-md-3" style="padding:0;">
                          <div class="border imgDiv">
                                  <img src="<?php echo e(asset('/')); ?>image/product_img.png" id="img4" class="images">
                                  <input type="file" name="img4" id="valueImg4" class="upload" onchange="readURL4(this);">
                          </div>
                          <input type="button" style="float:left;margin-left:5px;width: 140px;" class="btn btn-sm btn-info" value="Add">
                          <input type="button" style="float:left;margin-left:15px;padding: 4px 13px;" class="btn btn-sm btn-warning" value="x" id="r4">
                          <?php $__errorArgs = ['img4'];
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
                    <br />

                    <label for="pcode" class="col-sm-3 control-label">Description <span style="color:red;">*</span></label>
                    <div class="form-group row">
                      <div class="col-sm-12">
                          <textarea id="long_description" name="long_description" placeholder="Place some text here" style="width: 100%; height: 400px; font-size: 14px; line-height: 18px; border: 1px solid rgb(221, 221, 221); padding: 10px; display: none;"></textarea>
                      </div>
                    </div>
                    <textarea id="des" style="display:none;"><?php echo e(old('description')); ?></textarea>
                    
                    <div class="form-group row">
                        <label for="video" class="col-sm-3 control-label">Youtube embed Code (width="100%" height="550" ) </label>
                      <div class="col-sm-9">
                        <textarea type="text" class="form-control" id="video" name="video" rows="5" placeholder="Youtube embed Code"></textarea>
                        <?php $__errorArgs = ['video'];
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
                        <label for="fb_link" class="col-sm-3 control-label">Facebook Link</label>
                      <div class="col-sm-9">
                          
                          <input  type="text" class="form-control"  id="fb_link" name="fb_link" placeholder="Place Product Facebbok Link" value="<?php echo e(old('fb_link')); ?>">
                      </div>
                    </div>
                    
                    
                    
                      <div class="form-group row">
                        <label for="meta_title" class="col-sm-3 control-label">Meta Title</label>
                      <div class="col-sm-9">
                          <input  type="text" class="form-control"  id="meta_title" name="meta_title" placeholder="Place Product Meta title" value="<?php echo e(old('meta_title')); ?>">
                      </div>
                    </div>
                    
                    
                    
                    
                       <div class="form-group row">
                        <label for="meta_tags" class="col-sm-3 control-label">Meta Tags</label>
                      <div class="col-sm-9">
                          <input  type="text" class="form-control"  id="meta_tags" name="meta_tags" placeholder="Place Product Meta tags" value="<?php echo e(old('meta_tags')); ?>">
                      </div>
                    </div>
                    
                    
                    
                    <div class="form-group row">
                        <label for="meta_description" class="col-sm-3 control-label">Meta Description </label>
                      <div class="col-sm-9">
                        <textarea type="text" class="form-control" id="meta_description" name="meta_description" rows="4" placeholder="Meta description"></textarea>
                        <?php $__errorArgs = ['meta_description'];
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
                    
                    
                    
        
                    
                    
                  </div>
                  <!-- /.card-body -->
            </div>

        </div>

        <div class="col-md-3">
            
              <!-- /.card -->
              <div class="card card-warning">
                <div class="card-header">
                  <h3 class="card-title">Price & Qty</h3>
                </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                      <div class="form-group">
                        <label for="rprice">Regular Price <span style="color:red;">*</span></label>
                        <input type="number" class="form-control" id="rprice" name="rprice" value="<?php echo e(old('rprice')); ?>" placeholder="Regular Price">
                      </div>
                      
                      <div class="form-group"  style="display:none">
                        <label for="sprice">Member Price <span style="color:red;">*</span></label>
                        <input type="number" class="form-control" id="sprice" name="sprice" value="<?php echo e(old('sprice')); ?>" placeholder="Member Price">
                      </div>
                      
                      
                       <div class="form-group">
                        <label for="discount">Discount(%)</label>
                        <input type="number" class="form-control" id="discount" name="discount" value="<?php echo e(old('discount')); ?>" placeholder="0" value="0.00">
                      </div>
                      
                      <div class="form-group">
                        <label for="qty">Qty <span style="color:red;">*</span></label>
                        <input type="number" class="form-control" id="qty" name="qty" value="<?php echo e(old('qty')); ?>" placeholder="Available quantity">
                      </div>
                  </div>
                  <!-- /.card-body -->
              </div>
              
              
              
              
              <!-- /.card -->
              <div class="card card-warning">
                <div class="card-header">
                  <h3 class="card-title">Select Categories <span style="color:red;">*</span></h3>
                </div>
                  <!-- /.card-header -->
                  <div class="card-body" style="height: 400px;overflow-y: auto;">
                    <table id="alldata" class="table table-striped table-sm" style="width:100%">
                      <tbody>
                          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <tr>
                              <td style="display:none;"><?php echo e($category->id); ?></td>
                              <td>
                                <div class="form-group mb-0">
                                  <div class="form-check">
                                    <label class="form-check-label" style="display: block;">
                                        <input class="ctgs form-check-input" name="pr_ctg[]" value="<?php echo e($category->id); ?>" type="checkbox" required>
                                        <?php echo e($category->name); ?>

                                    </label>
                                  </div>
                                </div>
                              </td>
                          </tr>
                                <?php $__currentLoopData = App\Category::where('mctg',$category->id)->orderBy('id')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subctg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td style="display:none;"><?php echo e($subctg->id); ?></td>
                                    <td style="display:none;"><?php echo e($subctg->mctg); ?></td>
                                    <td style="display:none;"><?php echo e($subctg->name); ?></td>
                                    <td>
                                      <div class="form-group ml-4 mb-0">
                                        <div class="form-check">
                                          <label class="form-check-label" style="display: block;">
                                              <input class="ctgs form-check-input" name="pr_ctg[]" value="<?php echo e($subctg->id); ?>" type="checkbox" required>
                                              <?php echo e($subctg->name); ?>

                                          </label>
                                        </div>
                                      </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </tbody>
                    </table>
                  </div>
                  <!-- /.card-body -->
              </div>

              <div class="card card-warning">
                <div class="card-header">
                  <h3 class="card-title">Select Variations</h3>
                </div>
                  <!-- /.card-header -->
                  <div class="card-body" style="height: 400px;overflow-y: auto;">
                    <table id="alldata" class="table table-striped table-sm" style="width:100%">
                      <tbody>
                          <?php $__currentLoopData = $variations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $variation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <tr>
                              <td style="display:none;"><?php echo e($variation->id); ?></td>
                              <td>
                                <div class="form-group mb-0">
                                  <div class="form-check">
                                    <label class="form-check-label" style="display: block;">
                                        <?php echo e($variation->name); ?>

                                    </label>
                                  </div>
                                </div>
                              </td>
                          </tr>
                                <?php $__currentLoopData = App\VariationsOption::where('variation_id',$variation->id)->orderBy('id')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td style="display:none;"><?php echo e($option->id); ?></td>
                                    <td>
                                      <div class="form-group ml-4 mb-0 form-inline">
                                        <div class="form-check">
                                          <label class="form-check-label" style="display: block;">
                                              <input class="ctgs form-check-input" name="variations[]" value="<?php echo e($option->id); ?>" type="checkbox">
                                              <?php echo e($option->option); ?>

                                          </label>
                                        </div>
                                        
                                        <div class="">
                                            <input class="ml-2" name="variation_prices[]" type="number" placeholder="Enter Price">
                                        </div>
                                        
                                        
                                      </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </tbody>
                    </table>
                  </div>
                  <!-- /.card-body -->
              </div>

              <div class="card">
                  <!-- /.card-header -->
                  <div class="card-body">
                    <button type="submit" name="action" value="publish" class="btn btn-block bg-gradient-success btn-sm">Publish</button>
                  </div>
                  <!-- /.card-body -->
              </div>
              <!-- /.card -->
          </div>
          <!-- /.col -->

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
  
    <!--This is for discount product-->
    
    $("#discount").change(function(){
        var discount = parsfloat(this.val());
        var rprice = parsFloat($("#rprice").this.val());
        

       

    });
    
    
    <!--This is end discount-->
  
    $(function () {
      // Summernote
      var des = $("#des").val();
      $('#long_description').summernote({
        height: 500
      });

      <?php if(old('description')): ?>
        $('#long_description').summernote('code', des);
      <?php endif; ?>
    });

    $(".ctgs").change(function(){
        var selected = 0;
        $(".ctgs").each(function(){
            if($(this).is(':checked')){
                selected = 1;
            }

        });

        if(selected == 1){
            $(".ctgs").each(function(){
                $(this).prop("required",false);
            });
        } else {
            $(".ctgs").each(function(){
                $(this).prop("required",true);
            });
        }

    });

    $("#r1").click(function(){
        $('#img1').attr('src', '<?php echo e(asset('/')); ?>image/product_img.png').width(185).height(185);
        $("#valueImg1").val("");
    });

    $("#r2").click(function(){
        $('#img2').attr('src', '<?php echo e(asset('/')); ?>image/product_img.png').width(185).height(185);
        $("#valueImg2").val("");
    });

    $("#r3").click(function(){
        $('#img3').attr('src', '<?php echo e(asset('/')); ?>image/product_img.png').width(185).height(185);
        $("#valueImg3").val("");
    });

    $("#r4").click(function(){
        $('#img4').attr('src', '<?php echo e(asset('/')); ?>image/product_img.png').width(185).height(185);
        $("#valueImg4").val("");
    });
  });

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

  function readURL2(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();

          reader.onload = function (e) {
              $('#img2')
                  .attr('src', e.target.result).width(185).height(185);
          };

          reader.readAsDataURL(input.files[0]);
      }
  }
  function readURL3(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();

          reader.onload = function (e) {
              $('#img3')
                  .attr('src', e.target.result).width(185).height(185);
          };

          reader.readAsDataURL(input.files[0]);
      }
  }
  function readURL4(input) {
      if (input.files && input.files[0]) {
          var reader = new FileReader();

          reader.onload = function (e) {
              $('#img4')
                  .attr('src', e.target.result).width(185).height(185);
          };

          reader.readAsDataURL(input.files[0]);
      }
  }

<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/agent47/Sites/needfoods/resources/views/back-end/addproduct.blade.php ENDPATH**/ ?>