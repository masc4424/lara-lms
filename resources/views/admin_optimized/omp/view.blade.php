@extends(view_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $row->name)
@section('body')

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">{{$row->name}}</h5>
      <a href="{{App\Helpers\ImageHelper::file_get_path('announcements/'.$row->announcement_file)}}" class="btn btn-primary waves-effect waves-light" target="_blank">
        <i class="ti ti-download me-1"></i>Download Attachment
      </a>
    </div>
  </div>
</div>

<div class="row invoice-preview">
  <!-- Invoice -->
  <div class="col-12 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body">
        {!!$row->description!!}
      </div>
    </div>
  </div>
  <!-- /Invoice -->
</div>

@endsection