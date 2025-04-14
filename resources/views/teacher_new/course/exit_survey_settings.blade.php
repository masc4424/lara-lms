@extends(view_teacher.'/layouts.master')
{{-- @section('title', $title) --}}
@section('parent_url', route('teacher.course.index'))
@section('parent_title', __('adminstaticword.Course'))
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

<div class="mb-3">
    <span class="text-body d-flex justify-content-between">
        <span class="d-flex gap-3">
            <a href="{{ route('teacher.course.index') }}">
                <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="me-1">
            </a>
            <h4 class="mb-0">Exit survey</h4>
        </span>
        <span class="mt-3">
            <a href="{{ route('teacher.course.exit_survey_preview') }}" class="bg-label-primary p-2 rounded-2">
                <i class="ti ti-eyeglass-2 me-1"></i><small>Switch to preview</small>
            </a>
        </span>
        
       
    </span>  
    <p class="px-3 ms-4">Media & Communication </p>
</div>
<div id="wizard-validation" class="bs-stepper linear">
    <div class="bs-stepper-header">
        <div class="step" data-target="#account-details-validation">
            <button type="button" class="step-trigger" aria-selected="true">
                <span class="bs-stepper-circle">1</span>
                <span class="bs-stepper-label mt-1">
                    <span class="bs-stepper-title">{{ __('adminstaticword.answers') }}</span>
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
                    <span class="bs-stepper-title">{{ __('adminstaticword.Questions') }}</span>
                </span>
            </button>
        </div>
        <div class="line">
            <i class="ti ti-chevron-right"></i>
        </div>
        <div class="step active" data-target="#personal-info-validation">
            <button type="button" class="step-trigger" aria-selected="false" disabled="disabled">
                <span class="bs-stepper-circle">3</span>
                <span class="bs-stepper-label">
                    <span class="bs-stepper-title">{{ __('adminstaticword.Setting') }}</span>
                </span>
            </button>
        </div>
    </div>
    <div class="bs-stepper-content">
        <div id="settings-step" class="content active dstepper-block mt-3">
          
        <div class="row">
            <div class="col mb-3">
                <label for="start_time" class="form-label">Publish Date & Time <span class="text-danger">*</span></label>
                <div class="form-group">
                <div class="input-group datetimepicker datetimepicker-disable-past" id="dateTimePickerStart"  data-enddatetimepicker="#dateTimePickerEnd">
                    <input type="text" id="start_time" name="start_time" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? $row->start_time : ''}}" autocomplete="off" data-input>
                    <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
                </div>
            </div>
            <div class="col mb-3">
                <label for="end_at" class="form-label">Expiry Date & Time</label>
                <div class="form-group">
                <div class="input-group datetimepicker-disable-past" id="dateTimePickerEnd">
                    <input type="text" id="end_at" name="end_at" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? date('d-m-Y', strtotime($row->end_at)) : ''}}" autocomplete="off" data-input>
                    <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
                </div>
            </div>
        </div>
            <div class="form-check form-switch mt-4">
                <input class="form-check-input" type="checkbox" id="downloadToggle" checked>
                <label class="form-check-label" for="downloadToggle">Download student response</label>
            </div>
        </div>
    </div>
</div>
 <div class="d-flex justify-content-end mt-4">
    <button class="btn btn-outline-primary me-2">Cancel</button>
    <a href="{{ route('teacher.course.exit_survey_add_question') }}" class="btn btn-primary">Save</a>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/exit_survey_setting.js")}}'></script>
@endsection
