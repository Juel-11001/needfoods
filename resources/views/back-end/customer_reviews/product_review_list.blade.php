@extends('back-end.admin')

@section('title')
Customer Product Reviews
@endsection

@section('content')

<section class="content">
  <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">

          <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Reviews</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive">
                <div class="dataTables_wrapper dt-bootstrap4">
                  <table id="orders" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="products">
                    <thead>
                      <tr>
                        <th>SL#</th>
                        <th>Product Name</th>
                        <th>Customer Name</th>
                        <th>Comment</th>
                        <th>Action</th>
    
                      </tr>
                    </thead>
                    <tbody>
                        @foreach($reviews as $key => $review)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{$review->product?->title ?? 'N/A'}}</td>
                            <td>{{$review->customer?->name ?? 'N/A'}}</td>
                            <td>{{$review->comment}}</td>
                            <td><a href="{{URL::to('/admin/product_reviews/delete/'.$review->id)}}" class="btn btn-danger">Delete</a></td>
                            
                        </tr>
                        
                        
                        
                        
                        @endforeach
                        
                        
                    </tbody>
                    
                    
                    <tfoot>
                      <tr>
                        <th>SL#</th>
                        <th>Product Name</th>
                        <th>Customer Name</th>
                        <th>Comment</th>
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
            @csrf
            @method('put')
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

@endsection

@section('script')

@foreach(['success','error'] as $type)
    @if(Session::has('msg-'.$type))
      toastr.{{ $type }}('{{ Session::get('msg-'.$type) }}');
    @endif
@endforeach

@endsection
