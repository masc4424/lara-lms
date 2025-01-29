@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Results</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.certificates.template')}}" class="text-primary">Templates</a>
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
          <a href="{{ route('grading-certificate.certificates.template') }}"><i class="fas fa-arrow-left mt-1 text-muted"></i>          </a>
          {{__('adminstaticword.New')}} {{__('adminstaticword.Course')}} Template
        </h4>
      </div>
    </div>
  </div>
</div>
<form id="validation-form" method="post" novalidate="novalidate">
	<input type="hidden" name="_token" value="FAne6rKbG2wxppjlblIELbikqFEV64mV8eHukLAR"> 	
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
          <a class="text-primary cursor-pointer" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBackdrop"><u>What is a certificate template ?</u></a>
        </div>
        <div class="col-12">
          <div class="dropzone needsclick" id="dropzone-multi">
            <div class="dz-message needsclick text-black">Drop files here or click to upload
              <span class="note needsclick">Tip : Upload a PNG with a transparent background</span>
            </div>
            <div class="fallback">
              <input name="file" type="file"/>
            </div>
          </div> 
        </div>
      </div>
	  </div>
  </div>
  <div class="col-12">
    <a href="{{route('grading-certificate.certificates.course_set_parameters',2)}}" class="btn btn-primary mt-3 waves-effect waves-light float-end" id="publish-button" type="submit">
      Proceed
    </a>
    <a href="{{route('grading-certificate.certificates.template')}}" class="btn btn-label-danger waves-effect cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
  </div>
</form>

<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasBackdrop" aria-labelledby="offcanvasBackdropLabel" aria-modal="true" role="dialog">
  <div class="offcanvas-header">
    <h4 class="mb-2">What is a certificate template ?
      <p class="fs-6 text-muted">Description</p>
    </h4> 
    <button type="button" class="btn-close text-reset mt-xl-n5" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body mt-xxl-n5">
    <p class="fw-semibold mb-0">It’s a static background image on which student’s certificate details will be mentioned.</p>
    <a class="nav-link dropdown-toggle hide-arrow mt-2 text-center position-relative certificate-preview-container">
      <div class="blank-certificate">
        <img src="{{ asset('images/certificates/1.png') }}" alt="certificate" class="img-fluid w-100" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBackdrop">
      </div>
      
      <div class="preview-certificate position-absolute top-0 start-0 w-100 h-100">
        <img src="{{ asset('images/certificates/hover_certificate.png') }}" alt="certificate" class="img-fluid w-100" data-bs-toggle="offcanvas" data-bs-target="#offcanvasBackdrop">
      </div>
    </a>
    <p class="mt-3 text-danger mx-2">*Your certificates will not be generated as the above shown template. This is just for explaination.</p>
  </div>
</div>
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
  <script src='{{asset(theme."assets/page/certificate_template.js?v=".RELEASE_VERSION)}}'></script>
@endsection