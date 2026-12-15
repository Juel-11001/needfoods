

<?php $__env->startSection('title'); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>




<section class="best_seller_product" style="background-color: #fff;padding-bottom: 10px; " id="main_content_area" >
    <section class="details_section">
      <div class="container" style="padding-right: 0  !important;;">
          <?php if($cartItems->count()): ?>
          <form action="<?php echo e(url('/order/submit')); ?>" method="post" id="order_details" class="form-horizontal" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
          <div class="row" style="margin-right: 0">
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-left: 5px;padding-right: 5px">
                  <div class="panel panel-info">
                      <div class="panel-heading"><strong style="font-size: 16px;color: #000;">  Order Information</strong></div>
                      <div class="panel-body " style="padding: 0">
                          <table class="table table-hover" style="margin-top: 0px;">
                              <thead>
                                  <tr>
                                      <th>Name</th>
                                      <th>Image</th>
                                      <th>Qty</th>
                                      <th>Price</th>
                                      <th>Total</th>
                                      <th>Action</th>
                                  </tr>
                              </thead>
                              <tbody id="CustomerOrderData">
                                <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php ($product = App\Product::find($item->id)); ?>
                                    <?php if(isset($product)): ?>
                                  <tr style="cursor: pointer;font-size: 12px;" id="<?php echo e($item->id); ?>">
                                      <td width="30%">
                                        <?php if($item->options->color): ?>
                                              <?php ($color = App\VariationsOption::select('option')->where('id',$item->options->color)->first()); ?>
                                          <?php endif; ?>
                                          <?php if($item->options->size): ?>
                                              <?php ($size = App\VariationsOption::select('option')->where('id',$item->options->size)->first()); ?>
                                          <?php endif; ?>
                                           <?php if($item->weight): ?>
                                              <?php ($weight = App\VariationsOption::select('option')->where('id',$item->weight)->first()); ?>
                                          <?php endif; ?>
                                          
                                        <?php echo e($product->title); ?>

                                        
                                              <?php if($item->options->color): ?>
                                                  - Color: <?php echo e($color->option); ?>

                                                  <input type="hidden" value=" - Color: <?php echo e($color->option); ?>" name="var_colors[]" />
                                              <?php endif; ?>
                                              
                                              <?php if($item->options->size): ?>
                                                  - Size: <?php echo e($size->option); ?>

                                                  <input type="hidden" value=" - Size: <?php echo e($size->option); ?>" name="var_sizes[]" />
                                              <?php endif; ?>
                                              
                                               <?php if($item->weight && $item->weight!==0): ?>
                                                  - Weight: <?php echo e($weight->option); ?>

                                                  <input type="hidden" value=" - weight: <?php echo e($weight->option); ?>" name="var_weights[]" />
                                              <?php endif; ?>
                                              
                                        <input type="hidden" value="<?php echo e($item->id); ?>" name="products[]" />
                                      </td>
                                      
                                      <td style="padding-left: 0;padding-right: 0;">
                                          <img style="width:60px;height: 60px" src="<?php echo e(asset('/')); ?>image/product_image/<?php echo e($product->img1); ?>" title="<?php echo e($product->title); ?>">
                                      </td>

                                      <td>
                                          <div style="float: left;padding: 3px 10px;width: 98px;">
                                              <div style="color: #ddd; font-size: 16px;
                                                   text-align: left;
                                                   cursor: pointer;
                                                   font-weight: bold;
                                                   float: left;
                                                   padding: 2px 4px;
                                                   border: 1px solid;" onclick="DecrementFunction('<?php echo e($item->id); ?>','<?php echo e($item->rowId); ?>');">
                                                  <i class="fa fa-minus-square"></i>
                                              </div>
                                              <span style="float: left;
                                              float: left;
                                              font-size: 16px;
                                              text-align: center;
                                              color: gray;
                                              cursor: pointer;
                                              border: 1px solid #ddd;
                                              height: 28px;
                                              line-height: 30px;
                                              padding: 0px 4px;
                                              width: 28px;" id="quantity-value<?php echo e($item->id); ?>"><?php echo e($item->qty); ?></span>
                                              <input id="val-quantity-value<?php echo e($item->id); ?>" type="hidden" value="<?php echo e($item->qty); ?>" name="qty[]" />

                                              <div onclick="IncrementFunction('<?php echo e($item->id); ?>','<?php echo e($item->rowId); ?>')" style="color: #ddd;
                                                   font-size: 16px;
                                                   text-align: right;
                                                   cursor: pointer !important;
                                                   font-weight: bold;
                                                   float: left;
                                                   padding-left: 5px;
                                                   padding: 2px 4px;
                                                   border: 1px solid;">
                                                  <i class="fa fa-plus-square" style="color:green"></i>
                                              </div>
                                          </div>
                                      </td>
                                      <td>
                                        ৳ <?php echo e($item->price); ?>

                                        <input id="val-price<?php echo e($item->id); ?>" type="hidden" value="<?php echo e($item->price); ?>" name="price[]" />
                                      </td>
                                      <td>
                                        ৳ <span id="total<?php echo e($item->id); ?>"><?php echo e($item->total); ?></span>
                                        <input id="val-total<?php echo e($item->id); ?>" type="hidden" value="<?php echo e($item->total); ?>" name="total[]" />
                                      </td>
                                      <td>
                                          <a href="javascript:void(0)" onclick="CartDataRemove('<?php echo e($item->rowId); ?>','<?php echo e($item->id); ?>')" style="color:#1D70BA ;font-weight: bold;background: #ddd;padding: 2px 5px;">
                                              <i class="fa fa-remove" title="Remove"></i>
                                          </a>
                                      </td>
                                  </tr>
                                  <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                  <tr>
                                      <td colspan="4" style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold"> Sub Total</td>
                                      <td colspan="2" style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold">
                                        ৳  <span id="subtotal"><?php echo e($subTotal); ?></span>
                                        <input id="val-subtotal" type="hidden" value="<?php echo e($subTotal); ?>" name="subTotal" />
                                      </td>
                                  </tr>
                                  <tr>
                                      <td colspan="4" style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold"> Delivery Cost</td>
                                      <td colspan="2" style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold" id="CustomerDeliveryPoint">
                                        ৳  <span id="deliveryCost"></span>
                                        <input id="val-deliveryCost" type="hidden" value="" name="delivery" />
                                      </td>
                                  </tr>
                                  <tr>
                                    <td colspan="4" style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold"> Grand Total</td>
                                    <td colspan="2" style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold" id="GrandOrderTk">
                                        ৳  <span id="totalCost">0</span>
                                        <input id="val-totalCost" type="hidden" value="" name="totalCost" />
                                    </td>
                                  </tr>
                              </tbody>
                          </table>
                      </div>
                  </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12" style="padding-left: 5px;padding-right: 5px; ">
                  <div class="panel panel-success">
                      <div class="panel-heading">
                          <strong style="font-size: 16px;color: green"> Customer Information </strong>
                      </div>
                      <div class="panel-body" style="padding-left: 30px;padding-right: 30px">
                          
                                 <?php if(session('msg')): ?>
                                <div class="alert alert-danger">
                                    <?php echo e(session('msg')); ?>

                                </div>
                            <?php endif; ?>
                              <div class="col-lg-12 col-md-12  col-sm-12 col-xs-12">
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <!--<input name="product_id" type="hidden" value="">-->
                                          <input style="width: 100% !important;border: 1px solid limegreen;padding-left: 10px" name="customer_name" type="text" class="form-control" placeholder="Name" aria-describedby="basic-addon1"  <?php if(auth()->guard('customer')->check()): ?> value="<?php echo e(auth('customer')->user()->name); ?>"  <?php else: ?> value="<?php echo e(old('customer_name')); ?>"  <?php endif; ?>>
                                          <?php $__errorArgs = ['customer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                              <span class="invalid-feedback" style="color:red;" role="alert">
                                                  <strong><?php echo e($message); ?></strong>
                                              </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <input style="width: 100% !important;border: 1px solid limegreen;padding-left: 10px" name="customer_mobile" min="11" required type="number" class="form-control" placeholder="Mobile" aria-describedby="basic-addon1" <?php if(auth()->guard('customer')->check()): ?> value="<?php echo e(auth('customer')->user()->phone); ?>"  <?php else: ?> value="<?php echo e(old('customer_mobile')); ?>"  <?php endif; ?>>
                                          <?php $__errorArgs = ['customer_mobile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                          </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                      <div class="form-group" style="padding-bottom: 15px; display:none;">
                                          <input style="width: 100% !important;border: 1px solid limegreen;padding-left: 10px" name="customer_email" type="email" class="form-control" placeholder="Email (Optional)" aria-describedby="basic-addon1" <?php if(auth()->guard('customer')->check()): ?> value="<?php echo e(auth('customer')->user()->email); ?>"  <?php else: ?> value="<?php echo e(old('customer_email')); ?>"  <?php endif; ?>>
                                          <?php $__errorArgs = ['customer_email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                          </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                      <div class="form-group" style="padding-bottom: 15px; display:none;">
                                          <select id="dArea" onchange="UpdateOrderInfo(this.value)" name="customer_area" required="required" class="form-control" style="border: 1px solid limegreen">
                                              <option value="" disabled>Select Your Area</option>
                                              	<?php if(auth()->guard('customer')->check()): ?> 
        									  <option  value="1" <?php if(auth('customer')->user()->division==47): ?> selected="" <?php endif; ?>>Inside City Tk-50</option>
                                              <option  value="2">Outside City Tk-100</option>
        								    	<?php else: ?>
        							          <option  value="1">Inside City Tk-50</option>
                                              <option selected="" value="2">Outside City Tk-100</option>
        										<?php endif; ?>
                                              
                                          </select>
                                          <?php $__errorArgs = ['customer_area'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                          </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                     
                                      <div class="form-group" style="padding-bottom: 15px" id="">
                                          <select name="payment_method" required="required" class="form-control" style="border: 1px solid limegreen">
                                              <option value="" disabled>Select Payment Method</option>
                                              <option selected value="cod">Cash on delivery</option>
                                          </select>
                                          <?php $__errorArgs = ['payment_method'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                          </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                      
                                        <div class="" 	<?php if(auth()->guard('customer')->check()): ?>   <?php endif; ?>>
                                            
                                            <div class="col-md-4 arselect">
        										<select name="division" class="form-control" style="width:100%;" required id="division">
        											<option value="">Select Division </option>
        											
        											<?php if(auth()->guard('customer')->check()): ?> 
        											
        											<option value="<?php echo e(auth('customer')->user()->division); ?>" selected>Selected</option>
        							
        											<?php endif; ?>
        											
        											<?php $__currentLoopData = \App\Division::OrderBy('default_select', 'DESC')->get()->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $divisions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        												<option value="<?php echo e($divisions->id); ?>"> <?php echo e($divisions->name); ?> </option>
        												
        											<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        										</select>
        									</div>
        									
        									<div class="col-md-4 arselect">
        										<select name="district" class="form-control" style="width:100%;" id="district" required>
        											<option value="">Select District </option>
        											<?php if(auth()->guard('customer')->check()): ?> 
        											
        											<option value="<?php echo e(auth('customer')->user()->district); ?>" selected>Selected</option>
        							
        											<?php endif; ?>
        											
        										</select>
        									</div>
        									
        									<div class="col-md-4 arselect">
        										<select name="upazila" class="form-control" style="width:100%;" id="thana" required>
        											<option value="">Select Upazila </option>
        											
        												<?php if(auth()->guard('customer')->check()): ?> 
        											
        											<option value="<?php echo e(auth('customer')->user()->thana); ?>" selected>Selected</option>
        							
        											<?php endif; ?>
        										</select>
        									</div>
    									</div>
                                      
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <textarea style="border: 1px solid limegreen;" class="form-control" name="customer_address" required="" placeholder="Delivery Address" spellcheck="false"><?php if(auth()->guard('customer')->check()): ?> <?php echo e(auth('customer')->user()->address); ?><?php endif; ?></textarea>
                                          <?php $__errorArgs = ['customer_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong><?php echo e($message); ?></strong>
                                          </span>
                                          <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                      </div>
                                      
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <input id="submitBTN" type="submit" class="btn btn-success btn-block" value="Place Order" style="width:100% !important;background: green">
                                      </div>

                                       <div class="form-group" id="loading_order" style="padding-bottom: 15px;display: none;">
                                            <img src="<?php echo e(asset('/')); ?>images/loading_wait.gif" style="width: 25px;" /> Your order is placing, please wait for a while.
                                       </div>
                                       <div class="form-group" style="padding-bottom: 15px">
                                            <a href="<?php echo e(url('/')); ?>" class="btn btn-info" style="width: 100%;border-radius: inherit;background:#f16e52"> Shop more </a>
                                       </div>

                              </div>

                      </div>
                  </div>
              </div>
              </form>
          </div>
          <?php else: ?>
          <div class="row" style="margin: 20px 0;"> 
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 5px;padding-right: 5px">
                  <center>  <img src="<?php echo e(asset('/')); ?>image/no-product.jpg" class="img-responsive">
                      <h3> No Product found !!</h3>
                      <a href="<?php echo e(url('/')); ?>" class="btn btn-info">Go to Shopping</a>
                  </center>
              </div>
          </div>
          <?php endif; ?>
      </div>
  </section>
</section>

  <script>
        $(document).ready(function() {
            var selectedDivisionOnLoad = $("select#division").val();
            console.log('Selected Division on Load:', selectedDivisionOnLoad);
        });
</script>



<script>


  $("#division").on('change',function(e){
    e.preventDefault();
    var ddlDistrict=$("#district");
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    $.ajax({
      type:'POST',
      url: "<?php echo e(url('/district-by-division')); ?>",
      data:{_token:$('input[name=_token]').val(),division:$(this).val()},
      success:function(response){
          // var jsonData=JSON.parse(response);
          $('option', ddlDistrict).remove();
          $('#district').append('<option value="">--Select District--</option>');
          $.each(response, function(){
            $('<option/>', {
              'value': this.id,
              'text': this.name
            }).appendTo('#district');
          });
        }

    });
  });
  
  
   function selectOption(value) {
            var selectElement = document.getElementById("dArea");
            selectElement.value = value;

            // Trigger the onchange event if needed
            var event = new Event('change');
            selectElement.dispatchEvent(event);
        }

  $("#district").on('change',function(e){
    e.preventDefault();
    var districtIdDhaka=$(this).val();
    if(districtIdDhaka==47){
    selectOption(1);
    }else{
    selectOption(2);
    }
    
    var ddlthana=$("#thana");
    $.ajaxSetup({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
    $.ajax({
      type:'POST',
      url: "<?php echo e(url('/thana-by-district')); ?>",
      data:{_token:$('input[name=_token]').val(),districts:$(this).val()},
      success:function(response){
          // var jsonData=JSON.parse(response);
          $('option', ddlthana).remove();
          $('#thana').append('<option value="">--Select Thana--</option>');
          $.each(response, function(){
            $('<option/>', {
              'value': this.id,
              'text': this.name
            }).appendTo('#thana');
          });
        }
      });
  });

</script>

<script>
	$(document).ready(function(){
	$("select#dArea").change(function(){
		var country_id =  $("select#dArea option:selected").attr('value'); 
		$("#paymentDiv").html( "" );
		if (country_id.length > 0 ) { 
		 $.ajax({
				type: "POST",
				url: "https://new.gheespecial.com/esources/views/front-end/payment_type.blade.php",
				data: "country_id="+country_id,
				cache: false,
				success: function(html) {    
					$("#paymentDiv").html( html );
				}
			});
		} 
	});
	});
</script>


<script>
    $(document).ready(function() {
        

        <?php if( old('customer_area') ): ?>
          $("#DeliAddress").val('<?php echo e(old('customer_area')); ?>');
        <?php endif; ?>

        $("#submitBTN").on('click',function () {
            $("#order_details").submit();
            $(this).prop('disabled',true);
            $("#loading_order").show();
        });

        var deliAddress = $("#dArea").val();
        var totalAmount = $("#subtotal").text();
        totalAmount = totalAmount.replace(/,/g,'');
        var deliveryCost = 0;

        if(deliAddress == 1){
          deliveryCost = <?php echo e($basic->delivery_cost1); ?>;
        } else {
          deliveryCost = <?php echo e($basic->delivery_cost2); ?>;
        }

        $("#deliveryCost").text(deliveryCost);
        $("#totalCost").text(parseInt(totalAmount)+deliveryCost);
        $("#val-totalCost").val(parseInt(totalAmount)+deliveryCost);
        $("#val-deliveryCost").val(deliveryCost);
    });
    function IncrementFunction(id,rowId){
      var rowId = rowId;
      var id = id;
      var qty = parseInt($("#quantity-value"+id).text())+1;
      var token = '<?php echo e(csrf_token()); ?>';
      var deliveryCost = parseInt($("#deliveryCost").text());

      $("#quantity-value"+id).text(qty);
      $("#val-quantity-value"+id).val(qty);

      $.post( "<?php echo e(url('/cart/update')); ?>", { _token: token, rowId: rowId, id: id, qty:qty})
        .done(function( data ) {
           data = JSON.parse(data);
           var totalAmount = data.totalAmount;
           totalAmount = totalAmount.replace(/,/g,'');
          $("#CartDetailsTotal").text(data.totalAmount+" Tk.");
          $("#totalCartItems2").text(data.totalItem+" Items");
          $("#topCartCount").attr("data-count", data.totalItem );
          $("#total"+id).text(data.total);
          $("#subtotal").text(data.totalAmount);
          $("#totalCost").text(parseInt(totalAmount)+deliveryCost);
          $("#val-total"+id).val(data.total);
          $("#val-subtotal").val(data.totalAmount);
          $("#val-totalCost").val(parseInt(totalAmount)+deliveryCost);
          console.log(data);
        });
    }

    function DecrementFunction(id,rowId){
      var rowId = rowId;
      var id = id;
      var qty = parseInt($("#quantity-value"+id).text())-1;
      var token = '<?php echo e(csrf_token()); ?>';
      var deliveryCost = parseInt($("#deliveryCost").text());
      if(qty <= 0){
        qty = 1;
      }
      $("#quantity-value"+id).text(qty);
      $("#val-quantity-value"+id).val(qty);

      $.post( "<?php echo e(url('/cart/update')); ?>", { _token: token, rowId: rowId, id: id, qty:qty})
        .done(function( data ) {
           data = JSON.parse(data);
           var totalAmount = data.totalAmount;
           totalAmount = totalAmount.replace(/,/g,'');
          $("#CartDetailsTotal").text(data.totalAmount+" Tk.");
          $("#totalCartItems2").text(data.totalItem+" Items");
          $("#topCartCount").attr("data-count", data.totalItem );
          $("#total"+id).text(data.total);
          $("#subtotal").text(data.totalAmount);
          $("#totalCost").text(parseInt(totalAmount)+deliveryCost);
          $("#val-total"+id).val(data.total);
          $("#val-subtotal").val(data.totalAmount);
          $("#val-totalCost").val(parseInt(totalAmount)+deliveryCost);
          console.log(data);
        });
    }

    function CartDataRemove(rowId,id){
      var rowId = rowId;
      var token = '<?php echo e(csrf_token()); ?>';
      var deliveryCost = parseInt($("#deliveryCost").text());

      $('#'+id).remove();

      $.post( "<?php echo e(url('/cart/remove')); ?>", { _token: token, rowId: rowId})
        .done(function( data ) {
           data = JSON.parse(data);
           var totalAmount = data.totalAmount;
           totalAmount = totalAmount.replace(/,/g,'');
          $("#CartDetailsTotal").text(data.totalAmount+" Tk.");
          $("#totalCartItems2").text(data.totalItem+" Items");
          $("#topCartCount").attr("data-count", data.totalItem );
          $("#subtotal").text(data.totalAmount);
          $("#totalCost").text(parseInt(totalAmount)+deliveryCost);
          $("#val-subtotal").val(data.totalAmount);
          $("#val-totalCost").val(parseInt(totalAmount)+deliveryCost);
          if(data.totalItem <= 0){
            window.location.href = '<?php echo e(url('/cart')); ?>';
          }
          //console.log(data);
        });
    }

    function UpdateOrderInfo(area){
        var totalAmount = $("#subtotal").text();
        totalAmount = totalAmount.replace(/,/g,'');
        var deliveryCost = 0;

       
        $("#deliveryCost").text(deliveryCost);
        $("#totalCost").text(parseInt(totalAmount)+deliveryCost);
        $("#val-totalCost").val(parseInt(totalAmount)+deliveryCost);
        $("#val-deliveryCost").val(deliveryCost);
    }

</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('front-end.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/agent47/Sites/needfoods/resources/views/front-end/cart.blade.php ENDPATH**/ ?>