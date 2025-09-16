@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.LessonPlan')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pop Quizzes</a>
</li>

<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ $active == "New" ? "New" : "Edit" }}</a>
</li>
@endsection
@section('title', $per_info->name)
@section('body')
@section('stylesheets')
<style>
#backDropModal img
{
  max-width: 100%;
  height: auto !important;
}
</style>
@endsection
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
    <div class="d-flex align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-2">
      <h5 class="card-header">
        <a href="{{ route('teacher.lesson_plan.pop_quiz', [$tlpc_id, $lesson_plan_id]) }}">
          <i class="ti ti-arrow-left text-black"></i>
        </a>  
        Pop Quizzes
      </h5>
      <div class="float-enteacher.myclass.scheduled.indexd">
        <form id="exam_configuration_form" method="post" action="{{ route('teacher.lesson_plan.assignQuestionSelection',[$tlpc_id,$lesson_plan_id,$examination_id]) }}">
          {{csrf_field()}}
          <div class="d-flex gap-2">
            <div class="form-group">              
              <input type="number" name="duration" value="{{$per_info->validity}}" class="form-control" placeholder="Duration (in mins)" min="1" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required>
            </div> 
            <div class="form-group">
              <input type="hidden" name="examination_id" value="{{$per_info->examination_id}}">
              <input type="hidden" name="cid" value="">
              <input type="hidden" name="lid" value="">
              <button type="submit" name="submit" value="submit" class="btn btn-success"><i class="fa fa-info-circle me-2"></i> Generate Quiz</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<div id="wizard-validation" class="bs-stepper linear">
  <div class="bs-stepper-content" id="exam_configuration_tab">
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
                Assigned Question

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
                Add New Question 
              </button> 
            </li>
          </ul>
        </div>
        <div class="tab-content px-0">
          <div class="tab-pane fade  {{$active != 'new' ?  'show active' : ''}}" id="navs-justified-home" role="tabpanel">
            <div class="card-datatable table-responsive border">
              <table class="datatables-ajax-1 table">
                <thead>
                  <tr>
                    <th></th>
                    <th>{{ __('adminstaticword.question') }}</th>
                    <th>{{ __('adminstaticword.Type') }}</th>
                    <th>{{ __('adminstaticword.Marks') }}</th>
                    <th>{{ __('adminstaticword.Action') }}</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
          <div class="tab-pane fade {{$active == 'new' ?  'show active' : ''}}" id="navs-justified-profile" role="tabpanel">
            <div class="row g-2 mb-2">
              <div class="accordion mt-2" id="accordionExample">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Advance Search
                  </button>
                </h2>
                <div
                  id="accordionTwo"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo"
                  data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <div class="justify-content-center1">
                      <div class="form-check form-check-inline mt-3 mb-3">
                        <input
                          class="form-check-input"
                          type="radio"
                          name="inlineRadioOptions"
                          id="inlineRadio1"
                          value="option1" checked/>
                        <label class="form-check-label" for="inlineRadio1">From Question Bank</label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input
                          class="form-check-input"
                          type="radio"
                          name="inlineRadioOptions"
                          id="inlineRadio2"
                          value="option2" />
                        <label class="form-check-label" for="inlineRadio2">From Library</label>
                      </div>
                      <div class="row">
                        <div class="col-12">
                          <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                            <div class="col-md-12">
                              <div class="row">
                                <div class="col-md-3 question">
                                  <select id="term_id" name="term_id" class="form-select select2" data-allow-clear="true" data-placeholder="Term" style="width:100%">
                                    <option value="">Term</option>
                                    @foreach($terms as $key=>$value)
                                    <option value="{{$value->term_id}}">{{$value->term_name}}</option>
                                    @endforeach
                                  </select>
                                </div>
                                <div class="col-md-3 question">
                                  <select id="question_difficulty_id" name="question_difficulty_id" class="form-select select2" data-allow-clear="true" data-placeholder="Difficulty" style="width:100%">
                                    <option value="">Difficulty</option>
                                    @foreach($question_difficulty_option as $key=>$value)
                                    <option value="{{$value->id}}">{{$value->name}}</option>
                                    @endforeach
                                  </select>
                                </div>
                                <div class="col-md-3 question">
                                  <select id="question_type_id" name="question_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Question Type" style="width:100%">
                                    <option value="">Question Type</option>
                                    @foreach($question_type_option as $key=>$value)
                                      <option value="{{$value->id}}">{{$value->name}}</option>
                                    @endforeach
                                  </select>
                                </div>
                                <div class="col-md-3 question">
                                  <input type="text" name="marks" id="marks" value="" placeholder="Marks" class="form-control" maxlength="30">
                                </div>
                                <div class="col-md-3 library d-none">
                                  <select id="library_id" name="library_id" class="form-select select2" data-allow-clear="true" data-placeholder="Library" style="width:100%">
                                    <option value="">Library</option>
                                    @foreach($library_list as $key=>$value)
                                      <option value="{{$value->id}}">{{$value->name}}</option>                                    
                                    @endforeach
                                  </select>
                                </div>

                              </div>
                            </div>
                          
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="justify-content-center mt-3 text-center">
                      <a href="" class="btn btn-label-primary waves-effect">
                        Reset
                      </a>
                      <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <form action="{{route('teacher.lesson_plan.addQuestionSelection',$examination_configuration_details_id)}}" method="POST" id="createquestionfrom" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" name="examination_configuration_details_id" value="{{$examination_configuration_details_id}}">
            <input type="hidden" name="examination_id" value="{{$per_info->examination_id}}">
            <div class="card-datatable table-responsive border">
              <table class="datatables-ajax-2 table">
                <thead>
                  <tr> 
                    <th></th>
                    <th>{{ __('adminstaticword.question') }}</th>
                    <th>{{ __('adminstaticword.Type') }}</th>
                    <th>{{ __('adminstaticword.Marks') }}</th>
                    <th>{{ __('adminstaticword.Action') }}</th>
                  </tr>
                </thead>
              </table>
            </div>
            <div class="mt-2 mb-3 float-end">
              <button type="reset" class="btn btn-outline-primary waves-effect">Clear All</button>
              <button type="submit" id="saveButton" name="submit" value="submit" class="btn btn-primary waves-effect">Save Question</button>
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
    ajaxUrl = "{!! $dt_ajax_url !!}",
    ajaxUrl2 = "{!! $dt_ajax_url_new !!}",
    tab_name = "{!! $active !!}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/teacher/lesson_plan_assign_question_exam.js?v=".time())}}'></script>


@endsection  
