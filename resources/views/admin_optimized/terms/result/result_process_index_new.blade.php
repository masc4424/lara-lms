@extends(theme_admin.'/layouts.master')
{{-- @section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('terms.index')}}"> {{ __('adminstaticword.Terms')}}</a>
</li> 
@endsection --}}
@section('title', __('adminstaticword.Result') . ' ' . __('adminstaticword.Process'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.css")}}' />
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
<div id="wizard-validation" class="bs-stepper mt-2 linear">
  <div class="bs-stepper-header">
    <div class="step active" data-target="#account-details-validation">
      <button type="button" class="step-trigger" aria-selected="true">
        <span class="bs-stepper-circle">1</span>
        <span class="bs-stepper-label mt-1">
          <span class="bs-stepper-title">Result Process Inputs</span>
          <span class="bs-stepper-subtitle qtype">Choose Term & others Parameters</span>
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
          <span class="bs-stepper-title">Provisional Result Process</span>
          <span class="bs-stepper-subtitle">Individual and Selective</span>
        </span>
      </button>
    </div>
    <div class="line">
      <i class="ti ti-chevron-right"></i>
    </div>
    <div class="step" data-target="#social-links-validation">
      <button type="button" class="step-trigger" aria-selected="false" disabled="disabled">
        <span class="bs-stepper-circle">3</span>
        <span class="bs-stepper-label">
          <span class="bs-stepper-title">Finalize Result Process</span>
          <span class="bs-stepper-subtitle">Final Process</span>
        </span>
      </button>
    </div>
  </div>
  <div class="bs-stepper-content">
    <form class="submit-no-disable" id="wizard-validation-form" action="{{ route('terms.result_process', $selected_term) }}" method="POST" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="row">
        <div class="col-md-4">
          <div class="form-group mb-3">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Terms') }} <span class="text-danger">*</span></label>
            <select id="term_id" name="term_id" class="form-select filter_multi select2" data-allow-clear="true" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramByTerm')}}" data-success-next-id="examination_schedule_id" data-success-next-url="{{route('ajax.getScheduleByTerm')}}" data-placeholder="Select {{ __('adminstaticword.Terms') }}">
              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Terms') }}</option>
              @foreach($terms as $value)
              <option value="{{$value->term_id}}" @if($selected_term == $value->term_id) selected @endif>{{$value->term_name}}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group mb-3">
            <label for="formValidationName" class="form-label">{{ __('adminstaticword.Account') }} </label>
            <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}">
              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
              @if(isset($academic_structure) && !empty($academic_structure))
                @foreach($academic_structure as $strc)
                <option value="{{$strc->academic_struct_id}}" {{(isset($row) && ($strc->academic_struct_id==$row->academic_struct_id)) ? 'selected="selected"' : ''}}>{{$strc->name}}</option>
                @endforeach
              @endif
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group mb-3">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} </label>
            {{-- <select id="university_program_id" name="university_program_id" class="form-select filter_multi select2" data-next-id="program_id" data-next-url="{{route('ajax.getSectionListByCourse')}}" data-next-value="{{old('section_id[]')}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Program') }}"> --}}
            <select id="university_program_id" name="university_program_id" class="form-select filter_multi select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}" data-next-id="program_id" data-next-url="{{route('ajax.getSemesterTypeSemListByProgram')}}">
              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>
              @foreach($programs as $value)
              <option value="{{$value->university_program_id}}">{{$value->name}} ({{$value->code}})</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
      <div class="row mt-3 mb-2">
        <div class="col-md-4">
          <div class="form-group mb-3">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} </label>
            <select id="program_id" name="program_id" class="form-select filter_multi select2" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="{{old('course_id')}}" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}">
              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>  
              @foreach($semesters as $value)
              <option value="{{$value->program_id}}">{{$value->name}}</option>
              @endforeach                
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group mb-3">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Scheduled') }} {{ __('adminstaticword.Exams') }} </label>
            <select id="examination_schedule_id" name="examination_schedule_id" class="form-select filter_multi select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Scheduled') }} {{ __('adminstaticword.Exams') }}">
              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Scheduled') }} {{ __('adminstaticword.Exams') }}</option>
              @foreach($scheduled_exams as $value)
              <option value="{{$value->examination_schedule_id}}">{{$value->schedule_title}}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-md-4">
          <div class="form-group mb-3">
            <label class="form-label" for="formValidationName">Result Process Type <span class="text-danger">*</span></label>
            <div class="form-group mt-1">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="result_process_type" id="inlineRadio11" value="ac" checked>
                <label class="form-check-label" for="inlineRadio11">Academic</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="result_process_type" id="inlineRadio22" value="r">
                <label class="form-check-label" for="inlineRadio22">Review</label>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Account Details -->
      <div id="account-details-validation" class="content active dstepper-block fv-plugins-bootstrap5 fv-plugins-framework">
        <div class="row g-3">
          <div class="col-12 text-end">
            <button class="btn btn-primary btn-next waves-effect waves-light" type="submit">
              <span class="align-middle d-sm-inline-block d-none me-sm-1">Provisional Result Process</span>
              <i class="ti ti-arrow-right"></i>
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/result_process_index_new.js?v=".RELEASE_VERSION)}}'></script>
@endsection