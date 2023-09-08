@extends('admin/layouts.master')
@section('title', 'My Exams')
@section('body')

@include('admin.message')

<section class="content-header">
  <h1>
		{{ __('frontstaticword.Exams') }}
    <small>{{ $project_title }}</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('frontstaticword.Exams') }}</li>
  </ol>
</section>

<section class="content myexam-main-block" id="myexam-block">
	<div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">{{ __('frontstaticword.Exams') }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
					<div class="form-group input-group">
						<input class="form-control master_search" type="text" data-id="#academic_group" placeholder="{{ __('adminstaticword.SearchHere') }}...">
						<span class="input-group-btn">
							<button type="button" class="btn btn-primary academic_group_search_btn"><i class="fa fa-search"></i></button>
						</span>
					</div>
					<div class="row">
						@foreach($student_exams as $exam)
						<div class="col-sm-4">
							<div class="card">
								@if($exam->exam_scheduled_status == 'yet_to_start')
								<div class="exam-status bg-warning">Yet to start</div>
								@elseif($exam->exam_scheduled_status == 'resume_exam')
								<div class="exam-status bg-warning">Already Started</div>
								@elseif($exam->exam_scheduled_status == 'upcoming')
								<div class="exam-status bg-primary">Upcoming</div>
								@elseif($exam->exam_scheduled_status == 'completed')
								<div class="exam-status bg-success">Completed</div>
								@else
								<div class="exam-status bg-danger">Expired</div>
								@endif
								<div class="card-body">
									<p class="card-text"><strong>{{$exam->name}}</strong></p>
									<p class="card-text"><strong>Course - </strong>Class 1 Physics</p>
									<p class="card-text">{{ date('d M Y h:iA', strtotime($exam->start_time)) }} - {{ date('d M Y h:iA', strtotime($exam->end_at)) }}</p>
									<p class="card-text">
										<div class="progress-percentage pull-right">{{ ($exam->exam_scheduled_status == 'completed') ? '100%' : '0%' }}</div>
										<div class="clearfix"></div>
										<div class="progress">
											<div class="progress-bar bg-warning" role="progressbar" style="width: {{ ($exam->exam_scheduled_status == 'completed')? '100%' : '0%' }}" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
										</div>	
									</p>
									@if($exam->exam_scheduled_status == 'yet_to_start')
									<form class="pre-process-examination" name="pre_process_examination" method="post" action="{{Route('myexams.preprocessing',['slug' => str_slug($exam->name),'id' => $exam->examination_id])}}">
										{{ csrf_field() }}
										<button type="submit" name="processed_examination" class="btn btn-primary btn-question-action pull-right" title="START EXAM"><i class="fa fa-play"></i> Start Exam</button>
									</form>
									@elseif($exam->exam_scheduled_status == 'resume_exam')
									<form class="resume-examination" name="resume_examination" method="post" action="{{Route('myexams.resume_exam')}}">
										{{ csrf_field() }}
										<input type="hidden" name="examination_id" value="{{$exam->examination_id}}">
										<button type="submit" name="processed_examination" class="btn btn-primary btn-question-action pull-right" title="Resume EXAM"><i class="fa fa-play"></i> Resume Exam</button>
									</form>
									@elseif($exam->exam_scheduled_status == 'completed')
										@if($exam->result_publish_type == 'i' || (!empty($exam->publish_time) && $current_datetime >= strtotime($exam->publish_time)))
										<a href="{{route('myexams.result',$exam->assign_exam_student_id)}}" class="btn btn-primary btn-question-action pull-right" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
										@else
										<button class="btn btn-default btn-question-action pull-right" title="Not yet published"><i class="fa fa-id-card-o"></i> Not yet published</button>
										@endif
									@else
									<form class="resume-examination" name="resume_examination" method="post">
										{{ csrf_field() }}
										<input type="hidden" name="examination_id" value="{{$exam->examination_id}}">
										<button type="button" name="processed_examination" class="btn btn-primary btn-question-action pull-right" title="START EXAM" disabled="disabled"><i class="fa fa-play"></i> Start Exam</button>
									</form>
									@endif
									<div class="clearfix"></div>
								</div>
							</div>
						</div>
						@endforeach
					</div>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
</section>
@endsection