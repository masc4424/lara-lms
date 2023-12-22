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
.dataTables_filter label {
   display: none;
}
.text-wrap{
    white-space:normal;
}
</style>

@endsection

<?php
use Carbon\Carbon;
?>


<section class="content-header">
  <h1>
    {{ __('adminstaticword.Examination') }}
    <small>{{ $project_title }}</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.Examination') }}</li>
  </ol>
</section>

<section class="content teacher-dashboard">
	<!-- Main row -->
  <div class="row">
    <div class="col-sm-12">
		@include('admin.message')
		@if($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif
      	<div class="box box-primary">
	        <div class="box-body">
	          	<div class="vertical-tabs">
	          		@php
	          		if(!isset($count_details[0]))
	          		{
	          			$count_details[0] = 0;
	          		}
	          		if(!isset($count_details[1]))
	          		{
	          			$count_details[1] = 0;
	          		}
	          		if(!isset($count_details[2]))
	          		{
	          			$count_details[2] = 0;
	          		}
	          		
	          		@endphp
		            <ul class="nav nav-tabs mb-2 text-center" id="nav-tab" role="tablist">
		              <li class="nav-item active">
		                <a class="nav-link" data-toggle="tab" href="#examination_list" role="tab" aria-controls="examination_list" data-exam-type="e">{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Exam') }} - {{$count_details[0] ? $count_details[0]->count_details : $count_details[0]}}</a>
		              </li>
		              <li class="nav-item">
		                <a class="nav-link" data-toggle="tab" href="#quiz_list" role="tab" aria-controls="quiz_list" data-exam-type="q">{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Quizzes') }} - {{$count_details[1] ? $count_details[1]->count_details : $count_details[1]}}</a>
		              </li>
		              <li class="nav-item">
		                <a class="nav-link" data-toggle="tab" href="#assignment_list" role="tab" aria-controls="assignment_list" data-exam-type="a">{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Assignments') }} - {{$count_details[2] ? $count_details[2]->count_details : $count_details[2]}}</a>
		              </li>
		            </ul>
		            <div class="tab-content">
			          	<div class="tab-pane active" id="examination_list" role="tabpanel">
			                <div class="sv-tab-panel">
								<div class="form-group input-group">
									<input class="form-control master-search" type="text" id="e_search" placeholder="Search Exam">
									<span class="input-group-btn">
									<button type="button" class="btn btn-primary e_search_btn"><i class="fa fa-search"></i></button>
									</span>
								</div>
								<div class="box box-custom collapsed-box">
									<div class="box-header ">
										<h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
										<div class="box-tools pull-right">
											<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-chevron-down"></i></button>
										</div>
									</div>
				  					<!-- /.box-header -->
				  					<div class="box-body">
										<form id="exam_e" name="examination_list">
											<input type="hidden" name="exam_type" value="e">
											<div class="row">
												<div class="col-md-6">
													<div class="form-group">
														<label for="role">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.From') }}: </label>
														<div class="input-group date">
															<div class="input-group-addon">
																<i class="fa fa-calendar"></i>
															</div>
															<input name="start_time" id="start_time" type="text" class="form-control datetimepicker" placeholder=""/>
														</div>
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group"> 
														<label for="role">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.To') }}: </label>
														<div class="input-group date">
															<div class="input-group-addon">
																<i class="fa fa-calendar"></i>
															</div>
															<input name="end_time" id="end_time" type="text" class="form-control datetimepicker" placeholder=""/>
														</div>
													</div>
												</div>

												<div class="col-md-6">
													<div class="form-group"> 
														<label for="role">{{ __('adminstaticword.Course') }}: </label>
														<select class="form-control js-example-basic-single" name="course" id="course">
															<option value="" selected > 
															{{ __('adminstaticword.Select') }}
															</option>
														</select>
													</div>
												</div>

												<div class="col-md-6">
													<div class="form-group"> 
														<label for="role">{{ __('adminstaticword.Examination') }}: </label>
														<select class="form-control js-example-basic-single" name="examination" id="examination">
															<option value="" selected > 
															{{ __('adminstaticword.Select') }}
															</option>
														</select>
													</div>
												</div>

												<div class="col-md-6">
													<div class="form-group">
														<label for="role"> {{ __('adminstaticword.Status') }}: </label>
														<select class="form-control js-example-basic-single" name="status" id="status">
															<option value="" selected > 
															{{ __('adminstaticword.Select') }}
															</option>
														</select>
													</div>
												</div>
												<div class="col-md-6">
													<div class="form-group"> 
														<label for="role">{{ __('adminstaticword.Teachers') }}: </label>
														<select class="form-control js-example-basic-single" name="teacher" id="teacher">
															<option value="" selected > 
															{{ __('adminstaticword.Select') }}
															</option>
														</select>
													</div>
												</div>
											</div>
										</form>
				  					</div>
									<!-- /.box-Body -->
									<div class="box-footer">
										<center>
										<button value="search" name="search" type="search" class="btn btn-primary" id="search" >Search</button>
										</center> 
									</div>
								</div>
								<div class="box box-custom" >
									<div class="box-body">
										<div class="table-responsive">
				        					<table id="examTable_e" class="table table-bordered table-striped table-responsive display nowrap" width="100%">
												<thead>
													<tr>
														<th>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Name') }}</th>
														<th>{{ __('adminstaticword.Status') }}</th>
														<th>{{ __('adminstaticword.Duration') }} </th>
														<th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Assigned') }}</th>
														<th>{{ __('adminstaticword.Schedule') }}</th>
														<th>{{ __('adminstaticword.Teachers') }} {{ __('adminstaticword.Assigned') }}</th>

														<th>{{ __('adminstaticword.Result') }} {{ __('adminstaticword.Process') }}</th>

														<th>{{ __('adminstaticword.Result') }} {{ __('adminstaticword.Publish') }}</th>

														<th >{{ __('adminstaticword.Action') }}</th>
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
			          	<div class="tab-pane" id="quiz_list" role="tabpanel">
						  	<div class="form-group input-group">
								<input class="form-control master-search" type="text" id="q_search" placeholder="Search Quiz">
								<span class="input-group-btn">
								<button type="button" class="btn btn-primary q_search_btn"><i class="fa fa-search"></i></button>
								</span>
							</div>
							<div class="sv-tab-panel">
								<div class="box box-primary collapsed-box">
									<div class="box-header ">
										<h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
										<div class="box-tools pull-right">
											<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
										</div>
									</div>
				  					<!-- /.box-header -->
				  					<div class="box-body">
										<form id="exam_q" name="quiz_list">
											<input type="hidden" name="exam_type" value="q">
											<div class="row">
												<div class="col-md-3">
													<div class="form-group">
														<label for="role">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.From') }}: <sup class="redstar">*</sup></label>
														<div class="input-group date">
															<div class="input-group-addon">
																<i class="fa fa-calendar"></i>
															</div>
															<input name="start_time" type="text" class="form-control datetimepicker" placeholder=""/>
														</div>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group"> 
														<label for="role">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.To') }}: <sup class="redstar">*</sup></label>
														<div class="input-group date">
															<div class="input-group-addon">
																<i class="fa fa-calendar"></i>
															</div>
															<input name="start_time" type="text" class="form-control datetimepicker" placeholder=""/>
														</div>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label for="role"> {{ __('adminstaticword.Status') }}: <sup class="redstar">*</sup></label>
														<select class="form-control js-example-basic-single" name="" id="" required>
															<option value="" selected > 
															{{ __('adminstaticword.Select') }}
															</option>
														</select>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group"> 
														<label for="role">{{ __('adminstaticword.Teachers') }}: <sup class="redstar">*</sup></label>
														<select class="form-control js-example-basic-single" name="" id="" required>
															<option value="" selected > 
															{{ __('adminstaticword.Select') }}
															</option>
														</select>
													</div>
												</div>
											</div>
										</form>
				  					</div>
									<!-- /.box-Body -->
									<div class="box-footer">
										<center>
										<button value="search" name="search" type="search" class="btn btn-primary" id="search" >Search</button>
										</center> 
									</div>
								</div>
								<div class="box box-primary" >
									<div class="box-body">
										<div class="table-responsive">
			        						<table id="examTable_q" class="table table-bordered table-striped table-responsive display nowrap" width="100%">
												<thead>
													<tr>
														<th>{{ __('adminstaticword.Quiz') }} {{ __('adminstaticword.Name') }}</th>
														<th>{{ __('adminstaticword.Status') }}</th>
														<th>{{ __('adminstaticword.Duration') }} </th>
														<th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Assigned') }}</th>
														<th>{{ __('adminstaticword.Schedule') }}</th>
														<th>{{ __('adminstaticword.Teachers') }} {{ __('adminstaticword.Assigned') }}</th>

														<th>{{ __('adminstaticword.Result') }} {{ __('adminstaticword.Process') }}</th>

														<th>{{ __('adminstaticword.Result') }} {{ __('adminstaticword.Publish') }}</th>

														<th >{{ __('adminstaticword.Action') }}</th>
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
			          	<div class="tab-pane" id="assignment_list" role="tabpanel">
						  	<div class="form-group input-group">
								<input class="form-control master-search" type="text" id="a_search" placeholder="Search Assignment">
								<span class="input-group-btn">
								<button type="button" class="btn btn-primary a_search_btn"><i class="fa fa-search"></i></button>
								</span>
							</div>
							<div class="sv-tab-panel">
								<div class="box box-primary collapsed-box">
									<div class="box-header ">
										<h3 class="box-title">{{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }} </h3>
										<div class="box-tools pull-right">
											<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-plus"></i></button>
										</div>
									</div>
				  					<!-- /.box-header -->
				  					<div class="box-body">
										<form id="exam_a" name="quiz_list">
											<input type="hidden" name="exam_type" value="a">
											<div class="row">
												<div class="col-md-3">
													<div class="form-group">
														<label for="role">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.From') }}: <sup class="redstar">*</sup></label>
														<div class="input-group date">
															<div class="input-group-addon">
																<i class="fa fa-calendar"></i>
															</div>
															<input name="start_time" type="text" class="form-control datetimepicker" placeholder=""/>
														</div>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group"> 
														<label for="role">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.To') }}: <sup class="redstar">*</sup></label>
														<div class="input-group date">
															<div class="input-group-addon">
																<i class="fa fa-calendar"></i>
															</div>
															<input name="start_time" type="text" class="form-control datetimepicker" placeholder=""/>
														</div>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label for="role"> {{ __('adminstaticword.Status') }}: <sup class="redstar">*</sup></label>
														<select class="form-control js-example-basic-single" name="" id="" required>
															<option value="" selected > 
															{{ __('adminstaticword.Select') }}
															</option>
														</select>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group"> 
														<label for="role">{{ __('adminstaticword.Teachers') }}: <sup class="redstar">*</sup></label>
														<select class="form-control js-example-basic-single" name="" id="" required>
															<option value="" selected > 
															{{ __('adminstaticword.Select') }}
															</option>
														</select>
													</div>
												</div>
											</div>
										</form>
				  					</div>
									<!-- /.box-Body -->
									<div class="box-footer">
										<center>
										<button value="search" name="search" type="search" class="btn btn-primary" id="search" >Search</button>
										</center> 
									</div>
								</div>
								<div class="box box-primary" >
									<div class="box-body">
										<div class="table-responsive">
			        					<table id="examTable_a" class="table table-bordered table-striped table-responsive display nowrap" width="100%">
											<thead>
												<tr>
													<th>{{ __('adminstaticword.Assignment') }} {{ __('adminstaticword.Name') }}</th>
													<th>{{ __('adminstaticword.Status') }}</th>
													<th>{{ __('adminstaticword.Duration') }} </th>
													<th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Assigned') }}</th>
													<th>{{ __('adminstaticword.Schedule') }}</th>
													<th>{{ __('adminstaticword.Teachers') }} {{ __('adminstaticword.Assigned') }}</th>

													<th>{{ __('adminstaticword.Result') }} {{ __('adminstaticword.Process') }}</th>

													<th>{{ __('adminstaticword.Result') }} {{ __('adminstaticword.Publish') }}</th>

													<th class="text-center">{{ __('adminstaticword.Action') }}</th>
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


<!-- Modal -->
<div class="modal fade" id="PublishResultModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog" role="document">
	    <div class="modal-content">
		    <div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		          <span aria-hidden="true">&times;</span>
		        </button>
		        <h4 class="modal-title" id="exampleModalLabel">Publish Exam</h4>
		    </div>
			<form id="exam_publish_form" method="post" action="{{ route('exam_setup.publishExam') }}">
				{{csrf_field()}} 
				<input name="examination_id" type="hidden">
				<div class="modal-body">
					<div class="row">
						<div class="col-md-6"> 
							<label for="role">{{ __('adminstaticword.PublishTime')}} : <sup class="redstar">*</sup></label>
							<input type="text"  name="publish_time" class="form-control datetimepicker" placeholder="" required>
						</div>
						
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-question-action" data-dismiss="modal"><i class="fa fa-close mr-1"></i> {{ __('frontstaticword.close') }}</button>
					<button type="submit" class="btn btn-primary btn-question-action" name="schedule_now" value="publish_now"><i class="fa fa-floppy-o mr-1"></i> Publish</button>
				</div>
			</form>
	    </div>
	</div>
</div>


@endsection
@section('scripts')
<script src="{{ url('admin/js/jquery.datetimepicker.full.js') }}"></script>
<script>
var examType = localStorage.getItem('examType') ? localStorage.getItem('examType') : 'e';
var examTypeText = localStorage.getItem('examTypeText') ? localStorage.getItem('examTypeText') : "{!! __('adminstaticword.Exam') !!}";
var examTypeButton = localStorage.getItem('examTypeButton') ? localStorage.getItem('examTypeButton') : '{!! $create_exam_btn !!}';

$( document ).ready(function() {
	var activeExamTab = localStorage.getItem('activeExamTab');
	if(activeExamTab){
		'e'==examType ? initExamLists() : $('#nav-tab a[href="'+activeExamTab+'"]').tab('show');
	} else {
		initExamLists();
	}
});

$(".datetimepicker").datetimepicker({
	//orientation: "left",
	//autoclose: true,
	format: 'd-m-Y H:i',
});

// $('#examDataTable').on('click','.myBtn',function(){
//   var ths = $(this);
//   var dots = ths.closest('tr').find('.dots');
//   var moreText = ths.closest('tr').find('.more-12');
//   var dots_val = dots.css('display');
//   //console.log(dots_val); 
//   if (dots.css('display') === "inline") {
//     dots.css('display',"none");
//     ths.text("Read less");
//     moreText.css('display',"inline");
//     //moreText.style.display = "none";
//   } else {
//     //dots.css('display') = "none";
//     dots.css('display',"inline");
//     ths.text("Read more");
//     moreText.css('display',"none");
//     //moreText.style.display = "inline";
//   }
// });

//On change subject group
$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
	examType = $(e.target).attr("data-exam-type") // activated tab
	if(examType == 'e') {
		examTypeText = "{!! __('adminstaticword.Exam') !!}";
		examTypeButton = '{!! $create_exam_btn !!}';
	}
	else if(examType == 'q') {
		examTypeText = "{!! __('adminstaticword.Quiz') !!}";
		examTypeButton = '{!! $create_quiz_btn !!}';
	}
	else if(examType == 'a') {
		examTypeText = "{!! __('adminstaticword.Assignment') !!}";
		examTypeButton = '{!! $create_assignment_btn !!}';
	}
	localStorage.setItem('examType', examType);
	localStorage.setItem('examTypeText', examTypeText);
	localStorage.setItem('examTypeButton', examTypeButton);
	localStorage.setItem('activeExamTab', $(e.target).attr('href'));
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
		scrollX: true,
		paging: true,
		searching: true,
    processing: true,
    serverSide: true,
    bFilter: false,
    order: [[ {{ $order }}, "desc" ]],
		ajax : '{!! $dt_ajax_url !!}?'+params,
		language: {
      emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No "+examTypeText+" created Yet !</p><center>"+examTypeButton+"</center>"
    },
		columnDefs: [
			{
				render: function (data, type, full, meta) {
					return "<div class='text-wrap'>" + data + "</div>";
				},
				targets: 0
			},
			{
				render: function (data, type, full, meta) {
					return "<div class='action-column'>" + data + "</div>";
				},
				orderable: false, targets: 8
			}
		],
		columns: [
			{ "width": "24%", "orderData": 1 },
			{ "width": "9%", "orderData": 2 },
			{ "width": "9%", "orderData": 3 },
			{ "width": "20%", "orderData": 4 },
			{ "width": "9%" },
			{ "width": "9%" },
			{ "width": "5%" },
			{ "width": "15%" },
			{ "width": "15%" },
		],
		fnDrawCallback: function (oSettings) {
			if($("#examTable_"+examType).find('.dataTables_empty').length==0 && $("#examTable_"+examType+"_filter").find('.create-btn').length==0) {
				$("#examTable_"+examType+"_filter").append(examTypeButton);
			}
		}
  });
}

$(document).on("click",".schedule-now", function() {
	var examinationId = $(this).attr('data-examination-id');
	$('input[name="examination_id"]').val(examinationId);
	$("#MarkReviewModal").modal();
});

$("#exam_schedule_form").on("submit", function(e) {
	e.preventDefault();
	$.ajax({
			url: '{!! $exam_schedule_ajax_url !!}',
			method: 'POST',
			data: $("#exam_schedule_form").serialize(),
			dataType:'json',
			success: function (result) {
				initExamLists()
				$("#MarkReviewModal").modal('hide');
				// when call is sucessfull
			},
			error: function (err) {
			// check the err for error details
			}
		}); // ajax call closing
})





/*Publish Result*/

$(document).on("click",".publish-now", function() {
	var examinationId = $(this).attr('data-examination-id');
	$('input[name="examination_id"]').val(examinationId);
	$("#PublishResultModal").modal();
});

$("#exam_publish_form").on("submit", function(e) {
	e.preventDefault();
	$.ajax({
			url: '{!! $exam_publish_ajax_url !!}',
			method: 'POST',
			data: $("#exam_publish_form").serialize(),
			dataType:'json',
			success: function (result) {
				initExamLists()
				$("#PublishResultModal").modal('hide');
				// when call is sucessfull
			},
			error: function (err) {
			// check the err for error details
			}
		}); // ajax call closing
})



</script>

@endsection  



  

