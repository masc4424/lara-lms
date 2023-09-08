@extends('theme.master')
@section('title', 'My Exams')
@section('content')

@include('admin.message')

<!-- about-home start -->
<section id="wishlist-home" class="wishlist-home-main-block">
	<div class="container">
		<h1 class="wishlist-home-heading text-white">{{ __('frontstaticword.Exams') }}</h1>
	</div>
</section> 
<!-- about-home end -->

<section id="myexam-block" class="myexam-main-block mt-3">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<div class="input-group mb-3">
					<input type="text" class="form-control" placeholder="Search here...">
					<div class="input-group-append">
						<button class="btn btn-outline-secondary" type="button"><i class="fa fa-search pd-0"></i></button>
					</div>
				</div>
			</div>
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
						<h5 class="card-title"> {{$exam->name}}</h5>
						<p class="card-text"><strong>Course - </strong>{{$exam->title}}</p>
						<p class="card-text">{{ date('d M Y h:iA', strtotime($exam->start_time)) }} - {{ date('d M Y h:iA', strtotime($exam->end_at)) }}</p>
						<p class="card-text">
							<div class="progress-percentage pull-right">0%</div>
							<div class="clearfix"></div>
							<div class="progress">
								<div class="progress-bar bg-warning" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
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
						@endif
					</div>
				</div>
			</div>
			@endforeach
		</div>
	</div>
</section>
@endsection