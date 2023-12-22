@extends("admin/layouts.master")
@section('title','Question')
@section("body")

@section('stylesheets')




<link rel="stylesheet" href="{{ url('admin/css/jquery.datetimepicker.css') }}">
<style type="text/css">
.more-12 {display: none;}
.d-flex { display: flex; }
table.dataTable.nowrap th, table.dataTable.nowrap td {
    word-break: break-all;
}
.datatableBtn {
  float:right
}
table.dataTable thead>tr>th {
    background: #2098D1;
    color: #fff !important;
}
div.dataTables_wrapper div.dataTables_filter label {
   margin-top: 0px;
   margin-right:10px
}
div.dataTables_wrapper div.dataTables_filter label input {
  height: 32px;
  padding: 0px 10px;
}
div.dataTables_wrapper div.dataTables_filter .create-btn {
  float:right;
}
.dataTables_empty .create-btn .btn{
  float:none;
}
.text-wrap{
    white-space:normal;
}
</style>

@endsection

<?php
use Carbon\Carbon;
?>



<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.Dashboard') }} {{ __('adminstaticword.Teacher') }}
        
    </h3>

    <ol class="breadcrumb">
      <li><a href="/"><i class="fa fa-dashboard"></i> {{ __('adminstaticword.Home') }}</a></li>
      
    </ol>
  </section>
  <div class="box-body">
    @if($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif
  </div>    
</div>

<section class="content teacher-dashboard">
  <!-- Main row -->
  <div class="row">
    <div class="col-sm-12">
    @include('admin.message')
      <div class="box box-solid">
        <div class="box-body">
          <div class="vertical-tabs">
            <ul class="nav nav-tabs mb-2 text-center" role="tablist">
              <li class="nav-item active">
                <a class="nav-link" data-toggle="tab" href="#alloted_list" role="tab" aria-controls="alloted_list" data-exam-type="a">Alloted Papers - {{$alloted_papers}}</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#completed_list" role="tab" aria-controls="completed_list" data-exam-type="c">Completed Papers - {{$complete_papers}}</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#pending_list" role="tab" aria-controls="pending_list" data-exam-type="p">Pending Papers - {{$not_complete_papers}}</a>
              </li>
            </ul>
            <div class="tab-content">

              <div class="tab-pane active" id="alloted_list" role="tabpanel">
                <div class="sv-tab-panel">

                  <div class="row mb-3">
                    <div class="col-md-12"><h4>NOTE : Please provide the following details in order to see which exam are assigned to you</h4></div>
                  </div>

                  <div class="box box-primary collapsed-box">
                    <div class="box-header ">
                      <h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
                      <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                      <form id="exam_a" name="examination_list">
                      <input type="hidden" name="exam_type" value="a">
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label>Course</label>
                            <select class="form-control js-example-basic-single select2" name="course" style="width: 100%;">
                              <option value="">Select a course</option>
                              @foreach($course_list as $course)
                              <option value="{{$course->id}}">{{$course->title}}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label>Exam</label>
                            <select class="form-control js-example-basic-single select2" name="subjective_exam" style="width: 100%;">
                              <option value="">Select the subjective exam</option>
                              @foreach($examination_list as $value)
                              <option value="{{$value->examination_id}}">{{$value->name}}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label>Status</label>
                            <select class="form-control js-example-basic-single select2" name="exam_status" style="width: 100%;">
                              <option value="">Choose the status of the exam</option>
                              <option value="1">Pending</option>
                              <option value="2">Completed</option>
                              <option value="3">Not Attempted by the Student</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="row">
                            <div class="col-xs-6">
                              <div class="form-group">
                                <label>Exam Start Date</label>
                                <div class="input-group date">
                                  <div class="input-group-addon">
                                      <i class="fa fa-calendar"></i>
                                  </div>
                                  <input name="exam_start_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Date') }}"/>
                                </div>
                              </div>
                            </div>
                            <div class="col-xs-6">
                              <div class="form-group">
                                <label>Exam Expiry Date</label>
                                <div class="input-group date">
                                  <div class="input-group-addon">
                                      <i class="fa fa-calendar"></i>
                                  </div>
                                  <input name="exam_expiry_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Expiry') }} {{ __('adminstaticword.Date') }}"/>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      </form>
                      
                    </div>
                    <!-- /.box-Body -->
                    <div class="box-footer">
                      <div class="pull-right">
                        <button value="search" name="search" type="search" class="btn btn-primary" id="search" >Search</button>

                        &nbsp;

                        <a href="{{route('teacher.dashboard')}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
                      </div>


                     
                    </div>
                  </div>

                  <div class="box box-primary" >
                    <div class="box-body">
                      <div class="table-responsive">
                        <table id="examTable_a" class="table table-bordered table-striped table-responsive display nowrap" width="100%">
                          <thead>
                            <tr>
                              <th>Exam Name</th>
                              
                              <th>Student Name</th>
                              <th>Deadline</th>
                              <th>Status</th>
                              <th>Actions</th> 
                            </tr>
                          </thead>
                          <tbody>       
                          </tbody>
                        </table>
                      </div>
                      </div>
                    <!-- /.box-body -->
                  </div>
                </div>
              </div>

              <div class="tab-pane" id="completed_list" role="tabpanel">
                <div class="sv-tab-panel">
                  <div class="row mb-3">
                    <div class="col-md-12"><h4>NOTE : Please provide the following details in order to see which exam are completed by you</h4></div>
                  </div>
                  <div class="box box-primary collapsed-box">
                    <div class="box-header ">
                      <h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
                      <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                      <form id="exam_c" name="examination_list">
                      <input type="hidden" name="exam_type" value="c">
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label>Course</label>
                            <select class="form-control js-example-basic-single select2" name="course" style="width: 100%;">
                              <option value="">Select a course</option>
                              @foreach($course_list as $course)
                              <option value="{{$course->id}}">{{$course->title}}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label>Exam</label>
                            <select class="form-control js-example-basic-single select2" name="subjective_exam" style="width: 100%;">
                              <option value="">Select the subjective exam</option>
                              @foreach($examination_list as $value)
                              <option value="{{$value->examination_id}}">{{$value->name}}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-sm-6">
                          <div class="form-group">
                            <label>Status</label>
                            <select class="form-control js-example-basic-single select2" name="exam_status" style="width: 100%;">
                              <option value="">Choose the status of the exam</option>
                              <option value="1">Pending</option>
                              <option value="2">Completed</option>
                              <option value="3">Not Attempted by the</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <div class="row">
                            <div class="col-xs-6">
                              <div class="form-group">
                                <label>Exam Start Date</label>
                                <div class="input-group date">
                                  <div class="input-group-addon">
                                      <i class="fa fa-calendar"></i>
                                  </div>
                                  <input name="exam_start_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Date') }}"/>
                                </div>
                              </div>
                            </div>
                            <div class="col-xs-6">
                              <div class="form-group">
                                <label>Exam Expiry Date</label>
                                <div class="input-group date">
                                  <div class="input-group-addon">
                                      <i class="fa fa-calendar"></i>
                                  </div>
                                  <input name="exam_expiry_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Expiry') }} {{ __('adminstaticword.Date') }}"/>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      </form>
                      
                    </div>
                    <!-- /.box-Body -->
                    <div class="box-footer">
                      <div class="pull-right">
                        <button value="search" name="search" type="search" class="btn btn-primary" id="search" >Search</button>

                        &nbsp;

                        <a href="{{route('teacher.dashboard')}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
                      </div>


                     
                    </div>
                  </div>
                  <div class="box box-primary" >
                    <div class="box-body">
                      <div class="table-responsive">
                        <table id="examTable_c" class="table table-bordered table-striped table-responsive display nowrap" width="100%">
                          <thead>
                            <tr>
                              <th>Exam Name</th>
                              
                              <th>Student Name</th>
                              <th>Deadline</th>
                              <th>Status</th>
                              <th>Actions</th> 
                            </tr>
                          </thead>
                          <tbody>       
                          </tbody>
                        </table>
                      </div>
                      </div>
                    <!-- /.box-body -->
                  </div>
                </div>
              </div>

              <div class="tab-pane" id="pending_list" role="tabpanel">
                <div class="sv-tab-panel">

                  <div class="row mb-3">
                    <div class="col-md-12"><h4>NOTE : Please provide the following details in order to see which exam are pending for you</h4></div>
                  </div>

                  <div class="box box-primary collapsed-box">
                    <div class="box-header ">
                      <h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
                      <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
                      </div>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                      
                      <form id="exam_p" name="examination_list">

                        <input type="hidden" name="exam_type" value="p">
                        <div class="row">
                          <div class="col-sm-6">
                            <div class="form-group">
                              <label>Course</label>
                              <select class="form-control js-example-basic-single select2" name="course" style="width: 100%;">
                                <option value="">Select a course</option>
                                @foreach($course_list as $course)
                                <option value="{{$course->id}}">{{$course->title}}</option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-6">
                            <div class="form-group">
                              <label>Exam</label>
                              <select class="form-control js-example-basic-single select2" name="subjective_exam" style="width: 100%;">
                                <option value="">Select the subjective exam</option>
                                @foreach($examination_list as $value)
                                <option value="{{$value->examination_id}}">{{$value->name}}</option>
                                @endforeach
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-sm-6">
                            <div class="form-group">
                              <label>Status</label>
                              <select class="form-control js-example-basic-single select2" name="exam_status" style="width: 100%;">
                                <option value="">Choose the status of the exam</option>
                                <option value="1">Pending</option>
                                <option value="2">Completed</option>
                                <option value="3">Not Attempted by the</option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-6">
                            <div class="row">
                              <div class="col-xs-6">
                                <div class="form-group">
                                  <label>Exam Start Date</label>
                                  <div class="input-group date">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input name="exam_start_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Date') }}"/>
                                  </div>
                                </div>
                              </div>
                              <div class="col-xs-6">
                                <div class="form-group">
                                  <label>Exam Expiry Date</label>
                                  <div class="input-group date">
                                    <div class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </div>
                                    <input name="exam_expiry_date" type="text" class="form-control datetimepicker" placeholder="{{ __('adminstaticword.Expiry') }} {{ __('adminstaticword.Date') }}"/>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>


                      
                    </div>
                    <!-- /.box-Body -->
                    <div class="box-footer">
                      <div class="pull-right">
                        <button value="search" name="search" type="search" class="btn btn-primary" id="search" >Search</button>

                        &nbsp;

                        <a href="{{route('teacher.dashboard')}}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
                      </div>


                     
                    </div>
                  </div>
                  <div class="box box-primary" >
                    <div class="box-body">
                      <div class="table-responsive">
                        <table id="examTable_p" class="table table-bordered table-striped table-responsive display nowrap" width="100%">
                          <thead>
                            <tr>
                              <th>Exam Name</th>
                             
                              <th>Student Name</th>
                              <th>Deadline</th>
                              <th>Status</th>
                              <th>Actions</th> 
                            </tr>
                          </thead>
                          <tbody>       
                          </tbody>
                        </table>
                      </div>
                      </div>
                    <!-- /.box-body -->
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Modal -->
<div class="modal fade" id="MarkReviewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title" id="exampleModalLabel">Schedule Exam</h4>
        </div>
      <form id="exam_schedule_form" method="post" action="{{ route('exam_setup.scheduleExam') }}">
        {{csrf_field()}} 
        <input name="examination_id" type="hidden">
        <div class="modal-body">
          <div class="row">
            <div class="col-md-6"> 
              <label for="role">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.From') }}: <sup class="redstar">*</sup></label>
              <input type="text"  name="start_time" class="form-control datetimepicker" placeholder="" required>
            </div>
            <div class="col-md-6"> 
              <label for="role">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.To') }}: <sup class="redstar">*</sup></label>
              <input type="text"  name="end_at" class="form-control datetimepicker" placeholder="" required>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-question-action" data-dismiss="modal"><i class="fa fa-close mr-1"></i> {{ __('frontstaticword.close') }}</button>
          <button type="submit" class="btn btn-primary btn-question-action" name="schedule_now" value="schedule_now"><i class="fa fa-floppy-o mr-1"></i> Schedule</button>
        </div>
      </form>
      </div>
  </div>
</div>

@endsection
@section('scripts')
<script src="{{ url('admin/js/jquery.datetimepicker.full.js') }}"></script>
<script>
var examType = 'a';
var examTypeText = "{!! __('adminstaticword.Alloted') !!}";


$( document ).ready(function() {
  setTimeout( function() {
    initExamLists();
  },1000);
});

$(".datetimepicker").datetimepicker({
  //orientation: "left",
  //autoclose: true,
  format: 'd-m-Y H:i',
});

$('#examDataTable').on('click','.myBtn',function(){
  var ths = $(this);
  var dots = ths.closest('tr').find('.dots');
  var moreText = ths.closest('tr').find('.more-12');
  var dots_val = dots.css('display');
  //console.log(dots_val); 
  if (dots.css('display') === "inline") {
    dots.css('display',"none");
    ths.text("Read less");
    moreText.css('display',"inline");
    //moreText.style.display = "none";
  } else {
    //dots.css('display') = "none";
    dots.css('display',"inline");
    ths.text("Read more");
    moreText.css('display',"none");
    //moreText.style.display = "inline";
  }
});

//On change subject group
$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
  examType = $(e.target).attr("data-exam-type") // activated tab
  if(examType == 'a') {
    examTypeText = "{!! __('adminstaticword.Alloted') !!}";
   
  }
  else if(examType == 'c') {
    examTypeText = "{!! __('adminstaticword.Completed') !!}";
    
  }
  else if(examType == 'p') {
    examTypeText = "{!! __('adminstaticword.Pending') !!}";
  
  }
  initExamLists();
});


function initExamLists()
{
  if ($.fn.DataTable.isDataTable('#examTable_'+examType)) {
    $('#examTable_'+examType).DataTable().clear().destroy();
  }
  var examTable = $('#examTable_'+examType);
  var params = $("#exam_"+examType).serialize();
  examTable.removeAttr('width').DataTable({
    scrollX:        true,
    paging      : true,
    searching   : true,
    processing: true,
    serverSide: true,
    bFilter: false,
    order: [[ {{ $order }}, "desc" ]],
    ajax : '{!! $dt_ajax_url !!}?'+params,
    language: {
      emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No "+examTypeText+" Papers Yet !</p><center></center>"
    },
    columnDefs: [
      {
        render: function (data, type, full, meta) {
          return "<div class='text-wrap'>" + data + "</div>";
        },
        targets: 0
      },
      {
        orderable: false, targets: 1
      }
    ],
    columns: [
      { "width": "35%", "orderData": 1 },
      { "width": "15%", "orderData": 2 },
      { "width": "10%", "orderData": 3 },
      { "width": "20%", "orderData": 4 },
      { "width": "20%" },

 
    ],
    fnDrawCallback: function (oSettings) {
     
    }
  });
}

$(document).on("click",".schedule-now", function() {
  var examinationId = $(this).attr('data-examination-id');
  $('input[name="examination_id"]').val(examinationId);
  $("#MarkReviewModal").modal();
});




</script>

@endsection  



  

