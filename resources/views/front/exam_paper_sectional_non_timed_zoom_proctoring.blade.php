@section('title', 'Question Paper')
@include('theme.head')

<style type="text/css">
.form-check-input, .form-check-label {
    cursor: pointer;
    display: flex;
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

/* Fix for footer overlap - Add proper spacing */
.exam-card-body {
    padding-bottom: 120px !important; /* Add space for footer */
}

.exam-question-section {
    margin-bottom: 40px; /* Space between sections */
}

.exam_question_container {
    margin-bottom: 30px; /* Space between questions */
    padding: 20px;
    border: 1px solid #e3e6f0;
    border-radius: 8px;
    background-color: #fafbfc;
}

/* Ensure content doesn't overlap with fixed elements */
.all-questions-content {
    min-height: calc(100vh - 300px); /* Ensure minimum height */
}

/* Question navigation improvements */
.question-info-bar {
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 10px;
    margin-bottom: 15px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .exam-card-body {
        padding-bottom: 150px !important; /* More space on mobile */
    }
    
    .exam_question_container {
        margin-bottom: 20px;
        padding: 15px;
    }
}

/* Ensure footer doesn't overlap */
.exam-instruction {
    position: relative;
    z-index: 1;
}

/* Footer positioning fix */
.card-body.exam-card-body::after {
    content: '';
    height: 80px;
    display: block;
    clear: both;
}
</style>
@php 
$nagative_marks = $exam_settings->negative_marks; 
$file_path = $all_question_one_file_upload ? App\Helpers\ImageHelper::file_get_path('student_ans_files/' . $all_question_one_file_upload) : null;
@endphp
<section class="exam-instruction pb-3" id="exam_panel" data-exam-route="{{$exam_session['route_exam']}}" data-qnavigation="{{$exam_settings->question_navigation}}" data-exam-id="{{$exam_session['examination_id']}}"  data-assign-exam-id="{{$exam_session['assign_exam_student_id']}}" data-exam-type="snt" data-paused="{{$exam_session['is_paused']}}"  data-proctoring="{{$exam_session['is_proctoring_exam']}}" data-manual-submit="{{$exam_session['has_manual_submit']}}">
	<div class="bg-white">
		<div class="card">
			<div class="card-header bg-white">
        <div class="row g-2 mt-2">
					<div class="col-md-2">
						<div class="logo">
							@php
							$setting = App\Setting::first();
							@endphp
							<!-- <a href="{{ $exam_session['route_exam'] }}"> -->
							<img src="{{ asset('images/logo/'.$setting->logo) }}" class="img-fluid" alt="logo">
							<!-- </a> -->
						</div>
					</div>
					<div class="col-md-8">
						<div class="exam-information">
              <div class="row gy-4 gy-sm-1">
                <div class="col-md-8">
                  <div class="row">
                    <div class="col-md-6 border-end pr-2">
                      <h4>{{ $examination_name }}</h4>
                      <p class="mb-2">{{$exam_session['exam_name']}}</p>
                      <p class="mb-2">{{ $formate_duration }}</p>
                    </div>
                    <div class="col-md-3 border-end pr-2 pl-2">
                      <h5 class="mb-2">{{(int)$exam_config_details->total_marks}}</h5>
                      <p class="fw-medium mb-0 text-secondary">Total Marks</p>
                    </div>
                    @if($exam_settings->schedule_type !='nt')
                   {{-- <div class="col-md-3 pl-2">
                      <span class="badge bg-label-danger" id="exam_timer_container">Expiring in <span id="exam_timer">{{$exam_session['exam_duration_current']}}</span></span>
                    </div> --}}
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
					<div class="col-md-2 text-md-right text-sm-center">
						<div class="student-information">
              <p>
                <img src="{{ Auth::user()->profile_image_url }}" alt class="circle" />
                <span class="ml-2">{{ Auth::user()->full_name }}</span>
              </p>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body exam-card-body">
				<div class="row mb-lg-5">
					<div class="col-md-12">
						<div class="vertical-tabs paper-group">
							<ul class="nav nav-tabs mx-auto" role="tablist">
								<li class="nav-item">
									<a class="nav-link section-indicator" href="javascript:void(0)"><i class="fa fa-tag" aria-hidden="true"></i> Sections</a>
								</li>
								@foreach($examination_question_groups as $group_key => $examination_question_group)
								<li class="nav-item">

									<a class="nav-link d-none @if($group_key==0) active @endif" data-toggle="tab" href="#subject-group-{{$examination_question_group->examination_configuration_details_id}}" data-subject-group="{{$examination_question_group->examination_configuration_details_id}}" role="tab" aria-controls="{!! strip_tags($examination_question_group->group_name) !!}">{!! strip_tags($examination_question_group->group_name) !!}</a>

								</li>
								@endforeach
							</ul>
              <div class="all-questions-content">
                  @php $sequence_number = 1; $sn = 1; @endphp
                  
                  @foreach($examination_question_groups as $group_key => $examination_question_group)
                      <div class="section-content" id="subject-group-{{$examination_question_group->examination_configuration_details_id}}">
                          <div class="sv-tab-panel">
                              <div class="question-wrapper">
                                  
                                  <!-- Section Info Header -->
                                 {{-- <div class="section-info-header mb-3">
                                      <div class="alert alert-info">
                                          <h5><i class="fa fa-info-circle"></i> {!! strip_tags($examination_question_group->group_name) !!}</h5>
                                          <p class="mb-0">
                                              <strong>Total Questions:</strong> {{ count($examination_question_group->examination_questions) }} | 
                                              <strong>Questions Range:</strong> {{ $sequence_number }} to {{ $sequence_number + count($examination_question_group->examination_questions) - 1 }}
                                          </p>
                                      </div>
                                  </div> --}}

                                {{--  <div class="exam-question-overview-section open">
                                      <div class="overview-toggle-btn">
                                          <i class="fa fa-chevron-right"></i>
                                      </div>
                                      <div class="card-header question-overview text-uppercase text-center">
                                          {{ __('frontstaticword.QuestionOverview') }} - Section {{ $group_key + 1 }}
                                      </div>
                                      <div class="card-text">
                                          <div class="exam_question_btn_container exam-question-all-btn single-paper">
                                              <div class="exam-question-all-btn-desc mb-3">
                                                  <div class="row">
                                                      <div class="col-sm-6">
                                                          <button type="button" class="btn btn-question-number-block-static btn-not-answered">0</button> 
                                                          {{ __('frontstaticword.Not') }} {{ __('frontstaticword.Answered') }}
                                                      </div>
                                                      <div class="col-sm-6">
                                                          <button type="button" class="btn btn-question-number-block-static btn-current">0</button> 
                                                          {{ __('frontstaticword.Currently_at') }}
                                                      </div>
                                                  </div>
                                                  <div class="row">
                                                      <div class="col-sm-6 mt-3">
                                                          <button type="button" class="btn btn-question-number-block-static btn-answered">0</button> 
                                                          {{ __('frontstaticword.Answered') }}
                                                      </div>
                                                      <div class="col-sm-6 mt-3">
                                                          <button type="button" class="btn btn-question-number-block-static btn-marked btn-not-answered">0</button> 
                                                          {{ __('frontstaticword.Marked') }}
                                                      </div>
                                                  </div>
                                                  <div class="row">
                                                      <div class="col-sm-12 mt-3">
                                                          <button type="button" class="btn btn-question-number-block-static btn-marked btn-answered">0</button> 
                                                          {{ __('frontstaticword.MarkedAndAnswered') }}
                                                      </div>
                                                  </div>
                                              </div>
                                              
                                              <div class="row question-navigation">
                                                  <div class="col-sm-12">
                                                      <p class="text-uppercase">Section {{ $group_key + 1 }}</p>
                                                      <h5 class="text-uppercase">{!! strip_tags($examination_question_group->group_name) !!}</h5>
                                                  </div>
                                              </div>
                                              
                                              <div class="row question-navigation">
                                                  @php $section_question_start = $sn; @endphp
                                                  @foreach($examination_question_group->examination_questions as $question)
                                                      <div class="col-sm-2">
                                                          <button type="button" 
                                                                  data-question-btn-id="{{$sn}}" 
                                                                  data-section-number="{{ $group_key + 1 }}"
                                                                  data-section-question="{{ $sn - $section_question_start + 1 }}"
                                                                  class="btn btn-question-number-block 
                                                                        @if($question->is_student_answered=='y') btn-answered @else btn-not-answered @endif 
                                                                        @if(!empty($question->student_remark)) btn-marked @endif mb-2" 
                                                                  title="Section {{ $group_key + 1 }} - Question {{ $sn - $section_question_start + 1 }}">
                                                              {{$sn}}
                                                          </button>
                                                          <small class="d-block text-center">S{{ $group_key + 1 }}Q{{ $sn - $section_question_start + 1 }}</small>
                                                      </div>
                                                      @php $sn++; @endphp
                                                  @endforeach
                                              </div>
                                          </div>
                                      </div>
                                  </div> --}}
                                  
                                <div class="exam-question-section w-100">
                                    <div class="card-header bg-white section-name">
                                        <div class="d-flex flex-column align-items-center text-center my-3">
                                            <h5 class="text-uppercase">
                                                {!! strip_tags($examination_question_group->group_name) !!}
                                            </h5>
                                            <small class="text-muted">
                                                Questions {{ $sequence_number }} to {{ $sequence_number + count($examination_question_group->examination_questions) - 1 }}
                                              <p class="mb-0">
                                                  <strong>Total Questions:</strong> {{ count($examination_question_group->examination_questions) }}
                                              </p>
                                            </small>
                                        </div>
                                        <div class="pull-right">
                                            <span class="badge badge-primary">{{ count($examination_question_group->examination_questions) }} Questions</span>
                                        </div>
                                        <div class="clearfix"></div>
                                    </div>
                                    
                                    <!-- Questions flow naturally without containers -->
                                    <div class="p-3">
                                        @php $nagative_marks = $examination_question_group->ex_det_negative_marks; @endphp
                                        @php
                                            $answerType = $exam_config_details->answer_sheet ?? null;
                                        @endphp
                                        @if(in_array($answerType, ['ue', 'bo']))
                                          @foreach($examination_question_group->examination_questions as $question_index => $question)
                                              <div class="mb-4 @if($question->is_student_answered=='y') answered @else not-answered @endif @if(!empty($question->student_remark)) marked @endif" 
                                                  data-question-id="{{$sequence_number}}" 
                                                  data-question-type="{{$question->question_type_id}}" 
                                                  data-question-group="{{$examination_question_group->examination_configuration_details_id}}" 
                                                  data-question-group-name="{!! strip_tags($examination_question_group->group_name) !!}"
                                                  data-section-number="{{ $group_key + 1 }}"
                                                  data-section-question-number="{{ $question_index + 1 }}">
                                                  
                                                  @include('front.exam_paper_question_ais', compact('question', 'sequence_number', 'nagative_marks'))
                                              </div>
                                            @php $sequence_number++; @endphp
                                          @endforeach 
                                            @else
                                              @foreach($examination_question_group->examination_questions as $question_index => $question)
                                                <div class="mb-4 @if($question->is_student_answered=='y') answered @else not-answered @endif @if(!empty($question->student_remark)) marked @endif" 
                                                    data-question-id="{{$sequence_number}}" 
                                                    data-question-type="{{$question->question_type_id}}" 
                                                    data-question-group="{{$examination_question_group->examination_configuration_details_id}}" 
                                                    data-question-group-name="{!! strip_tags($examination_question_group->group_name) !!}"
                                                    data-section-number="{{ $group_key + 1 }}"
                                                    data-section-question-number="{{ $question_index + 1 }}">
                                                    
                                                    @include('front.exam_paper_question_ais_without_ck_editor', compact('question', 'sequence_number', 'nagative_marks'))
                                                </div>
                                                @php $sequence_number++; @endphp
                                              @endforeach 
                                            @endif
                                    </div>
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
	<!-- <div class="" id ="zoom_exam_div" style="left: 100%;position: absolute;"></div> -->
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
									@include('front.AIS_exam_instruction_popup', compact('exam_session'))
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
				<button type="button" class="btn btn-secondary btn-question-action" data-dismiss="modal">Back to Exam</button></div>
			</div>
		</div>
	</div>
</div>

<!-- Zoom Bootstrap Modal as Draggable Popup -->
<div class="modal fade" id="zoom_popup_modal" tabindex="-1" data-bs-backdrop="false" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl position-absolute" id="zoom_modal_dialog" style="top: 50px; left: 50px; margin: 0; max-width: 800px; width: 800px;">
        <div class="modal-content">
            <div class="modal-header bg-light" id="zoom_popup_header" style="cursor: move; user-select: none;">
                <h5 class="modal-title">
                    <i class="fa-solid fa-video"></i>
                    Zoom Meeting
                </h5>
                <button type="button" class="btn-close" id="zoom_popup_close" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0" style="height: 500px; position: relative;">
                <div id="zoom_exam_div" class="h-100" style="position: relative; overflow: hidden;"></div>
            </div>
        </div>
    </div>
</div>

<div class="clearfix"></div>
@include('theme.scripts')
<script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>
<script src='{{asset(theme."assets/page/common/examination_zoom.js?v=".time())}}'></script>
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