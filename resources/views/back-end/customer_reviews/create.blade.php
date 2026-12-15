@extends('back-end.admin')

@section('title')
Customer Reviews
@endsection

@section('content')

<section class="content">
  <div class="container-fluid">
      <div class="row">
      
        
        
    <div class="col-md-8 col-offset-2">
    
    
     <div class="card">
              <div class="card-header">
                <h3 class="card-title">Add New Reviews</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
            
    <form  method="POST" action="{{ url('/admin/cutomer_reviews/store') }}" accept-charset="utf-8" enctype="multipart/form-data">
    @csrf    
        
 <div class="form-group">
    <label for="exampleFormControlFile1">Review Photo<span class="text-danger">*</span></label>
    
    
     <img src="{{ asset('/') }}image/product_img.png" id="img1" class="images">
     
    <input type="file" class="form-control-file" name="review_photo" id="exampleFormControlFile1"  class="upload" onchange="readURL1(this);">
     @error('review_photo')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
        @enderror
 </div>
  
  
  <div class="form-group">
    <label for="exampleInputPassword1">Review Video Linlk</label>
    <input type="text" class="form-control" id="exampleInputPassword1" placeholder="link" name="review_video_link">
    @error('review_video_link')
        <span class="invalid-feedback" role="alert">
         <strong>{{ $message }}</strong>
     </span>
    @enderror
  </div>
 
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
            
</div>
</div>
</div>
        
        
      </div>
  </div><!--/. container-fluid -->

  




</section>

@endsection

@section('script')

@foreach(['success','error'] as $type)
    @if(Session::has('msg-'.$type))
      toastr.{{ $type }}('{{ Session::get('msg-'.$type) }}');
    @endif
@endforeach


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



  


@endsection