@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Results')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('curriculum-certificate.certificates.template')}}" class="text-primary">Templates</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{$title}}</a>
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
    background-image: url("{{App\Helpers\ImageHelper::getBase64Image($template->image,'certificate_template')}}");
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
        <a href="{{ route('curriculum-certificate.certificates.template') }}" class="text-black">
          <h4 class="card-header"><i class="ti ti-arrow-left me-1 text-muted"></i>{{$template->name}}</h4>
        </a>
      </div>
    </div>
  </div>
</div>
<!-- Main content -->
<div id="wizard-validation" class="bs-stepper mt-2 linear">
  <div class="bs-stepper-header">
    <div class="step" data-target="#account-details-validation">
      <a href="{{ route('curriculum-certificate.certificates.template.program_create') }}" class="step-trigger" aria-selected="false">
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
                <button class="btn btn-label-primary btn-sm btn-md waves-effect me-1" id="undo" type="button"><i class="ti ti-arrow-back-up"></i> Undo</a>
                <button class="btn btn-label-primary btn-sm btn-md waves-effect waves-light" id="preview_submit" type="button" data-title="{{$template->name}}" data-action="{{route('curriculum-certificate.certificates.preview',$template->certificate_header_id)}}"><i class="ti ti-eyeglass-2"></i> Preview</button>
                <button class="btn btn-primary btn-sm btn-md waves-effect waves-light" type="submit" id="save_publish"><i class="ti ti-device-floppy"></i> Save & Publish</button>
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
                <div class="d-flex justify-content-between gap-3">
                  <div class="d-flex w-50">
                    <div class="col-md mb-md-0 mb-2">
                      <div class="form-check custom-option custom-option-image custom-option-image-radio">
                        <label class="form-check-label custom-option-content text-center" for="customCheckboxImg1">
                          <span class="custom-option-body">
                            <i class="ti ti-bold"></i>
                          </span>
                        </label>
                        <input name="textStyle" class="form-check-input" type="checkbox" value="bold" id="customCheckboxImg1">
                      </div>
                    </div>
                    <div class="col-md mb-md-0 mb-2">
                      <div class="form-check custom-option custom-option-image custom-option-image-radio">
                        <label class="form-check-label custom-option-content text-center" for="customCheckboxImg2">
                          <span class="custom-option-body">
                            <i class="ti ti-italic"></i>
                          </span>
                        </label>
                        <input name="textStyle" class="form-check-input" type="checkbox" value="italic" id="customCheckboxImg2">
                      </div>
                    </div>
                  </div>
                  <div class="d-flex w-50">
                    <div class="col-md mb-md-0 mb-2">
                      <div class="form-check custom-option custom-option-image custom-option-image-radio">
                        <label class="form-check-label custom-option-content text-center" for="customRadioImg1">
                          <span class="custom-option-body">
                            <i class="ti ti-align-left"></i>
                          </span>
                        </label>
                        <input name="textPosition" class="form-check-input" type="radio" value="left" id="customRadioImg1">
                      </div>
                    </div>
                    <div class="col-md mb-md-0 mb-2">
                      <div class="form-check custom-option custom-option-image custom-option-image-radio">
                        <label class="form-check-label custom-option-content text-center" for="customRadioImg2">
                          <span class="custom-option-body">
                            <i class="ti ti-align-center"></i>
                          </span>
                        </label>
                        <input name="textPosition" class="form-check-input" type="radio" value="center" id="customRadioImg2">
                      </div>
                    </div>
                    <div class="col-md">
                      <div class="form-check custom-option custom-option-image custom-option-image-radio">
                        <label class="form-check-label custom-option-content text-center" for="customRadioImg3">
                          <span class="custom-option-body">
                            <i class="ti ti-align-right"></i>
                          </span>
                        </label>
                        <input name="textPosition" class="form-check-input" type="radio" value="right" id="customRadioImg3">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mt-3">
                  <div class="input-group">
                    <select id="font" name="font" class="form-select" data-allow-clear="true" data-placeholder="Font">
                      <option value="">Font</option>
                      <!-- Sans-serif -->
                      <option value="Arial, sans-serif">Arial</option>
                      <option value="'Verdana', sans-serif">Verdana</option>
                      <option value="'Tahoma', sans-serif">Tahoma</option>
                      <option value="'Trebuchet MS', sans-serif">Trebuchet MS</option>
                      <option value="'Cabri', sans-serif">Cabri</option> <!-- If installed -->
                      <option value="'Gill Sans', sans-serif">Gill Sans</option>

                      <!-- Serif -->
                      <option value="'Times New Roman', serif">Times New Roman</option>
                      <option value="'Georgia', serif">Georgia</option>
                      <option value="'Garamond', serif">Garamond</option>
                      <option value="'Palatino Linotype', serif">Palatino</option>
                      <option value="'Book Antiqua', serif">Book Antiqua</option>

                      <!-- Monospace -->
                      <option value="'Courier New', monospace">Courier New</option>
                      <option value="'Lucida Console', monospace">Lucida Console</option>
                      <option value="'Monaco', monospace">Monaco</option>
                    </select>
                    <select id="size" name="size" class="form-select" data-allow-clear="true" data-placeholder="Size">
                      <option value="">Size</option>
                      @for($i=16; $i<=48; $i+=2)
                      <option value="{{$i}}px">{{$i}}</option>
                      @endfor
                    </select>
                  </div>
                </div>
                <div class="d-flex mt-3 gap-2">
                  <div class="col-md mb-md-0 mb-2">
                    <div class="form-check custom-option custom-option-image custom-option-image-radio text-bg-white">
                      <label class="form-check-label custom-option-content text-center" for="customRadioColor1">
                        <span class="custom-option-body">
                          <i class="ti ti-none"></i>
                        </span>
                      </label>
                      <input name="textColor" class="form-check-input" type="radio" value="#FFFFFF" id="customRadioColor1">
                    </div>
                  </div>
                  <div class="col-md mb-md-0 mb-2">
                    <div class="form-check custom-option custom-option-image custom-option-image-radio" style="background-color: #FF0000;">
                      <label class="form-check-label custom-option-content text-center" for="customRadioColor2">
                        <span class="custom-option-body">
                          <i class="ti ti-none"></i>
                        </span>
                      </label>
                      <input name="textColor" class="form-check-input" type="radio" value="#FF0000" id="customRadioColor2">
                    </div>
                  </div>
                  <div class="col-md">
                    <div class="form-check custom-option custom-option-image custom-option-image-radio" style="background-color: #0000FF;">
                      <label class="form-check-label custom-option-content text-center" for="customRadioColor3">
                        <span class="custom-option-body">
                          <i class="ti ti-none"></i>
                        </span>
                      </label>
                      <input name="textColor" class="form-check-input" type="radio" value="#0000FF" id="customRadioColor3">
                    </div>
                  </div>
                  <div class="col-md">
                    <div class="form-check custom-option custom-option-image custom-option-image-radio" style="background-color: #008000;">
                      <label class="form-check-label custom-option-content text-center" for="customRadioColor4">
                        <span class="custom-option-body">
                          <i class="ti ti-none"></i>
                        </span>
                      </label>
                      <input name="textColor" class="form-check-input" type="radio" value="#008000" id="customRadioColor4" >
                    </div>
                  </div>
                  <div class="col-md">
                    <div class="form-check custom-option custom-option-image custom-option-image-radio text-bg-dark">
                      <label class="form-check-label custom-option-content text-center" for="customRadioColor5">
                        <span class="custom-option-body">
                          <i class="ti ti-none"></i>
                        </span>
                      </label>
                      <input name="textColor" class="form-check-input" type="radio" value="#000000" id="customRadioColor5">
                    </div>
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
<script src='{{asset(theme."assets/page/certificates_draggable.js?v=1.2")}}'></script>
<script>
  // Initialize the DragDropHandler class
const dragDrop = new DragDropHandler(
  'dropArea',
  '{{App\Helpers\ImageHelper::file_get_path('certificate_template/'.$template->image)}}', 
  'increaseSize',
  'hideBorder',
  'textStyle', 
  'textPosition',
  'font',
  'size',
  'textColor',
  'undo',
  'preview_submit',
  'save_publish'
);
</script>
@endsection
