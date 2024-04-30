@extends('evaluation/layouts.master')
@section('title', __('adminstaticword.Examination') .' '.__('adminstaticword.Center'))
@section('examination_name', $exam_summary->examination_name)
@section('schedule_name', $exam_summary->schedule_title)
@section('course_name', $exam_summary->course_name)
@section('question_paper_set', $exam_summary->question_paper_set)
@section('student_name', $exam_summary->student_name)
@section('stylesheets')
<style>
.accordion:not(.accordion-bordered) > .card:not(:last-of-type) {
  border-radius: 0rem !important;
  margin-bottom: 0rem !important;
}
.accordion:not(.accordion-bordered) > .card:first-of-type {
  border-top-left-radius: 0.375rem !important;
  border-top-right-radius: 0.375rem !important;
}
.accordion:not(.accordion-bordered) > .card:last-of-type {
  border-top-left-radius: 0rem !important;
  border-top-right-radius: 0rem !important;
}
.slider {
  margin: 30px auto 30px;
}
.slick-slider .slick-slide {
  padding: 0 73px 0 10px;
}
#pdf-canvas, #drawing-canvas {
    position: absolute;
    left: 0;
    top: 50px;
    /* border: 1px solid black; */
}
#pdf-canvas, #drawing-canvas {
    left: 0;
    top: 50px;
    /* border: 1px solid black; */
}
#tools {
    top: 0;
    right: 0;
    background: white;
    padding: 10px;
}
</style>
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
<div class="row g-2">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header  d-flex justify-content-between">
        <div class="card-title">
          <select id="sort_by" name="sort_by" class="form-select select2 announcement_search">
            <option value="sr" selected>Student Response</option>
            <option value="as">Answer Script</option>
          </select>
        </div>
        <div class="dropdown">
          <div id="tools" class="d-flex">
            <div class="btn-group" role="group" aria-label="Basic example">
              <button type="button" class="btn btn-primary btn-sm waves-effect waves-light" onclick="setDrawMode()">Draw</button>
              <button type="button" class="btn btn-secondary btn-sm waves-effect waves-light" onclick="setTextMode()">Text</button>
            </div>
            <input type="color" class="form-control w-px-75 h-px-30 ms-3" id="colorPicker" onchange="changeColor(this.value)" value="#000000">
          </div>
        </div>
      </div>
      <div class="card-body">
        <canvas id="pdf-canvas" style="width:100%; height:auto; margin-top:60px"></canvas>
        <canvas id="drawing-canvas"></canvas>
        @if($exam_summary->all_question_one_file_upload)
        <!-- <div class="border p-2">
          <iframe
          src="{{AWS_PATH_SHOW}}/{{$exam_summary->all_question_one_file_upload}}#toolbar=0&navpanes=0&scrollbar=0"
          frameBorder="0"
          scrolling="auto"
          height="320px"
          width="100%"> 
          </iframe>
        </div> -->
        @endif
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card mb-2">
      <div class="card-body px-3">
        <div class="d-flex justify-content-between mb-4">
          <div>
            Marks
            <span class="badge bg-label-info bg-glow"><span class="studentMarks">{{$exam_summary->student_score}}</span> / {{(int)$exam_summary->total_marks}}</span>
          </div>
          <div class="d-flex align-items-start card-widget-2 border-end">
            <div class="pe-3">
              Checked
              <span class="badge bg-label-info bg-glow"><span class="questionChecked">{{$exam_summary->total_checked}}</span> / {{$exam_summary->total_question}}</span>
            </div>
          </div>
          <div>
            <label class="switch">
              <input type="checkbox" class="switch-input" name="view_type" value="y">
              <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
              </span>
              <span class="switch-label">List</span>
            </label>
          </div>
        </div>
        <div class="d-flex justify-content-between">
          <div>
            <button type="button" class="btn rounded-pill btn-icon btn-primary waves-effect waves-light w-px-20 h-px-20"></button>
            Present
          </div>
          <div>
            <button type="button" class="btn rounded-pill btn-icon btn-outline-secondary waves-effect waves-light w-px-20 h-px-20"></button>
            Not Visited
          </div>
          <div>
            <button type="button" class="btn rounded-pill btn-icon btn-label-success waves-effect waves-light w-px-20 h-px-20"></button>
            Marked
          </div>
          <div>
          <button type="button" class="btn rounded-pill btn-icon btn-outline-primary waves-effect waves-light w-px-20 h-px-20"></button>
            Unmarked
          </div>
        </div>
      </div>
    </div>
    <div class="grid-view">
      <div class="accordion accordian-marking mt-2" id="accordionExample">
        @php $bc = 0; $qc = 0; @endphp
        @foreach($question_groups as $key => $value)
        <div class="card accordion-item border-bottom @if($key==0) active @endif">
          <h2 class="accordion-header" id="headingOne">
            <button type="button" class="accordion-button @if($key>0) collapsed @endif" data-bs-toggle="collapse" data-bs-target="#accordion{{$value->examination_configuration_details_id}}" aria-expanded="true" aria-controls="accordion{{$value->examination_configuration_details_id}}">
              {!! $value->group_name !!}
            </button>
          </h2>
          <div id="accordion{{$value->examination_configuration_details_id}}" class="accordion-collapse collapse  @if($key==0) show @endif" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="progress" style="height: 5px">
                <div class="progress-bar" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
              <div class="content px-4 mb-2">
                <div class="slider">
                  @foreach($value->questions as $key => $question)
                  @php $bc++; @endphp
                  <div class="question-switch">
                    <button type="button" class="btn rounded-pill btn-icon @if($question->question_checked==1) btn-label-success @else @endif btn-outline-secondary @if($bc==1) btn-primary @endif waves-effect waves-light w-px-75 h-px-30 btn-question" data-question-id="{{$question->question_id}}">{{$question->label_text}}</button>
                  </div>
                  @endforeach
                </div> <!-- end slider -->
              </div> <!-- end content -->
              @foreach($value->questions as $key => $question)
              @php $qc++; @endphp
              <div class="question-container @if($qc==1) active @endif" data-question-id="{{$question->question_id}}">
                <div class="align-items-baseline d-flex justify-content-between">
                  <div class="me-1 ms-1 fw-bold" style="width:30%">Q {{$question->label_text}} :</div>
                  <div class="d-flex justify-content-between">
                    <div class="input-group">
                      <input type="number" class="form-control student-marks" data-question-id="{{$question->question_id}}" value="{{$question->student_score}}" step="any" max="{{$question->weightage}}" placeholder="Enter Marks">
                      <span class="input-group-text" id="basic-addon13">Out of {{$question->weightage}}</span>
                    </div>
                    <div class="ms-2">
                      <button type="button" class="btn btn-icon btn-label-primary waves-effect view-question" data-title="Question {{$question->label_text}}" data-route="{{route('ajax.getQuestion',$question->question_id)}}">
                        <i class="ti ti-letter-q"></i>
                      </button>
                    </div>
                  </div>  
                </div>
              </div>
              @endforeach
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    <form class="" id="validation-form" method="post" action="{{route('examination.save_evaluation')}}" enctype="multipart/form-data">
      {{ csrf_field() }}
      <input type="hidden" name="assign_exam_student_id" value="{{$exam_summary->assign_exam_student_id}}">
      <input type="hidden" name="examination_id" value="{{$exam_summary->examination_id}}">
      <input type="hidden" name="exam_configuration_id" value="{{$exam_summary->exam_configuration_id}}">
      <input type="hidden" name="registration_no" value="{{$exam_summary->registration_no}}">
      <input type="hidden" name="examination_schedule_details_id" value="{{$exam_summary->examination_schedule_details_id}}">
      <div class="list-view d-none">
        <div class="card">
          <div class="card-body" style="overflow-y: auto; height: 300px">
            @php $qc = 0; @endphp
            @foreach($questions as $key => $question)
            @php $qc++; @endphp
            <div class="align-items-baseline d-flex justify-content-between mb-2">
              <div style="width:30%">
              <button type="button" class="btn rounded-pill btn-icon @if($question->question_checked==1) btn-label-success @else @endif btn-outline-secondary waves-effect waves-light w-px-75 h-px-30 btn-question" data-question-id="{{$question->question_id}}">{{$question->label_text}}</button>
              </div>
              <div class="d-flex justify-content-between">
                <input type="hidden" name="questions[{{$key}}][question_id]" value="{{$question->question_id}}">
                <input type="hidden" name="questions[{{$key}}][question_type]" value="{{$question->question_type_id}}">
                <input type="hidden" name="questions[{{$key}}][examination_configuration_details_id]" value="{{$question->examination_configuration_details_id}}">
                <div class="input-group">
                  <input type="number" class="form-control student-marks" data-question-id="{{$question->question_id}}" name="questions[{{$key}}][question_marks]" value="{{$question->student_score}}" step="any" max="{{$question->weightage}}" placeholder="Enter Marks">
                  <span class="input-group-text" id="basic-addon13">Out of {{$question->weightage}}</span>
                </div>
                <div class="ms-2">
                  <button type="button" class="btn btn-icon btn-label-primary waves-effect view-question" data-title="Question {{$question->label_text}}" data-route="{{route('ajax.getQuestion',$question->question_id)}}">
                    <i class="ti ti-letter-q"></i>
                  </button>
                </div>
              </div>  
            </div>
            @endforeach
          </div>
        </div>
      </div>
      <div class="d-flex justify-content-center mt-2">
        <button type="button" class="btn btn-label-primary me-2 w-50 waves-effect save-evaluation">Save</button>
        <button type="button" class="btn btn-primary w-50 waves-effect waves-light submit-evaluation" data-title="{{$exam_summary->student_name}}" data-action="{{route('examination.evaluation_marking',$assignExamStudentId)}}">Submit</button>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var pdfURL = '{{AWS_PATH_SHOW}}/student_ans_files/{{$exam_summary->all_question_one_file_upload}}';
</script>
<script src='{{asset(theme."assets/page/common/fabric.min.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/common/app.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/common/evaluation.js?v=".time())}}'></script>
@endsection