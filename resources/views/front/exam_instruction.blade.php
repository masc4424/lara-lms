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
						<div class="exam-information text-center text-uppercase">
							<p><strong>{{$exam_info['name']}}</strong></p>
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
						<a href="{{$exam_session['route_exam']}}" class="btn btn-custom-primary btn-question-action mr-1"><i class="fa fa-sign-out fa-rotate-180 mr-1"></i> {{ __('frontstaticword.LeaveExam') }}</a>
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
<div class="d-none" id ="zoom_exam_div"></div>
<script>
	var examId = @json($exam_id);
var getExamMeetingDetails = "{{route('myexams.meet')}}",
    zoomPage = "{{route('myexams.showProcMeeting')}}",
    clearZoomSession = "{{route('myexams.clearsession')}}";
</script>
@include('theme.scripts')
<script>
$(document).ready(function() {
    // Auto-load Zoom meeting when page loads
    loadZoomMeeting();
    
    function loadZoomMeeting() {
        $.ajax({
            url: getExamMeetingDetails,
            type: "GET",
            data: { examination_id: examId },
            success: function(response) {
                console.log("Meeting details stored in session");
                
                // Load the Zoom page inside the container div
                $('#zoom_exam_div').html('<iframe src="' + zoomPage + '" width="100%" height="100%" frameborder="0" style="min-height: 400px;"></iframe>');
                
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
                
                // Show error message in the zoom container
                $('#zoom_exam_div').html(
                    '<div class="alert alert-warning text-center p-4">' +
                    '<i class="fa fa-exclamation-triangle fa-2x mb-2"></i>' +
                    '<p><strong>Unable to connect to proctoring session</strong></p>' +
                    '<p>Please contact your administrator if this issue persists.</p>' +
                    '<button class="btn btn-primary btn-sm" onclick="loadZoomMeeting()">Retry Connection</button>' +
                    '</div>'
                );
            }
        });
    }
    
    // Make loadZoomMeeting available globally for retry button
    window.loadZoomMeeting = loadZoomMeeting;
});

// Handle form submission for starting exam
$(document).on('submit', '.process-examination', function(e) {
    // Let the form submit normally - Zoom is already loaded
    console.log("Starting exam...");
});
</script>
@include('theme.bottom')