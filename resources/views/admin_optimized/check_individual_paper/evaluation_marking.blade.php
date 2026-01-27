@php
use App\Helpers\ImageHelper;
@endphp
@extends('evaluation/layouts.master')
@section('title', __('adminstaticword.Examination') .' '.__('adminstaticword.Center'))
@section('examination_name', ((strlen($exam_summary->examination_name) > 25) ? \Illuminate\Support\Str::limit($exam_summary->examination_name, 25, '...') : $exam_summary->examination_name))
@section('full_examination_name', $exam_summary->examination_name)
@section('exam_method',$exam_method)
@section('back_route', $back_route)
@section('schedule_name', $exam_summary->schedule_title)
@section('course_name', ((strlen($exam_summary->course_name) > 25) ? \Illuminate\Support\Str::limit($exam_summary->course_name, 25, '...') : $exam_summary->course_name))
@section('full_course_name', $exam_summary->course_name)
@section('question_paper_set', $exam_summary->question_paper_set)
@section('student_name', $exam_summary->student_name)
@section('total_marks', (int)$exam_summary->total_marks)
@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/page/common/annotation/css/main.css")}}' />
<style>
.accordion:not(.accordion-bordered) > .card:not(:last-of-type) {
  border-radius: 0rem !important;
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

#pdf-container {
  max-height: calc(100vh - 150px); 
  overflow-y: auto;
  padding: 10px;
}

.subjective-response{
  max-height: calc(100vh - 150px); 
  overflow-y: auto;
  padding: 10px;
}
.marks-division-container {
  position: sticky;
  top: 20px; 
  z-index: 999;
}

/* Custom color Buttons by Product Team */
/* Custom Green Button */
.btn-green-ui {
    color: #fff;
    background-color: #00ff72; /* Bright green */
    border-color: #00ff72;
}
.btn-green-ui:hover {
    color: #fff;
    background-color: #00cc5b; /* Darker green on hover */
    border-color: #00cc5b;
}

/* Custom Red Button */
.btn-red-ui {
    color: #fff;
    background-color: #ff0033; /* Bright red */
    border-color: #ff0033;
}
.btn-red-ui:hover {
    color: #fff;
    background-color: #cc0029; /* Darker red on hover */
    border-color: #cc0029;
}

</style>
@endsection
@section('body')
{{-- @php 
    dd([
        'question_groups' => $question_groups,
        'questions_count' => count($questions),
        'exam_template_type' => $exam_template_type
    ]); 
@endphp --}}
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
    <div class="nav-align-top mb-3">
      <ul class="nav nav-pills mb-2 nav-fill" role="tablist">
        @if($pdf_file || $ppt_file || $docx_file || $xlsx_file || $img_file)
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-justified-sheet" aria-controls="navs-pills-justified-home" aria-selected="true">
            <i class="tf-icons ti ti-file-description ti-xs me-1"></i> Answer Sheet
          </button>
        </li>
        @endif
        @if($exam_method=='on')
          @if(isset($exam_summary->question_type) && $exam_summary->question_type == 'at')
          <li class="nav-item" role="presentation">
            <button type="button" class="nav-link @if(!$pdf_file && !$ppt_file && !$docx_file && !$xlsx_file && !$img_file) active @endif" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-justified-text" aria-controls="navs-pills-justified-home" aria-selected="true">
              <i class="tf-icons ti ti-text ti-xs me-1"></i> Text response
            </button>
          </li>
          @elseif(isset($exam_summary->answer_sheet) && $exam_summary->answer_sheet == 'ue')
          <li class="nav-item" role="presentation">
            <button type="button" class="nav-link @if(!$pdf_file && !$ppt_file && !$docx_file && !$xlsx_file && !$img_file) active @endif" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-justified-text" aria-controls="navs-pills-justified-home" aria-selected="true">
              <i class="tf-icons ti ti-text ti-xs me-1"></i> Text response
            </button>
          </li>
          @endif
        @endif
        @if($exam_summary->question_paper_uploaded_file)
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-pills-justified-question" aria-controls="navs-pills-justified-profile" aria-selected="false" tabindex="-1">
            <i class="tf-icons ti ti-file-code ti-xs me-1"></i> Question Paper
          </button>
        </li>
        @endif
      </ul>
      <div class="tab-content p-0">
        @if($pdf_file || $ppt_file || $docx_file || $xlsx_file || $img_file)
        <div class="tab-pane fade active show" id="navs-pills-justified-sheet" role="tabpanel">
          @if($pdf_file)
          <div id="annotationContainer">
            <input type="hidden" id="assignExamStudentId" name="assignExamStudentId" value="{{$assignExamStudentId}}"/>
            <div class="annotation-header bg-label-success px-2 py-2 d-flex">
              <button class="btn btn-icon btn-label-dark waves-effect me-1" id="savepdf" onclick="saveme()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Save Document"><i class="fa-solid fa-floppy-disk"></i></button>
              <button class="btn btn-icon btn-label-dark waves-effect me-1" id="undo" onclick="annotation_undo()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Undo"><i class="fa-solid fa-rotate-left"></i></button>
              <button class="btn btn-icon btn-label-dark waves-effect me-1" id="clearall" onclick="annotation_clearall()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Clear all"><i class="fa-solid fa-broom"></i></button>
              <select class="tool me-1" name="brushsize" id="brushsize"  onchange="changeFontSize(this.value)">
                <option value="1">Font Size</option>
                <option value="11">11</option>
                <option value="14">14</option>
                <option value="16">16</option>
                <option value="18">18</option>
                <option value="20">20</option>
                <option value="22">22</option>
                <option value="24">24</option>
                <option value="26">26</option>
                <option value="28">28</option>
                <option value="32">32</option>
                <option value="40">40</option>
                <option value="42">42</option>
                <option value="44">44</option>
                <option value="46">46</option>
                <option value="48">48</option>
              </select>
              <select class="tool me-1" name="brushsize" id="brushsize"  onchange="changebrushsize(this.value)">
                <option value="1">Brush Size</option>
                @for($i=1; $i<=10; $i++)
                <option value="{{$i}}">{{$i}}</option>
                @endfor
              </select>
              <input type="color" class="tool me-1" id="colorPicker" onchange="changeColor(this.value)" value="#000000" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Set Color">
              <div class="palette-control me-1">
                <button class="tool toggle-btn" id="toggle-btn" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Set Highlight Color"><i class="fa-solid fa-palette"></i></button>
                <div class="palette">
                  <div class="colors">
                      <div class="color-choice" style="background-color:rgba(171,255,50,0.6);" onclick="selectColor('rgba(171,255,50,0.6)')"></div>
                      <div class="color-choice" style="background-color:rgba(240,255,0,0.6);" onclick="selectColor('rgba(240,255,0,0.6)')"></div>
                      <div class="color-choice" style="background-color:rgba(4,223,255,0.6);" onclick="selectColor('rgba(4,223,255,0.6)')"></div>
                      <div class="color-choice" style="background-color:rgba(255,0,219,0.6);" onclick="selectColor('rgba(255,0,219,0.6)')"></div>
                      <div class="color-choice" style="background-color:rgba(255,24,55,0.6)" onclick="selectColor('rgba(255,24,55,0.6)')"></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="annotation-body">
              <div class="annotation-left bg-label-success px-2">
                <button class="btn btn-icon btn-label-dark waves-effect option mb-1" id="line" onclick="draw_line()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Line"><i class="tf-icons ti ti-line"></i></button>
                <button class="btn btn-icon btn-label-dark waves-effect option mb-1" id="rectangle" onclick="add_rec_to_window()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rectangle"><i class="far fa-square"></i></button> 
                <button class="btn btn-icon btn-label-dark waves-effect option mb-1" id="ellipse" onclick="draw_circle()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Circle"><i class="far fa-circle"></i></button>
                <button class="btn btn-icon btn-label-dark waves-effect option mb-1" id="pencil" onclick="setDrawMode()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Pencil"><i class="fa fa-pencil-alt"></i></button>
                <button class="btn btn-icon btn-label-dark waves-effect option mb-1" id="txtbox" onclick="add_text_box_control()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Text"><i class="fa-solid fa-font"></i></button>
                <button class="btn btn-icon btn-label-dark waves-effect option mb-1" id="marker" onclick="setmarker()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Brush"><i class="fa-solid fa-highlighter"></i></button>
                <button class="btn btn-icon btn-label-dark waves-effect option mb-1" id="eraser" onclick="anotation_eraser()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Eraser"><i class="fas fa-eraser"></i></button>
                <button class="btn btn-icon btn-label-dark waves-effect option mb-1" id="delete" onclick="delte_obj()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Remove Shape"><i class="fa-regular fa-trash-can"></i></button>
                <button class="btn btn-icon btn-label-dark waves-effect option mb-1" id="download_ans" onclick="download_ans()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Download"><i class="ti ti-download"></i></button>
              </div>
              <div class="mainContener">
                <div id="pdf-container"></div>
              </div>
            </div>
          </div>
          @elseif($ppt_file || $docx_file || $xlsx_file || $img_file)
          <div class="file-display-container text-center" style="margin-top:117px; margin-bottom:117px;">
            @if($ppt_file)
              <div class="file-icon-container">
                  <i class="fa-solid fa-file-powerpoint fa-5x text-warning"></i>
              </div>
              {{-- <p class="file-name">PowerPoint File</p> --}}
              <a href="{{ $ppt_file }}" class="btn btn-primary mt-2" download><i class="fa-solid fa-download me-1"></i>Download File</a>
            @elseif($docx_file)
              <div class="file-icon-container">
                  <i class="fa-solid fa-file-word fa-5x text-primary"></i>
              </div>
              {{-- <p class="file-name">Word Document</p> --}}
              <a href="{{ $docx_file }}" class="btn btn-primary mt-2" download><i class="fa-solid fa-download me-1"></i>Download File</a>
            @elseif($img_file)
              <div class="file-icon-container">
                  <i class="fa-solid fa-image fa-5x text-primary"></i>
              </div>
              {{-- <p class="file-name">Word Document</p> --}}
              <a href="{{ $img_file }}" class="btn btn-primary mt-2" download><i class="fa-solid fa-download me-1"></i>Download File</a>
            @elseif($xlsx_file)
              <div class="file-icon-container">
                  <i class="fa-solid fa-file-excel fa-5x text-success"></i>
              </div>
              {{-- <p class="file-name">Excel File</p> --}}
              <a href="{{ $xlsx_file }}" class="btn btn-primary mt-2" download><i class="fa-solid fa-download me-1"></i>Download File</a>
            @endif
          </div>
          @endif
        </div>
        @endif
        <div class="tab-pane fade @if(!$pdf_file && !$ppt_file && !$docx_file && !$xlsx_file && !$img_file) active show else py-5 @endif" id="navs-pills-justified-text" role="tabpanel">
          
          

         <div class="subjective-response p-4">
          
            <div class="row">            
              <div class="col-md-8 ">
                <h5> <strong> All Text Response </strong> </h5>
              </div>
              <div class="col-md-4 ">
                <button class="btn btn-primary waves-effect waves-light btn_proofread">                
                  <i class="ti ti-text-spellcheck"></i>
                  <span class="align-middle">Proofread Responses</span>
                </button> 
              </div>
            </div>

              @if(!empty($exam_summary->all_question_one_comment))
              <div class="initail_data">
                <div class="card mb-4">              
                  <h6 class="card-header"><strong>All Exam Response:</strong></h6>
                  <div class="card-body">
                    <div id="autosize-demo" rows="3" class="form-control">
                      {!! $exam_summary->all_question_one_comment !!}
                    </div>
                  </div>
                </div>
              </div>
            @else
              @php $iq =1; @endphp
              @foreach($questions as $key=>$value)
                <div class="initail_data">
                  <div class="card mb-4">              
                    <h6 class="card-header"><strong>Answer {!! $value->label_text !!} :</strong></h6>
                    <div class="card-body">
                      
                      
                      @if($value->desc_ans2 != null && ImageHelper::file_exists_check('student_ans_files/'.$value->desc_ans2))
                        <audio id="audioPlayer" class="mt-xxl-n3" controls="" style="" src="{{AWS_PATH_SHOW . '/student_ans_files/' . $value->desc_ans2}}"></audio>
                      @endif
                      
                      @if($value->desc_ans1 != null)
                      <div id="autosize-demo" rows="3" class="form-control">
                        {!! $value->desc_ans1 !!}
                      </div>
                      @else
                      <div id="autosize-demo" rows="3" class="form-control">
                        No answer given
                      </div>
                      @endif
                    </div>
                  </div>
                </div>

                <hr />

                <div class="proofread_data d-none">

                  <div class="card mb-4 correct" id="correct_{{$iq}}"> 
                    <div class="d-flex">           
                      <h6 class="card-header"><strong>Answer {!! $value->label_text !!} :</strong></h6> 
                      <span class="badge bg-label-success p-2 m-4 fa-2x">4 spelling correction</span> 
                      <span class="badge bg-label-primary p-2 m-4 fa-2x">1 Grammar correction</span>
                    </div>  
                    <div class="card-body">

                      @if($value->desc_ans2 != null && ImageHelper::file_exists_check('student_ans_files/'.$value->desc_ans2))
                        <audio id="audioPlayer" class="mt-xxl-n3" controls="" style="" src="{{AWS_PATH_SHOW . '/student_ans_files/' . $value->desc_ans2}}"></audio>
                      @endif
                      
                      @if($value->coloured_predicted_ans1 != null)
                      <div id="autosize-demo" rows="3" class="form-control border border-success" >
                        {!! $value->coloured_predicted_ans1 !!}
                      </div>
                      


                      <button type="button" class="btn btn-label-primary waves-effect p-2 m-1 mt-2 toggle_btn" data-hide="correct_{{$iq}}" data-display="old_{{$iq}}"><i class="ti ti-switch-horizontal"></i><span class="align-middle"> Original Response</span></button>

                      @endif
                    </div>
                  </div>

                  

                  <div class="card mb-4 old d-none" id="old_{{$iq}}"> 
                    <div class="d-flex">           
                      <h6 class="card-header"><strong>Answer {!! $value->label_text !!} :</strong></h6> 
                      <span class="badge bg-label-danger p-2 m-4 fa-2x">4 spelling mistake</span> 
                      <span class="badge bg-label-warning p-2 m-4 fa-2x">1 Grammar incorrect</span>
                    </div>  
                    <div class="card-body">

                      @if($value->desc_ans2 != null && ImageHelper::file_exists_check('student_ans_files/'.$value->desc_ans2))
                        <audio id="audioPlayer" class="mt-xxl-n3" controls="" style="" src="{{AWS_PATH_SHOW . '/student_ans_files/' . $value->desc_ans2}}"></audio>
                      @endif

                      @if($value->coloured_original_ans1 != null)
                      <div id="autosize-demo" rows="3" class="form-control border border-danger" >
                      {!! $value->coloured_original_ans1 !!}
                      </div>
                      

                      <button type="button" class="btn btn-label-primary waves-effect p-2 m-1 mt-2 toggle_btn" data-display="correct_{{$iq}}" data-hide="old_{{$iq}}"><i class="ti ti-switch-horizontal"></i><span class="align-middle"> Correct Response</span></button>
                      @endif
                    </div>
                  </div>
                  
                </div>
              @php $iq++; @endphp
              @endforeach 
            @endif           

          </div>




        <!-- New Design -->


        </div>
        <div class="tab-pane fade py-5" id="navs-pills-justified-question" role="tabpanel">
          <p class="text-center">
            No Question Paper found
          </p>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    {{-- <div class="d-flex mb-2">
      <a href="{{ $download_complete_answer_file }}" class="btn btn-primary me-2" download>Download</a>
      @if(isset($exam_summary->is_process_image_to_pdf) && $exam_summary->is_process_image_to_pdf == 'y')
        <a href="#" class="btn btn-primary" onclick="document.getElementById('sectional-download').scrollIntoView({ behavior: 'smooth' }); return false;">Sectional Download</a>
      @endif  
    </div> --}}
    <div class="marks-division-container">
      <div class="card mb-2">
        <div class="card-body px-3">
          <div class="d-flex justify-content-between mb-4">
            <div>
              Marks
              <span class="badge bg-label-info bg-glow"><span class="studentMarks">{{$exam_summary->student_score}}</span> / {{(int)$exam_summary->total_marks}}</span>
            </div>
            <div class="border-end"></div>
            <div class="d-flex align-items-start card-widget-2">
              <div class="pe-3">
                Checked
                <span class="badge bg-label-info bg-glow"><span class="questionChecked">{{$exam_summary->total_checked}}</span> / {{count($questions)}}</span>
              </div>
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
              <button type="button" class="btn rounded-pill btn-icon btn-green-ui waves-effect waves-light w-px-20 h-px-20"></button>
              Marked
            </div>
            <div>
            <button type="button" class="btn rounded-pill btn-icon btn-red-ui waves-effect waves-light w-px-20 h-px-20"></button>
              Unmarked
            </div>
          </div>
        </div>
      </div>
      @php 
        $exam_template_type = $exam_summary->exam_template_type; 
      @endphp
      <form class="" id="validation-form" method="post" action="{{route('admin.examination.save_evaluation')}}" enctype="multipart/form-data">
        {{ csrf_field() }}
        <input type="hidden" name="action_type" value="p">
        <input type="hidden" name="assign_exam_student_id" value="{{$exam_summary->assign_exam_student_id}}">
        <input type="hidden" name="examination_id" value="{{$exam_summary->examination_id}}">
        <input type="hidden" name="exam_configuration_id" value="{{$exam_summary->exam_configuration_id}}">
        <input type="hidden" name="registration_no" value="{{$exam_summary->registration_no}}">
        <input type="hidden" name="examination_schedule_details_id" value="{{$exam_summary->examination_schedule_details_id}}">
        <input type="hidden" id="exam_template_type" value="{{$exam_template_type}}">
        @if($exam_template_type=='ns')
          <div class="card question-group" data-max-attempt-questions="{{ isset($question_groups[0]['max_attempt_question']) ? $question_groups[0]['max_attempt_question'] : 0 }}>
            <div class="card-body" style="overflow-y: auto; height: 300px">
              @php $qc = 0; @endphp
              @foreach($questions as $key => $question)
              @php $qc++; @endphp
              <div class="align-items-baseline d-flex justify-content-between mb-2">
                <div style="width:30%">
                <button type="button" class="btn rounded-pill btn-icon @if($question->student_score) btn-label-success @else @endif btn-outline-secondary waves-effect waves-light btn-question not-visited" data-question-id="{{$question->question_id}}">{{$question->label_text}}</button>
                </div>
                <div class="d-flex justify-content-between">
                  <input type="hidden" name="questions[{{$key}}][question_id]" value="{{$question->question_id}}">
                  <input type="hidden" name="questions[{{$key}}][question_type]" value="{{$question->question_type_id}}">
                  <input type="hidden" name="questions[{{$key}}][examination_configuration_details_id]" value="{{$question->examination_configuration_details_id}}">
                  <input type="hidden" name="questions[{{$key}}][weightage]" value="{{$question->weightage}}">
                  <div class="input-group">
                    <input type="number" class="form-control student-marks" data-question-id="{{$question->question_id}}" name="questions[{{$key}}][question_marks]" value="{{formatNumber($question->student_score)}}" step="any" max="{{formatNumber($question->weightage)}}" data-max="{{ formatNumber($question->weightage) }}" placeholder="Enter Marks" {{ $exam_summary->result_process_status == 'c' ? 'disabled' : '' }}>
                    <span class="input-group-text" id="basic-addon13">Out of {{formatNumber($question->weightage)}}</span>
                  </div>
                  <div class="ms-2">
                    <button type="button" class="btn btn-icon btn-label-primary waves-effect view-question" data-title="Question {{$question->label_text}}" data-route="{{route('ajax.getQuestionforevaluation',$question->question_id)}}">
                      <i class="ti ti-letter-q"></i>
                    </button>
                  </div>
                </div>  
              </div>
              @endforeach
            </div>
          </div>
        @else
          <div class="accordion mt-3" id="accordionExample">
            @php $key=0; @endphp
            @foreach($question_groups as $key2 => $value)
              @if(isset($value['questions']) && count($value['questions']) > 0)
              <div class="card accordion-item question-group @if($key==0) active @endif" data-max-attempt-questions="{{$value['max_attempt_question']}}" data-section-name="{{$value['group_name']}}">
                <h2 class="accordion-header" id="headingOne">
                  <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordion{{$value['examination_configuration_details_id']}}" aria-expanded="false" aria-controls="accordionOne">
                    {!! strip_tags($value['group_name']) !!}
                  </button>
                </h2>
                <div id="accordion{{$value['examination_configuration_details_id']}}" class="accordion-collapse collapse @if($key==0) show @endif" data-bs-parent="#accordionExample" style="">
                  <div class="accordion-body" style="overflow-y: auto; height: 300px">
                    @foreach($value['questions'] as $question)
                    <div class="align-items-baseline d-flex justify-content-between mb-2">
                      <div style="width:30%">
                      <button type="button" class="btn rounded-pill btn-icon {{ is_numeric($question->student_score) ? 'btn-green-ui' : 'btn-outline-secondary' }} waves-effect waves-light btn-question" data-question-id="{{ $question->question_id }}">{!! strip_tags($question->label_text) !!}</button>
                      </div>
                      <div class="d-flex justify-content-between">
                        <input type="hidden" name="questions[{{$key}}][question_id]" value="{{$question->question_id}}">
                        <input type="hidden" name="questions[{{$key}}][question_type]" value="{{$question->question_type_id}}">
                        <input type="hidden" name="questions[{{$key}}][examination_configuration_details_id]" value="{{$question->examination_configuration_details_id}}">
                        <input type="hidden" name="questions[{{$key}}][weightage]" value="{{$question->weightage}}">
                        <div class="input-group">
                          <input type="number" class="form-control student-marks" data-question-id="{{$question->question_id}}" name="questions[{{$key}}][question_marks]" value="{{formatNumber($question->student_score ?? '') }}" step="any" max="999" data-max="{{ formatNumber($question->weightage) }}" data-question-label="{{$question->label_text}}" maxlength="6" oninput="validateMarksInput(this)" placeholder="Enter Marks" {{ $exam_summary->result_process_status == 'c' ? 'disabled' : '' }} >
                          <span class="input-group-text" id="basic-addon13">Out of {{formatNumber($question->weightage)}}</span>
                        </div>
                        <div class="ms-2">
                          <button type="button" class="btn btn-icon btn-label-primary waves-effect view-question" data-title="Question {{$question->label_text}}" data-route="{{route('ajax.getQuestionforevaluation',$question->question_id)}}">
                            <i class="ti ti-letter-q"></i>
                          </button>
                        </div>
                      </div>  
                    </div>
                    @php $key++; @endphp
                    @endforeach
                  </div>
                </div>
              </div>
              @endif
            @endforeach
          </div>
        @endif
        @if($exam_summary->result_process_status != 'c')
        <div class="d-flex justify-content-center mt-2">
          <button type="button" class="btn btn-label-primary me-2 w-50 waves-effect save-evaluation">Save</button>
          <button type="button" class="btn btn-primary w-50 waves-effect waves-light submit-evaluation" data-title="{{$exam_summary->student_name}}" data-action="{{route('admin.examination.evaluation_marking',$assignExamStudentId)}}">Confirm & Submit</button>
        </div>
        @endif
      </form>
    </div>
  </div>
</div>
@if(isset($exam_summary->is_process_image_to_pdf) && $exam_summary->is_process_image_to_pdf == 'y')
  <div id="sectional-download" class="card mt-2">
    <div class="card-body border rounded">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
          <div class="text-muted fw-semibold">Download Answer Sheets</div>
          <small class="text-muted">Click on the download button to get the answer sheet for each section</small>
        </div>
      </div>

      <div id="accordionPayment" class="accordion">
        @if(isset($examination_group) && $examination_group->count() > 0)
          @foreach($examination_group as $key => $examination_group_val)
          @php
            $key++;
            $groupId = $examination_group_val->examination_configuration_details_id;
          @endphp
            <div class="card accordion-item border rounded mb-3 shadow-sm mt-3">
              <h2 class="accordion-header mb-0" id="heading-{{ $groupId }}">
                <button
                  class="accordion-button collapsed accordion-button d-flex justify-content-between align-items-center w-100 p-3"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#accordionPayment-{{$groupId}}"
                  aria-expanded="false"
                  aria-controls="accordionPayment-{{$groupId}}">
                  <span class="fw-semibold">{{ $examination_group_val->group_name }}</span>
              
                </button>
              </h2>

              <div id="accordionPayment-{{$groupId}}" class="accordion-collapse collapse @if($key == 1) show @endif" aria-labelledby="heading-{{ $groupId }}" data-bs-parent="#accordionPayment">
                <div class="accordion-body px-4">
                  <div class="text-center py-1">
                    <h5 class="mb-3">{{ $examination_group_val->group_name }} Answer Sheet</h5>
                    
                    @if(!empty($examination_group_val->download_url))
                    
                      <a href="{{ $examination_group_val->download_url }}" 
                        class="btn btn-primary btn-sm py-2 mb-2"
                        download="{{ $examination_group_val->file_name }}"
                        target="_blank">
                        <i class="fa fa-download px-2"></i><small>Download {{ $examination_group_val->file_name }}</small>
                      </a>
                    @else
                      <p class="text-muted mb-4">No answer sheet available for this section</p>
                  
                    @endif
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        @else
          <div class="card border rounded mb-3 shadow-sm">
            <div class="card-body text-center py-5">
              <h5 class="mb-3">No Answer Sheets Found</h5>
              <p class="text-muted">There are no answer sheets available for this exam.</p>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
@endif
@endsection
@section('scripts')
@if($pdf_file)
<script>
  var pdfurl = '{{$pdf_file}}';
  console.log('pdf_file', pdfurl);
  var downloadUrl_ans = '{{ $download_complete_answer_file }}';
  console.log('url_ans:',downloadUrl_ans);
</script>
<script src='{{asset(theme."assets/page/common/annotation/js/fabric.min.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/common/annotation/js/app.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/common/annotation/js/main.js?v=".time())}}'></script>
@else
<script>
var pdfurl = '';
</script>
@endif
<script src='{{asset(theme."assets/page/common/evaluation.js?v=".time())}}'></script>
@endsection