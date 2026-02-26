@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Curriculum</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('course.index')}}">Active Course</a>
</li>
@if(isset($course_details))
<li class="breadcrumb-item">
  <a href="{{route('course.content',$cid)}}">{{$course_details->title}} ({{$course_details->course_code}})</a>
</li>
@endif
@endsection

@section('title', __('adminstaticword.Edit').' '. __('adminstaticword.Assignment_setting'))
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

@php
$number_of_section = 1; $i = 0;
@endphp
@for ($i = 0; $i < $number_of_section; $i++)
@php
$have_same_marks = isset($examination_configuration_details) ? ($examination_configuration_details['question_marks'] ? 'on' : 'off') : '';
$total_number_question = isset($examination_configuration_details['total_number_question']) ? $examination_configuration_details['total_number_question'] : '';
$pass_marks = isset($examination_configuration_details['pass_marks']) ? $examination_configuration_details['pass_marks'] : '';
$question_marks = isset($examination_configuration_details['question_marks']) ? $examination_configuration_details['question_marks'] : '';
@endphp
@endfor


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{__('adminstaticword.Edit')}} {{__('adminstaticword.Assignment_setting')}}</h5>
    </div>
  </div>
</div>

<form id="exam_configuration_form" method="post" action="{{ route('course_contain_exam_setup.assignmentEdit',[$per_info->examination_id, $cid]) }}">
	{{csrf_field()}}
	<input type="hidden" id="examination_configuration_id" name="examination_configuration_id" value="{{$per_info->examination_configuration_id}}"> 
	<input type="hidden" name="exam_type" value="{{$exam_type_arr[$exam_type]}}">
	<input type="hidden" name="cid" value="{{$cid}}">	
	<input type="hidden" name="lid" value="{{$lid}}">
	<div id="wizard-validation" class="bs-stepper linear">
		<div class="bs-stepper-header">
			<div class="step active" data-target="#account-details-validation">
				<button type="button" class="step-trigger" aria-selected="true">
					<span class="bs-stepper-circle">1</span>
					<span class="bs-stepper-label mt-1">
						<span class="bs-stepper-title">{{ __('adminstaticword.Assignment_setting') }}</span>
						<!-- <span class="bs-stepper-subtitle">Setup Exam Settings</span> -->
					</span>
				</button>
			</div>
			<div class="line">
				<i class="ti ti-chevron-right"></i>
			</div>
			<div class="step" data-target="#personal-info-validation">
				<a href="{{route('course_contain_exam_setup.assignQuestionSelection',[$per_info->examination_id, $cid, $lid])}}" class="step-trigger" aria-selected="false">
					<span class="bs-stepper-circle">2</span>
					<span class="bs-stepper-label">
						<span class="bs-stepper-title">{{ __('adminstaticword.add_questions') }}</span>
						<!-- <span class="bs-stepper-subtitle">Add Questions to exam paper</span> -->
					</span>
				</a>
			</div>
		</div>
		<div class="bs-stepper-content">
			<div class="row">
			<div class="col-md-6 col-xs-12">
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
						@endif

						<div class="col-md-12 mt-2">
							<div class="form-group mb-3">
								<div class="form-check-inline">
									<input class="form-check-input me-1" type="checkbox" name="attachment_allow_for_subjective_exam" id="attachment_allow_for_subjective_exam" value="y" {{$per_info->attachment_allow_for_subjective_exam == 'y' ? 'checked' : ''}}/>
									<label class="form-check-label" for="attachment_allow_for_subjective_exam"> {{ __('adminstaticword.allowed_subjective_questions') }} ?</label>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-md col-xs-12" id="exam_schedule_type_container">
								<div class="form-group mb-2">
									<label class="form-label" for="total_number_question">{{__('adminstaticword.Total')}} {{__('adminstaticword.question')}} <span class="text-danger">*</span></label>
									<input  required name="total_number_question[0]" type="number" value="{{$total_number_question}}" data-index="0" class="form-control total-number-question clear_txt" placeholder=""/>
								</div>
							</div>

							<div class="col-md col-xs-12" id="exam_schedule_type_container">
								<div class="form-group mb-2">
									<label class="form-label" for="total_number_question">{{__('adminstaticword.Pass')}} {{__('adminstaticword.Marks')}} <span class="text-danger">*</span></label>
									<input value="{{$pass_marks}}" name="pass_marks[0]" type="number" class="form-control" placeholder="" required />
									
								</div>
							</div>							
						</div>


						<div class="col-md-12">
							<div class="form-group mb-3">
								<label class="form-label" for="name">Total Marks<span class="text-danger">*</span></label>
								<input type="number" name="total_marks" value="{{$per_info->total_marks}}" class="form-control" placeholder="">
							</div>
						</div>


						<div class="col-md-12 d-none">
							<div class="form-group mb-2">
								<label class="form-label" for="examination_name_id">{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
								<select id="examination_name_id" name="examination_name_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}">
									<option value="">Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}</option>
									@foreach($exam_name as $name)
									<option value="{{$name->examination_name_id }}" {{$per_info->examination_name_id == $name->examination_name_id  ? 'selected' : ''}}>{{$name->name}}</option>
									@endforeach
								</select>
							</div>
						</div>

						<div class="row">
							<div class="col-md-6 d-none">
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
									<select id="number_of_section" name="number_of_section" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Configuration') }} {{ __('adminstaticword.Type') }}">
										@for ($i = 2; $i <= 9; $i++)
										<option value="{{$i}}" {{$number_of_section == $i ? 'selected' : ''}}>{{$i}}</option>
										@endfor
									</select>
								</div>
							</div>
						</div>


						{{-- <div class="col-md col-xs-12 same-marks-container">
							<div class="card m-1">
								<div class="card-body px-2 py-2">
									<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
										<label class="form-label" for="have_same_marks">Same Marks for all Questions <span class="text-danger">*</span></label>
										<div class="btn-group have-same-marks" role="group" aria-label="Basic radio toggle button group">
											<input type="radio" class="btn-check" name="have_same_marks[0]" id="have_same_marks00" value="on" {{$have_same_marks == 'on' ? 'checked' : ''}}>
											<label class="btn btn-outline-primary waves-effect" for="have_same_marks00">{{ __('adminstaticword.Yes') }}</label>
											<input type="radio" class="btn-check" name="have_same_marks[0]" id="have_same_marks10"  value="off" {{$have_same_marks != 'on' ? 'checked' : ''}}>
											<label class="btn btn-outline-primary waves-effect" for="have_same_marks11">{{ __('adminstaticword.No') }}</label>
										</div>
									</div>
								</div>
							</div>
							<div class="form-group mt-2 px-1">
								<input class="form-control effect_on question-marks" type="text" name="question_marks[0]" value="{{$question_marks}}"  placeholder="Enter the marks for each question" {{$have_same_marks != 'on' ? 'disabled' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
							</div>
						</div> --}}

						<div class="col-md col-xs-12 same-marks-container">
							<div class="card m-1">
								<div class="card-body px-2 py-2">
									<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
										<label class="form-label" for="have_same_marks">Same Marks for all Questions <span class="text-danger">*</span></label>
										<div class="btn-group have-same-marks" role="group" aria-label="Basic radio toggle button group">
											<input type="radio" class="btn-check" name="have_same_marks[0]" id="have_same_marks00" value="on" onclick="document.querySelector('.question-marks').removeAttribute('disabled')" {{$have_same_marks == 'on' ? 'checked' : ''}}>
											<label class="btn btn-outline-primary waves-effect" for="have_same_marks00">{{ __('adminstaticword.Yes') }}</label>
											<input type="radio" class="btn-check" name="have_same_marks[0]" id="have_same_marks10" value="off" onclick="document.querySelector('.question-marks').setAttribute('disabled', 'disabled')" {{$have_same_marks != 'on' ? 'checked' : ''}}>
											<label class="btn btn-outline-primary waves-effect" for="have_same_marks10">{{ __('adminstaticword.No') }}</label>
										</div>
									</div>
								</div>
							</div>
							<div class="form-group mt-2 px-1">
								<input class="form-control effect_on question-marks" type="text" name="question_marks[0]" value="{{$question_marks}}" placeholder="Enter the marks for each question" {{$have_same_marks != 'on' ? 'disabled' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
							</div>
						</div>

						{{-- <div class="row">
							<div class="col-md col-xs-12" id="exam_schedule_type_container">
								<div class="form-group mb-2">
									<label class="form-label" for="publish_date">Publish Date<span class="text-danger">*</span></label>
									<div class="input-group datetimepicker datetimepicker-disable-past  has-end-datetimepicker" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd">
										<input type="text" id="start_date" name="publish_date" class="form-control" placeholder="DD-MM-YYYY" value="{{date('d-m-Y H:i:s', strtotime($per_info->publish_date))}}" autocomplete="off" data-input>
										<span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
									</div>
								</div>
							</div>

							<div class="col-md col-xs-12" id="exam_schedule_type_container">
								<div class="form-group mb-2">
									<label class="form-label" for="name">Last Date to Submit<span class="text-danger">*</span></label>
									<div class="input-group datetimepicker datetimepicker-disable-past" id="dateTimePickerEnd" data-enddatepicker=".end-datepicker">
										<input type="text" id="end_date" name="end_date" class="form-control" placeholder="DD-MM-YYYY" value="{{date('d-m-Y H:i:s', strtotime($per_info->end_date))}}" autocomplete="off" data-input>
										<span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
									</div>
									
								</div>
							</div>							
						</div> --}}

						<div class="row d-none">
							<div class="col-md col-xs-12" id="exam_schedule_type_container">
								<div class="form-group mb-2">
									<label class="form-label" for="schedule_type">{{ __('adminstaticword.schedule_type') }} <span class="text-danger">*</span></label>
									<select id="schedule_type" name="schedule_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.schedule_type') }}">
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
									<option value="i" {{$per_info->result_publish_type == "i" ? 'selected' : ''}}>{{ __('adminstaticword.Instance') }}</option>
									<option value="ba" {{$per_info->result_publish_type == "ba" ? 'selected' : ''}}>{{ __('adminstaticword.By') }} {{ __('adminstaticword.Admin') }}</option>
									<option value="pd" {{$per_info->result_publish_type == "pd" ? 'selected' : ''}}>{{ __('adminstaticword.Fixed') }} {{ __('adminstaticword.Date') }}</option>
									</select>
								</div>
							</div>
						</div>

						{{--<div class="col-md-12">
							<div class="form-group mb-3 {{$per_info->result_publish_type == 'i' ? 'd-none' : ''}}" id="publish_time">
								<label class="form-label" for="publish_time">{{__('adminstaticword.Publish')}} Date & Time <span class="text-danger">*</span></label>
								<input type="text" name="publish_time" value="{{date('d-m-Y H:i', strtotime($per_info->publish_time))}}" id="publish_time_val" class="form-control datetimepickerDesablePreviousDay" placeholder="">
							</div>
						</div>--}}
						
					</div>
				</div>
			</div>
			<div class="col-md-6 col-xs-12">
				<h6>{{ __('adminstaticword.Assignment') }} {{ __('adminstaticword.Instruction') }}</h6>
				<div class="form-group mb-3">
					<textarea id="instruction" rows="8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="instruction">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($per_info->instruction) !!}</textarea>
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
var route_template = "{{route('course_contain_exam_setup.template')}}?";
var route_exam_config = '{!! $exam_config_ajax_url !!}';
</script>
<script src='{{asset(theme."assets/page/course_contain_exam_configuration_assignment.js?v=".time())}}'></script>
@endsection  
