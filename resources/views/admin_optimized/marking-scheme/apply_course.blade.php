@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.MarkingScheme')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Applytocourses'))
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
  <div class="col-md-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="card-header">
        <i class="fa-solid fa-arrow-left"></i>
        <a href="" class="waves-effect waves-light text-muted"></a> Apply marking scheme to courses
      </h5>
    </div>
  </div>
</div>
<h6 class="fw-lighter">SCHEME DETAILS</h6>
<div class="row g-2 mb-2"> 
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item d-flex justify-content-between">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Title of Marking Scheme
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">            
          <p style="font-size: 11px;">ASSESSMENT TYPES</p>
          <div class="d-flex gap-1 fs-tiny">
            <i class="tf-icons ti ti-clipboard-list fs-6"></i> Exam
            <i class="tf-icons ti ti-clock fs-6"></i> Quiz
            <i class="tf-icons ti ti-writing-sign fs-6"></i> Assignment
          </div>
          <div class="d-flex gap-3">
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-clipboard-list"></i>  Mid-Term Examination
                <button class="btn btn-sm btn-label-success mx-2">30%</button>
                <a href="">
                  <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
                </a>
              </div>
            </div>
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-clock"></i> Quizzes
                <button class="btn btn-sm btn-label-success mx-2">15%</button>
                <a href="">
                  <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
                </a>
              </div>
            </div>
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-writing-sign"></i> Assignments
                <button class="btn btn-sm btn-label-success mx-2">30%</button>
                <a href="">
                  <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
                </a>
              </div>
            </div>
          </div>
          <div class="d-flex gap-1 fs-tiny mt-2">
            <i class="tf-icons ti ti-settings fs-6"></i> Custom
          </div>
          <div class="d-flex gap-3">
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-settings"></i>  Homework
                <button class="btn btn-sm btn-label-success mx-2">15%</button>
                <a href="">
                  <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
                </a>
              </div>
            </div>
            <div class="border card mt-2 shadow-none">
              <div class="card-body waves-button">
                <i class="tf-icons ti ti-settings"></i> Class Behaviour
                <button class="btn btn-sm btn-label-success mx-2">10%</button>
                <a href="">
                  <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-body text-center">
    <h5>No Term found.</h5>
    <p>You need to add a term before applying marking scheme to a course.</p>
    <a href="{{route('grading-certificate.marking-scheme.create')}}" class="btn btn-primary waves-effect waves-light" data-action="{{route('grading-certificate.marking-scheme.create')}}">
      <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Term") }}
    </a>
  </div>
</div>
<h6 class="fw-lighter mt-2">COURSES</h6>
<div class="card px-4">
  <div class="card-body mb-xl-n4">
    <div class="row">
      <div class="col-xl-12">
        <div class="nav-align-top  mb-4">
        <ul class="nav nav-tabs nav-fill" role="tablist">
          <li class="nav-item">
            <button
              type="button"
              class="nav-link {{$active != 'new' ?  'active' : ''}}"
              role="tab"
              data-bs-toggle="tab"
              data-bs-target="#navs-justified-home"
              data-table="1"
              aria-controls="navs-justified-home"
              aria-selected="true">
              Assigned courses (0)  
            </button>
          </li>
          <li class="nav-item">
            <button
              type="button"
              class="nav-link {{$active == 'new' ?  'active' : ''}}"
              role="tab"
              data-bs-toggle="tab"
              data-bs-target="#navs-justified-profile"
              data-table="2"
              aria-controls="navs-justified-profile"
              aria-selected="false">
              Select New Courses
            </button>
          </li>
          <li class="nav-item"></li>
          <li class="nav-item"></li>
          <li class="nav-item"></li>
          <li class="nav-item"></li>
          <li class="nav-item"></li>
          <li class="nav-item"></li>
          <li class="nav-item"></li>
          <li class="nav-item"></li>
          <li class="nav-item"></li>
          <li class="nav-item"></li>
        </ul>
        <div class="tab-content px-0">
          <div class="tab-pane fade  {{$active != 'new' ?  'show active' : ''}}" id="navs-justified-home" role="tabpanel">
            ggg
          </div>
          <form action="" method="POST" id="createquestionfrom" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="examination_configuration_details_id" value="">
            <div class="accordion mt-2" id="accordionExample">
              <div class="accordion-item border card d-flex justify-content-between shadow-none">
                <h2 class="accordion-header" id="headingTwo1">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo1"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    <i class="tf-icons ti ti-search"></i>  Jan 2025 - July 2025 (Odd) &bull; All Programs &bull; All Semesters
                  </button>
                </h2>
                <div
                  id="accordionTwo1"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo1"
                  data-bs-parent="#accordionExample">
                  <div class="accordion-body">            
                    <p>Select the following to get the list of active courses</p>
                    <div class="row">
                      <div class="col-md-4">
                        <div class="form-group mb-3">
                          <label class="form-label" for="formValidationName">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
                          <select id="term_id" name="term_id" class="form-select select2">
                            <option value="">Select Term</option>
                            @foreach($terms as $key=>$value)
                            <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group mb-3">
                          <label class="form-label" for="formValidationName">{{ __('adminstaticword.Programs') }}</label>
                          <select id="university_program_id" name="university_program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                            <option value="">{{ __('adminstaticword.Select') }}</option>
                            @foreach ($programs as $program)
                            <option value="{{ $program->university_program_id }}" {{ (!empty($program_students->university_program_id) && $program->university_program_id==$program_students->university_program_id) ? 'selected' : ''}}>{{ $program->name }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="form-group mb-3">
                          <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semesters') }}</label>
                          <select id="program_id" name="program_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                            <option value="">{{ __('adminstaticword.Select') }}</option>
                            @php $selected_program_id = isset($user_semester_term['program_id']) ? $user_semester_term['program_id'] : old('program_id'); @endphp
                            @if($semester)
                            @foreach($semester as $value)
                            <option value="{{$value->program_id}}" {{($selected_program_id==$value->program_id) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                            @endforeach
                            @endif
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="d-flex gap-3 justify-content-center mb-3 mt-2">
                      <button type="reset" class="btn btn-outline-primary waves-effect">Reset</button>
                      <button type="submit" name="submit" value="submit" class="btn btn-primary waves-effect">Get Courses</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex flex-column align-items-center justify-content-center vh-50 mb-xxl-n5 mt-4">
              <p>Search again! No Courses Found.</p>
              <img src="{{ asset('images/default/no_slot.png') }}" alt="No exam series assigned" class="img-fluid w-20 mb-4">
            </div>
          </form>
        </div>
      </div>
    </div>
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