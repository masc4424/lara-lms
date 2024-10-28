@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'IBPS PO - Instit...')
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-2">
      <h5 class="card-header">{{__('adminstaticword.Assign')}} {{__('Question')}}</h5>
      <div class="float-end">
        <form id="exam_configuration_form" method="post" action="{{ route('testGuard.exam_series.assignQuestionSelection') }}">
          {{csrf_field()}}
          <input type="hidden" name="examination_id" value="">
          <button type="submit" name="submit" value="submit" class="btn btn-secondary" title="Please add the required no. of questions."><i class="fa fa-info-circle me-2"></i> Generate Exam</button>
        </form>
      </div>
    </div>
  </div>
</div>

<div id="wizard-validation" class="bs-stepper linear">
  <div class="bs-stepper-header">
    <div class="step" data-target="#account-details-validation">
      <a href="" class="step-trigger" aria-selected="false">
        <span class="bs-stepper-circle">1</span>
        <span class="bs-stepper-label mt-1">
          <span class="bs-stepper-title">{{ __('adminstaticword.exam_configuration') }}</span>
        </span>
      </a>
    </div>
    <div class="line">
      <i class="ti ti-chevron-right"></i>
    </div>
    <div class="step active" data-target="#personal-info-validation">
      <button type="button" class="step-trigger" aria-selected="true">
        <span class="bs-stepper-circle">2</span>
        <span class="bs-stepper-label">
          <span class="bs-stepper-title">{{ __('adminstaticword.add_questions') }} (0/40)</span>
        </span>
      </button>
    </div>
  </div>
  <div class="bs-stepper-content" id="exam_configuration_tab">
    <div class="nav-align-top mb-4">
    <ul class="nav nav-pills mb-4" role="tablist">
      @php
      $ch = 1;
      @endphp
      <li class="d-flex nav-item section-group gap-5" role="presentation">
        <a href="{{route('testGuard.exam_series.assignQuestionSelection')}}" class="nav-link d-flex" role="tab">
           <p class="btn btn-primary ms-1 w-px-250"> <small><b> </b></small> Thermodynamics (0/13)</p>
        </a>
        <a href="{{route('testGuard.exam_series.assignQuestionSelection')}}" class="nav-link d-flex" role="tab">
           <p class="ms-1"> <small><b> </b></small> Thermodynamics (0/13)</p>
        </a>
        <a href="{{route('testGuard.exam_series.assignQuestionSelection')}}" class="nav-link d-flex" role="tab">
           <p class="ms-1"> <small><b> </b></small> Thermodynamics (0/13)</p>
        </a>
        <a href="{{route('testGuard.exam_series.assignQuestionSelection')}}" class="nav-link d-flex" role="tab">
           <p class="ms-1"> <small><b> </b></small> Thermodynamics (0/13)</p>
        </a>
      </li>
    </ul>
    </div>
    <div class="row">
      <div class="col-xl-12">
        <div class="nav-align-top  mb-4">
        <ul class="nav nav-tabs nav-fill" role="tablist">
          <li class="nav-item">
            <button
              type="button"
              class="nav-link"
              role="tab"
              data-bs-toggle="tab"
              data-bs-target="#navs-justified-home"
              data-table="1"
              aria-controls="navs-justified-home"
              aria-selected="true">
              Assigned Question (0)
              
            </button>
          </li>
          <li class="nav-item">
            <button
              type="button"
              class="nav-link active"
              role="tab"
              data-bs-toggle="tab"
              data-bs-target="#navs-justified-profile"
              data-table="2"
              aria-controls="navs-justified-profile"
              aria-selected="false">
              Add New Question
            
          </li>
        
        </ul>
        
          <form action="" method="POST" id="createquestionfrom" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="card-datatable table-responsive border">
              <table class="datatables-ajax-2 table">
                <thead>
                  <tr>
                    
                    <th></th>

                    <th>{{ __('adminstaticword.question') }}</th>
                    <th>{{ __('adminstaticword.Type') }}</th>                  
                    <th>{{ __('adminstaticword.Action') }}</th>

                  </tr>
                </thead>
              </table>
            </div>
            <div class="mt-2 mb-3 float-end">
              <button type="button" class="btn btn-outline-primary waves-effect">Clear All</button>
              <button type="submit" name="submit" value="submit" class="btn btn-primary waves-effect">Save Question</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')


<script>
var page = "{{__('adminstaticword.Question')}}",
    //ajaxUrl = "{{route('courseprogram.index')}}",
    
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/exam_series_assign_question_exam.js?v=".time())}}'></script>


@endsection  
