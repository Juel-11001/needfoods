

<?php $__env->startSection('title'); ?>
Cancel Orders
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="content">
  <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">

          <div class="card">
              <div class="card-header">
                <h3 class="card-title">Cancel Orders</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive">
                <div class="dataTables_wrapper dt-bootstrap4">
                  <table id="orders" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="products">
                    <thead>
                      <tr>
                        <th style="width:50px;">SL#</th>
                        <th style="width:65px;">Order Date</th>
                        <th>Customer Details</th>
                        <th>D.Cost</th>
                        <th>T.Amount</th>
                        <th>Sts</th>
                        <th>D.Status</th>
                        <th>Order Number</th>
                        <th style="width:150px;">Action</th>
                      </tr>
                      </thead>
                      
                  </table>
                </div>
              </div>
              <!-- /.card-body -->
            </div>

        </div>
      </div>
  </div><!--/. container-fluid -->


  <div class="modal fade" id="modal-cancel">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-warning">
          <h4 class="modal-title">Cancel Order</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Are you sure to cancel the order?</p>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">No</button>
          <form action="" method="post" id="cancelform">
            <?php echo csrf_field(); ?>
            <?php echo method_field('put'); ?>
            <button type="submit" class="btn btn-default">Yes</button>
          </form>
        </div>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->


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
          <p>Are you sure to delete the order?</p>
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

$("#orders").DataTable({
  pageLength: 25,
  cancel: true,
  serverSide: true,
  ajax:{
    url: "<?php echo e(url('/admin/orders/filter/cancel')); ?>",
  },
  columns:[
    {
      data: 'DT_RowIndex',
      name: 'DT_RowIndex'
    },
    {
      data: 'order_date',
      name: 'order_date'
    },
    {
      data: 'customer_name',
      name: 'customer_name',
      render: function(data,type,full,meta){
        var data = `${data}<br>${full['customer_phone']}<br>${full['delivery_address']}`;
        return data;
      }
    },
    {
      data: 'deliver_cost',
      name: 'deliver_cost'
    },
    {
      data: 'total_cost',
      name: 'total_cost'
    },
    {
      data: 'status',
      name: 'status',
      render: function(data,type,full,meta){
        var status = data;
        if(data == 'Pending')
          status = '<span style="color:#fff;background: black;padding: 3px;border: 1px solid #827d7d;">'+data+'</span>';
        else if(data == 'Received')
          status = '<span style="color:#fff;background: green;padding: 3px;border: 1px solid #827d7d;">'+data+'</span>';
        else if(data == 'Canceled')
          status = '<span style="color:#fff;background: red;padding: 3px;border: 1px solid red;">'+data+'</span>';
        return status;
      }
    },
    {
      data: 'delivery_status',
      name: 'delivery_status',
      render: function(data,type,full,meta){
        var status = data;
        if(data == 'Pending')
          status = '<span style="color:red;padding: 3px;border: 1px solid #827d7d;">'+data+'</span>';
        else if(data == 'Processing')
          status = '<span style="color:green;padding: 3px;border: 1px solid #827d7d;">'+data+'</span>';
        else if(data == 'Delivered')
          status = '<span style="color:green;padding: 3px;border: 1px solid #827d7d;">'+data+'</span>';
        else if(data == 'Canceled')
          status = '<span style="color:red;padding: 3px;border: 1px solid #827d7d;">'+data+'</span>';
        return status;
      }
    },
    {
      data: 'tracking_no',
      name: 'tracking_no'
    },
    {
      data: 'action',
      name: 'action',
      orderable: false
    }
  ]
});
$('#orders tbody').on( 'click', '.view', function () {
    var id = $(this).attr('id');
    window.location.href = "<?php echo e(url('admin/orders/')); ?>/"+id;
});
$('#orders tbody').on( 'click', '.delete', function () {
    var id = $(this).attr('id');
    var action = "<?php echo e(url('admin/orders/canceled')); ?>/"+id;
    $("#deleteform").attr("action",action);
});
$('#orders tbody').on( 'click', '.cancel', function () {
    var id = $(this).attr('data-id');
    var action = "<?php echo e(url('admin/orders/canceled')); ?>/"+id;
    $("#cancelform").attr("action",action);
});
$('#orders tbody').on( 'click', '.delete', function () {
    var id = $(this).attr('data-id');
    var action = "<?php echo e(url('admin/orders/delete')); ?>/"+id;
    $("#deleteform").attr("action",action);
});
<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/needdwfr/public_html/resources/views/back-end/canceledorders.blade.php ENDPATH**/ ?>