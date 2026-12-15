

<?php $__env->startSection('title'); ?>
Products
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<section class="content">
  <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">

          <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Products</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive">
                <div class="dataTables_wrapper dt-bootstrap4">
                  <table id="products" class="table table-bordered table-hover dataTable" role="grid" aria-describedby="products">
                    <thead>
                      <tr>
                        <th>SL#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Price</th>
                        <!--<th>Member Price</th>-->
                        <th>Sold Qty</th>
                        <th>Av.Qty</th>
                        <th>Publish Date</th>
                        <th style="width:150px;">Action</th>
                      </tr>
                    </thead>
                    <tfoot>
                      <tr>
                        <th>SL#</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>R.Price</th>
                        <!--<th>S.Price</th>-->
                        <th>Sold Qty</th>
                        <th>Av.Qty</th>
                        <th>Publish Date</th>
                        <th style="width:150px;">Action</th>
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
$(document).ready(function(){
    $("#products").DataTable({
      pageLength: 25,
      processing: true,
      serverSide: true,
      stateSave: true,
      ajax:{
        url: "<?php echo e(url('/admin/products')); ?>",
      },
      columns:[
        {
          data: 'DT_RowIndex',
          name: 'DT_RowIndex'
        },
        {
          data: 'img1',
          name: 'img1',
          render: function(data,type,full,meta){
            return "<img src=<?php echo e(URL::to('/')); ?>/image/product_image/"+data+" width='70' />";
          },
          orderable: false
        },
        {
          data: 'title',
          name: 'title',
          render: function(data,type,full,meta){
            var code = "";
            var sts = parseInt(full['sts']);
            if(sts === 1) sts = `Status: <span class="p_sts badge badge-success">Active</span>`; else sts = `Status: <span class="p_sts badge badge-danger">Deactive</span>`;
            if(full['pcode'] !== "") code = `<br>Item code: ${full['pcode']}`;
            var data = `${data}<small>${code}</small><br>${sts}`;
            return data;
          },
        },
        {
          data: 'rprice',
          name: 'rprice',
          render: function(data,type,full,meta){
            var price = numeral(data).format('0,0.00');
            return price;
          },
        },
        <!--{-->
        <!--  data: 'sprice',-->
        <!--  name: 'sprice',-->
        <!--  render: function(data,type,full,meta){-->
        <!--    var rprice = parseInt(full['rprice']);-->
        <!--    var sprice = parseInt(data);-->
            
            <!--var off = "";-->
            <!--if(full['rprice']) off = parseInt(((rprice-sprice)/sprice)*100);-->
            <!--if(off !== 0) off = `(${off}% off)`;-->
            <!--var data = `${numeral(data).format('0,0.00')} ${off}`;-->
            
        <!--    return data;-->
        <!--  },-->
        <!--},-->
        {
          data: 'sold_qty',
          name: 'sold_qty',
          render: function(data,type,full,meta){
            if(data === null || data <= 0){
              data = 0;
              return `<span style='color:red;'>${data}</span>`;
            } else {
              return data;
            }
          },
        },
        {
          data: 'qty',
          name: 'qty',
          render: function(data,type,full,meta){
            if(data === null || data == 0){
              data = 0;
              return `<span style='color:red;'>${data}</span>`;
            } else if(data < 0){
              return `<span style='color:red;'>${data}</span>`;
            } else {
              return data;
            }
          },
        },
        {
          data: 'pdate',
          name: 'pdate'
        },
        {
          data: 'action',
          name: 'action',
          orderable: false
        }
      ]
    });
    $('#products tbody').on( 'click', '.sts_a', function () {
        var btn = $(this);
        var id = $(this).attr('data-id');
        var currentRow = $(this).closest("tr");
        currentRow.find(".p_sts").text("Deactive").css({'background':'red'});
        $(this).removeClass("sts_a btn-secondary");
        $(this).addClass("sts_d btn-success");
        $(this).html("Active");
        change_sts(id, btn);
    });
    $('#products tbody').on( 'click', '.sts_d', function () {
        var btn = $(this);
        var id = $(this).attr('data-id');
        var currentRow = $(this).closest("tr");
        currentRow.find(".p_sts").text("Active").css({'background':'green'});
        $(this).removeClass("sts_d btn-success");
        $(this).addClass("sts_a btn-secondary");
        $(this).html("Deactive");
        change_sts(id, btn);
    });
    $('#products tbody').on( 'click', '.edit', function () {
        var id = $(this).attr('data-id');
        window.location.href = "<?php echo e(url('admin/product/edit')); ?>/"+id;
    });
    $('#products tbody').on( 'click', '.view', function () {
        var id = $(this).attr('data-id');
        var slug = $(this).attr('data-slug');
        window.open(
          "<?php echo e(url('product/')); ?>/"+id+"/"+slug,
          '_blank'
        );
    });
    $('#products tbody').on( 'click', '.delete', function () {
        var id = $(this).attr('data-id');
        var action = "<?php echo e(url('admin/product/delete')); ?>/"+id;
        $("#deleteform").attr("action",action);
    });

    function change_sts(id, btn){
      $.ajax({
        method: "POST",
        url: "<?php echo e(url('/admin/ajax/change_product_sts')); ?>",
        data: { _token: "<?php echo e(csrf_token()); ?>", id: id },
        beforeSend: function() {
            btn.prop('disabled',true);
        },
        complete: function(){
            btn.prop('disabled',false);
        },
        success: function(data) {
            console.log(data);
        }
      })
    }
});
<?php $__env->stopSection(); ?>

<?php echo $__env->make('back-end.admin', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/agent47/Sites/needfoods/resources/views/back-end/products.blade.php ENDPATH**/ ?>