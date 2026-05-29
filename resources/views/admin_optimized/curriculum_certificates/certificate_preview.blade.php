@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('curriculum-certificate.certificates.index')}}">{{__('adminstaticword.certificates')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Preview'))
<!-- Page CSS -->
@section('stylesheets')
<style>
  .background-image {
    position: relative;
    width: 100%; /* Or a specific width */
    background-image: url("{{App\Helpers\ImageHelper::getBase64Image($template->image,'certificate_template')}}");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }
  .preview-screen .draggable {
    border:none !important;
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
        <a href="{{ route('grading-certificate.certificates.course_certificate.publish_view_students', $course_id) }}" class="text-black">
          <h4 class="card-header"><i class="ti ti-arrow-left me-1 text-muted"></i>{{__('adminstaticword.Preview')}}</h4>
        </a>
      </div>
      <div>
        @if(permissionCheck(['course_certificate_preview_download','All Permission']))
        <button type="button" id="downloadBtn" class="btn btn-primary">
          <i class="ti ti-download"></i> Download Certificate
        </button>
        @endif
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
            <div class="background-image preview-screen" id="dropArea">
              {!! $preview !!}
            </div>
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</form>
@endsection
@section('scripts')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src='{{asset(theme."assets/page/certificates_preview.js?v=1.0")}}'></script>
  <script>
    // Initialize the DragDropHandler class
  const dragDrop = new DragDropHandler(
    'dropArea',
    '{{App\Helpers\ImageHelper::file_get_path('certificate_template/'.$template->image)}}',
  );
  </script>
@endsection