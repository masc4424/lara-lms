@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
	<a href="{{route('exam_setup')}}">{{__('adminstaticword.Examination') . ' Centre'}}</a>
</li>
@endsection
{{-- @section('parent_url', route('exam_setup'))
@section('parent_title', __('adminstaticword.Examination').' '. __('adminstaticword.Center')) --}}
@section('title', __('adminstaticword.New').' '. __('adminstaticword.Examination'))
@section('stylesheets')
<style>
.btn-check:checked + .btn-outline-primary, .btn-check:active + .btn-outline-primary, .btn-outline-primary:active, .btn-outline-primary.active, .btn-outline-primary.dropdown-toggle.show {
  color: #ffffff !important;
  background-color: #7367f0 !important;
  border-color: #7367f0 !important;
}
</style>
@endsection
@section('body')

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{__('adminstaticword.New')}} {{__('adminstaticword.Examination')}}</h5>
    </div>
  </div>
</div>
<form id="validation-form" method="post" action="{{ route('exam_setup.create',$exam_type) }}">
	{{csrf_field()}} 	
	<div id="wizard-validation" class="bs-stepper linear">
		<div class="bs-stepper-header">
			<div class="step active" data-target="#account-details-validation">
				<button type="button" class="step-trigger" aria-selected="true">
					<span class="bs-stepper-circle">1</span>
					<span class="bs-stepper-label mt-1">
						<span class="bs-stepper-title">{{ __('adminstaticword.exam_configuration') }}</span>
						<span class="bs-stepper-subtitle">Setup Exam Settings</span>
					</span>
				</button>
			</div>
			<div class="line">
				<i class="ti ti-chevron-right"></i>
			</div>
			<div class="step" data-target="#personal-info-validation">
				<button type="button" class="step-trigger" aria-selected="false" disabled="disabled">
					<span class="bs-stepper-circle">2</span>
					<span class="bs-stepper-label">
						<span class="bs-stepper-title">{{ __('adminstaticword.add_questions') }}</span>
						<span class="bs-stepper-subtitle">Add Questions to exam paper</span>
					</span>
				</button>
			</div>
		</div>
		<div class="bs-stepper-content">
			<div class="row">
				<div class="col-md-6 col-xs-12">
					<input type="hidden" name="exam_type" value="{{$exam_type_arr[$exam_type]}}">
					<div class="card border mb-3">
						<div class="card-body">
							<div class="col-md-12">
								<div class="form-group mb-3">
									<label class="form-label" for="name">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
									<input type="text" name="name" value="" class="form-control" placeholder="{{ __('adminstaticword.exam_title_placeholder')}} {{$exam_type_text}}">
								</div>
							</div>
							@if(permissionCheck(['grading_scheme_list','All Permission']))
								<div class="col-md-12">
										<label for="" class="mb-1" style="font-size:11px;">BASIC SETTINGS</label>
										<div class="form-group mb-3" id="exam_grade_container">
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="radio" name="is_graded_exam" id="inlineRadio3" value="y">
												<label class="form-check-label" for="inlineRadio3">{{ __('adminstaticword.Graded') }}</label>
											</div>
											<div class="form-check form-check-inline">
												<input class="form-check-input" type="radio" name="is_graded_exam" id="inlineRadio4" value="n" checked>
												<label class="form-check-label" for="inlineRadio4">{{ __('adminstaticword.NonGraded') }}</label>
											</div>
										</div>
								</div>
								<div class="col-md-12">
									<div class="form-group mb-2 d-none" id="integrated_course">
										<label class="form-label" for="integrated_course_id">Select Course <span class="text-danger">*</span></label>
										<select id="select_course" name="integrated_course_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Course">
											<option value="">Select Course</option>
											@foreach($client_courses as $key=>$value)
											<option value="{{$value->id}}">{{$value->title}}</option>
											@endforeach
										</select>
									</div>
								</div>
							@endif

							<div class="col-md-12">
								<label for="" class="mb-1" style="font-size:11px;">CREATION METHOD</label>
								<div class="form-group mb-3" id="exam_config_type_container">
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="exam_config_type" id="inlineRadio1" value="M" checked>
										<label class="form-check-label" for="inlineRadio1">{{ __('adminstaticword.manual') }}</label>
									</div>
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="exam_config_type" id="inlineRadio2" value="FT">
										<label class="form-check-label" for="inlineRadio2">{{ __('adminstaticword.from_template') }}</label>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group mb-2 d-none" id="from_template">
									<label class="form-label" for="template_name">Select Template <span class="text-danger">*</span></label>
									<select id="select_template" name="template_name" class="form-select select2" data-allow-clear="true" data-placeholder="Select Template">
										<option value="">Select Template</option>
										@foreach($template_list as $key=>$value)
										<option value="{{$value->id}}">{{$value->name}}</option>
										@endforeach
									</select>
								</div>
							</div>

							


							<div class="row d-none" >
								<div class="col-md-6">
									<div class="form-group mb-3">
										<label for="defaultFormControlInput" class="form-label">{{__('adminstaticword.number_of_set')}}<span class="text-danger">*</span></label>
										<input type="text" name="number_of_set" value="1" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.number_of_set')}}" required >
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group mb-3">
										<label for="defaultFormControlInput" class="form-label">{{__('adminstaticword.suffle_set')}}<span class="text-danger">*</span></label>
										<input type="text" name="number_of_suffle_set" value="1" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.suffle_set')}}" required >
									</div>
								</div>
							</div>

							<div class="row">
									<!-- Offline Proctoring -->
									{{-- <div class="col-sm-6">
											<div class="form-group mb-3">
													<label class="form-label fw-bold d-block">Offline Proctoring <span class="text-danger">*</span></label>
													<div class="btn-group" role="group" aria-label="Offline Proctoring Toggle">
															<input type="radio" class="btn-check" name="is_live_streaming_required" id="is_live_streaming_required1" value="y">
															<label class="btn btn-outline-primary btn-sm waves-effect" for="is_live_streaming_required1">{{ __('adminstaticword.Yes') }}</label>

															<input type="radio" class="btn-check" name="is_live_streaming_required" id="is_live_streaming_required2" value="n" checked>
															<label class="btn btn-outline-primary btn-sm waves-effect" for="is_live_streaming_required2">{{ __('adminstaticword.No') }}</label>
													</div>
											</div>
									</div> --}}

									<!-- Image Verification -->
									@if($ai_image_proctoring == 'y')
										<div class="col-sm-6">
												<div class="form-group mb-3">
														<label class="form-label fw-bold d-block">Image Verification <span class="text-danger">*</span></label>
														<div class="btn-group" role="group" aria-label="Image Verification Toggle">
																<input type="radio" class="btn-check" name="is_photo_verification_required" id="is_photo_verification_required1" value="y" {{ $ai_image_proctoring == 'y' ? 'checked' : '' }}>
																<label class="btn btn-outline-primary btn-sm waves-effect" for="is_photo_verification_required1">{{ __('adminstaticword.Yes') }}</label>

																<input type="radio" class="btn-check" name="is_photo_verification_required" id="is_photo_verification_required2" value="n" {{ $ai_image_proctoring == 'n' ? 'checked' : '' }}>
																<label class="btn btn-outline-primary btn-sm waves-effect" for="is_photo_verification_required2">{{ __('adminstaticword.No') }}</label>
														</div>
												</div>
										</div>

										<div class="col-md-6">
											<div class="form-group mb-3">
												<label class="form-label" for="mercy_misbehaviour">Mercy Misbehaviour</label>
												<input type="number" name="mercy_misbehaviour" value="" class="form-control" placeholder="" step="=2" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"  min="1">
											</div>
										</div>
									@endif
							</div>

							<div class="row">
								<div class="col-sm-6">
									<div class="form-group mb-3">
										<label>Answer Type <span class="text-danger">*</span> </label>
										<select class="form-control select2" name="answer_sheet" style="width: 100%;">
											@if($exam_screen_name === 'soe')
												<option value="ue">Editor/Option</option>
												<option value="onf">Upload</option>
												<option value="bo">Both</option>
											@else
												<option value="onf">Upload</option>
												<option value="ue">Editor/Option</option>
												<option value="bo">Both</option>
											@endif
										</select>
									</div>
								</div>

								<div class="col-sm-6">
									<div class="form-group mb-3">
										<label class="form-label" for="name">Full Marks<span class="text-danger">*</span></label>
										<input type="number" name="total_marks" value="" class="form-control" placeholder="" step="=2" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"  min="1" required>
									</div>
								</div>
							</div>


							<!-- Question Type -->
							{{-- <div class="mb-3">
									<label class="form-label fw-bold">Question Type:</label>
									<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="question_type" id="allType" value="at" checked>
											<label class="form-check-label" for="allType">Others</label>
									</div>
									<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="question_type" id="subjective" value="s">
											<label class="form-check-label" for="subjective">Subjective</label>
									</div>
									<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="question_type" id="objective" value="ob">
											<label class="form-check-label" for="objective">Objective</label>
									</div>
							</div>

							<!-- Answer Sheet -->
							<div class="mb-3">
									<label class="form-label fw-bold">Answer Type:</label>
									<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="answer_sheet" id="uploadOnly" value="onf" checked>
											<label class="form-check-label" for="uploadOnly">Upload</label>
									</div>
									<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="answer_sheet" id="useEditor" value="ue">
											<label class="form-check-label" for="useEditor">Editor/Option</label>
									</div>
									<div class="form-check form-check-inline">
											<input class="form-check-input" type="radio" name="answer_sheet" id="both" value="bo">
											<label class="form-check-label" for="both">Both</label>
									</div>
							</div>

							<div class="col-md-12">
								<div class="form-group mb-3">
									<label class="form-label" for="name">Full Marks<span class="text-danger">*</span></label>
									<input type="number" name="total_marks" value="" class="form-control" placeholder="" step="=2" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"  min="1" required>
								</div>
							</div> --}}
							
							<div class="col-md-12 d-none" >
								<div class="form-group mb-3">
									<div class="form-check form-check-inline">
										<input class="form-check-input online_off_line_exam" type="radio" name="exam_method" id="online_exam" value="on" checked>
										<label class="form-check-label" for="online_exam">{{ __('adminstaticword.Online') }} {{ __('adminstaticword.Exam') }}</label>
									</div>
									<div class="form-check form-check-inline">
										<input class="form-check-input online_off_line_exam" type="radio" name="exam_method" id="offline_exam" value="off">
										<label class="form-check-label" for="offline_exam">{{ __('adminstaticword.Offline') }} {{ __('adminstaticword.Exam') }}</label>
									</div>
								</div>
							</div>
							<div class="col-md-12 mt-2">
								<div class="form-group mb-3 online_off_line">
									<div class="form-check-inline">
										<input class="form-check-input me-1" type="checkbox" name="is_fileupload" id="is_fileupload" value="y"/>
										<label class="form-check-label" for="is_fileupload"> Is Exam Inside file upload ?</label>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group mb-3 online_off_line">
									<div class="form-check-inline">
										<input class="form-check-input me-1" type="checkbox" name="require_attendance_in_centre" id="require_attendance_in_centre" value="y"/>
										<label class="form-check-label" for="require_attendance_in_centre"> {{ __('adminstaticword.attendance_required_in_center') }} ?</label>
									</div>
								</div>
							</div>
              <div class="col-md-12 mt-2">
                <div class="form-group mb-3 online_off_line">
                  <div class="form-check-inline">
                    <input class="form-check-input me-1" type="checkbox" name="has_manual_submit" id="has_manual_submit" value="y" {{ ($exam_screen_name !== 'soe') ? 'checked' : '' }} />
                    <label class="form-check-label" for="has_manual_submit"> {{ __('adminstaticword.has_manual_submit') }} ?</label>
                  </div>
                </div>
              </div>
							<div class="col-md-12 mt-2">
                <div class="form-group mb-3 online_off_line">
                  <div class="form-check-inline">
                    <input class="form-check-input me-1" type="checkbox" name="attachment_allow_for_subjective_exam" id="attachment_allow_for_subjective_exam" value="y" {{ ($exam_screen_name !== 'soe') ? 'checked' : '' }} />
                    <label class="form-check-label" for="attachment_allow_for_subjective_exam"> {{ __('adminstaticword.allowed_subjective_questions') }} ?</label>
                  </div>
                </div>
              </div>
							<div class="row d-none" >
								<div class="col-md-6">
									<div class="form-group mb-2">
										<label class="form-label" for="examination_schedule_id">{{ __('adminstaticword.schedule') }}  <span class="text-danger"></span></label>
										<select id="examination_schedule_id" name="examination_schedule_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule') }}">
											<option value="">Select {{ __('adminstaticword.schedule') }}</option>
											@foreach($schedule_list as $name)
											<option value="{{$name->examination_schedule_id }}">{{$name->schedule_title}}</option>
											@endforeach
										</select>
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group mb-2">
										<label class="form-label" for="examination_schedule_details_id">{{ __('adminstaticword.schedule') }} Details  <span class="text-danger"></span></label>
										<select id="examination_schedule_details_id" name="examination_schedule_details_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule') }}">
											<option value="">Select {{ __('adminstaticword.schedule') }} Details</option>
											
										</select>
									</div>
								</div>

							</div>

							

							<div class="col-md-12">
								<div class="form-group mb-2">
									<label class="form-label" for="examination_name_id">{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
									<select id="examination_name_id" name="examination_name_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}">
										<option value="">Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}</option>
										@foreach($exam_name as $name)
										<option value="{{$name->examination_name_id }}">{{$name->name}}</option>
										@endforeach
									</select>
								</div>
							</div>


							<div class="row">
								<div class="col-md-6">
									<div class="form-group mb-2" id="exam_template_type_container">
										<label class="form-label" for="exam_template_type">{{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
										<select id="exam_template_type" name="exam_template_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }}">
											<option value="">Select {{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }}</option>
											<option value="ns">{{ __('adminstaticword.no_sectional') }}  {{$exam_type_text}}</option>
											<option value="st">{{ __('adminstaticword.sectional_timed') }}  {{$exam_type_text}}</option>
											<option value="snt">{{ __('adminstaticword.sectional_nontimed') }}  {{$exam_type_text}}</option>
										</select>
									</div>
								</div>

								<div class="col-md-6">
									<div class="form-group mb-2 d-none" id="number_of_section_container">
										<label class="form-label" for="number_of_section">Number of Section <span class="text-danger">*</span></label>
										<select id="number_of_section" name="number_of_section" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }}">
											@for ($i = 2; $i <= 12; $i++)
											<option value="{{$i}}">{{$i}}</option>
											@endfor
										</select>
									</div>
								</div>
							</div>

							<div class="row">
								<div class="col-md col-xs-12" id="exam_schedule_type_container">
									<div class="form-group mb-2">
										<label class="form-label" for="schedule_type">{{ __('adminstaticword.schedule_type') }} <span class="text-danger">*</span></label>
										<select id="schedule_type" name="schedule_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule_type') }}">
											<option value="">Select {{ __('adminstaticword.schedule_type') }}</option>
											<option value="npt" >{{ __('adminstaticword.timer_doesnot_pause') }}</option>
											<option value="pt" >{{ __('adminstaticword.timer_pauses') }}</option>
											<option value="nt" >{{ __('adminstaticword.no_timer') }}</option>
										</select>
									</div>
								</div>

								<div class="col-md col-xs-12">
									<div class="form-group mb-2">
										<label class="form-label" for="result_publish_type">{{ __('Result') }} {{ __('Type') }} <span class="text-danger">*</span></label>
										<select id="result_publish_type" name="result_publish_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('Result') }} {{ __('Type') }}">
										<option value="">Select {{ __('Result') }} {{ __('Type') }}</option>
										<option value="i" selected>{{ __('adminstaticword.Instance') }}</option>
										<option value="ba" >{{ __('adminstaticword.By') }} {{ __('adminstaticword.Admin') }}</option>
										{{-- <option value="pd" >{{ __('adminstaticword.Fixed') }} {{ __('adminstaticword.Date') }}</option> !--}}
										</select>
									</div>
								</div>
							</div>

							<div class="col-md-12">
								<div class="form-group mb-3 d-none" id="publish_time">
									<label class="form-label" for="publish_time">{{__('adminstaticword.Publish')}} Date & Time <span class="text-danger">*</span></label>
									<input type="text" name="publish_time" id="publish_time_val" class="form-control datetimepickerDesablePreviousDay" placeholder="">
								</div>
							</div>
							
						</div>
					</div>
				</div>
				<div class="col-md-6 col-xs-12">
					<h6>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Instruction') }}</h6>
					<div class="form-group mb-3">
						<textarea id="instruction" rows="8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="instruction"></textarea>
					</div>
				</div>
			</div>
		</div>
	</div>
	
	<div id="exam_configuration"></div>
</form>
@endsection
@section('scripts')
<script type="text/javascript">
var route_template = "{{route('exam_setup.template')}}?";
var route_exam_config = '{!! $exam_config_ajax_url !!}';

$('.online_off_line_exam').on('change',function(){

	var online_off_line_exam = $(this).val();

	if(online_off_line_exam == 'off')
	{
		$('.online_off_line').hide();
	}
	else
	{
		$('.online_off_line').show();
	}

	getConfigurationData();
	
});


function offlinehideShow()
{

	var online_off_line_exam = $('input[name="exam_method"]:checked').val();

	console.log(online_off_line_exam);


	if(online_off_line_exam == 'off')
	{
		$('.online_off_line').hide();
	}
	else
	{
		$('.online_off_line').show();
	}
	
}
</script>
<script>
$(document).ready(function () {
    function updateAnswerOptions(questionType) {
        if (questionType === 's') { // Subjective
            $('#uploadOnly, #useEditor, #both').prop('disabled', false);
        } else if (questionType === 'ob') { // Objective
            $('#uploadOnly, #both').prop('disabled', true).prop('checked', false);
            $('#useEditor').prop('disabled', false).prop('checked', true);
        } else { // All Type
            $('#uploadOnly, #useEditor, #both').prop('disabled', false);
        }
    }

    // Initial check on page load
    updateAnswerOptions($('input[name="question_type"]:checked').val());

    // Bind change event
    $('input[name="question_type"]').on('change', function () {
        const selectedType = $(this).val();
        updateAnswerOptions(selectedType);
    });
});
</script>
<script src='{{asset(theme."assets/page/exam_configuration.js?v=".time())}}'></script>
@endsection  
