@extends(view_admin.'/layouts.master')
{{-- @section('title', $title) --}}
@section('parent_url', route('course.index'))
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
            @if(permissionCheck(['course_content_survey_create','All Permission']))
                <a href="{{ route('survey.survey_add_question', ['id' => $course_survey_headerModel->course_survey_header_id, 'cid' => $cid, 'sid' => $sid]) }}">
                    <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="me-1">
                </a>
            @endif
            <h4 class="mb-0">Survey</h4>
        </span>
        <span class="mt-3">
            @if(permissionCheck(['view_course_content_survey_response','All Permission']))
                <a href="{{ route('survey.survey_view_response', ['id' => $course_survey_headerModel->course_survey_header_id, 'cid' => $cid, 'sid' => $sid]) }}" class="bg-label-success p-2 rounded-2 me-3">
                    <i class="ti ti-hand-move me-1"></i><small>View Responses</small>
                </a>
            @endif
            @if(permissionCheck(['course_content_survey_preview','All Permission']))
                <a href="{{ route('survey.survey_preview', ['id' => $course_survey_headerModel->course_survey_header_id, 'cid' => $cid, 'sid' => $sid]) }}"  class="bg-label-primary p-2 rounded-2">
                    <i class="ti ti-eyeglass-2 me-1"></i><small>Switch to preview</small>
                </a>
            @endif
        </span>
        
       
    </span>  
    <p class="px-3 ms-4">{{ $structureTitle }}  </p>
</div>
<form action="{{ route('survey.survey_settings', ['id' => $course_survey_headerModel->course_survey_header_id, 'cid' => $cid, 'sid' => $sid]) }}" method="POST">
    @csrf
    <div id="wizard-validation" class="bs-stepper linear">
        <div class="bs-stepper-header">
            
            <div class="step {{ $wizardSteps['answers']['active'] ? 'active' : '' }}" data-target="#account-details-validation">
                @if($wizardSteps['answers']['enabled'])
                    <a href="{{ $wizardSteps['answers']['route'] }}" class="step-trigger">
                        <span class="bs-stepper-circle">1</span>
                        <span class="bs-stepper-label mt-1">
                            <span class="bs-stepper-title">{{ __('adminstaticword.answers') }}</span>
                        </span>
                    </a>
                @else
                    <button type="button" class="step-trigger" disabled="disabled">
                        <span class="bs-stepper-circle">1</span>
                        <span class="bs-stepper-label mt-1">
                            <span class="bs-stepper-title">{{ __('adminstaticword.answers') }}</span>
                        </span>
                    </button>
                @endif
            </div>
            <div class="line">
                <i class="ti ti-chevron-right"></i>
            </div>
            
        
            <div class="step {{ $wizardSteps['questions']['active'] ? 'active' : '' }}" data-target="#personal-info-validation">
                @if($wizardSteps['questions']['enabled'])
                    <a href="{{ $wizardSteps['questions']['route'] }}" class="step-trigger">
                        <span class="bs-stepper-circle">2</span>
                        <span class="bs-stepper-label">
                            <span class="bs-stepper-title">{{ __('adminstaticword.Questions') }}</span>
                        </span>
                    </a>
                @else
                    <button type="button" class="step-trigger" disabled="disabled">
                        <span class="bs-stepper-circle">2</span>
                        <span class="bs-stepper-label">
                            <span class="bs-stepper-title">{{ __('adminstaticword.Questions') }}</span>
                        </span>
                    </button>
                @endif
            </div>
            <div class="line">
                <i class="ti ti-chevron-right"></i>
            </div>
            
            <div class="step {{ $wizardSteps['settings']['active'] ? 'active' : '' }}" data-target="#personal-info-validation">
                @if($wizardSteps['settings']['enabled'])
                    <a href="{{ $wizardSteps['settings']['route'] }}" class="step-trigger">
                        <span class="bs-stepper-circle">3</span>
                        <span class="bs-stepper-label">
                            <span class="bs-stepper-title">{{ __('adminstaticword.Setting') }}</span>
                        </span>
                    </a>
                @else
                    <button type="button" class="step-trigger" disabled="disabled">
                        <span class="bs-stepper-circle">3</span>
                        <span class="bs-stepper-label">
                            <span class="bs-stepper-title">{{ __('adminstaticword.Setting') }}</span>
                        </span>
                    </button>
                @endif
            </div>
        </div>
        <div class="bs-stepper-content pt-2">
            <div id="settings-step" class="content active dstepper-block mt-3">
                
                    <div class="row">
                        <div class="col mb-3">
                            <label for="start_time" class="form-label">Publish Date & Time <span class="text-danger">*</span></label>
                            <div class="form-group">
                                <div class="input-group datetimepicker datetimepicker-disable-past has-end-datetimepicker" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd">
                                    <input type="text" id="start_time" name="start_time" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{ old('start_time', isset($row) && $row->start_time ? \Carbon\Carbon::parse($row->start_time)->format('d-m-Y H:i') : '') }}" autocomplete="off" data-input required>
                                    <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                                </div>
                                @error('start_time')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col mb-3">
                            <label for="end_time" class="form-label">Expiry Date & Time</label>
                            <div class="form-group">
                                <div class="input-group datetimepicker-disable-past" id="dateTimePickerEnd">
                                    <input type="text" id="end_time" name="end_time" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{ old('end_time', isset($row) && $row->end_time ? \Carbon\Carbon::parse($row->end_time)->format('d-m-Y H:i') : '') }}" autocomplete="off" data-input>
                                    <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                                </div>
                                @error('end_time')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form-check form-switch mt-4">
                        <input class="form-check-input" type="checkbox" id="is_downloaded" name="is_downloaded" value="1" 
                            {{ old('is_downloaded', isset($row) && $row->is_downloaded ? 'checked' : '') }}>
                        <label class="form-check-label" for="is_downloaded">Download student response</label>
                    </div>
                    
                
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-end mt-4">
        @if(permissionCheck(['course_content_survey_create','All Permission']))
            <a href="{{ route('survey.survey_add_question', ['id' => $course_survey_headerModel->course_survey_header_id, 'cid' => $cid, 'sid' => $sid]) }}" class="btn btn-outline-primary me-2">Cancel</a>
        @endif
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>


@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/survey_settings.js")}}'></script>
@endsection
