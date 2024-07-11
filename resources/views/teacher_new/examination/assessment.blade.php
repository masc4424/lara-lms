@extends(view_teacher.'/layouts.master')
@section('parent_title', __('adminstaticword.Assessment'))
@section('parent_url', __('#'))
@section('title', $per_info->fname .' '. $per_info->lname)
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
  #pdf-canvas, #drawing-canvas {
    position: absolute;
    left: 0;
    top: 50px;
  }
  #pdf-canvas, #drawing-canvas {
    left: 0;
    top: 50px;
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ __('adminstaticword.Assessment') }}</h5>
     
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
          <div>
            <h5 class="mb-2 text-uppercase">Student Name</h5>
            <p class="mb-0 fw-medium">{{$per_info->fname}} {{$per_info->lname}}</p>
          </div>
          <span class="avatar">
            <span class="avatar-initial bg-label-primary rounded-pill">
              <i class="ti-md ti ti-users text-body"></i>
            </span>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
          <div>
            <h5 class="mb-2 text-uppercase">Course</h5>
            <p class="mb-0 fw-medium">{{$per_info->course_title ? $per_info->course_title : 'All'}}</p>
          </div>
          <span class="avatar">
            <span class="avatar-initial bg-label-primary rounded-pill">
              <i class="ti-md ti ti-book text-body"></i>
            </span>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
          <div>
            <h5 class="mb-2 text-uppercase">Exam Name</h5>
            <p class="mb-0 fw-medium">{{$per_info->exam_name }}</p>
          </div>
          <span class="avatar">
            <span class="avatar-initial bg-label-primary rounded-pill">
              <i class="ti-md ti ti-clipboard-check text-body"></i>
            </span>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
          <div>
            <h5 class="mb-2 text-uppercase">Total Marks</h5>
            <p class="mb-0 fw-medium">{{$total_value->ecd_total_marks ? $total_value->ecd_total_marks : 'Not given'}}</p>
          </div>
          <span class="avatar">
            <span class="avatar-initial bg-label-primary rounded-pill">
              <i class="ti-md ti ti-file-spreadsheet text-body"></i>
            </span>
          </span>
        </div>
      </div>
    </div>
  </div>  
</div>

<div class="row g-3">
  <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
    <div class="card mt-2 mb-4">
      <div class="card-widget-separator-wrapper">
        <div class="card-body card-widget-separator">
          <div class="row gy-4 gy-sm-1">
            <div class="col-sm-12 col-lg-4">
              <div class="d-flex justify-content-between align-items-start card-widget-2 border-end pb-3 pb-sm-0">
                <div>
                  <h6 class="mb-2 text-uppercase text-primary">Total Questions</h6>
                  <p class="mb-0 fw-medium">{{$total_value->ecd_max_attempt_question}}</p>
                </div>
              </div>
              <hr class="d-none d-sm-block d-lg-none">
            </div>
            <div class="col-sm-12 col-lg-4">
              <div class="d-flex justify-content-between align-items-start border-end pb-3 pb-sm-0 card-widget-2">
                <div>
                  <h6 class="mb-2 text-uppercase text-danger">To be Marked</h6>
                  <p class="mb-0 fw-medium">{{$markd_question ? ($total_value->ecd_max_attempt_question - $markd_question) : 'All'}}</p>
                </div>
              </div>
              <hr class="d-none d-sm-block d-lg-none">
            </div>
            <div class="col-sm-12 col-lg-4">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <h6 class="mb-2 text-uppercase text-success">Questions Marked</h6>
                  <p class="mb-0 fw-medium">{{$markd_question ? $markd_question : 'None'}}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6 col-md-12 col-sm-12 col-xs-12">
    <div class="card mt-2 mb-4">
      <div class="card-widget-separator-wrapper">
        <div class="card-body card-widget-separator">
          <div class="row gy-4 gy-sm-1">
            <div class="col-sm-12 col-lg-6">
              <div class="d-flex justify-content-between align-items-start pb-3 pb-sm-0 card-widget-2">
                <div>
                  <h6 class="mb-2 text-uppercase">Total Marks Obtained</h6>
                  <p class="mb-0 fw-medium">{{$total_obtin_marks->total_obtin_marks}}</p>
                </div>
              </div>
              <hr class="d-none d-sm-block d-lg-none">
            </div>
            <div class="col-sm-12 col-lg-6">
              <div class="d-flex justify-content-md-end align-items-start">
                <div>
                  @if($total_value->ecd_max_attempt_question != $markd_question)
                  <h4 class="m-0 badge bg-label-danger fs-6 rounded-pill"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i> {{$markd_question ? $markd_question : 'No questions marked'}}</h4>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="col-xl-12">
  <div class="nav-align-top mb-4">
    <ul class="nav nav-pills nav-fill mb-2" role="tablist">
      <li class="nav-item">
        <button
          type="button"
          class="nav-link text-uppercase active"
          role="tab"
          data-bs-toggle="tab"
          data-bs-target="#navs-justified-home"
          aria-controls="navs-justified-home"
          aria-selected="true">
          Student Response
        </button>
      </li>
      @if($pdf_file)
      <li class="nav-item">
        <button
          type="button"
          class="nav-link text-uppercase"
          role="tab"
          data-bs-toggle="tab"
          data-bs-target="#navs-justified-messages"
          aria-controls="navs-justified-messages"
          aria-selected="false">
          View Files
        </button>
      </li>
      @endif
    </ul>
    <div class="tab-content px-0">
      <div class="tab-pane fade show active" id="navs-justified-home" role="tabpanel">
        <form action="{{route('teacher.assessment-store',$per_info->assign_exam_teacher_student_id) }}" method="POST" id="myForm" enctype="multipart/form-data">
        {{ csrf_field() }}
          <div class="col-md-12 col-sm-12">
            <div class="card overflow-hidden mb-4 shadow-none" style="height: 400px">
              <div class="card-body vertical-example" id="vertical-example">
                @foreach($question_info as $key=>$value)
                  <div class="col-xl-12 col-md-12 col-12 mb-md-0 mb-4">
                    <div class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column m-0">
                      <div class="mb-xl-0 mb-4">
                        <h4 class="fw-medium mb-2">Question {{$key+1}} :</h4>
                        <p class="mb-2">{!! $value->question_txt !!}</p>
                      </div>
                      <div>
                        <div class="input-group">
                          <span class="input-group-text" id="basic-addon11">Marks</span>
                          <input type="text" aria-label="First name" class="form-control bg-gradient-light" type="text" name="weightage[{{$value->question_id}}]" value="{{$value->weightage}}" readonly>
                        </div>
                        <div class="input-group mt-2">
                          <span class="input-group-text" id="basic-addon11">Enter Marks Scored</span>
                          <input type="text" aria-label="First name" class="form-control" type="text" name="scored[{{$value->question_id}}]" value="{{$value->marks}}">
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-xl-12 col-md-12 col-12 mt-3 mb-4">   
                    <div class="float-end">
                      <button type="button" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('teacher.add_feedback',[$per_info->assign_exam_teacher_student_id,$value->question_id])}}" data-title="{!! $value->question_txt !!}">ADD A FEEDBACK</button>
                      <button type="button" class="btn btn-warning waves-effect waves-light">VIEW RUBRIC</button>
                    </div>
                    <div class="clearfix"></div>
                    <div class="overflow-hidden border mt-3 px-3" style="height: 400px">
                      <p>{!! $value->desc_ans1 !!}</p>
                    </div>
                  </div>
                @endforeach  
              </div>

            </div>
          </div>

          <input type="hidden" name="action_type" id="action_type" value="">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group text-center">
                <button type="button" class="btn btn-warning"  id="save">Save Assessment</button>
                <button type="button" class="btn btn-primary"  id="final" >Final Submit Assessment</button>
              </div>
            </div>
          </div>
        </form>
      </div>   
      <div class="tab-pane fade" id="navs-justified-messages" role="tabpanel">
        <form action="{{route('teacher.assessment-store',$per_info->assign_exam_teacher_student_id) }}" method="POST" id="myFormpdf" enctype="multipart/form-data">
          {{ csrf_field() }}
          <div class="row">
            <div class="col-xl-12">
              <div class="card overflow-hidden mb-4 shadow-none">
                <div class="card-body">
                  <div class="nav-align-top mb-4">
                    <ul class="nav nav-pills mb-3" role="tablist">
                      @foreach($question_info as $key=>$value)
                      <li class="nav-item">
                        <button
                          type="button"
                          class="nav-link {{$key == 0 ? 'active':''}}"
                          role="tab"
                          data-bs-toggle="tab"
                          data-bs-target="#Question_{{$key+1}}"
                          aria-controls="navs-pills-top-home"
                          aria-selected="true">
                          Question {{$key+1}} :
                        </button>
                      </li>
                      @endforeach
                    
                    </ul>
                    <div class="tab-content px-0 shadow-none">
                      @foreach($question_info as $key=>$value)
                      <div class="tab-pane fade show {{$key == 0 ? 'active':''}}" id="Question_{{$key+1}}" role="tabpanel">
                        <div class="col-xl-12 col-md-12 col-12 mb-md-0 mb-4">
                          <div class="d-flex justify-content-between flex-xl-row flex-md-column flex-sm-row flex-column m-0">
                            <div class="mb-xl-0 mb-4">
                              <h4 class="fw-medium mb-2">Question {{$key+1}} :</h4>
                              <p class="mb-2">{!! $value->question_txt !!}</p>
                            </div>
                            <div>
                              <div class="input-group">
                                <span class="input-group-text" id="basic-addon11">Marks</span>
                                <input type="text" aria-label="First name" class="form-control bg-gradient-light" type="text" name="weightage[{{$value->question_id}}]" value="{{$value->weightage}}" readonly>
                              </div>
                              <div class="input-group mt-2">
                                <span class="input-group-text" id="basic-addon11">Enter Marks Scored</span>
                                <input type="text" aria-label="First name" class="form-control" type="text" name="scored[{{$value->question_id}}]" value="{{$value->marks}}">
                              </div>                              
                            </div>
                          </div>
                        </div>

                        <div class="col-xl-12 col-md-12 col-12 mt-3 mb-4">    
                          <div class="float-end">
                            <button type="button" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('teacher.add_feedback',[$per_info->assign_exam_teacher_student_id,$value->question_id])}}" data-title="">ADD A FEEDBACK</button>
                            <button type="button" class="btn btn-warning waves-effect waves-light">VIEW RUBRIC</button>
                          </div>
                          <div class="clearfix"></div>
                        </div>
                      </div>
                      @endforeach
                      
                      <div id="annotationContainer">
                        <input type="hidden" id="assignExamStudentId" name="assignExamStudentId" value="{{$per_info->assign_exam_teacher_student_id}}"/>
                        <div class="annotation-header bg-label-success px-2 py-2 d-flex">
                          <button type="button" class="btn btn-icon btn-label-dark waves-effect me-1" id="savepdf1" onclick="saveme()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Save Document"><i class="fa-solid fa-floppy-disk"></i></button>
                          <button type="button" class="btn btn-icon btn-label-dark waves-effect me-1" id="undo" onclick="undo()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Undo"><i class="fa-solid fa-rotate-left"></i></button>
                          <button type="button" class="btn btn-icon btn-label-dark waves-effect me-1" id="clearall" onclick="clearall()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Clear all"><i class="fa-solid fa-broom"></i></button>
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
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">9</option>
                            <option value="8">8</option>
                            <option value="9">9</option>
                            <option value="10">10</option>
                          </select>
                          <input type="color" class="tool me-1" id="colorPicker" onchange="changeColor(this.value)" value="#000000" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Set Color">
                          <div class="palette-control me-1">
                            <button type="button" class="tool toggle-btn" id="toggle-btn" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Set Highlight Color"><i class="fa-solid fa-palette"></i></button>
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
                            <button type="button" class="btn btn-icon btn-label-dark waves-effect option mb-1" id="line" onclick="draw_line()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Line"><i class="tf-icons ti ti-line"></i></button>
                            <button type="button" class="btn btn-icon btn-label-dark waves-effect option mb-1" id="rectangle" onclick="add_rec_to_window()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Rectangle"><i class="far fa-square"></i></button> 
                            <button type="button" class="btn btn-icon btn-label-dark waves-effect option mb-1" id="ellipse" onclick="draw_circle()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Circle"><i class="far fa-circle"></i></button>
                            <button type="button" class="btn btn-icon btn-label-dark waves-effect option mb-1" id="pencil" onclick="setDrawMode()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Pencil"><i class="fa fa-pencil-alt"></i></button>
                            <button type="button" class="btn btn-icon btn-label-dark waves-effect option mb-1" id="txtbox" onclick="add_text_box_control()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Text"><i class="fa-solid fa-font"></i></button>
                            <button type="button" class="btn btn-icon btn-label-dark waves-effect option mb-1" id="marker" onclick="setmarker()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Brush"><i class="fa-solid fa-highlighter"></i></button>
                            <button type="button" class="btn btn-icon btn-label-dark waves-effect option mb-1" id="eraser" onclick="eraser()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Eraser"><i class="fas fa-eraser"></i></button>
                            <button type="button" class="btn btn-icon btn-label-dark waves-effect option mb-1" id="delete" onclick="delte_obj()" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-original-title="Remove Shape"><i class="fa-regular fa-trash-can"></i></button>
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
            </div>
          </div>
          <input type="hidden" name="action_type" id="action_type" value="">
          <div class="row">
            <div class="col-md-12">
              <div class="form-group text-center">
                <input type="hidden" name="action_type" id="action_typepdf" value="">
                <button type="button" class="btn btn-warning"   id="savepdf">Save Assessment</button>
                <button type="button" class="btn btn-primary"  id="finalpdf" >Final Submit Assessment</button>
              </div>
            </div>
          </div>
        </form>       
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="backDropModal" data-id="academicStructureModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" id="validation-form" method="post" action="">
      {{ csrf_field() }}
      <div class="modal-header justify-content-center">
        <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      
      </div>
      <div class="modal-footer justify-content-center">

        <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
        <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">
          {{ __('adminstaticword.cancel') }}
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var pdfurl = '{{$pdf_file}}';
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.2.0/jspdf.umd.min.js"></script>
<script src='{{asset(theme."assets/page/common/annotation/js/fabric.min.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/common/annotation/js/app_online.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/common/annotation/js/main.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/common/evaluation_online.js?v=".time())}}'></script>
<script>
  /*final submit*/
  $('#final').on('click',function(){
    $('#action_type').val('');
    Swal.fire({
      title: 'Warning!',text: 'Do you want to final submit?',icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
    }).then((result) => {/* Read more about isConfirmed, isDenied below */
       if (result.isConfirmed) {
        $('#action_type').val('final');
        $('form#myForm').submit()
      }
    })
  });
  $('#save').on('click',function(){
    $('#action_type').val('save');
    $('form#myForm').submit();
  });

  /*final submit PDF*/
  $('#finalpdf').on('click',function(){
    $('#action_typepdf').val('');
    Swal.fire({
      title: 'Warning!',text: 'Do you want to final submit?',icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
    }).then((result) => {/* Read more about isConfirmed, isDenied below */
      if (result.isConfirmed) { 
        $('#action_typepdf').val('final');
        $('form#myFormpdf').submit();
      }
    })
  });

  $('#savepdf').on('click',function(){
    $('#action_typepdf').val('save');
    $('form#myFormpdf').submit();
  });



  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="academicStructureModal"] .modal-title').html(title);
        $('.modal[data-id="academicStructureModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="academicStructureModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="academicStructureModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="academicStructureModal"]').modal('hide');
        } else {
          $('.modal[data-id="academicStructureModal"] form').attr('action',data.action)
          $('.modal[data-id="academicStructureModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="academicStructureModal"] .modal-body').html(data.html);
          $('.modal[data-id="academicStructureModal"]').modal('show');
          loadModalSelect2();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })
  var verticalExample = document.getElementById('vertical-example');
  if (verticalExample) {
    new PerfectScrollbar(verticalExample, {
      wheelPropagation: false
    });
  }
</script>
@endsection