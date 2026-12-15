@extends('back-end.admin')

@section('title')
Youtube Videos
@endsection

@section('content')

<section class="content">
  <div class="container-fluid">
      <div class="row">
        <div class="col-md-12">

          <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Videos Link</h3>
                <a href="{{url('/admin/youtube_videos/create')}}" class="btn btn-primary float-right">Add New</a>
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
                        @foreach($videos as $key => $video)
                        
                        <tr>
                            <td>{{$key+1}}</td>
                            <td><img src="{{$video->image?URL::to('/').'/image/video_image/'.$video->image : asset('/images/No-image3.gif') }}" height="200" width="200" /></td>
                            <td><a href="{{$video->link}}" target="_blank">{{$video->link}}</a></td>
                            <td><a href="{{URL::to('/admin/youtube_videos/delete/'.$video->id)}}" class="btn btn-danger">Delete</a></td>
                            
                        </tr>
                        
                        
                        
                        
                        @endforeach
                        
                        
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
