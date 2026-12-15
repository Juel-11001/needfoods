

<?php $__env->startSection('title'); ?>
Edit Product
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
  <form class="form-horizontal" method="POST" action="<?php echo e(url('admin/product/update/'.$product->id)); ?>" accept-charset="utf-8" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('put'); ?>
      <div class="row">
        <div class="col-md-9">

            <div class="card card-info">
                <div class="card-header">
                  <h3 class="card-title">Edit Product</h3>
                </div>
                <!-- /.card-header -->
                  <div class="card-body">
                    <div class="form-group row">
                      <label for="name" class="col-sm-3 control-label">Product Name <span style="color:red;">*</span></label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php if ($errors->has('name')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('name'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="name" name="name" value="<?php echo e($product->title); ?>" required placeholder="Enter product name">
                        <?php if ($errors->has('name')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('name'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                    
                     <div class="form-group row">
                      <label for="unit" class="col-sm-3 control-label">Product Weight</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php if ($errors->has('unit')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('unit'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="unit" name="unit" value="<?php echo e($product->unit); ?>"  placeholder="Enter product unit">
                        <?php if ($errors->has('unit')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('unit'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                    
                    
                    
                    <div class="form-group row">
                      <label for="pcode" class="col-sm-3 control-label">Product Code</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php if ($errors->has('pcode')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('pcode'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="pcode" name="pcode" value="<?php echo e($product->pcode); ?>" placeholder="Enter product code">
                        <?php if ($errors->has('pcode')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('pcode'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="phone" class="col-sm-3 control-label">Phone number(s)</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php if ($errors->has('phone')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('phone'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="phone" name="phone" value="<?php echo e($product->phone); ?>" placeholder="Enter phone number(s) separated by commas(,)">
                        <?php if ($errors->has('phone')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('phone'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label for="bkash" class="col-sm-3 control-label">Bkash Marchent</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control <?php if ($errors->has('bkash')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('bkash'); ?> is-invalid <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>" id="bkash" name="bkash" value="<?php echo e($product->bkash); ?>" placeholder="Enter bkash Marchent number">
                        <?php if ($errors->has('bkash')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('bkash'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                    
                    
                     <div class="form-group row">
                      <label for="bkash" class="col-sm-3 control-label">Rating</label>
                      <div class="col-sm-9">
                        <input type="number" class="form-control" id="rating" name="rating" value="<?php echo e($product->rating); ?>" placeholder="Enter initial rating" max="5"  min="1">
                      </div>
                    </div>
                    
                    
                     <div class="form-group row">
                      <label for="bkash" class="col-sm-3 control-label">Display Position</label>
                      <div class="col-sm-9">
                        <input type="number" class="form-control" id="position" name="position"  value="<?php echo e($product->position); ?>" placeholder="Enter initial display position">
                      </div>
                    </div>
                    
                    
                    <div class="form-group row">
                      <label for="pcode" class="col-sm-3 control-label">Flash Sale</label>
                      <div class="col-sm-offset-2 col-sm-9">
                        <div class="form-check">
                          <input type="checkbox" name="hot" class="form-check-input" id="hot" <?php if( $hotdeal ): ?> checked <?php endif; ?>>
                          <label class="form-check-label" for="hot">Add as Flash Sale item</label>
                        </div>
                      </div>
                    </div>
                    
                    
                        <div class="form-group row">
                      <label for="pcode" class="col-sm-3 control-label">Top Selling</label>
                      <div class="col-sm-offset-2 col-sm-9">
                        <div class="form-check">
                          <input type="checkbox" name="trending" class="form-check-input" id="trending" <?php if( $product->trending!=null ): ?> checked <?php endif; ?> value="1">
                          <label class="form-check-label" for="trending">Add as Top Selling Product</label>
                        </div>
                      </div>
                    </div>
                    
                    
                    
                    
                      <div class="form-group row">
                      <label for="pcode" class="col-sm-3 control-label">Mega Offer</label>
                      <div class="col-sm-offset-2 col-sm-9">
                        <div class="form-check">
                          <input type="checkbox" name="clearance" class="form-check-input" id="clearance" <?php if($product->clearance!=null): ?> checked <?php endif; ?> value="1">
                          <label class="form-check-label" for="clearance">Add as Mega Offer item</label>
                        </div>
                      </div>
                    </div>
                    
                    
                  
                    
                    
                    
                  
                    
                    
                    <label>Upload Images(750X750):</label>
                    <div class="form-group row">
                      <div class="col-md-3" style="padding:0;">
                          <div class="border imgDiv">
                                  <img src="<?php if($product->img1): ?> <?php echo e(asset('/')); ?>image/product_image/<?php echo e($product->img1); ?> <?php else: ?> <?php echo e(asset('/')); ?>image/product_img.png <?php endif; ?>" id="img1" class="images">
                                  <input type="file" name="img1" id="valueImg1" class="upload" onchange="readURL1(this);">
                                  <input type="hidden" id="preimg1" value="<?php echo e($product->img1); ?>" name="preimg1" />
                          </div>
                          <input type="button" style="float:left;margin-left:5px;width: 140px;" class="btn btn-sm btn-info" value="Add">
                          <input type="button" style="float:left;margin-left:15px;padding: 4px 13px;" class="btn btn-sm btn-warning" value="x" id="r1">
                          <?php if ($errors->has('img1')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('img1'); ?>
                              <span style="color:red;color:red;display:block;clear: both;" role="alert">
                                  <strong><?php echo e($message); ?></strong>
                              </span>
                          <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                      <div class="col-md-3" style="padding:0;">
                          <div class="border imgDiv">
                                  <img src="<?php if($product->img2): ?> <?php echo e(asset('/')); ?>image/product_image/<?php echo e($product->img2); ?> <?php else: ?> <?php echo e(asset('/')); ?>image/product_img.png <?php endif; ?>" id="img2" class="images">
                                  <input type="file" name="img2" id="valueImg2" class="upload" onchange="readURL2(this);">
                                  <input type="hidden" id="preimg2" value="<?php echo e($product->img2); ?>" name="preimg2" />
                          </div>
                          <input type="button" style="float:left;margin-left:5px;width: 140px;" class="btn btn-sm btn-info" value="Add">
                          <input type="button" style="float:left;margin-left:15px;padding: 4px 13px;" class="btn btn-sm btn-warning" value="x" id="r2">
                          <?php if ($errors->has('img2')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('img2'); ?>
                              <span style="color:red;color:red;display:block;clear: both;" role="alert">
                                  <strong><?php echo e($message); ?></strong>
                              </span>
                          <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>

                      <div class="col-md-3" style="padding:0;">
                          <div class="border imgDiv">
                                  <img src="<?php if($product->img3): ?> <?php echo e(asset('/')); ?>image/product_image/<?php echo e($product->img3); ?> <?php else: ?> <?php echo e(asset('/')); ?>image/product_img.png <?php endif; ?>" id="img3" class="images">
                                  <input type="file" name="img3" id="valueImg3" class="upload" onchange="readURL3(this);">
                                  <input type="hidden" id="preimg3" value="<?php echo e($product->img3); ?>" name="preimg3" />
                          </div>
                          <input type="button" style="float:left;margin-left:5px;width: 140px;" class="btn btn-sm btn-info" value="Add">
                          <input type="button" style="float:left;margin-left:15px;padding: 4px 13px;" class="btn btn-sm btn-warning" value="x" id="r3">
                          <?php if ($errors->has('img3')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('img3'); ?>
                              <span style="color:red;color:red;display:block;clear: both;" role="alert">
                                  <strong><?php echo e($message); ?></strong>
                              </span>
                          <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                      <div class="col-md-3" style="padding:0;">
                          <div class="border imgDiv">
                                  <img src="<?php if($product->img4): ?> <?php echo e(asset('/')); ?>image/product_image/<?php echo e($product->img4); ?> <?php else: ?> <?php echo e(asset('/')); ?>image/product_img.png <?php endif; ?>" id="img4" class="images">
                                  <input type="file" name="img4" id="valueImg4" class="upload" onchange="readURL4(this);">
                                  <input type="hidden" id="preimg4" value="<?php echo e($product->img4); ?>" name="preimg4" />
                          </div>
                          <input type="button" style="float:left;margin-left:5px;width: 140px;" class="btn btn-sm btn-info" value="Add">
                          <input type="button" style="float:left;margin-left:15px;padding: 4px 13px;" class="btn btn-sm btn-warning" value="x" id="r4">
                          <?php if ($errors->has('img4')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('img4'); ?>
                              <span style="color:red;color:red;display:block;clear: both;" role="alert">
                                  <strong><?php echo e($message); ?></strong>
                              </span>
                          <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>

                    </div>
                    <br />
                    <label for="pcode" class="col-sm-3 control-label">Description <span style="color:red;">*</span></label>
                    <div class="form-group row">
                      <div class="col-sm-12">
                          <textarea id="long_description" name="long_description" placeholder="Place some text here" style="width: 100%; height: 400px; font-size: 14px; line-height: 18px; border: 1px solid rgb(221, 221, 221); padding: 10px; display: none;"><?php echo e($product->long_description); ?></textarea>
                      </div>
                    </div>
                    <textarea id="des" style="display:none;"><?php echo e($product->long_description); ?></textarea>
                    
                    
                    <div class="form-group row">
                        <label for="video" class="col-sm-3 control-label">Youtube embed Code (width="100%" height="550" ) </label>
                      <div class="col-sm-9">
                        <textarea type="text" class="form-control" id="video" name="video" rows="5" placeholder="Youtube embed Code"> <?php echo e($product->video); ?> </textarea>
                        <?php if ($errors->has('video')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('video'); ?>
                            <span class="invalid-feedback" role="alert">
                                <strong><?php echo e($message); ?></strong>
                            </span>
                        <?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
                      </div>
                    </div>
                    
                    
                      <div class="form-group row">
                        <label for="fb_link" class="col-sm-3 control-label">Facebook Link</label>
                      <div class="col-sm-9">
                          
                          <input  type="text" class="form-control"  id="fb_link" name="fb_link" placeholder="Place Product Facebbok Link" value="<?php echo e($product->fb_link); ?>">
                      </div>
                    </div>
                    
                    
                    
                    
                    
                     <div class="form-group row">
                        <label for="meta_title" class="col-sm-3 control-label">Meta Title</label>
                      <div class="col-sm-9">
                          <input  type="text" class="form-control"  id="meta_title" name="meta_title" placeholder="Place Product Meta title" value="<?php echo e($product->meta_title); ?>">
                      </div>
                    </div>
                    
                    
                    
                    
                       <div class="form-group row">
                        <label for="meta_tags" class="col-sm-3 control-label">Meta Tags</label>
                      <div class="col-sm-9">
                          <input  type="text" class="form-control"  id="meta_tags" name="meta_tags" placeholder="Place Product Meta tags" value="<?php echo e($product->meta_tags); ?>">
                      </div>
                    </div>
                    
                    
                    
                    <div class="form-group row">
                        <label for="meta_description" class="col-sm-3 control-label">Meta Description </label>
                      <div class="col-sm-9">
                        <textarea type="text" class="form-control" id="meta_description" name="meta_description" rows="4" placeholder="Meta description"><?php echo e($product->meta_description); ?></textarea>
                        <?php if ($errors->has('meta_description')) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first('meta_description'); ?>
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
                        <label for="rprice">Regular Price</label>
                        <input type="number" class="form-control" id="rprice" name="rprice" value="<?php echo e($product->rprice); ?>" placeholder="Regular Price">
                      </div>
                      <div class="form-group" style="display:none">
                        <label for="sprice">Member Price <span style="color:red;">*</span></label>
                        <input type="number" class="form-control" id="sprice" name="sprice" value="<?php echo e($product->sprice); ?>" placeholder="Member Price">
                      </div>
                      
                      
                       <div class="form-group">
                        <label for="discount">Discount(%)</label>
                        <input type="number" class="form-control" id="discount" name="discount"  placeholder="0" value="<?php echo e($product->discount); ?>">
                      </div>
                      
                      <div class="form-group">
                          <label for="qty">Qty <span style="color:red;">*</span></label>
                          <input type="number" class="form-control" id="qty" name="qty" value="<?php echo e($product->qty); ?>" placeholder="Available quantity">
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
                                        <input class="ctgs form-check-input" name="pr_ctg[]" value="<?php echo e($category->id); ?>" type="checkbox" <?php if(in_array($category->id,$ctgs)): ?> checked <?php endif; ?> >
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
                                              <input class="ctgs form-check-input" name="pr_ctg[]" value="<?php echo e($subctg->id); ?>" type="checkbox" <?php if(in_array($subctg->id,$ctgs)): ?> checked <?php endif; ?> >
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
              <!-- /.card -->
              <div class="card card-warning">
                <div class="card-header">
                  <h3 class="card-title">Select Variations </h3>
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
                                              <input class="ctgs form-check-input" name="variations[]" value="<?php echo e($option->id); ?>" type="checkbox" <?php if(in_array($option->id,$ops)): ?> checked <?php endif; ?>>
                                              <?php echo e($option->option); ?>

                                          </label>
                                        </div>
                                        
                                        <?php
                                    $product_variation_price = \App\ProductVariation::select('variant_price')
                                    ->where('variation_id', $option->id)
                                    ->where('product_id', $product->id)
                                    ->first();
                                        ?>
                                        
                                        <div class="">
                                            <input class="ml-2" name="variation_prices[]" type="number" placeholder="Enter Price"  <?php if($product_variation_price): ?> value="<?php echo e($product_variation_price->variant_price); ?>" <?php endif; ?>>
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
                    <button type="submit" name="action" value="publish" class="btn btn-block bg-gradient-success btn-sm">Save</button>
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
    $(function () {
      // Summernote
      var des = $("#des").val();
      $('#long_description').summernote({
        height: 500
      });

      $('#long_description').summernote('code', des);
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
        $("#preimg1").val("");
    });

    $("#r2").click(function(){
        $('#img2').attr('src', '<?php echo e(asset('/')); ?>image/product_img.png').width(185).height(185);
        $("#valueImg2").val("");
        $("#preimg2").val("");
    });

    $("#r3").click(function(){
        $('#img3').attr('src', '<?php echo e(asset('/')); ?>image/product_img.png').width(185).height(185);
        $("#valueImg3").val("");
        $("#preimg3").val("");
    });

    $("#r4").click(function(){
        $('#img4').attr('src', '<?php echo e(asset('/')); ?>image/product_img.png').width(185).height(185);
        $("#valueImg4").val("");
        $("#preimg4").val("");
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

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/back-end/editproduct.blade.php ENDPATH**/ ?>