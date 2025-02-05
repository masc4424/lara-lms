@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Templates</a>
</li>
@endsection
@section('title', 'Preview')
<!-- Page CSS -->
@section('stylesheets')
<style>
  .background-image {
    position: relative;
    width: 100%; /* Or a specific width */
    background-image: url("{{AWS_PATH_SHOW}}/certificate_template/{{$template->image}}");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }

  .draggable {
    cursor: move;
    border: 2px dashed #dbdade;
    text-align: center;
    resize: both;
    padding:5px;
    margin-bottom:5px;
  }
  .preview-screen .draggable {
    border:none !important;
  } 
  .draggable-content {
    text-align:center;
  }
  
</style>
@endsection
<!-- Page CSS -->
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <div class="col-md-4">
        <h4 class="card-header">
          <a href="{{route('grading-certificate.certificates.set_parameters',$template->certificate_header_id)}}" class="text-body"><i class="fas fa-arrow-left mt-1 text-muted"></i></a>  Preview
        </h4>
      </div>
    </div>
  </div>
</div>
<!-- Main content -->
<form method="post" id="form-validation">
  {{csrf_field()}}
  <div class="bs-stepper-content">
    <div class="row">
      <div class="col-sm-12">
        @if(isset($preview))
        <div class="card">
          <div class="card-body mt-2">
          <textarea name="preview" id="preview" class="d-none">{!! $original !!}</textarea>
            <div class="background-image preview-screen" id="dropArea">
              {!! $preview !!}
            </div>
          </div>
        </div>
        <div class="submit-reset-button mt-2 text-end">
          <a href="{{route('grading-certificate.certificates.set_parameters',$template->certificate_header_id)}}" class="btn btn-label-primary btn-md waves-effect waves-light" type="button">Modify</a>
          <button class="btn btn-primary btn-md waves-effect waves-light" type="submit">Save & Publish</button>
        </div>
        @endif
      </div>
    </div>
  </div>
</form>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/certificates_draggable.js?v=1.0")}}'></script>
<script>
  // Initialize the DragDropHandler class
const dragDrop = new DragDropHandler(
  'dropArea',
  '{{url("images/certificates/1.png")}}', 
  'increaseSize', 
  'customRadioImage',
  'preview_submit'
)
</script>
<!-- <script src='{{asset(theme."assets/page/certificates_draggable.js?v=".RELEASE_VERSION)}}'></script> -->
@endsection
