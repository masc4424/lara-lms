@extends(view_admin.'/layouts.master')
{{-- @section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url',route('question.index')) --}}
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('question.index')}}">{{ __('adminstaticword.Question') . ' ' . __('adminstaticword.Bank') }}</a>
</li>
@endsection
@section('title',  __('adminstaticword.Edit').' '. __('adminstaticword.Question'))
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
@php
  $contain= isset($contain_info) ? $contain_info->contain : null;
  $paragraph_contain_id = isset($contain_info) ? $contain_info->paragraph_contain_id : null;
@endphp
<div id="wizard-validation" class="bs-stepper mt-2 linear">
  <div class="bs-stepper-header">
    <div class="step active" data-target="#account-details-validation">
      <button type="button" class="step-trigger" aria-selected="true">
        <span class="bs-stepper-circle">1</span>
        <span class="bs-stepper-label mt-1">
          <span class="bs-stepper-title">Question Type</span>
          <span class="bs-stepper-subtitle qtype">Choose Question Type</span>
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
          <span class="bs-stepper-title">Question Tagging</span>
          <span class="bs-stepper-subtitle">Choose category and enter marks</span>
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
          <span class="bs-stepper-title">Question Details</span>
          <span class="bs-stepper-subtitle">Enter Question, Options and Hint</span>
        </span>
      </button>
    </div>
  </div>
  <div class="bs-stepper-content">
    <form class="submit-no-disable" id="wizard-validation-form" action="{{ route('question.updatestore',[$question_header->question_id,$sourse_from_id]) }}" method="POST" onsubmit="return false" enctype="multipart/form-data">
      {{ csrf_field() }}
      <input type="hidden" name="question_type_id" id="question_type_id" value="{{$question_header->question_type_id}}">
      <input type="hidden" name="question_type_label_id" id="question_type_label_id" value="{{$question_header->question_type_label_id}}">
      <!-- Account Details -->
      <div id="account-details-validation" class="content active dstepper-block fv-plugins-bootstrap5 fv-plugins-framework">
        <div class="row g-3">
          <div class="d-flex align-items-center mb-1">
            <div class="form-check form-check-inline">
              <input
                class="form-check-input categories"
                type="radio"
                name="categories"
                id="inlineRadio1"
                value="iq" 
                @if($paragraph_contain_id == null)checked @endif
                />
              <label class="form-check-label" for="inlineRadio1">Individual Question </label>
            </div>
            <div class="form-check form-check-inline">
              <input
                class="form-check-input categories"
                type="radio"
                name="categories"
                id="inlineRadio2"
                value="gq"
                @if($paragraph_contain_id != null)checked @endif 
                />
              <label class="form-check-label" for="inlineRadio2">Group Question</label>
            </div>
            @if(!empty($remark_search_key_list))
              @if(permissionCheck(['select_question_remark','All Permission']))
              <div class="col-md-5 form-check form-check-inline">
                <select name="remark_search_key_id" id="remark_search_key_id" class="select2 form-select" data-allow-clear="true">
                  <option value=""> 
                  Select Your Remark Word
                  </option>
                  @foreach($remark_search_key_list as $key=>$value)
                  <option value="{{$value->remark_search_key_id}}" {{$value->remark_search_key_id == $question_header->remark_search_key_id ? 'selected' : '' }}>{{$value->key_word}}</option>
                  @endforeach
                </select>
              </div>
              @endif
            @endif
          </div>
          <div class="d-flex align-items-center mb-1  @if($paragraph_contain_id == null) d-none @endif" id="categories">
            <div class="col-md-12">
              <div class="form-group">
                <!-- <div><a href="{{Route('teacher.question.previous_contain')}}" id="Previous_contain" class="float-end form-label text-danger" for="formValidationName"> Click here to show all added questions </a></div> -->
                <textarea id="editor99" name="passage" rows="2" class="form-control text-editor passage" placeholder=""   @if($paragraph_contain_id == null) disabled @endif>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($contain) !!}</textarea>
              </div>
            </div>
          </div>
          <div class="d-flex align-items-center mb-1">
            <div class="col-md-12 wizerd-input">
              <label for="select2Basic" class="form-label">Question Type</label>
              <select id="question_type_id" class="select2 form-select" data-allow-clear="true" data-placeholder="Select one type of question" disabled>
                <option value="">Select one type of question</option>
                @foreach($question_type_option as $key=>$value)
                <option value="{{$value->id}}" {{$value->id == $question_header->question_type_label_id ? 'selected' : '' }}>{{$value->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-12 d-flex justify-content-between">
            <button class="btn btn-label-secondary btn-prev waves-effect" type="button" disabled="">
              <i class="ti ti-arrow-left me-sm-1 me-0"></i>
              <span class="align-middle d-sm-inline-block d-none">Previous</span>
            </button>
            <button class="btn btn-primary btn-next waves-effect waves-light" type="button">
              <span class="align-middle d-sm-inline-block d-none me-sm-1">Next</span>
              <i class="ti ti-arrow-right"></i>
            </button>
          </div>
        </div>
      </div>
      <!-- Personal Info -->
      <div id="personal-info-validation" class="content fv-plugins-bootstrap5 fv-plugins-framework">
        <div class="row g-3">
          <div id="question_body1">
            {!!$course_question_difficulty_html!!}
          </div>
          <div class="col-12 d-flex justify-content-between">
            <button class="btn btn-primary btn-prev waves-effect" type="button">
              <i class="ti ti-arrow-left me-sm-1 me-0"></i>
              <span class="align-middle d-sm-inline-block d-none">Previous</span>
            </button>
            <button class="btn btn-primary btn-next waves-effect waves-light" type="button">
              <span class="align-middle d-sm-inline-block d-none me-sm-1">Next</span>
              <i class="ti ti-arrow-right"></i>
            </button>
          </div>
        </div>
      </div>
      <!-- Social Links -->
      <div id="social-links-validation" class="content fv-plugins-bootstrap5 fv-plugins-framework">
        <div class="row g-3">
          <div id="question_body"></div>
          <div class="col-12 d-flex justify-content-between">
            <button class="btn btn-primary btn-prev waves-effect" type="button">
              <i class="ti ti-arrow-left me-sm-1 me-0"></i>
              <span class="align-middle d-sm-inline-block d-none">Previous</span>
            </button>
            <button class="btn btn-primary waves-effect waves-light float-end btn-next btn-submit"><i class="ti ti-device-floppy me-1"></i> {{ __('adminstaticword.Update') }}</button>
            <!-- <button class="btn btn-success btn-next btn-submit waves-effect waves-light">Submit</button> -->
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<a href="{{ route('question.edit', $question_header->question_id) }}" class="btn btn-label-secondary cancel-subscription mt-3 waves-effect float-end"><i class="ti ti-refresh me-1" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
@endsection
@section('scripts')
<script>
  var routeQuestionTemplate = "{{route('ajax.getQuestionTemplate')}}",
      routeQuestionRowTemplate = "{{route('ajax.getQuestionRowTemplate')}}",
      routeMatchingQuestionRowTemplateAnswerOption = "{{route('ajax.getMatchingQuestionRowTemplateAnswerOption')}}",
      routeRecentAddedQuestions = "{{route('ajax.todayAddQuestion')}}",
      routeParagraphContent = "{{route('ajax.pragraphContain')}}",
      routeDefficultyRow = "{{route('ajax.getDefficultyRow')}}",
      routeHierarchTagging = "{{route('ajax.getHierarchTagging')}}",
      routeCourseByProgramTerm = "{{route('ajax.program_term_course')}}",
      routeCourseStructChildOpt = "{{route('ajax.getCourseStructChildOpt')}}",
      routeDownloadTemplate = "{{route('question.export')}}?",
      routeStoreQuestion = "{{ route('question.updatestore',[$question_header->question_id,$sourse_from_id]) }}",
      routeAutoloadQuestionTemplate = "{{route('ajax.getQuestionEditTemplate',$question_header->question_id )}}";
</script>
<script src='{{asset(theme."assets/page/question_update.js?v=".time())}}'></script>
@endsection
