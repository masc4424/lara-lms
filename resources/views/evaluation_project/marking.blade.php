@extends('evaluation_project/layouts.master')
@section('title', __('adminstaticword.Examination') .' '.__('adminstaticword.Center'))
@section('project_name', 'Group Project I')
@section('full_examination_name', 'Examination Name')
@section('back_route', '#')
@section('section_name', 'Section A')
@section('question_paper_set', 'I')
@section('student_name', 'Group 1')
@section('total_marks', '10')
@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/page/common/annotation/css/main.css")}}' />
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
    <div>

      

      <a  href="{{route('teacher.course.projects.evaluation',[1])}}" class="btn rounded-pill @if($ve == 'v0') btn-primary @else btn-label-primary @endif waves-effect waves-light mb-2">Latest</a>
      <a href="{{route('teacher.course.projects.evaluation',[1,'v2'])}}" class="btn rounded-pill @if($ve == 'v2') btn-primary @else btn-label-primary @endif  waves-effect waves-light mb-2">v2</a>

      <a href="{{route('teacher.course.projects.evaluation',[1,'v1'])}}" class="btn rounded-pill @if($ve == 'v1') btn-primary @else btn-label-primary @endif waves-effect waves-light mb-2">v1</a>

    </div>
    <div class="nav-align-top mb-3">
      <div class="tab-content p-0">
        <div class="tab-pane fade active show" id="navs-pills-justified-sheet" role="tabpanel">
          <div id="annotationContainer">
            <input type="hidden" id="assignExamStudentId" name="assignExamStudentId" value="1"/>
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
              </div>
              <div class="mainContener">
                <div id="pdf-container"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="marks-division-container">
      <form class="" id="validation-form" method="post" action="" enctype="multipart/form-data">
        {{ csrf_field() }}
        <input type="hidden" name="action_type" value="p">
        <input type="hidden" name="assign_exam_student_id" value="1">
        <input type="hidden" name="examination_id" value="1">
        <input type="hidden" name="exam_configuration_id" value="3">
        <input type="hidden" name="registration_no" value="5">
        <input type="hidden" name="examination_schedule_details_id" value="5">
        <div class="card mb-2">
          <div class="card-body px-3">
            <div class="d-flex justify-content-between mb-4">
              <div class="input-group w-px-150">                
                <input
                  type="text"
                  class="form-control"
                  placeholder="Marks" />
                <span class="input-group-text">/ 20</span>
              </div>
            </div>
            @if($ve=='v0')
            <div class="d-flex">
              <div>
                <a id="feedback-toggle" href="javascript:void(0)"><span><i class="tf-icons ti ti-plus ti-xs me-1"></i> Feedback</span></a>
              </div>          
            </div>
            @endif
            <div id="feedback-content" class="feedback-content" @if($ve=='v0') style="display: none;" @endif>
              @if($ve=='v0')
              <div>
                <label for="exampleFormControlTextarea1" class="form-label">Feedback</label>
                <textarea class="form-control" rows="5">Good Job!</textarea>
              </div>
              @endif
              @if($ve=='v0' || $ve=='v2')
              <div class="alert-primary card mt-3">
                <span><h6 class="alert-heading mt-2 ms-3">Need Improvement</h6></span>
                <div class="d-flex flex-md-row justify-content-md-between">
                  <div class="ms-3 mb-2">3 hrs ago</div>
                  <div class="mb-2 me-2">v2</div>
                </div>       
              </div>
              @endif
              @if($ve=='v0' || $ve=='v1')
              <div class="alert-primary card mt-3">
                <span><h6 class="alert-heading mt-2 ms-3">Remember the points mentioned in the class and then design the project.</h6></span>
                <div class="d-flex flex-md-row justify-content-md-between">
                  <div class="ms-3 mb-2">1 d ago</div>
                  <div class="mb-2 me-2">v1</div>
                </div>       
              </div>
              @endif
            </div>

            <div id="feedback-content-show" class="feedback-content-show">
                <div class="card-body" style="overflow-y: auto; height: 333px"></div>
            </div>



          </div>
        </div> 
        @if($ve=='v0')  
        <div class="d-flex justify-content-center mt-2">
          <button type="button" class="btn btn-label-danger me-2 w-50 waves-effect reject-evaluation">Reject</button>
          <button data-title="Evaluation" data-action="{{$route_list}}" type="button" class="btn btn-primary w-50 waves-effect waves-light submit-evaluation">Approve</button>
        </div>
        @endif
      </form>
    </div>
  </div>
</div>
@endsection
@section('scripts')
@if($pdf_file)
<script>
  var pdfurl = '{{$pdf_file}}';
  console.log('pdf_url:',pdfurl);
</script>
<script>
$(document).ready(function() {
  $('#feedback-toggle').on('click', function() {
    // Toggle the visibility of feedback-content and feedback-content-show
    $('#feedback-content').toggle();  // Toggle feedback-content visibility
    $('#feedback-content-show').toggle();  // Toggle feedback-content-show visibility
    $('#feedback-toggle').hide();
  });
});
$('.submit-evaluation').on('click', function(e) {
  e.preventDefault();
  Swal.fire({title: 'Approved!', text: 'This Project has been approved.', className: "swal-back", icon: 'success', confirmButtonText: 'Ok', showConfirmButton: true, showCancelButton: false})
});

$('.reject-evaluation').on('click', function(e) {
  e.preventDefault();
  Swal.fire({title: 'Rejected!', text: 'This Project has been rejected.', className: "swal-back", icon: 'warning', confirmButtonText: 'Ok', showConfirmButton: true, showCancelButton: false})
});
</script>
<script src='{{asset(theme."assets/page/common/annotation/js/fabric.min.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/common/annotation/js/app.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/common/annotation/js/main.js?v=".time())}}'></script>
@endif
@endsection