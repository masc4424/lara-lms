@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.MarkingScheme')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.NewMarkingScheme'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">
      <a href="{{route('grading-certificate.marking-scheme')}}" class="waves-effect waves-light my-xl-n2 text-muted" data-action="{{route('grading-certificate.marking-scheme')}}">
        <i class="fa-solid fa-arrow-left"></i>
      </a>
      {{__('adminstaticword.MarkingScheme')}}</h5>
      <div class="col-md-2">
        
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-body my-xl-n3">
    <div class="row">
      <div class="mb-3">
        <div class="form-group">
          <div class="align-items-center d-flex justify-content-between">
            <label for="name" class="form-label">Title <span class="text-danger">*</span></label>
          </div>
          <input type="text" id="name" name="name" class="form-control w-25" placeholder="Enter a title" value="">
        <div class="btn btn-label-danger btn-sm float-end my-xl-n4">0% allotted</div></div>
      </div>
    </div>
  </div>
</div>
<div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
  <h5 class="mt-3 my-2">ASSESSMENTS</h5>
  <div class="create-button2">
    <div class="dropdown">
      <button class="btn btn-primary dropdown-toggle waves-effect waves-light" type="button" id="addAssessmentDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Add") }}
      </button>
      <ul class="dropdown-menu" aria-labelledby="addAssessmentDropdown">
        <li><a class="dropdown-item" href="javascript:void(0);" data-action="exam">{{ __('Exam') }}</a></li>
        <li><a class="dropdown-item" href="javascript:void(0);" data-action="quizzes">{{ __('Quizzes') }}</a></li>
        <li><a class="dropdown-item" href="javascript:void(0);" data-action="assignments">{{ __('Assignments') }}</a></li>
        <li><a class="dropdown-item" href="javascript:void(0);" data-action="custom">{{ __('Custom') }}</a></li>
      </ul>
    </div>
  </div>
</div>

<!-- Exam Card -->
<div class="card mb-3" id="examCard">
  <div class="card-body">
    <div class="align-items-center d-flex justify-content-between">
      <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Exams</button>
      <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
    </div>
    <div class="d-flex text-muted">
      <i class="ti ti-info-circle mx-1"></i>
      <p>The provided weightage will be calculated on the cumulative score of exams secured by the student.</p>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3">
        <div class="form-group">
          <label for="" class="form-label">Exam Type <span class="text-danger">*</span></label>
          <select id="" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select">
            <option value="">Select</option>
          </select>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="form-group">
          <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
          <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Quizzes Card -->
<div class="card mb-3" id="quizCard">
  <div class="card-body">
    <div class="align-items-center d-flex justify-content-between">
      <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Quizzes</button>
      <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
    </div>
    <div class="d-flex text-muted">
      <i class="ti ti-info-circle mx-1"></i>
      <p>The provided weightage will be calculated on the cumulative score of quizzes secured by the student.</p>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3">
        <div class="form-group">
          <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
          <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Assignments Card -->
<div class="card mb-3" id="assignmentCard">
  <div class="card-body">
    <div class="align-items-center d-flex justify-content-between">
      <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Assignments</button>
      <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
    </div>
    <div class="d-flex text-muted">
      <i class="ti ti-info-circle mx-1"></i>
      <p>The provided weightage will be calculated on the cumulative score of assignments secured by the student.</p>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3">
        <div class="form-group">
          <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
          <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Custom Card (Hidden Initially) -->
<div class="card mb-3 d-none" id="customCard">
  <div class="card-body">
    <div class="align-items-center d-flex justify-content-between">
      <button class="btn btn-label-info waves-effect waves-light mb-2 m-1">Custom</button>
      <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter cursor-pointer delete-card"></i>
    </div>
    <div class="d-flex text-muted">
      <i class="ti ti-info-circle mx-1"></i>
      <p>The provided weightage will be calculated on the score secured by the student.</p>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3">
        <div class="form-group">
          <label for="name" class="form-label">Title <span class="text-danger">*</span></label>
          <input type="text" id="name" name="name" class="form-control" placeholder="Enter a title" value="">
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="form-group">
          <label for="" class="form-label">Weightage of total grade <span class="text-danger">*</span></label>
          <input type="number" id="" name="" class="form-control" placeholder="00 %" value="">
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row float-end">
	<div class="col-md-12">
    <button type="reset" name="cancel" value="cancel" class="btn btn-label-danger mx-1">Cancel</button>
    <button type="submit" name="submit" value="submit" class="btn btn-primary">Save</button>
	</div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/marking-scheme.js?v=".RELEASE_VERSION)}}'></script>
@endsection