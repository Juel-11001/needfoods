@extends('front-end.master')

@section('title')

@endsection

@section('content')
<div class="container m-3">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header"></div>

                <div class="card-body">
                    <form method="POST" action="{{ route('user.register') }}">
                        @csrf

                      <div class="col-md-12" style="padding-left: 5px;padding-right: 5px; margin-top:5%; ">
                  <div class="panel panel-success">
                      <div class="panel-heading">
                          <strong style="font-size: 16px;color: green">Register Customer Information </strong>
                      </div>
                      <div class="panel-body" style="padding-left: 30px;padding-right: 30px">
                              <div class="col-lg-12 col-md-12  col-sm-12 col-xs-12">
                                  
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <input style="width: 100% !important;border: 1px solid limegreen;padding-left: 10px" name="name" type="text" class="form-control" placeholder="Name" aria-describedby="basic-addon1"  value="{{ old('name') }}">
                                          @error('name')
                                              <span class="invalid-feedback" style="color:red;" role="alert">
                                                  <strong>{{ $message }}</strong>
                                              </span>
                                          @enderror
                                      </div>
                                      
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <input style="width: 100% !important;border: 1px solid limegreen;padding-left: 10px" name="phone" min="11" required type="number" class="form-control" placeholder="Mobile" aria-describedby="basic-addon1" value="{{ old('phone') }}">
                                          @error('phone')
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong>{{ $message }}</strong>
                                          </span>
                                          @enderror
                                      </div>
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <input style="width: 100% !important;border: 1px solid limegreen;padding-left: 10px" name="email" type="email" class="form-control" placeholder="Email" aria-describedby="basic-addon1" value="{{ old('email') }}">
                                          @error('email')
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong>{{ $message }}</strong>
                                          </span>
                                          @enderror
                                      </div>
                                      
                                      <!--<div class="form-group" style="padding-bottom: 15px">-->
                                      <!--    <select id="dArea" onchange="UpdateOrderInfo(this.value)" name="customer_area" required="required" class="form-control" style="border: 1px solid limegreen">-->
                                      <!--        <option value="" disabled>Select Your Area</option>-->
                                      <!--        <option selected="" value="1">Inside City Tk-60</option>-->
                                      <!--        <option value="2">Outside City Tk-130</option>-->
                                      <!--    </select>-->
                                      <!--    @error('customer_area')-->
                                      <!--    <span class="invalid-feedback" style="color:red;" role="alert">-->
                                      <!--      <strong>{{ $message }}</strong>-->
                                      <!--    </span>-->
                                      <!--    @enderror-->
                                      <!--</div>-->
                                     
                                      <!--<div class="form-group" style="padding-bottom: 15px" id="paymentDiv">-->
                                      <!--    <select name="payment_method" required="required" class="form-control" style="border: 1px solid limegreen">-->
                                      <!--        <option value="" disabled>Select Payment Method</option>-->
                                      <!--        <option selected value="cod">Cash on delivery</option>-->
                                      <!--        <option value="bkash">bKash</option>-->
                                      <!--    </select>-->
                                      <!--    @error('customer_area')-->
                                      <!--    <span class="invalid-feedback" style="color:red;" role="alert">-->
                                      <!--      <strong>{{ $message }}</strong>-->
                                      <!--    </span>-->
                                      <!--    @enderror-->
                                      <!--</div>-->
                                      
                                        <div class="">
                                            <div class="col-md-4 arselect">
        										<select name="division" class="form-control" style="width:100%;" required id="division">
        											<option value="">Select Division </option>
        											@foreach (\App\Division::OrderBy('default_select', 'DESC')->get()->take(10) as $key => $divisions)
        												<option value="{{$divisions->id}}"> {{$divisions->name}} </option>
        											@endforeach
        										</select>
        									</div>
        									
        									<div class="col-md-4 arselect">
        										<select name="district" class="form-control" style="width:100%;" id="district" required>
        											<option value="">Select District </option>
        										</select>
        									</div>
        									
        									<div class="col-md-4 arselect">
        										<select name="thana" class="form-control" style="width:100%;" id="thana" required>
        											<option value="">Select Upazila </option>
        										</select>
        									</div>
    									</div>
                                      
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <textarea style="border: 1px solid limegreen;" class="form-control" name="address" required="" placeholder="customer Address" spellcheck="false">{{ old('address') }}</textarea>
                                          @error('address')
                                          <span class="invalid-feedback" style="color:red;" role="alert">
                                            <strong>{{ $message }}</strong>
                                          </span>
                                          @enderror
                                      </div>
                                      
                                      
                                       <div class="form-group" style="padding-bottom: 15px">
                                          <input style="width: 100% !important;border: 1px solid limegreen;padding-left: 10px" name="password" type="text" class="form-control" placeholder="Password" aria-describedby="basic-addon1"  value="{{ old('password') }}">
                                          @error('password')
                                              <span class="invalid-feedback" style="color:red;" role="alert">
                                                  <strong>{{ $message }}</strong>
                                              </span>
                                          @enderror
                                      </div>
                                      
                                      
                                      
                                      
                                      
                                      
                                      
                                      
                                      <div class="form-group" style="padding-bottom: 15px">
                                          <input id="submitBTN" type="submit" class="btn btn-success btn-block" value="Submit" style="width:100% !important;background: green">
                                      </div>

                                    

                              </div>

                      </div>
                  </div>
              </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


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

  $("#district").on('change',function(e){
    e.preventDefault();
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
@endsection
