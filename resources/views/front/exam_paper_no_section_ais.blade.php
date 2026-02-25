@section('title', 'Question Paper')
@include('theme.head')
<style type="text/css">
.form-check-input, .form-check-label {
    cursor: pointer;
    display: flex;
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
.btn.btn-question-action {
    font-size: 12px !important;
}
</style>
@php 
$nagative_marks = $exam_settings->negative_marks; 
$file_path = $all_question_one_file_upload ? App\Helpers\ImageHelper::file_get_path('student_ans_files/' . $all_question_one_file_upload) : null;
@endphp
<section class="exam-instruction pb-3" id="exam_panel" data-exam-route="{{$exam_session['route_exam']}}" data-qnavigation="{{$exam_settings->question_navigation}}" data-exam-id="{{$exam_session['examination_id']}}" data-assign-exam-id="{{$exam_session['assign_exam_student_id']}}" data-exam-type="ns" data-paused="{{$exam_session['is_paused']}}" data-proctoring="{{$exam_session['is_proctoring_exam']}}" data-manual-submit="{{$exam_session['has_manual_submit']}}">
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
                      <p class="fw-medium mb-0 text-secondary">
                        @if (strlen($exam_config_details->title) > 32)
                          {!! \Illuminate\Support\Str::limit($exam_config_details->title, 32, '...') !!}
                        @else
                          {!! $exam_config_details->title !!}
                        @endif 
                      </p>
                    </div>
                    <div class="col-md-3 border-end pr-2 pl-2">
                      <h5 class="mb-2">{{(int)$exam_config_details->total_marks}}</h5>
                      <p class="fw-medium mb-0 text-secondary">Total Marks</p>
                    </div>
                    @if($exam_settings->schedule_type !='nt')
                    <div class="col-md-3 pl-2">
                      <span class="badge bg-label-danger" id="exam_timer_container">Expiring in <span id="exam_timer">{{$exam_session['duration']}}</span></span>
                    </div>
                    @endif
                  </div>
                  <hr class="d-none d-sm-block d-lg-none me-4">
                </div>
                <div class="col-md-4">
                  <div class="upload-btn-wrapper d-flex">
                    @if(isset($exam_config_details->is_fileupload) && $exam_config_details->is_fileupload == 'y')
                      <button type="button" class="btn btn-primary btn-question-action" style="position: relative;left: 32px;" id="btn_upload_modal" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Uploading">
                        @if($all_question_one_file_upload)
                        <i class="fa fa-exchange mr-2"></i> Change file
                        @else
                        <i class="fa fa-upload mr-2"></i> Answer File
                        @endif	
											</button>
                      @if($all_question_one_file_upload && $file_path)
                        <div class="preview-link ml-2" style="position: relative;left: 37px;">
                            <a href="{{ $file_path }}" 
                              class="btn btn-success btn-sm p-2" 
                              target="_blank"
                              title="Preview/Download uploaded file">
                                <i class="fa fa-eye mr-1"></i> Preview
                            </a>
                        </div>
                      @endif
                    @endif
									</div>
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
										<img src="{{ asset('images/default/user.jpg')}}"  class="circle" alt="">
								@endif
								<span class="ml-2">{{Auth::user()->fname}} {{Auth::user()->lname}}</span>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body exam-card-body mt-3">
				<div class="question-wrapper" style="margin-bottom:56px">
					<div class="exam-question-overview-section open">
						<div class="overview-toggle-btn">
							<i class="fa fa-chevron-right"></i>
						</div>
						<div class="card-header question-overview text-uppercase text-center">{{ __('frontstaticword.QuestionOverview') }}</div>
						<div class="card-text">
							<div class="exam_question_btn_container exam-question-all-btn single-paper">
								<div class="exam-question-all-btn-desc mb-3">
									<div class="row">
										<div class="col-sm-6"><button type="button" class="btn btn-question-number-block-static btn-not-answered">0</button> {{ __('frontstaticword.Not') }} {{ __('frontstaticword.Answered') }}</div>
										<div class="col-sm-6"><button type="button" class="btn btn-question-number-block-static btn-current">0</button> {{ __('frontstaticword.Currently_at') }}</div>
									</div>
									<div class="row">
										<div class="col-sm-6 mt-3"><button type="button" class="btn btn-question-number-block-static btn-answered">0</button> {{ __('frontstaticword.Answered') }}</div>
										<div class="col-sm-6 mt-3"><button type="button" class="btn btn-question-number-block-static btn-marked btn-not-answered">0</button> {{ __('frontstaticword.Marked') }}</div>
									</div>
									<div class="row">
										<div class="col-sm-12 mt-3"><button type="button" class="btn btn-question-number-block-static btn-marked btn-answered">0</button> {{ __('frontstaticword.MarkedAndAnswered') }}</div>
									</div>
								</div>
								
								{{-- @if($exam_settings->question_navigation=='y') --}}
								<div class="row question-navigation">
									@php $sn = 1; @endphp
									@foreach($examination_questions as $question)
									<div class="col-sm-2">
										<button type="button" data-question-btn-id="{{$sn}}" class="btn btn-question-number-block @if($question->is_student_answered=='y') btn-answered @else btn-not-answered @endif @if(!empty($question->student_remark)) btn-marked @endif mb-2">{{$sn}}</button>
									</div>
									@php $sn++; @endphp
									@endforeach
								</div>
								{{-- @endif   --}}
								
							</div>
						</div>
					</div>
					<div class="exam-question-section">
						@php $sequence_number = 1; @endphp
						@php
								$answerType = $exam_config_details->answer_sheet ?? null;
						@endphp
						@if(in_array($answerType, ['ue', 'bo']))
							@foreach($examination_questions as $question)
								<div class="exam_question_container @if($question->is_student_answered=='y') qtn-answered @else qtn-not-answered @endif @if($sequence_number==1) active @endif @if(!empty($question->student_remark)) qtn-marked @endif" data-question-id="{{$sequence_number}}" data-question-type="{{$question->question_type_id}}" data-question-group="{{$question->examination_configuration_details_id}}" data-question-group-name="">
									@include('front.exam_paper_question_ais', [$question, $sequence_number, $nagative_marks])
								</div>
							@php $sequence_number++; @endphp
							@endforeach
						@else
							@foreach($examination_questions as $question)
								<div class="exam_question_container @if($question->is_student_answered=='y') qtn-answered @else qtn-not-answered @endif @if($sequence_number==1) active @endif @if(!empty($question->student_remark)) qtn-marked @endif" data-question-id="{{$sequence_number}}" data-question-type="{{$question->question_type_id}}" data-question-group="{{$question->examination_configuration_details_id}}" data-question-group-name="">
									@include('front.exam_paper_question_ais', [$question, $sequence_number, $nagative_marks])
								</div>
							@php $sequence_number++; @endphp
							@endforeach
						@endif	
					</div>
				</div>
				@include('front.exam_paper_footer_button', [$exam_settings, $exam_session])
			</div>
		</div>
	</div>
</section>

<!-- Modal -->
<div class="modal fade" id="MarkReviewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="exampleModalLabel">{{ __('frontstaticword.WriteYourReview') }}</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
				<div class="form-group">
					<label for="message-text" class="col-form-label" id="review_question"></label>
					<textarea class="form-control mt-3" id="exam_question_review" name="exam_question_review" rows="6" placeholder="Write your review"></textarea>
				</div>
      </div>
      <div class="modal-footer">
				<button type="button" class="btn btn-secondary btn-question-action btn-clear-review" data-dismiss="modal"><i class="fa fa-eraser mr-1"></i> Clear Review</button>
        <button type="button" class="btn btn-primary btn-question-action btn-submit-review"><i class="fa fa-floppy-o mr-1"></i> {{ __('frontstaticword.SaveAndMarkReview') }}</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="InstructionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="exampleModalLabel">Instruction for Online Examination</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<section class="exam-instruction instruction-body pb-3">
					<div class="bg-white">
						<div class="card">
							<div class="card-body">
								<h5 class="card-title">Please read the instruction carefully</h5>
								<div class="card-text">
									@include('front.exam_instruction_popup', compact('exam_session'))
								</div>  
							</div>
						</div>
					</div>
				</section>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary btn-question-action" data-dismiss="modal"><i class="fa fa-close mr-1"></i> {{ __('frontstaticword.close') }}</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modalUploadFile" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg" role="document" style="max-width:1028px">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="exampleModalLabel">Upload your Answer File</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<section class="exam-instruction pb-3">
					<div class="bg-white">
						<div class="card">
							<div class="card-body">
                <div class="row">
                  <div class="col-md-6 border-end pr-2">
                    <ol class="timeline">
                      <li class="timeline-item">
                        <span class="timeline-item-icon | faded-icon">
                          Step 1
                        </span>
                        <div class="timeline-item-description">
                          <span>Click on the 'Upload File' </span>
                        </div>
                      </li>
                      <li class="timeline-item">
                        <span class="timeline-item-icon | faded-icon">
                          Step 2
                        </span>
                        <div class="timeline-item-description">
                          <span>Ensure your file is a pdf, jpg, png, doc, xls and ppt</span>
                        </div>
                      </li>
                      <li class="timeline-item">
                        <span class="timeline-item-icon | faded-icon">
                          Step 3
                        </span>
                        <div class="timeline-item-description">
                          <span>Select your answer file from device</span>
                        </div>
                      </li> 
                    </ol>
                  </div>
                  <div class="col-md-6 pr-2 pl-2">
                    <div class="upload-btn-wrapper">
                      <form class="examination custom-uploaded-button pt-4 @if(!$all_question_one_file_upload) d-none @endif" id="examination_file_delete" name="examination_file_delete" method="post" enctype="multipart/form-data">
                        <i class="fa fa-4x fa-check-circle text-success"></i>
                        <div class="text-center mt-2 mb-2" id="uploaded_file">{{$all_question_one_file_upload}}</div>
                        <div class="mt-3">
                          <a href="javascript:void(0);" id="btn_remove" class="text-danger" data-loading-text="<i class='fa fa-spinner fa-spin mr-2'></i>" data-action="{{ route('myexams.remove_answer_file') }}"><i class="fa fa-trash fs-19 mr-2"></i></a>
                        </div>
                      </form>
                      <form class="examination custom-upload-button @if($all_question_one_file_upload) d-none @endif" id="examination_file_upload" name="examination_file_upload" method="post" action="{{ route('myexams.upload_answer_file') }}" enctype="multipart/form-data">
                        <button type="button" class="btn btn-primary btn-question-action-5" id="btn_file_upload" data-loading-text="<i class='fa fa-spinner fa-spin mr-2'></i> Uploading">
                        <i class="fa fa-upload fa-2x mr-2"></i><br>Upload File	
                        </button>
                        <input class="exam-upload-file" name="all_question_one_file_upload" type="file" style="left:146px">
                        <div class="mt-2">Supported format - pdf, jpg, png, doc, xls and ppt</div>
                        <div class="mt-2">Only <b>1 file</b> upload is allowed</div>
                      </form>
                    </div>
                  </div>
                </div>
							</div>
						</div>
					</div>
				</section>
			</div>
			<div class="modal-footer d-block">
        <div class="text-center">
					<button type="button" class="btn btn-secondary btn-question-action" data-dismiss="modal">Back to Exam</button>
				</div>
			</div>
		</div>
	</div>
</div>

	<div class="modal fade" id="ReviewSectionModal" data-id="ReviewSection" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="exampleModalLabel">Examination Review</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">				
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-question-action" data-dismiss="modal"><i class="fa fa-close mr-1"></i> {{ __('frontstaticword.close') }}</button>
				</div>
			</div>
		</div>
	</div>

	<div class="" id ="zoom_exam_div" style="left: 100%;position: absolute;></div>


<div class="clearfix"></div>
@include('theme.scripts')
<script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.7/MathJax.js?config=TeX-MML-AM_CHTML" async></script>
<script src='{{asset(theme."assets/page/common/examination.js?v=".time())}}'></script>
<script src='{{asset(theme."assets/page/common/exam_calculator.js?v=".time())}}'></script>
<script>
	var examId = @json($exam_id);
	var assignExamStudentId = @json($assign_exam_data_id);
	console.log('assignExamStudentId:',assignExamStudentId);
	var getExamMeetingDetails = "{{route('myexams.meet')}}",
			zoomPage = "{{route('myexams.showProcMeeting')}}",
			clearZoomSession = "{{route('myexams.clearsession')}}";
</script>