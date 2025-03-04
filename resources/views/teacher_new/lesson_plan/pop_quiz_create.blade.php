@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
	<a href="{{route('exam_setup')}}">{{'Online ' . __('adminstaticword.Examination')}}</a>
</li>
@endsection
{{-- @section('parent_url', route('exam_setup'))
@section('parent_title', __('adminstaticword.Examination').' '. __('adminstaticword.Center')) --}}
@section('title', __('adminstaticword.New').' '. __('adminstaticword.Examination'))
@section('stylesheets')
<style>
.btn-check:checked + .btn-outline-primary, .btn-check:active + .btn-outline-primary, .btn-outline-primary:active, .btn-outline-primary.active, .btn-outline-primary.dropdown-toggle.show {
  color: #ffffff !important;
  background-color: #7367f0 !important;
  border-color: #7367f0 !important;
}
</style>
@endsection
@section('body')

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">New Examination</h5>
    </div>
  </div>
</div>
<form id="validation-form" method="post" action="">
  <input type="hidden" name="_token" value="">
  <div id="wizard-validation" class="bs-stepper linear">
    <div class="bs-stepper-header">
      <div class="step active" data-target="#account-details-validation">
        <button type="button" class="step-trigger" aria-selected="true">
          <span class="bs-stepper-circle">1</span>
          <span class="bs-stepper-label mt-1">
            <span class="bs-stepper-title">Exam Configuration</span>
            <span class="bs-stepper-subtitle">Setup Exam Settings</span>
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
            <span class="bs-stepper-title">Add Questions</span>
            <span class="bs-stepper-subtitle">Add Questions to exam paper</span>
          </span>
        </button>
      </div>
    </div>
    <div class="bs-stepper-content">
      <div class="row">
        <div class="col-md-6 col-xs-12">
          <input type="hidden" name="exam_type" value="">
          <div class="card border mb-3">
            <div class="card-body">
              <div class="col-md-12">
                <div class="form-group mb-3">
                  <label class="form-label" for="name">Title <span class="text-danger">*</span></label>
                  <input type="text" name="name" value="" class="form-control" placeholder="Enter exam title">
                </div>
              </div>
              <div class="col-md-12">
                <div class="form-group mb-3">
                  <label class="form-label" for="name">Duration <span class="text-danger">*</span></label>
                  <input type="number" name="duration" value="" class="form-control">
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-xs-12">
          <h6>Exam Instruction</h6>
          <div class="form-group mb-3">
            <textarea id="instruction" rows="8" class="form-control" placeholder="Enter Description" name="instruction"></textarea>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
      Proceed to add questions
    </button>
    <button type="reset" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Clear All</button>
  </div>
    <div id="exam_configuration"></div>
  </form>
@endsection
@section('scripts')

@endsection  
