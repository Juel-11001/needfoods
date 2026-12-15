@extends('front-end.master')

@section('title')

@endsection

@section('content')




<section class="best_seller_product" style="background-color: #fff;padding-bottom: 10px; " id="main_content_area" >
    <section class="details_section">
      <div class="container" style="padding-right: 0  !important;;">
          @if($cartItems->count())
          <form action="{{ url('/order/submit') }}" method="post" id="order_details" class="form-horizontal" enctype="multipart/form-data">
            @csrf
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
                                @foreach($cartItems as $item)
                                    @php($product = App\Product::find($item->id))
                                    @isset($product)
                                  <tr style="cursor: pointer;font-size: 12px;" id="{{$item->id}}">
                                      <td width="30%">
                                        @if($item->options->color)
                                              @php($color = App\VariationsOption::select('option')->where('id',$item->options->color)->first())
                                          @endif
                                          @if($item->options->size)
                                              @php($size = App\VariationsOption::select('option')->where('id',$item->options->size)->first())
                                          @endif
                                           @if($item->weight)
                                              @php($weight = App\VariationsOption::select('option')->where('id',$item->weight)->first())
                                          @endif
                                          
                                        {{ $product->title }}
                                        
                                              @if($item->options->color)
                                                  - Color: {{$color->option}}
                                                  <input type="hidden" value=" - Color: {{$color->option}}" name="var_colors[]" />
                                              @endif
                                              
                                              @if($item->options->size)
                                                  - Size: {{$size->option}}
                                                  <input type="hidden" value=" - Size: {{$size->option}}" name="var_sizes[]" />
                                              @endif
                                              
                                               @if($item->weight && $item->weight!==0)
                                                  - Weight: {{$weight->option}}
                                                  <input type="hidden" value=" - weight: {{$weight->option}}" name="var_weights[]" />
                                              @endif
                                              
                                        <input type="hidden" value="{{ $item->id }}" name="products[]" />
                                      </td>
                                      
                                      <td style="padding-left: 0;padding-right: 0;">
                                          <img style="width:60px;height: 60px" src="{{ asset('/') }}image/product_image/{{ $product->img1 }}" title="{{ $product->title }}">
                                      </td>

                                      <td>
                                          <div style="float: left;padding: 3px 10px;width: 98px;">
                                              <div style="color: #ddd; font-size: 16px;
                                                   text-align: left;
                                                   cursor: pointer;
                                                   font-weight: bold;
                                                   float: left;
                                                   padding: 2px 4px;
                                                   border: 1px solid;" onclick="DecrementFunction('{{$item->id}}','{{$item->rowId}}');">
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
                                              width: 28px;" id="quantity-value{{$item->id}}">{{$item->qty}}</span>
                                              <input id="val-quantity-value{{$item->id}}" type="hidden" value="{{ $item->qty }}" name="qty[]" />

                                              <div onclick="IncrementFunction('{{$item->id}}','{{$item->rowId}}')" style="color: #ddd;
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
                                        ৳ {{$item->price}}
                                        <input id="val-price{{$item->id}}" type="hidden" value="{{ $item->price }}" name="price[]" />
                                      </td>
                                      <td>
                                        ৳ <span id="total{{$item->id}}">{{$item->total}}</span>
                                        <input id="val-total{{$item->id}}" type="hidden" value="{{ $item->total }}" name="total[]" />
                                      </td>
                                      <td>
                                          <a href="javascript:void(0)" onclick="CartDataRemove('{{$item->rowId}}','{{$item->id}}')" style="color:#1D70BA ;font-weight: bold;background: #ddd;padding: 2px 5px;">
                                              <i class="fa fa-remove" title="Remove"></i>
                                          </a>
                                      </td>
                                  </tr>
                                  @endisset
                                @endforeach
                                  <tr>
                                      <td colspan="4" style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold"> Sub Total</td>
                                      <td colspan="2" style="padding:10px !important;text-align:left;font-size:16px;font-weight:bold">
                                        ৳  <span id="subtotal">{{$subTotal}}</span>
                                        <input id="val-subtotal" type="hidden" value="{{ $subTotal }}" name="subTotal" />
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
                          
                                 @if(session('msg'))
                                <div class="alert alert-danger">
                                    {{ session('msg') }}
                                </div>
                            @endif
                              <div class="col-lg-12 col-md-12  col-sm-12 col-xs-12">
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <!--<input name="product_id" type="hidden" value="">-->
                                          <input style="width: 100% !important;border: 1px solid limegreen;padding-left: 10px" name="customer_name" type="text" class="form-control" placeholder="Name" aria-describedby="basic-addon1"  @auth('customer') value="{{ auth('customer')->user()->name}}"  @else value="{{ old('customer_name') }}"  @endauth>
                                          @error('customer_name')
                                              <span class="invalid-feedback" style="color:red;" role="alert">
                                                  <strong>{{ $message }}</strong>
                                              </span>
                                          @enderror
                                      </div>
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <input style="width: 100% !important;border: 1px solid limegreen;padding-left: 10px" name="customer_mobile" min="11" required type="number" class="form-control" placeholder="Mobile" aria-describedby="basic-addon1" @auth('customer') value="{{ auth('customer')->user()->phone}}"  @else value="{{ old('customer_mobile') }}"  @endauth>
                                          @error('customer_mobile')
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong>{{ $message }}</strong>
                                          </span>
                                          @enderror
                                      </div>
                                      <div class="form-group" style="padding-bottom: 15px; display:none;">
                                          <input style="width: 100% !important;border: 1px solid limegreen;padding-left: 10px" name="customer_email" type="email" class="form-control" placeholder="Email (Optional)" aria-describedby="basic-addon1" @auth('customer') value="{{ auth('customer')->user()->email}}"  @else value="{{ old('customer_email') }}"  @endauth>
                                          @error('customer_email')
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong>{{ $message }}</strong>
                                          </span>
                                          @enderror
                                      </div>
                                      <div class="form-group" style="padding-bottom: 15px; display:none;">
                                          <select id="dArea" onchange="UpdateOrderInfo(this.value)" name="customer_area" required="required" class="form-control" style="border: 1px solid limegreen">
                                              <option value="" disabled>Select Your Area</option>
                                              	@auth('customer') 
        									  <option  value="1" @if(auth('customer')->user()->division==47) selected="" @endif>Inside City Tk-50</option>
                                              <option  value="2">Outside City Tk-100</option>
        								    	@else
        							          <option  value="1">Inside City Tk-50</option>
                                              <option selected="" value="2">Outside City Tk-100</option>
        										@endauth
                                              
                                          </select>
                                          @error('customer_area')
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong>{{ $message }}</strong>
                                          </span>
                                          @enderror
                                      </div>
                                     
                                      <div class="form-group" style="padding-bottom: 15px" id="">
                                          <select name="payment_method" required="required" class="form-control" style="border: 1px solid limegreen">
                                              <option value="" disabled>Select Payment Method</option>
                                              <option selected value="cod">Cash on delivery</option>
                                          </select>
                                          @error('payment_method')
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong>{{ $message }}</strong>
                                          </span>
                                          @enderror
                                      </div>
                                      
                                        <div class="" 	@auth('customer')   @endauth>
                                            
                                            <div class="col-md-4 arselect">
        										<select name="division" class="form-control" style="width:100%;" required id="division">
        											<option value="">Select Division </option>
        											
        											@auth('customer') 
        											
        											<option value="{{ auth('customer')->user()->division}}" selected>Selected</option>
        							
        											@endauth
        											
        											@foreach (\App\Division::OrderBy('default_select', 'DESC')->get()->take(10) as $key => $divisions)
        												<option value="{{$divisions->id}}"> {{$divisions->name}} </option>
        												
        											@endforeach
        										</select>
        									</div>
        									
        									<div class="col-md-4 arselect">
        										<select name="district" class="form-control" style="width:100%;" id="district" required>
        											<option value="">Select District </option>
        											@auth('customer') 
        											
        											<option value="{{ auth('customer')->user()->district}}" selected>Selected</option>
        							
        											@endauth
        											
        										</select>
        									</div>
        									
        									<div class="col-md-4 arselect">
        										<select name="upazila" class="form-control" style="width:100%;" id="thana" required>
        											<option value="">Select Upazila </option>
        											
        												@auth('customer') 
        											
        											<option value="{{ auth('customer')->user()->thana}}" selected>Selected</option>
        							
        											@endauth
        										</select>
        									</div>
    									</div>
                                      
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <textarea style="border: 1px solid limegreen;" class="form-control" name="customer_address" required="" placeholder="Delivery Address" spellcheck="false">@auth('customer') {{ auth('customer')->user()->address}}@endauth</textarea>
                                          @error('customer_address')
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong>{{ $message }}</strong>
                                          </span>
                                          @enderror
                                      </div>
                                      
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <input id="submitBTN" type="submit" class="btn btn-success btn-block" value="Place Order" style="width:100% !important;background: green">
                                      </div>

                                       <div class="form-group" id="loading_order" style="padding-bottom: 15px;display: none;">
                                            <img src="{{asset('/')}}images/loading_wait.gif" style="width: 25px;" /> Your order is placing, please wait for a while.
                                       </div>
                                       <div class="form-group" style="padding-bottom: 15px">
                                            <a href="{{ url('/') }}" class="btn btn-info" style="width: 100%;border-radius: inherit;background:#f16e52"> Shop more </a>
                                       </div>

                              </div>

                      </div>
                  </div>
              </div>
              </form>
          </div>
          @else
          <div class="row" style="margin: 20px 0;"> 
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding-left: 5px;padding-right: 5px">
                  <center>  <img src="{{ asset('/') }}image/no-product.jpg" class="img-responsive">
                      <h3> No Product found !!</h3>
                      <a href="{{ url('/') }}" class="btn btn-info">Go to Shopping</a>
                  </center>
              </div>
          </div>
          @endif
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
      url: "{{url('/district-by-division')}}",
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
      url: "{{url('/thana-by-district')}}",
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
        

        @if( old('customer_area') )
          $("#DeliAddress").val('{{old('customer_area')}}');
        @endif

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
          deliveryCost = {{$basic->delivery_cost1}};
        } else {
          deliveryCost = {{$basic->delivery_cost2}};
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
      var token = '{{ csrf_token() }}';
      var deliveryCost = parseInt($("#deliveryCost").text());

      $("#quantity-value"+id).text(qty);
      $("#val-quantity-value"+id).val(qty);

      $.post( "{{ url('/cart/update') }}", { _token: token, rowId: rowId, id: id, qty:qty})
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
      var token = '{{ csrf_token() }}';
      var deliveryCost = parseInt($("#deliveryCost").text());
      if(qty <= 0){
        qty = 1;
      }
      $("#quantity-value"+id).text(qty);
      $("#val-quantity-value"+id).val(qty);

      $.post( "{{ url('/cart/update') }}", { _token: token, rowId: rowId, id: id, qty:qty})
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
      var token = '{{ csrf_token() }}';
      var deliveryCost = parseInt($("#deliveryCost").text());

      $('#'+id).remove();

      $.post( "{{ url('/cart/remove') }}", { _token: token, rowId: rowId})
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
            window.location.href = '{{ url('/cart') }}';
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

@endsection
