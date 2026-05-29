@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Results</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('curriculum-certificate.certificates.template')}}" class="text-primary">Templates</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Course')}}</a>
</li>
@endsection
@section('title',  'New')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.css")}}' />

  <style>
  .certificate-preview-container {
    position: relative;
    cursor: pointer;
  }
  .preview-certificate {
    opacity: 0;
    transition: opacity 0.3s ease;
    background: transparent;
  }

  .certificate-preview-container:hover .preview-certificate {
    opacity: 1;
  }

  .certificate-preview-container:hover .blank-certificate {
    opacity: 2;
  }

  .blank-certificate {
    transition: opacity 0.3s ease;
  }
</style>
@endsection
@section('body') 
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <div class="col-md-4">
       <h4 class="card-header">
          <a href="{{ route('curriculum-certificate.certificates.template') }}"><i class="fas fa-arrow-left mt-1 text-muted"></i>          </a>
          {{__('adminstaticword.New')}} {{__('adminstaticword.Course')}} Template
        </h4>
      </div>
    </div>
  </div>
</div>
<form id="validation-form" method="post" action="{{ route('curriculum-certificate.certificates.template.course_create') }}" enctype="multipart/form-data">
  @csrf
	<div id="wizard-validation" class="bs-stepper linear">
		<div class="bs-stepper-header">
			<div class="step active" data-target="#account-details-validation">
				<button type="button" class="step-trigger" aria-selected="true">
					<span class="bs-stepper-circle">1</span>
					<span class="bs-stepper-label mt-1">
						<span class="bs-stepper-title">Settings</span>
						<span class="bs-stepper-subtitle">Provide Details</span>
					</span>
				</button>
			</div>
			<div class="line">
				<i class="ti ti-chevron-right"></i>
			</div>
			<div class="step" data-target="#personal-info-validation">
        <button type="button" class="step-trigger" aria-selected="false" disabled="disabled">
          <span class="bs-stepper-circle">2</span>
          <span class="bs-stepper-label">
          <span class="bs-stepper-title">Drag & Drop Parameters</span>
          </span>
        </button>
      </div>

		</div>
		<div class="bs-stepper-content">
			<div class="row">
				<div class="col-md-6">
          <div class="form-group mb-3">
            <label class="form-label" for="name">Title <span class="text-danger">*</span></label>
            <input type="text" name="name" value="" class="form-control" placeholder="Enter name of the template">
          </div>     
				</div>
        <div class="d-flex justify-content-between col-md-12">
          <p>CERTIFICATE TEMPLATE</p>
          <a href="javascript:void(0);" class="side_modal_open" aria-controls="offcanvasEnd1" data-action="{{ route('curriculum-certificate.certificates.certificate_demo') }}">
            <u>What is a certificate template ?</u>
          </a>
        </div>
        <div class="col-12">
          <div class="dropzone needsclick" id="dropzone-multi">
            <div class="dz-message needsclick text-black">Drop files here or click to upload
              <span class="note needsclick">Tip : Upload a PNG with a transparent background</span>
            </div>
            <div class="fallback">
              <input name="file" id="image" type="file"/>
            </div>
          </div> 
        </div>
      </div>
	  </div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">Proceed</button>
    <a href="{{route('curriculum-certificate.certificates.template')}}" class="btn btn-label-danger waves-effect cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
  </div>
</form>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.js")}}'></script>
@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/course_certificate_template.js?v=".RELEASE_VERSION)}}'></script>
@endsection