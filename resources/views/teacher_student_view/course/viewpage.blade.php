@extends(view_student.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $row->title)
@section('body')

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">{{$row->title}}</h5>
      
    </div>
  </div>
</div>

<div class="row invoice-preview">
  <!-- Invoice -->
  <div class="col-12 mb-md-0 mb-4">
    <div class="card invoice-preview-card">
      <div class="card-body page-container">
        {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($row->content)!!}
      </div>
    </div>
  </div>
  <!-- /Invoice -->
</div>

@endsection