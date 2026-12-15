

<?php $__env->startSection('title'); ?>
Youtube Videos
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="content">
  <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">

          <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Videos Link</h3>
                <a href="<?php echo e(url('/admin/youtube_videos/create')); ?>" class="btn btn-primary float-right">Add New</a>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive">
                <div class="dataTables_wrapper dt-bootstrap4">
                  <table id="orders" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="products">
                    <thead>
                      <tr>
                        <th style="width:50px;">SL#</th>
                        <th style="width:65px;">Photo</th>
                        <th>Video Link</th>
                        <th>Action</th>
    
                      </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        
                        <tr>
                            <td><?php echo e($key+1); ?></td>
                            <td><img src="<?php echo e($video->image?URL::to('/').'/image/video_image/'.$video->image : asset('/images/No-image3.gif')); ?>" height="200" width="200" /></td>
                            <td><a href="<?php echo e($video->link); ?>" target="_blank"><?php echo e($video->link); ?></a></td>
                            <td><a href="<?php echo e(URL::to('/admin/youtube_videos/delete/'.$video->id)); ?>" class="btn btn-danger">Delete</a></td>
                            
                        </tr>
                        
                        
                        
                        
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        
                    </tbody>
                    
                    
                    <tfoot>
                      <tr>
                        <th style="width:50px;">SL#</th>
                        <th style="width:65px;">Photo</th>
                        <th>Video Link</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>
              <!-- /.card-body -->
            </div>

        </div>
        
        

        
      </div>
  </div><!--/. container-fluid -->

  


  <div class="modal fade" id="modal-delete">
    <div class="modal-dialog">
      <div class="modal-content bg-danger">
        <div class="modal-header">
          <h4 class="modal-title">Delete Order</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Are you sure to delete the Review?</p>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-outline-light" data-dismiss="modal">No</button>
          <form action="" method="post" id="deleteform">
            <?php echo csrf_field(); ?>
            <?php echo method_field('put'); ?>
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

<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/agent47/Sites/needfoods/resources/views/back-end/videos/index.blade.php ENDPATH**/ ?>