@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <span class="text-black">{{__('adminstaticword.Results')}}</span>
</li>
@endsection
@section('title', __('adminstaticword.SemesterGradeCard'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p> 
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <a href="{{route('grading-certificate.marksheet.index')}}" class="text-black">
        <h4 class="card-header"><i class="ti ti-arrow-left me-1 text-muted"></i>{{ __('adminstaticword.New') }} {{ __('adminstaticword.SemesterGradeCard') }}</h4>
      </a>
      <div class="d-flex justify-content-end gap-1">
        @if(permissionCheck(['marksheet_print','All Permission']))
          {{-- <a href="" class="btn btn-label-secondary print d-none disabled">Print All</a> --}}
        @endif
        @if(permissionCheck(['marksheet_generate','All Permission']))
          <a href="javascript:void(0);" class="btn btn-secondary generate_now" data-action="{{ route('grading-certificate.marksheet.generate_marksheet') }}" data-title="student" disabled>Generate Now</a>
        @endif
      </div>
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <form>
    <div class="accordion mt-2" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo">
          <button
            type="button"
            class="accordion-button"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo"
            aria-expanded="true"
            aria-controls="accordionTwo">
            <span id="accordionHeaderText">
              Select the following to get the list of students -
            </span>
          </button>
        </h2>
        <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
          <div class="accordion-body">
            <div class="row">
              <div class="col-md-3 mb-2">
                <label for="term_id">Term <span class="text-danger">*</span></label>
                <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramByTerm')}}">
                  @foreach($terms as $term)
                  <option value="{{$term->term_id}}" >{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3 mb-2">
                <label for="university_program_id">Program <span class="text-danger">*</span></label>
                <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Program" data-next-id="program_id" data-next-url="{{route('ajax.getSemesterTypeSemListByProgram')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label for="program_id">{{ __('adminstaticword.Semesters') }} <span class="text-danger">*</span></label>
                <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Semester">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
                </select>
              </div>
              <div class="col-md-3 mb-3">
                <label for="status">Status <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select select2 filter_multi" data-allow-clear="true"  data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Status') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Status') }}</option>
                  <option value="not_generated">Not Generated</option>
                  <option value="generated">Generated</option>
                </select>
              </div>
            </div>
            <div class="justify-content-center mt-3 text-center">
              <a href="" class="btn btn-label-primary waves-effect">Reset</a>
              <button id="get_students" class="btn btn-primary waves-effect waves-light text-white m-1">Get Students</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
<div class="col-xl-12">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" role="tablist">
      <li class="nav-item">
        <a href="{{ route('grading-certificate.marksheet.new_marksheet') }}" 
          class="nav-link {{ $segment == 'new_marksheet' ? 'active' : '' }}" 
          role="tab">
          {{ __('adminstaticword.Regular') }}
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('grading-certificate.marksheet.backlog_new_marksheet') }}" 
          class="nav-link {{ $segment == 'backlog_marksheet' ? 'active' : '' }}" 
          role="tab">
          {{ __('adminstaticword.Backlog') }}
        </a>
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
  </div>
</div>

<div class="card list mt-0 d-none">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('grading-certificate.marksheet.new_marksheet')}}" data-page="{{__('adminstaticword.Students')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.student') }} {{ __('adminstaticword.name') }}</th>
          <th>{{ __('adminstaticword.Semester') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.Marksheet') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/marksheet_create.js?v=".time())}}'></script>
@endsection