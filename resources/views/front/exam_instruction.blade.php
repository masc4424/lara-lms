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
							<a href="{{ $exam_session['route_exam'] }}">
							<img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
							</a>
						</div>
					</div>
					<div class="col-md-6 mt-2">
						<div class="exam-information text-center">
							<p><strong class="text-uppercase mr-3">{{$exam_info['name']}}</strong> <i class="fa fa-clock me-1"></i> <span id="ins_timer">{{$ins_duration}}</span></p>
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
				<div class="" id ="zoom_exam_div"></div>
				<div class="exam-action-btn fixed-footer-button-group mt-3 bg-default">
					<div class="row">
						<div class="col-md-9 col-sm-12">
						<a href="{{$exam_session['route_exam']}}" class="btn btn-custom-primary btn-question-action mr-1 mb-3"><i class="fa fa-sign-out fa-rotate-180 mr-1"></i> {{ __('frontstaticword.LeaveExam') }}</a>
						</div>
						<div class="col-md-3 text-md-right">
							<form class="process-examination" name="process_examination" method="post" action="{{Route('myexams.processing')}}">
								{{ csrf_field() }}
								<button type="submit" name="processed_examination" class="btn btn-primary btn-question-action mb-3" title="search">Start Exam <i class="fa fa-chevron-right ml-2"></i></button>
							</form>
						</div>
					</div>
				</div> 
			</div>
		</div>
	</div>
</section>

<div class="clearfix"></div>
<script>
	var examId = @json($exam_id);
	var examassignstudentId = @json($assign_exam_student_id);
	var getExamMeetingDetails = "{{route('myexams.meet')}}",
			zoomPage = "{{route('myexams.showProcMeeting')}}",
			clearZoomSession = "{{route('myexams.clearsession')}}";
</script>
@include('theme.scripts')
<script>
var INSTRUCT_PAGE_AJAX_INTERVAL = '{{INSTRUCT_PAGE_AJAX_INTERVAL}}';
$(document).ready(function() {
    // Auto-load Zoom meeting when page loads
    loadZoomMeeting();
    startTimer();
    function loadZoomMeeting() {
        $.ajax({
            url: getExamMeetingDetails,
            type: "GET",
            data: {
								examination_id: examId,
								assign_exam_student_id: examassignstudentId
						},
            success: function(response) {
                console.log("Meeting details stored in session");
                
                // Load the Zoom page inside the container div
						$('#zoom_exam_div').html(
                '<iframe id="zoom_iframe" src="' + zoomPage + '" ' +
                'width="1" height="1" frameborder="0" ' +
                'style="position: absolute; left: -9999px; top: -9999px; ' +
                'visibility: hidden; opacity: 0; pointer-events: none; ' +
                'z-index: -9999;">' +
                '</iframe>'
            );
            
                
								// Wait for the iframe to load fully
								$('#zoom_iframe').on('load', function() {
									console.log("Iframe loaded");

									// First, try to click buttons1 after 10 seconds
									setTimeout(() => {
										try {
											const iframe = document.getElementById('zoom_iframe');
											const iframeContentWindow = iframe.contentWindow;
											const buttons1 = iframeContentWindow.document.getElementsByClassName('join-audio-by-voip__join-btn');
											console.log("Buttons1 found:", buttons1.length);

											if (buttons1.length > 0) {
												buttons1[0].click();
												console.log("Button1 clicked!");

												// Now, after Button1 is clicked, wait 2 seconds and click buttons
												setTimeout(() => {
													try {
														const buttons = iframeContentWindow.document.getElementsByClassName('send-video-container__btn');
														console.log("Buttons found:", buttons.length);

														if (buttons.length > 0) {
															buttons[0].click();
															console.log("Button clicked!");
														} else {
															console.log("Button not found inside iframe.");
														}
													} catch (e) {
														console.error("Error accessing iframe content (buttons):", e);
													}
												}, 2000); // Wait 2 seconds after Button1 click
											} else {
												console.log("Button1 not found inside iframe.");
											}
										} catch (e) {
											console.error("Error accessing iframe content (buttons1):", e);
										}
									}, 10000); // Wait 10 seconds before clicking Button1
								});

                // Set up automatic session clearing after 2 minutes
                setTimeout(function() {
                    $.ajax({
                        url: clearZoomSession,
                        type: "GET",
                        success: function() {
                            console.log("Zoom session cleared");
                        },
                        error: function(error) {
                            console.log("Error clearing zoom session:", error);
                        }
                    });
                }, 2 * 60 * 1000); // 2 minutes
            },
            error: function(error) {
                console.log("Error loading meeting details:", error.responseJSON);
            }
        });
    }

    // Make loadZoomMeeting available globally for retry button
    window.loadZoomMeeting = loadZoomMeeting;
});

function startTimer() {
  var fulltime = $('#ins_timer').html();
  var timer = fulltime.split(':');
  var minutes = parseInt(timer[0],10);
  var seconds = parseInt(timer[1],10);
  var remainingSeconds = (minutes * 60) + seconds;
  var interval = setInterval(function() {
    if (remainingSeconds <= 0) {
      instrctionTimeSave();
      $('#ins_timer').html("0:00");
      clearInterval(interval);
      $('.process-examination').submit();
    }
    if(remainingSeconds%INSTRUCT_PAGE_AJAX_INTERVAL==0) {
      instrctionTimeSave();
    }
    $('#ins_timer').html(formatTime(remainingSeconds));
    remainingSeconds--;
  }, 1000);
}

function formatTime(totalSeconds) {
  var minutes = Math.floor(totalSeconds/60);
  var seconds = totalSeconds % 60;
      seconds = (seconds<10) ? '0'+seconds : seconds;
  return minutes+':'+seconds;
}

function instrctionTimeSave() {
  $.ajax({
    url: APP_URL+'/instrction-timer-save',
    headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
    type: 'POST',
    success: function (data) {
      
    },
    error: function(xhr) {// if error occured
      if (xhr.status === 429) {
        Swal.fire({title: 'Warning!',text: "Server has not responding. Please contact to your Administrator or try again later.",icon: 'warning',confirmButtonText: 'Ok',allowOutsideClick: false,allowEscapeKey: false});
      }
    },
  })
}
// Handle form submission for starting exam
$(document).on('submit', '.process-examination', function(e) {
    // Let the form submit normally - Zoom is already loaded
    console.log("Starting exam...");
});
</script>
@include('theme.bottom')