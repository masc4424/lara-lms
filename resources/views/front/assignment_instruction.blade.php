@section('title', 'Exam Instruction')
@include('theme.head')
<style type="text/css">
.form-check-input, .form-check-label {
    cursor: pointer;
    display: flex;
}
.exam_question_container .card-text {
    border-top: 0;
    padding: 0rem 0rem;
}
.exam-card-body .exam-question-overview-section .overview-toggle-btn {
  height: 72px !important;
}
.exam-instruction .logo .img-fluid {
    width: 99px;
    height: 51px;
}
.border-end {
    border-right: 1px solid #dbdade !important;
}
.badge.bg-label-danger {
  background-color: #fce5e6 !important;
  color: #ea5455 !important;
  padding: 9px 10px;
}
.upload-btn-wrapper {
    margin-top: 0px;
    position: relative;
    right: 0;
    cursor: pointer;
}

.title{
  line-height: 16px !important;
}
</style>
<section class="exam-instruction pb-3" id="exam_instruction"  data-duration="{{$exam_session['duration']}}">
	<div class="bg-white">
		<div class="card">
			<div class="card-header bg-white">
      <div class="row">
					<div class="col-md-3">
						<div class="logo">
							@php
							$setting = App\Setting::first();
							@endphp
							<!-- <a href="{{ $exam_session['route_exam'] }}"> -->
							<img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
							<!-- </a> -->
						</div>
					</div>
					<div class="col-md-7 mt-2">
						<div class="exam-information">
              <div class="row gy-4 gy-sm-1">
                <div class="col-md-8">
                  <div class="row">
                    <div class="col-md-6 border-end pr-2">
                      <h5 class="mb-2">{{$exam_info['name']}}</h5>
                      <p class="fw-medium mb-0 text-secondary title">{{$exam_config_details->title}}</p>
                    </div>
                    <div class="col-md-3 border-end pr-2 pl-2">
                      <h5 class="mb-2">{{(int)$exam_config_details->total_marks}}</h5>
                      <p class="fw-medium mb-0 text-secondary">Total Marks</p>
                    </div>
                    <div class="col-md-3 pl-2">
                      <span class="badge bg-label-danger" id="full_timer">Expiring in <span id="timer"></span></span>
                    </div>
                  </div>
                  <hr class="d-none d-sm-block d-lg-none me-4">
                </div>
              </div>
						</div>
					</div>
					<div class="col-md-2 mt-3 mt-md-0 text-md-right text-sm-center">
						<div class="student-information">
							<p>
								@if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && App\Helpers\ImageHelper::file_exists_check('profile_img/'.Auth::user()['user_img']))
									<!-- <img src="{{ url('/images/user_img/'.Auth::User()->user_img) }}" class="circle" alt=""> -->
                  <img src='{{App\Helpers\ImageHelper::file_get_path('profile_img/'.Auth::user()['user_img'])}}' alt class="circle" />
								@else
										<!-- <img src="{{ asset('images/default/user.jpg')}}"  class="circle" alt=""> -->
                    <img src='{{ Avatar::create(Auth::User()["short_name"])->toBase64() }}' alt class="circle" />
								@endif
								<span class="ml-2">{{Auth::user()->fname}} {{Auth::user()->lname}}</span>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body">
				<div class="exam_instruction_container card-text" style="height:377px">
					@include('front.assignment_instruction_popup', [$exam_session])
				</div>
				<div class="exam-action-btn fixed-footer-button-group mt-3 bg-default">
					<div class="row pb-2">
						<div class="col-md-9 col-sm-12">
						<a href="{{$exam_session['route_exam']}}" class="btn btn-custom-primary btn-question-action-4 mr-1"><i class="fa fa-sign-out fa-rotate-180 mr-1"></i> Leave Assignment</a>
						</div>
						<div class="col-md-3 text-md-right">
							<form class="process-examination" name="process_examination" method="post" action="{{Route('myexams.processing')}}">
								{{ csrf_field() }}
								<button type="submit" name="processed_examination" class="btn btn-primary btn-question-action-4" title="search">Start Assignment <i class="fa fa-chevron-right ml-2"></i></button>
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
<script>
  function startTimer() {
    var fulltime = $('#exam_instruction').data('duration')
    var timer = fulltime.split(':');
    var minutes = parseInt(timer[0],10);
    var seconds = parseInt(timer[1],10);
    var remainingSeconds = (minutes * 60) + seconds;
    document.getElementById('timer').innerText = formatTime(remainingSeconds);
  }

  function formatTime(totalSeconds) {
    const days = Math.floor(totalSeconds / (24 * 3600));
    const hours = Math.floor((totalSeconds % (24 * 3600)) / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const seconds = totalSeconds % 60;
    return `${days}d ${hours}h ${minutes}m ${seconds}s`;
  }

  $(document).ready(function() {
    startTimer();
  })
</script>
@include('theme.bottom')