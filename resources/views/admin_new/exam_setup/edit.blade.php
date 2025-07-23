@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('exam_setup')}}">{{'Online ' . __('adminstaticword.Examination')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Edit').' '. __('adminstaticword.Examination'))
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
      <h5 class="card-header">{{__('adminstaticword.Edit')}} {{__('adminstaticword.Examination')}}</h5>
    </div>
  </div>
</div>

<form id="validation-form" method="post" action="{{ route('exam_setup.edit',$per_info->examination_id) }}">
	{{csrf_field()}}
	<input type="hidden" id="examination_configuration_id" name="examination_configuration_id" value="{{$per_info->examination_configuration_id}}"> 
	<input type="hidden" name="exam_type" value="{{$exam_type_arr[$exam_type]}}">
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

				@if($per_info->exam_method == 'off')

				<a href="{{route('myexams.questionPaperTemplate',[$per_info->examination_id,'preview'])}}" class="step-trigger" aria-selected="false">
				@else

				<a href="{{route('exam_setup.assignQuestionSelection',[$per_info->examination_id])}}" class="step-trigger" aria-selected="false">
				@endif	
					
					<span class="bs-stepper-circle">2</span>
					<span class="bs-stepper-label">
						<span class="bs-stepper-title">{{ __('adminstaticword.add_questions') }}</span>
						<span class="bs-stepper-subtitle">Add Questions to exam paper</span>
					</span>
				</a>
			</div>
		</div>
		<div class="bs-stepper-content">
			<div class="row">
			<div class="col-md-6 col-xs-12 ">
				<div class="card card-hover-border-gray mb-3">
					<div class="card-body">
						<div class="col-md-12 d-none">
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
								<label class="form-label" for="template_name">Select Template</label>
								<select id="select_template" name="template_name" class="form-select select2" data-allow-clear="true" data-placeholder="Select Template">
									<option value="">Select Template</option>
									@foreach($template_list as $key=>$value)
									<option value="{{$value->id}}">{{$value->name}}</option>
									@endforeach
								</select>
							</div>
						</div>
						<div class="col-md-12">
							<div class="form-group mb-3">
								<label class="form-label" for="name">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
								<input type="text" name="name" value="{{$per_info->name}}" class="form-control" placeholder="{{ __('adminstaticword.exam_title_placeholder')}} {{$exam_type_text}}">
							</div>
						</div>

						@if(permissionCheck(['grading_scheme_list','All Permission']))
							<div class="col-md-12">
								<label for="" class="mb-1" style="font-size:11px;">BASIC SETTINGS</label>
								<div class="form-group mb-3" id="exam_grade_container">
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="is_graded_exam" id="inlineRadio3" value="y" {{$per_info->is_graded_exam == 'y' ? 'checked' : ''}}>
										<label class="form-check-label" for="inlineRadio3">{{ __('adminstaticword.Graded') }}</label>
									</div>
									<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="is_graded_exam" id="inlineRadio4" value="n" {{$per_info->is_graded_exam == 'n' ? 'checked' : ''}}>
										<label class="form-check-label" for="inlineRadio4">{{ __('adminstaticword.NonGraded') }}</label>
									</div>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group mb-2 {{ $per_info->is_graded_exam == 'y' ? '' : 'd-none' }}" id="integrated_course">
									<label class="form-label" for="integrated_course_id">Select Course <span class="text-danger">*</span></label>
									<select id="select_course" name="integrated_course_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Course">
										<option value="">Select Course</option>
										@foreach($client_courses as $key => $value)
											<option value="{{ $value->id }}" {{ $per_info->integrated_course_id == $value->id ? 'selected' : '' }}>
													{{ $value->title }}
											</option>
										@endforeach
									</select>
								</div>
							</div>
						@endif

						<div class="row">
								<!-- Offline Proctoring -->
								{{-- <div class="col-sm-6">
										<div class="form-group mb-3">
												<label class="form-label fw-bold d-block">Offline Proctoring <span class="text-danger">*</span></label>
												<div class="btn-group" role="group" aria-label="Offline Proctoring Toggle">
														<input type="radio" class="btn-check" name="is_live_streaming_required" id="is_live_streaming_required1" value="y"
																{{ (isset($per_info) && $per_info->is_live_streaming_required == 'y') ? 'checked' : '' }}>
														<label class="btn btn-outline-primary btn-sm waves-effect" for="is_live_streaming_required1">{{ __('adminstaticword.Yes') }}</label>

														<input type="radio" class="btn-check" name="is_live_streaming_required" id="is_live_streaming_required2" value="n"
																{{ (isset($per_info) && $per_info->is_live_streaming_required == 'n') ? 'checked' : '' }}>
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
															<input type="radio" class="btn-check" name="is_photo_verification_required" id="is_photo_verification_required1" value="y" {{ $ai_image_proctoring == 'y' ? 'checked' : '' }}
																	{{ (isset($per_info) && $per_info->is_photo_verification_required == 'y') ? 'checked' : '' }}>
															<label class="btn btn-outline-primary btn-sm waves-effect" for="is_photo_verification_required1">{{ __('adminstaticword.Yes') }}</label>

															<input type="radio" class="btn-check" name="is_photo_verification_required" id="is_photo_verification_required2" value="n" {{ $ai_image_proctoring == 'n' ? 'checked' : '' }}
																	{{ (isset($per_info) && $per_info->is_photo_verification_required == 'n') ? 'checked' : '' }}>
															<label class="btn btn-outline-primary btn-sm waves-effect" for="is_photo_verification_required2">{{ __('adminstaticword.No') }}</label>
													</div>
											</div>
									</div>

									<div class="col-md-6">
										<div class="form-group mb-3">
											<label class="form-label" for="mercy_misbehaviour">Mercy Misbehaviour</label>
											<input type="number" name="mercy_misbehaviour" value="{{ $per_info->mercy_misbehaviour }}" class="form-control" placeholder="" step="=2" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"  min="1">
										</div>
									</div>
								@endif
						</div>

						<div class="row">
							<div class="col-sm-6">
								<div class="form-group mb-3">
									<label>Answer Type <span class="text-danger">*</span> </label>
									<select class="form-control select2" name="answer_sheet" style="width: 100%;">
										<option value="onf" {{ $per_info->answer_sheet == 'onf' ? 'selected' : '' }}>Upload</option>
										<option value="ue" {{ $per_info->answer_sheet == 'ue' ? 'selected' : '' }}>Editor/Option</option>
										<option value="bo" {{ $per_info->answer_sheet == 'bo' ? 'selected' : '' }}>Both</option>
									</select>
								</div>
							</div>

							<div class="col-sm-6">
								<div class="form-group mb-3">
									<label class="form-label" for="name">Full Marks<span class="text-danger">*</span></label>
									<input type="number" name="total_marks" value="{{ $per_info->total_marks }}" class="form-control" placeholder="">
								</div>
							</div>
						</div>


						<!-- Question Type -->
						{{-- <div class="mb-3">
								<label class="form-label fw-bold">Question Type:</label>
								<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="question_type" id="allType" value="at" 
													{{ $per_info->question_type == 'at' ? 'checked' : '' }}>
										<label class="form-check-label" for="allType">Others</label>
								</div>
								<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="question_type" id="subjective" value="s"
													{{ $per_info->question_type == 's' ? 'checked' : '' }}>
										<label class="form-check-label" for="subjective">Subjective</label>
								</div>
								<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="question_type" id="objective" value="ob"
													{{ $per_info->question_type == 'ob' ? 'checked' : '' }}>
										<label class="form-check-label" for="objective">Objective</label>
								</div>
						</div>

						<!-- Answer Sheet -->
						<div class="mb-3">
								<label class="form-label fw-bold">Answer Type:</label>
								<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="answer_sheet" id="uploadOnly" value="onf"
													{{ $per_info->answer_sheet == 'onf' ? 'checked' : '' }}>
										<label class="form-check-label" for="uploadOnly">Upload</label>
								</div>
								<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="answer_sheet" id="useEditor" value="ue"
													{{ $per_info->answer_sheet == 'ue' ? 'checked' : '' }}>
										<label class="form-check-label" for="useEditor">Editor/Option</label>
								</div>
								<div class="form-check form-check-inline">
										<input class="form-check-input" type="radio" name="answer_sheet" id="both" value="bo"
													{{ $per_info->answer_sheet == 'bo' ? 'checked' : '' }}>
										<label class="form-check-label" for="both">Both</label>
								</div>
						</div> --}}

						<div class="row d-none">
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="defaultFormControlInput" class="form-label">{{__('adminstaticword.number_of_set')}}<span class="text-danger">*</span></label>
									<input type="text" name="number_of_set" value="{{$per_info->number_of_set}}" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.number_of_set')}}"  >
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="defaultFormControlInput" class="form-label">{{__('adminstaticword.suffle_set')}}<span class="text-danger">*</span></label>
									<input type="text" name="number_of_suffle_set" value="{{$per_info->number_of_suffle_set}}" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.suffle_set')}}"  >
								</div>
							</div>
						</div>


						{{-- <div class="col-md-12">
							<div class="form-group mb-3">
								<label class="form-label" for="name">Full Marks<span class="text-danger">*</span></label>
								<input type="text" name="total_marks" value="{{$per_info->total_marks}}" class="form-control" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" min="1" required>
							</div>
						</div> 
						<div class="col-md-12">
							<div class="form-group mb-3">
								<label class="form-label" for="mercy_misbehaviour">Mercy Misbehaviour</label>
								<input type="number" name="mercy_misbehaviour" value="{{$per_info->mercy_misbehaviour}}" class="form-control" placeholder="" step="=2" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"  min="1">
							</div>
						</div> --}}

						<div class="col-md-12 d-none">
							<div class="form-group mb-3">
								<div class="form-check form-check-inline">
									<input class="form-check-input online_off_line_exam" type="radio" name="exam_method" id="online_exam" value="on" {{$per_info->exam_method == 'on' ? 'checked' : ''}}>
									<label class="form-check-label" for="online_exam">{{ __('adminstaticword.Online') }} {{ __('adminstaticword.Exam') }}</label>
								</div>
								<div class="form-check form-check-inline">
									<input class="form-check-input online_off_line_exam" type="radio" name="exam_method" id="offline_exam" value="off" {{$per_info->exam_method == 'off' ? 'checked' : ''}}>
									<label class="form-check-label" for="offline_exam">{{ __('adminstaticword.Offline') }} {{ __('adminstaticword.Exam') }}</label>
								</div>
							</div>
						</div>

						<div class="col-md-12">
							<div class="form-group mb-3 online_off_line" @if($per_info->exam_method=='off') style="display:none" @endif>
								<div class="form-check-inline">
									<input class="form-check-input me-1" type="checkbox" name="require_attendance_in_centre" id="require_attendance_in_centre" value="y" {{$per_info->require_attendance_in_centre == 'y' ? 'checked' : ''}}/>
									<label class="form-check-label" for="require_attendance_in_centre"> {{ __('adminstaticword.attendance_required_in_center') }} ?</label>
								</div>
							</div>
						</div>

            <div class="col-md-12 mt-2">
              <div class="form-group mb-3 online_off_line" @if($per_info->exam_method=='off') style="display:none" @endif>
                <div class="form-check-inline">
                  <input class="form-check-input me-1" type="checkbox" name="has_manual_submit" id="has_manual_submit" value="y"  {{$per_info->has_manual_submit == 'y' ? 'checked' : ''}}/>
                  <label class="form-check-label" for="has_manual_submit"> {{ __('adminstaticword.has_manual_submit') }} ?</label>
                </div>
              </div>
            </div>

						<div class="col-md-12 mt-2">
							<div class="form-group mb-3">
								<div class="form-check-inline">
									<input class="form-check-input me-1" type="checkbox" name="attachment_allow_for_subjective_exam" id="attachment_allow_for_subjective_exam" value="y" {{$per_info->attachment_allow_for_subjective_exam == 'y' ? 'checked' : ''}}/>
									<label class="form-check-label" for="attachment_allow_for_subjective_exam"> {{ __('adminstaticword.allowed_subjective_questions') }} ?</label>
								</div>
							</div>
						</div>

						<div class="row d-none">

							<div class="col-md-6">
								<div class="form-group mb-2">
									<label class="form-label" for="examination_schedule_id">{{ __('adminstaticword.schedule') }}  <span class="text-danger"></span></label>
									<select id="examination_schedule_id" name="examination_schedule_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule') }}">
										<option value="">Select {{ __('adminstaticword.schedule') }} </option>
										@foreach($schedule_list as $name)
										<option value="{{$name->examination_schedule_id }}" {{$per_info->examination_schedule_id == $name->examination_schedule_id  ? 'selected' : ''}}>{{$name->schedule_title}}</option>
										@endforeach
									</select>
								</div>
							</div>

							<div class="col-md-6">
								<div class="form-group mb-2">
									<label class="form-label" for="examination_schedule_details_id">{{ __('adminstaticword.schedule') }}  <span class="text-danger"></span></label>
									<select id="examination_schedule_details_id" name="examination_schedule_details_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule') }}">
										
										<option value="">Select {{ __('adminstaticword.schedule') }} </option>
										@if($schedule_details)
											@foreach($schedule_details as $name)
											<option value="{{$name->examination_schedule_details_id }}" {{$per_info->examination_schedule_details_id == $name->examination_schedule_details_id  ? 'selected' : ''}}>{{$name->title}}</option>
											@endforeach
										@endif
										
									</select>
								</div>
							</div>

						</div>
						@if($edit_mode == 'disabled')
						<input type="hidden" name="examination_name_id" value="{{$per_info->examination_name_id}}">
						<input type="hidden" name="exam_template_type" value="{{$per_info->exam_template_type}}">
						<input type="hidden" name="schedule_type" value="{{$per_info->schedule_type}}">
						@endif
						<div class="col-md-12">
							<div class="form-group mb-2">
								<label class="form-label" for="examination_name_id">{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
								<select id="examination_name_id" name="examination_name_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}"  {{$edit_mode}}>
									<option value="">Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}</option>
									@foreach($exam_name as $name)
									<option value="{{$name->examination_name_id }}" {{$per_info->examination_name_id == $name->examination_name_id  ? 'selected' : ''}}>{{$name->name}}</option>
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
										<option value="ns" {{$per_info->exam_template_type == 'ns' ? 'selected' : ''}}>{{ __('adminstaticword.no_sectional') }}  {{$exam_type_text}}</option>
										<option value="st" {{$per_info->exam_template_type == 'st' ? 'selected' : ''}}>{{ __('adminstaticword.sectional_timed') }}  {{$exam_type_text}}</option>
										<option value="snt" {{$per_info->exam_template_type == 'snt' ? 'selected' : ''}}>{{ __('adminstaticword.sectional_nontimed') }}  {{$exam_type_text}}</option>
									</select>
								</div>
							</div>

							<div class="col-md-6">
								<div class="form-group mb-2 {{$per_info->exam_template_type == 'ns' ? 'd-none' : ''}}" id="number_of_section_container">
									<label class="form-label" for="number_of_section">Number of Section <span class="text-danger">*</span></label>
									<select id="" name="" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }}"  {{$edit_mode}}>
										@for ($i = 2; $i <= 12; $i++)
										<option value="{{$i}}" {{$number_of_section == $i ? 'selected' : ''}}>{{$i}}</option>
										@endfor
									</select>
									<input type="hidden"  id="number_of_section" name="number_of_section" value="{{$number_of_section}}">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md col-xs-12" id="exam_schedule_type_container">
								<div class="form-group mb-2">
									<label class="form-label" for="schedule_type">{{ __('adminstaticword.schedule_type') }} <span class="text-danger">*</span></label>
									<select id="schedule_type" name="schedule_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule_type') }}"  {{$edit_mode}}>
										<option value="">Select {{ __('adminstaticword.schedule_type') }}</option>
										<option value="npt" {{$per_info->schedule_type == "npt" ? 'selected' : ''}}>{{ __('adminstaticword.timer_doesnot_pause') }}</option>
										<option value="pt" {{$per_info->schedule_type == "pt" ? 'selected' : ''}}>{{ __('adminstaticword.timer_pauses') }}</option>
										<option value="nt" {{$per_info->schedule_type == "nt" ? 'selected' : ''}}>{{ __('adminstaticword.no_timer') }}</option>
									</select>
								</div>
							</div>

							<div class="col-md col-xs-12">
								<div class="form-group mb-2">
									<label class="form-label" for="result_publish_type">{{ __('Result') }} {{ __('Type') }} <span class="text-danger">*</span></label>
									<select id="result_publish_type" name="result_publish_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('Result') }} {{ __('Type') }}">
									<option value="">Select {{ __('Result') }} {{ __('Type') }}</option> 
									{{-- <option value="i" {{$per_info->result_publish_type == "i" ? 'selected' : ''}}>{{ __('adminstaticword.Instance') }}</option> --}}
									<option value="ba" {{$per_info->result_publish_type == "ba" ? 'selected' : ''}}>{{ __('adminstaticword.By') }} {{ __('adminstaticword.Admin') }}</option>
									{{-- <option value="pd" {{$per_info->result_publish_type == "pd" ? 'selected' : ''}}>{{ __('adminstaticword.Fixed') }} {{ __('adminstaticword.Date') }}</option> !--}}
									</select>
								</div>
							</div>
						</div>

						<div class="col-md-12">
							<div class="form-group mb-3 {{$per_info->result_publish_type == 'i' || $per_info->result_publish_type == 'ba' ? 'd-none' : ''}}" id="publish_time">
								<label class="form-label" for="publish_time">{{__('adminstaticword.Publish')}} Date & Time <span class="text-danger">*</span></label>
								<input type="text" name="publish_time" id="publish_time_val" class="form-control datetimepicker" placeholder="">
							</div>
						</div>
						
					</div>
				</div>
			</div>
			<div class="col-md-6 col-xs-12">
				<h6>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Instruction') }}</h6>
				<div class="form-group mb-3">
					<textarea id="instruction" rows="8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="instruction">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($per_info->instruction) !!}</textarea>
				</div>
			</div>
			</div>
		</div>
	</div>
	<div id="exam_configuration">
		
	</div>
</form>

@endsection
@section('scripts')
<script type="text/javascript">
var route_template = "{{route('exam_setup.template')}}?";
var route_exam_config = '{!! $exam_config_ajax_url !!}';


$('.online_off_line_exam').on('change',function(){

	var online_off_line_exam = $(this).val();

	console.log(online_off_line_exam);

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

	console.log(123);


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
@if($edit_mode == 'disabled')
<script type="text/javascript">
$(window).on('load', function() {
	$('#exam_template_type').prop('disabled', true);
});
</script>
@endif
<script>
$(document).ready(function () {
    function updateAnswerOptions(questionType) {
        if (questionType === 's') { // Subjective
            $('#uploadOnly, #useEditor, #both').prop('disabled', false);
        } else if (questionType === 'ob') { // Objective
            $('#uploadOnly, #both')
                .prop('disabled', true)
                .prop('checked', false);
            $('#useEditor')
                .prop('disabled', false)
                .prop('checked', true);
        } else { // All Type or Others
            $('#uploadOnly, #useEditor, #both').prop('disabled', false);
        }
    }

    // Initial setup for edit mode
    let initialQuestionType = $('input[name="question_type"]:checked').val();
    updateAnswerOptions(initialQuestionType);

    // Handle change event
    $('input[name="question_type"]').on('change', function () {
        const selectedType = $(this).val();
        updateAnswerOptions(selectedType);
    });
});
</script>
<script src='{{asset(theme."assets/page/exam_configuration.js?v=".time())}}'></script>
@endsection  
