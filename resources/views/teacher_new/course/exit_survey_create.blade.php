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
                <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="">
            </a>
            <h4 class="mb-0">Exit survey</h4>
        </span>
        <span class="mt-3">
            @if(permissionCheck(['teacher_exit_survey_preview','All Permission'])) 
                <a href="{{ route('teacher.course.exit_survey_preview', $course_survey_headerModel->course_survey_header_id) }}" class="bg-label-primary p-2 rounded-2">
                    <i class="ti ti-eyeglass-2 me-1"></i><small>Switch to preview</small>
                </a>
            @endif
        </span>
        
       
    </span>  
    <p class="px-4 ms-3">{{ $courseName }} </p>
</div>
<form action="{{ route('teacher.course.exit_survey_create', $course_survey_headerModel->course_id) }}" method="POST" id="answerForm">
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
        
        <div class="bs-stepper-content p-1">
            <div class="container py-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-circle d-flex justify-content-center align-items-center me-2" >
                        <i class="ti ti-info-circle"></i>
                    </div>
                    <div>These set of answers will be visible for each question to the students.</div>
                </div>
                
                
                    <div class="answer-options" id="answerOptions">
                        @if(count($answers) > 0)
                            @foreach($answers as $index => $answer)
                                <div class="row align-items-center option-row">
                                    <div class="col-md-9 mb-3">
                                        <label for="option{{ $index + 1 }}" class="form-label">Option {{ $index + 1 }}</label>
                                        <input type="text" class="form-control" name="options[]" id="option{{ $index + 1 }}" value="{{ $answer->answer }}">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <label for="marks{{ $index + 1 }}" class="form-label">Marks</label>
                                        <input type="number" class="form-control" name="marks[]" id="marks{{ $index + 1 }}" value="{{ $answer->weightage }}" min="0">
                                        <div class="invalid-feedback"></div>
                                    </div>
                                    <div class="col-auto">
                                        @if($index >= 2)
                                        <button type="button" class="btn btn-link border-0 bg-label-secondary rounded-circle p-2 text-black remove-option">
                                            <i class="ti ti-x"></i>
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <!-- Default options if no existing answers -->
                            <div class="row align-items-center option-row">
                                <div class="col-md-9 mb-3">
                                    <label for="option1" class="form-label">Option 1</label>
                                    <input type="text" class="form-control" name="options[]" id="option1" value="Unsure">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="marks1" class="form-label">Marks</label>
                                    <input type="number" class="form-control" name="marks[]" id="marks1" min="0" value="1">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-link border-0 bg-label-secondary rounded-circle p-2 text-black remove-option">
                                        <i class="ti ti-x"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row align-items-center option-row">
                                <div class="col-md-9 mb-3">
                                    <label for="option2" class="form-label">Option 2</label>
                                    <input type="text" class="form-control" name="options[]" id="option2" value="Very Weak">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="marks2" class="form-label">Marks</label>
                                    <input type="number" class="form-control" name="marks[]" id="marks2" min="0" value="2">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-link border-0 bg-label-secondary rounded-circle p-2 text-black remove-option">
                                        <i class="ti ti-x"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row align-items-center option-row">
                                <div class="col-md-9 mb-3">
                                    <label for="option3" class="form-label">Option 3</label>
                                    <input type="text" class="form-control" name="options[]" id="option3" value="Weak">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="marks3" class="form-label">Marks</label>
                                    <input type="number" class="form-control" name="marks[]" id="marks3" min="0" value="3">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-link border-0 bg-label-secondary rounded-circle p-2 text-black remove-option">
                                        <i class="ti ti-x"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row align-items-center option-row">
                                <div class="col-md-9 mb-3">
                                    <label for="option4" class="form-label">Option 4</label>
                                    <input type="text" class="form-control" name="options[]" id="option4" value="Strong">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="marks4" class="form-label">Marks</label>
                                    <input type="number" class="form-control" name="marks[]" id="marks4" min="0" value="4">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-link border-0 bg-label-secondary rounded-circle p-2 text-black remove-option">
                                        <i class="ti ti-x"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="row align-items-center option-row">
                                <div class="col-md-9 mb-3">
                                    <label for="option5" class="form-label">Option 5</label>
                                    <input type="text" class="form-control" name="options[]" id="option5" value="Very Strong">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <label for="marks5" class="form-label">Marks</label>
                                    <input type="number" class="form-control" name="marks[]" id="marks5" min="0" value="5">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-link border-0 bg-label-secondary rounded-circle p-2 text-black remove-option">
                                        <i class="ti ti-x"></i>
                                    </button>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <a href="javascript:void(0);" class="btn text-primary p-0" id="addOptionBtn">
                        Add Option
                    </a>
                    
                
            </div>
        </div>  
    </div>
    <div class="d-flex justify-content-end mt-4">
        <button type="button" class="btn btn-outline-primary me-2" onclick="window.history.back()">Cancel</button>
        <button type="submit" class="btn btn-primary">Proceed</button>
    </div>
</form>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/exit_survey_create.js")}}'></script>


@endsection
