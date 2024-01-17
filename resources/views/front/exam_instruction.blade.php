@section('title', 'Exam Instruction')
@include('theme.head')

<section class="exam-instruction pb-3" id="exam_instruction">
	<div class="bg-white">
		<div class="card">
			<div class="card-header bg-white">
				<div class="row">
					<div class="col-md-3">
						<div class="logo">
							@php
							$setting = App\Setting::first();
							@endphp
							@if(Auth::user()->role=='admin')
							<a href="{{ route('exam_setup') }}">
							@else
							<a href="{{ route('myexams.show') }}">
							@endif
							<img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
							</a>
						</div>
					</div>
					<div class="col-md-6 mt-2">
						<div class="exam-information text-center text-uppercase">
							<p><strong>{{$exam_session['exam_name']}}</strong></p>
						</div>
					</div>
					<div class="col-md-3 mt-3 mt-md-0 text-md-right text-sm-center">
						<div class="student-information">
							<p>
								@if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && @file_get_contents('images/user_img/'.Auth::user()['user_img']))
									<img src="{{ url('/images/user_img/'.Auth::User()->user_img) }}" class="circle" alt="">
								@else
										<img src="{{ asset('images/default/user.jpg')}}"  class="circle" alt="">
								@endif
								<span class="ml-2">{{Auth::user()->fname}} {{Auth::user()->lname}}</span>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="card-header bg-primary text-white text-center text-uppercase">
				Exam Instructions
			</div>
			<div class="card-body">
				<div class="exam_instruction_container card-text">
					@include('front.AIS_exam_instruction_popup', [$exam_session])
				</div>
				<div class="exam-action-btn fixed-footer-button-group mt-3 bg-default">
					<div class="row">
						<div class="col-md-9 col-sm-12">
							@if(Auth::user()->role=='admin')
							<a href="{{ route('exam_setup') }}" class="btn btn-custom-primary btn-question-action mr-1"><i class="fa fa-sign-out fa-rotate-180 mr-1"></i> {{ __('frontstaticword.LeaveExam') }}</a>
							@else
							<a href="{{ route('myexams.show') }}" class="btn btn-custom-primary btn-question-action mr-1"><i class="fa fa-sign-out fa-rotate-180 mr-1"></i> {{ __('frontstaticword.LeaveExam') }}</a>
							@endif
						</div>
						<div class="col-md-3 text-md-right">
							<form class="process-examination" name="process_examination" method="post" action="{{Route('myexams.processing')}}">
								{{ csrf_field() }}
								<button type="submit" name="processed_examination" class="btn btn-primary btn-question-action" title="search">Start Exam <i class="fa fa-chevron-right ml-2"></i></button>
							</form>
						</div>
					</div>
				</div> 
			</div>
		</div>
	</div>
</section>

<div class="clearfix"></div>
@include('theme.scripts')
@include('theme.bottom')