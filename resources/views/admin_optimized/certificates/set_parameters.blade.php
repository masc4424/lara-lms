@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.certificates.template')}}" class="text-primary">Templates</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Program</a>
</li>
@endsection
@section('title', $template->name)
<!-- Page CSS -->
@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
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
          <a href="{{ route('grading-certificate.certificates.template') }}"><i class="fas fa-arrow-left mt-1 text-muted"></i></a>
          {{$template->name}}
        </h4>
      </div>
    </div>
  </div>
</div>
<!-- Main content -->
<div id="wizard-validation" class="bs-stepper mt-2 linear">
  <div class="bs-stepper-header">
    <div class="step" data-target="#account-details-validation">
      <a href="{{ route('grading-certificate.certificates.template.program_create') }}" class="step-trigger" aria-selected="false">
        <button type="button" class="step-trigger" aria-selected="true">
          <span class="bs-stepper-circle">1</span>
          <span class="bs-stepper-label mt-1">
            <span class="bs-stepper-title">Settings</span>
            <span class="bs-stepper-subtitle">Done</span>
          </span>
        </button>
      </a>
    </div>
    <div class="line">
      <i class="ti ti-chevron-right"></i>
    </div>
    <div class="step active" data-target="#personal-info-validation">
      <button type="button" class="step-trigger" aria-selected="true">
        <span class="bs-stepper-circle">2</span>
        <span class="bs-stepper-label">
          <span class="bs-stepper-title">Drag & Drop Parameters</span>
          <span class="bs-stepper-subtitle">Provide Details</span>
        </span>
      </button>
    </div>
  </div>
  <div class="bs-stepper-content">
    <div class="row">
      <div class="col-sm-12">
        <div class="card">
          <div class="card-header d-flex justify-content-between pb-0">
            <div class="card-title">
              Drag and place the components where you to see the below mentioned details
            </div>
            <div class="submit-reset-button">
              <form method="post" id="form-validation">
                {{csrf_field()}}
                <textarea name="preview" id="preview" class="d-none"></textarea>
                <button class="btn btn-label-primary btn-md waves-effect me-1" id="undo" type="button"><i class="ti ti-arrow-back-up"></i> Undo</a>
                <button class="btn btn-label-primary btn-md waves-effect waves-light" id="preview_submit" type="button" data-title="{{$template->name}}" data-action="{{route('grading-certificate.certificates.preview',$template->certificate_header_id)}}"><i class="ti ti-eyeglass-2"></i> Preview</button>
                <button class="btn btn-primary btn-md waves-effect waves-light" type="submit" id="save_publish"><i class="ti ti-device-floppy"></i> Save & Publish</button>
              </form>
            </div>
          </div>
          <div class="card-body mt-2">
            <div class="row">
              <div class="col-md-3 col-12 mb-md-0 mb-4">
                <h5>Certificate Parameters</h5>
                <hr>
                <div id="draggableItems">
                  @foreach($certificate_parameters as $key => $certificate_parameter)
                  <div class="draggable" draggable="true" id="variable{{$key}}"><div class="draggable-content" style="text-align:center">{{$certificate_parameter->name}}</div></div>
                  @endforeach
                </div>
                <h5 class="mt-3">Parameters Settings</h5>
                <hr>
                <div class="input-group mb-3">
                  <span class="input-group-text" id="basic-addon11">Length:</span>
                  <input type="number" class="form-control" id="increaseSize" step="1" min="0">
                  <span class="input-group-text" id="basic-addon11">%</span>
                </div>
                <div class="d-flex">
                  <div class="col-md mb-md-0 mb-2">
                    <div class="form-check custom-option custom-option-image custom-option-image-radio">
                      <label class="form-check-label custom-option-content text-center" for="customRadioImg1">
                        <span class="custom-option-body">
                          Left
                        </span>
                      </label>
                      <input name="textPosition" class="form-check-input" type="radio" value="left" id="customRadioImg1">
                    </div>
                  </div>
                  <div class="col-md mb-md-0 mb-2">
                    <div class="form-check custom-option custom-option-image custom-option-image-radio">
                      <label class="form-check-label custom-option-content text-center" for="customRadioImg2">
                        <span class="custom-option-body">
                          Center
                        </span>
                      </label>
                      <input name="textPosition" class="form-check-input" type="radio" value="center" id="customRadioImg2" checked="">
                    </div>
                  </div>
                  <div class="col-md">
                    <div class="form-check custom-option custom-option-image custom-option-image-radio checked">
                      <label class="form-check-label custom-option-content text-center" for="customRadioImg3">
                        <span class="custom-option-body">
                          Right
                        </span>
                      </label>
                      <input name="textPosition" class="form-check-input" type="radio" value="right" id="customRadioImg3">
                    </div>
                  </div>
                </div>
                <div class="mt-3">
                  <div class="input-group">
                    <select id="font" name="font" class="form-select" data-allow-clear="true" data-placeholder="Font">
                      <option value="">Font</option>
                      <option value="Arial, sans-serif">Arial</option>
                      <option value="'Times New Roman', serif">Times New Roman</option>
                      <option value="'Courier New', monospace">Courier New</option>
                      <option value="'Verdana', sans-serif">Verdana</option>
                      <option value="'Georgia', serif">Georgia</option>
                    </select>
                    <select id="size" name="size" class="form-select" data-allow-clear="true" data-placeholder="Size">
                      <option value="">Size</option>
                      <option value="16px">16</option>
                      <option value="18px">18</option>
                      <option value="20px">20</option>
                      <option value="22px">22</option>
                      <option value="24px">24</option>
                      <option value="28px">28</option>
                      <option value="30px">30</option>
                    </select>
                  </div>
                </div>
                <div class="form-check mt-3">
                  <input class="form-check-input" type="checkbox" value="" id="hideBorder">
                  <label class="form-check-label" for="hideBorder"> Hide Parameter Border </label>
                </div>
              </div>
              <div class="col-md-9 col-12 mb-md-0 mb-4">
                <div class="background-image" id="dropArea"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/certificates_draggable.js?v=1.1")}}'></script>
<script>
  // Initialize the DragDropHandler class
const dragDrop = new DragDropHandler(
  'dropArea',
  '{{AWS_PATH_SHOW}}/certificate_template/{{$template->image}}', 
  'increaseSize',
  'hideBorder', 
  'textPosition',
  'font',
  'size',
  'undo',
  'preview_submit',
  'save_publish'
)
</script>
<!-- <script src='{{asset(theme."assets/page/certificates_draggable.js?v=".RELEASE_VERSION)}}'></script> -->
@endsection
