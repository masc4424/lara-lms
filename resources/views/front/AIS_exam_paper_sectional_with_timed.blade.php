@section('title', 'Question Paper')
@include('theme.head')



<style type="text/css">
.form-check-input, .form-check-label {
    cursor: pointer;
    display: flex;
}
.btn.btn-question-action {
    font-size: 12px !important;
}
</style>
<?php $nagative_marks = $exam_settings->negative_marks; ?>
<section class="exam-instruction pb-3" id="exam_panel" data-exam-route="{{$exam_session['route_exam']}}" data-qnavigation="{{$exam_settings->question_navigation}}" data-exam-id="{{$exam_session['examination_id']}}"  data-assign-exam-id="{{$exam_session['assign_exam_student_id']}}" data-exam-type="st" data-paused="{{$exam_session['is_paused']}}" data-proctoring="{{$exam_session['is_proctoring_exam']}}" data-manual-submit="{{$exam_session['has_manual_submit']}}">
	<div class="bg-white">
		<div class="card">
			<div class="card-header bg-white">
				<div class="row">
					<div class="col-md-3">
						<div class="logo">
							@php $setting = App\Setting::first(); @endphp
							<img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
						</div>
					</div>
					<div class="col-md-6 mt-2">
						<div class="exam-information text-center">
							<p>
								<strong class="text-uppercase">{{$exam_session['exam_name']}}</strong>
							</p>
						</div>
					</div>
					<div class="col-md-3 mt-3 mt-md-0 text-md-right text-sm-center">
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
			<div class="card-body exam-card-body">
				<div class="row mb-lg-5" >
					<div class="col-md-12">
						<div class="vertical-tabs paper-group">
							<ul class="nav nav-tabs mx-auto" role="tablist">
								<li class="nav-item">
									<a class="nav-link section-indicator" href="javascript:void(0)"><i class="fa fa-tag" aria-hidden="true"></i> Sections</a>
								</li>
								@foreach($examination_question_groups as $group_key => $examination_question_group)
								<li class="nav-item">
									<a class="nav-link @if($group_key==0) active @else disabled @endif not-submitted-section" data-toggle="tab" href="#subject-group-{{$examination_question_group->examination_configuration_details_id}}" data-subject-group="{{$examination_question_group->examination_configuration_details_id}}" role="tab" aria-controls="{!! strip_tags($examination_question_group->group_name) !!}">{!! strip_tags($examination_question_group->group_name) !!}</a>
								</li>
								@endforeach
								<li>
									<div class="upload-btn-wrapper d-none">
										<form class="examination" id="examination_file_upload" name="examination_file_upload" method="post" action="{{ route('myexams.upload_answer_file') }}" enctype="multipart/form-data">
											<button type="button" class="btn btn-primary btn-question-action" id="btn_file_upload" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Uploading"><i class="fa fa-upload"></i> Upload a file</button>
											<div class="text-center" id="uploaded_file"></div>
											<input class="exam-upload-file" name="all_question_one_file_upload" type="file">
										</form>
									</div>
								</li>
							</ul>
							<div class="tab-content">
								@php $sequence_number = 1; $sn = 1; @endphp
								@foreach($examination_question_groups as $group_key => $examination_question_group)
								<div class="tab-pane @if($group_key==0) active @endif" id="subject-group-{{$examination_question_group->examination_configuration_details_id}}" role="tabpanel">
									<div class="sv-tab-panel">
										<div class="question-wrapper">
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
															<div class="col-sm-12">
															<p class="text-uppercase">Section</p>
															<h5 class="text-uppercase">{!! strip_tags($examination_question_group->group_name) !!}</h5>
															</div>
														</div>
														<div class="row question-navigation">
																@foreach($examination_question_group->examination_questions as $question)
																<div class="col-sm-2">
																		<button type="button" data-question-btn-id="{{$sn}}" data-question-section="{{$examination_question_group->examination_configuration_details_id}}" class="btn btn-question-number-block @if($question->is_student_answered=='y') btn-answered @else btn-not-answered @endif @if(!empty($question->student_remark)) btn-marked @endif mb-2">{{$sn}}</button>
																</div>
																@php $sn++; @endphp
																@endforeach
														</div>
														{{-- @endif --}}   
													</div>
												</div>
											</div>
											<div class="exam-question-section">
												<div class="card-header bg-white section-name">
													<div class="pull-left">
														<h5 class="text-uppercase">{!! strip_tags($examination_question_group->group_name) !!}</h5>
													</div>
													<div class="pull-right">
														<button type="button" class="btn btn-primary btn-save-section btn-question-action" data-section="{{$examination_question_group->examination_configuration_details_id}}">{{ __('frontstaticword.SubmitSection') }}</button>
													</div>
													<div class="pull-right">
														<p class="mr-3 mt-1"><span id="exam_timer_{{$examination_question_group->examination_configuration_details_id}}">{{(int)$examination_question_group->duration_in_minutes}}:00</span> mins left</p>
													</div>
													<div class="clearfix"></div>
												</div>
											{{--	@foreach($examination_question_group->examination_questions as $question)
												<div class="exam_question_container @if($question->is_student_answered=='y') qtn-answered @else qtn-not-answered @endif @if($sequence_number==1) active @endif @if(!empty($question->student_remark)) qtn-marked @endif" data-question-id="{{$sequence_number}}" data-question-type="{{$question->question_type_id}}" data-question-group="{{$examination_question_group->examination_configuration_details_id}}" data-question-group-name="{!! strip_tags($examination_question_group->group_name) !!}">
													@include('front.exam_paper_question', [$question, $sequence_number, $nagative_marks])
												</div>
												@php $sequence_number++; @endphp
												@endforeach --}}
												
												
												
												@php
														$answerType = $exam_config_details->answer_sheet ?? null;
														$global_sequence = 1;
												@endphp
												@if(in_array($answerType, ['ue', 'bo']))
														@foreach($examination_question_group->examination_questions as $question)
																<div class="exam_question_container @if($question->is_student_answered=='y') qtn-answered @else qtn-not-answered @endif @if($sequence_number==1) active @endif @if(!empty($question->student_remark)) qtn-marked @endif" data-question-id="{{$sequence_number}}" data-question-type="{{$question->question_type_id}}" data-question-group="{{$examination_question_group->examination_configuration_details_id}}">
																		@include('front.exam_paper_question_ais', ['question' => $question, 'sequence_number' => $sequence_number, 'nagative_marks' => $nagative_marks])
																</div>
																@php $sequence_number++; @endphp
														@endforeach
												@else
														@foreach($examination_question_group->examination_questions as $question)
																<div class="exam_question_container @if($question->is_student_answered=='y') qtn-answered @else qtn-not-answered @endif @if($sequence_number==1) active @endif @if(!empty($question->student_remark)) qtn-marked @endif" data-question-id="{{$sequence_number}}" data-question-type="{{$question->question_type_id}}" data-question-group="{{$examination_question_group->examination_configuration_details_id}}">
																		@include('front.exam_paper_question_ais_without_ck_editor', ['question' => $question, 'sequence_number' => $sequence_number, 'nagative_marks' => $nagative_marks])
																</div>
																@php $sequence_number++; @endphp
														@endforeach
												@endif
											</div>
										</div>
									</div>
								</div>
								@endforeach
							</div>
						</div>     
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

<div class="clearfix"></div>
@include('theme.scripts')
<script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>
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
@include('theme.bottom')