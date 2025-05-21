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
            @if(permissionCheck(['teacher_course_content_survey_create','All Permission']))
                <a href="{{ route('teacher.survey.survey_create', [$cid, $sid]) }}">
                    <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="me-1">
                </a>
            @endif
            <h4 class="mb-0">Exit survey</h4>
        </span>
        <span class="mt-3">
            @if(permissionCheck(['teacher_course_content_survey_preview','All Permission']))
                <a href="{{ route('teacher.survey.survey_preview', ['id' => $course_survey_headerModel->course_survey_header_id, 'cid' => $cid, 'sid' => $sid]) }}" class="bg-label-primary p-2 rounded-2">
                    <i class="ti ti-eyeglass-2 me-1"></i><small>Switch to preview</small>
                </a>
            @endif

        </span>
        
       
    </span>  
    <p class="px-3 ms-4">{{ $structureTitle }}  </p>
</div>
<form action="{{ route('teacher.survey.survey_add_question', ['id' => $course_survey_headerModel->course_survey_header_id, 'cid' => $cid, 'sid' => $sid]) }}" method="POST" id="questionForm">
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

        <div class="bs-stepper-content">
            <div class="container">
                
                    <input type="hidden" name="survey_id" value="{{ $survey->course_survey_id }}">
                    
                    <div id="questions-wrapper" data-count="{{ count($questions) > 0 ? count($questions) : 1 }}">
                        @if(count($questions) > 0)
                            @foreach($questions as $index => $question)
                                <div class="question-item">
                                    <div class="row align-items-start">
                                        <div class="col-md-6 mb-3">
                                            <label for="question_{{ $index + 1 }}" class="form-label">Q{{ $index + 1 }}</label>
                                            <input type="text" id="question_{{ $index + 1 }}" name="questions[]" class="form-control" placeholder="Enter your question" value="{{ $question->question }}">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">COs</label>
                                            <div class="d-flex gap-2">
                                                <select name="cos_{{ $index + 1 }}[]" multiple class="form-control co-select select2">
                                                    @foreach ($co_list as $co)
                                                        <option value="{{ $co->co_id }}"
                                                            @if(isset($question->cos) && in_array($co->co_id, $question->cos)) selected @endif>
                                                            {{ $co->co_name }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <button type="button" class="btn bg-label-secondary rounded-circle p-2 text-black remove-question">
                                                    <i class="ti ti-x"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="question-item">
                                <div class="row align-items-start">
                                    <div class="col-md-6 mb-3">
                                        <label for="question_1" class="form-label">Q1</label>
                                        <input type="text" id="question_1" name="questions[]" class="form-control" placeholder="Enter your question" value="">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">COs</label>
                                        <div class="d-flex gap-2">
                                            <select name="cos_1[]" class="form-select select2 co-select flex-grow-1" multiple>
                                                @foreach($co_list as $co)
                                                    <option value="{{ $co->co_id }}">{{ $co->co_name }}</option>
                                                @endforeach
                                            </select>
                                            <button type="button" class="btn bg-label-secondary rounded-circle p-2 text-black remove-question">
                                                <i class="ti ti-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <a href="javascript:void(0);" class="btn text-primary p-0 mt-3" id="add-question-btn">
                        Add Question
                    </a>
                    
                
                
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-end mt-4">
        @if(permissionCheck(['teacher_course_content_survey_create','All Permission']))
            <a href="{{ route('teacher.survey.survey_create', [$cid, $sid]) }}" type="button" class="btn btn-outline-primary me-2">Cancel</a>
        @endif
        <button type="submit" class="btn btn-primary">Proceed</button>
    </div>
</form>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/survey_add_question.js")}}'></script>


@endsection
