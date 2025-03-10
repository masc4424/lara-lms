@php

$question_navigation = $exam_info ? $exam_info->question_navigation : 'y';
$shuffle_question = $exam_info ? $exam_info->shuffle_question : 'n';
$exam_review_by_student = $exam_info ? $exam_info->exam_review_by_student : 'n';
$have_grace_time = $exam_info ? $exam_info->have_grace_time : 'off';

$grace_time = $have_grace_time == 'off' ? 'off' : ($exam_info ? $exam_info->grace_time : 'off');
$is_fixed_end_time = $exam_info ? $exam_info->is_fixed_end_time : 'off';

$is_end_time_alert = $exam_info ? $exam_info->is_end_time_alert : 'off';

$endtimealert_duration = $exam_info ? $exam_info->endtimealert_duration : '';

$exam_method = $exam_method;
@endphp

<div class="card mt-3 py-2 px-2 online_off_line">
	<div class="row g-1">
		<div class="col-md-4 col-xs-12">
			<div class="card m-1">
				<div class="card-body px-2 py-2">
					<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
						<label class="form-label" for="question_navigation">{{ __('adminstaticword.question_navigation') }} <span class="text-danger">*</span></label>
						<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
							<input type="radio" class="btn-check" name="question_navigation" id="question_navigation1" value="y" {{$question_navigation == 'y' ? 'checked' : ''}}>
							<label class="btn btn-outline-primary btn-sm waves-effect" for="question_navigation1">{{ __('adminstaticword.Yes') }}</label>
							<input type="radio" class="btn-check" name="question_navigation" id="question_navigation2" value="n" {{$question_navigation == 'n' ? 'checked' : ''}}>
							<label class="btn btn-outline-primary btn-sm waves-effect" for="question_navigation2">{{ __('adminstaticword.No') }}</label>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-4 col-xs-12">
			<div class="card m-1">
				<div class="card-body px-2 py-2">
					<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
						<label class="form-label" for="shuffle_question">{{ __('adminstaticword.shuffle_questions') }} <span class="text-danger">*</span></label>
						<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
							<input type="radio" class="btn-check" name="shuffle_question" id="shuffle_question1" value="y" {{$shuffle_question == 'y' ? 'checked' : ''}}>
							<label class="btn btn-outline-primary btn-sm waves-effect" for="shuffle_question1">{{ __('adminstaticword.Yes') }}</label>
							<input type="radio" class="btn-check" name="shuffle_question" id="shuffle_question2" value="n" {{$shuffle_question == 'n' ? 'checked' : ''}}>
							<label class="btn btn-outline-primary btn-sm waves-effect" for="shuffle_question2">{{ __('adminstaticword.No') }}</label>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-4 col-xs-12">
			<div class="card m-1">
				<div class="card-body px-2 py-2">
					<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
						<label class="form-label" for="template_name">Post Exam Review By Students <span class="text-danger">*</span>
							<i
							class="ti ti-help text-muted ti-xs"
							data-bs-toggle="tooltip"
							data-bs-placement="top"
							title="Applicable for only the Descriptive Question in exam."></i>
						</label>
						<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
							<input type="radio" class="btn-check" name="exam_review_by_student" id="exam_review_by_student1" value="y" {{$exam_review_by_student == 'y' ? 'checked' : ''}}>
							<label class="btn btn-outline-primary btn-sm waves-effect" for="exam_review_by_student1">{{ __('adminstaticword.Yes') }}</label>
							<input type="radio" class="btn-check" name="exam_review_by_student" id="exam_review_by_student2" value="n" {{$exam_review_by_student == 'n' ? 'checked' : ''}}>
							<label class="btn btn-outline-primary btn-sm waves-effect" for="exam_review_by_student2">{{ __('adminstaticword.No') }}</label>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@if($exam_template_type == 'ns' || $exam_template_type == 'snt')
	@php
	if($exam_template_type == 'snt') {
		$duration = isset($examination_configuration_details) ? $examination_configuration_details[0]->duration_in_minutes : '';
	} else {
		$duration = isset($examination_configuration_details) ? $examination_configuration_details->duration_in_minutes : '';
	}
	@endphp
	@if($schedule_type != 'nt')
	<div class="card mt-3 py-2 px-3 online_off_line">
		<div class="row">
			<div class="col-md-6 col-xs-12">
				<div class="card m-1">
					<div class="card-body px-2 py-2">
						<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
							<label class="form-label" for="have_grace_time">{{ __('adminstaticword.HaveGraceTime') }} <span class="text-danger">*</span></label>
							<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
								<input type="radio" class="btn-check" name="have_grace_time" id="have_grace_time1" value="on" {{$have_grace_time == 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary btn-sm waves-effect" for="have_grace_time1">{{ __('adminstaticword.Yes') }}</label>
								<input type="radio" class="btn-check" name="have_grace_time" id="have_grace_time2"  value="off" {{$have_grace_time != 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary btn-sm waves-effect" for="have_grace_time2">{{ __('adminstaticword.No') }}</label>
							</div>
						</div>
					</div>
				</div>
				<div class="form-group mt-2 px-1">
					<input type="number" step="1" min="1" name="grace_time" value="{{$grace_time}}" id="grace_time" class="form-control" placeholder="Duration in mins"  {{$have_grace_time == 'on' ? 'required' : 'disabled'}} >
				</div>
			</div>
			<div class="col-md-6 col-xs-12">
				<div class="card m-1">
					<div class="card- px-2 py-2">
						<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
							<label class="form-label" for="template_name">{{__('adminstaticword.Is')}} {{__('adminstaticword.Fixed')}} {{__('adminstaticword.EndTime')}} <span class="text-danger">*</span></label>
							<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
								<input type="radio" class="btn-check" name="is_fixed_end_time" id="is_fixed_end_time1" value="on" {{$is_fixed_end_time == 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary btn-sm waves-effect" for="is_fixed_end_time1">{{ __('adminstaticword.Yes') }}</label>
								<input type="radio" class="btn-check" name="is_fixed_end_time" id="is_fixed_end_time2" value="off" {{$is_fixed_end_time != 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary btn-sm waves-effect" for="is_fixed_end_time2">{{ __('adminstaticword.No') }}</label>
							</div>
						</div>
					</div>
				</div>
				<div class="form-group mt-2 px-1">
					<input type="number" step="1" min="1" value="{{$duration}}" name="duration[0]" id="duration" class="form-control" placeholder="Duration in mins"  {{$is_fixed_end_time == 'on' ? 'disabled' : 'required'}} >
				</div>
			</div>
		</div>
	</div>

	<div class="card mt-3 py-2 px-3 online_off_line">
		<div class="row">
			<div class="col-md-6 col-xs-12">
				<div class="card m-1">
					<div class="card- px-2 py-2">
						<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
							<label class="form-label" for="template_name">
							{{__('adminstaticword.Exam')}}
							{{__('adminstaticword.EndTime')}} 
							{{__('adminstaticword.Alert')}} <span class="text-danger">*</span></label>
							<div class="btn-group" role="group" aria-label="Basic radio toggle button group">

								<input type="radio" class="btn-check" name="is_end_time_alert" id="is_end_time_alert1" value="on" {{$is_end_time_alert == 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary btn-sm waves-effect" for="is_end_time_alert1">{{ __('adminstaticword.Yes') }}</label>
								<input type="radio" class="btn-check" name="is_end_time_alert" id="is_end_time_alert2"  value="off" {{$is_end_time_alert != 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary btn-sm waves-effect" for="is_end_time_alert2">{{ __('adminstaticword.No') }}</label>


							</div>
						</div>
					</div>
				</div>
				<div class="form-group mt-2 px-1">

					<input type="number" step="1" min="1" name="endtimealert_duration" value="{{$endtimealert_duration}}" id="endtimealert_duration" class="form-control" placeholder="Exam end time alert in mins"  {{$is_end_time_alert == 'on' ? 'required' : 'disabled'}} >

				</div>
			</div>
		</div>
	</div>
	@endif
@elseif($exam_template_type == 'st')
	@if($schedule_type == 'npt')
	<div class="card mt-3 py-2 px-3 online_off_line">
		<div class="row">
			<div class="col-md-6 col-xs-12">
				<div class="card m-1">
					<div class="card- px-2 py-2">
						<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
							<label class="form-label" for="template_name">
							{{__('adminstaticword.Exam')}}
							{{__('adminstaticword.EndTime')}} 
							{{__('adminstaticword.Alert')}} <span class="text-danger">*</span></label>
							<div class="btn-group" role="group" aria-label="Basic radio toggle button group">

								<input type="radio" class="btn-check" name="is_end_time_alert" id="is_end_time_alert1" value="on" {{$is_end_time_alert == 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary btn-sm waves-effect" for="is_end_time_alert1">{{ __('adminstaticword.Yes') }}</label>
								<input type="radio" class="btn-check" name="is_end_time_alert" id="is_end_time_alert2"  value="off" {{$is_end_time_alert != 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary btn-sm waves-effect" for="is_end_time_alert2">{{ __('adminstaticword.No') }}</label>


							</div>
						</div>
					</div>
				</div>
				<div class="form-group mt-2 px-1">

					<input type="number" step="1" min="1" name="endtimealert_duration" value="{{$endtimealert_duration}}" id="endtimealert_duration" class="form-control" placeholder="Exam end time alert in mins"  {{$is_end_time_alert == 'on' ? 'required' : 'disabled'}} >

				</div>
			</div>
		</div>
	</div>
	@endif
@endif

@if($exam_template_type == 'ns')
	@php
	$examination_configuration_details_id  = isset($examination_configuration_details) ? $examination_configuration_details->examination_configuration_details_id  : '';
	$course_id = isset($examination_configuration_details) ? $examination_configuration_details->course_id : '';
	$group_name = isset($examination_configuration_details) ? $examination_configuration_details->group_name : '';
	$total_number_question = isset($examination_configuration_details) ? $examination_configuration_details->total_number_question : '';
	$pass_marks = isset($examination_configuration_details) ? $examination_configuration_details->pass_marks : '';
	$have_same_marks = isset($examination_configuration_details) ? ($examination_configuration_details->question_marks ? 'on' : 'off') : '';
	$question_marks = isset($examination_configuration_details) ? $examination_configuration_details->question_marks : '';
	$have_negative_marks = isset($examination_configuration_details) ? ($examination_configuration_details->negative_marks ? 'on' : 'off') : 'off';
	$negative_marks = isset($examination_configuration_details) ? $examination_configuration_details->negative_marks : '';
	$have_partial_marks = isset($examination_configuration_details) ? ($examination_configuration_details->partial_marks ? 'on' : 'off') : 'off';
	$partial_marks = isset($examination_configuration_details) ? $examination_configuration_details->partial_marks : '';
	$max_attempt_question = isset($examination_configuration_details) ? $examination_configuration_details->max_attempt_question : '';
	$note = isset($examination_configuration_details) ? $examination_configuration_details->note : '';
	$i=0;
	@endphp
	<input type="hidden" name="examination_configuration_details_id[{{$i}}]" value="{{$examination_configuration_details_id}}">
	<div class="card mt-3">
		<div class="card-body">
			<div class="row px-1">

				<div class="col-md-3 col-xs-12">
					<label class="form-label" for="have_grace_time">{{__('adminstaticword.Term')}} <i class="ti ti-help text-muted ti-xs" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Searching Parameter Only" data-bs-original-title="Searching Parameter Only" aria-describedby="tooltip587254"></i></label>
					<select id="term_id_0" data-id="term_id" name="term_id[0]" class="form-select filter_data select2" data-allow-clear="true" data-placeholder="All {{ __('adminstaticword.Term') }}" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" data-allow-clear="true" data-next-id="course_id_0">
						<option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
						@foreach($terms as $term)
						<option value="{{$term->term_id}}">{{$term->term_name}}</option>
						@endforeach
					</select>
				</div>			


				<div class="col-md-3 col-xs-12">
					<label class="form-label" for="have_grace_time">{{__('adminstaticword.Course')}} {{--<span class="text-danger">*</span>!--}}</label>
					<select id="course_id_0" name="course_id[0]" class="form-select select2" data-allow-clear="true" data-placeholder="All {{ __('adminstaticword.Course') }}">
						<option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
						@foreach($client_course as $course)
						<option value="{{$course->id}}" {{$course_id == $course->id ? 'selected' : ''}}>{{$course->title}}</option>
						@endforeach
					</select>
				</div>

				<div class="col-md-3 col-xs-12">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.Total')}} {{__('adminstaticword.question')}} <span class="text-danger">*</span></label>
					<input  required name="total_number_question[{{$i}}]" type="number" value="{{$total_number_question}}" data-index="{{$i}}" class="form-control total-number-question clear_txt is-invalid" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" min="1"/>
				</div>
				<div class="col-md-3 col-xs-12">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.Pass')}} {{__('adminstaticword.Marks')}} <span class="text-danger">*</span></label>
					<input value="{{$pass_marks}}" name="pass_marks[{{$i}}]" type="number" class="form-control" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" min="1" required />
				</div>
				<div class="col-md-3 col-xs-12 p-3">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.MaxAttemptQuestion')}} <span class="text-danger">*</span></label>
					<input value="{{$max_attempt_question}}" name="max_attempt_question[{{$i}}]" type="number" class="form-control effect_on" id="max_attempt_question{{$i}}" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" min="1" required />
				</div>
			</div>
			<div class="row mt-4">
				<div class="col-md-6 col-xs-12 negative-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_negative_marks">Negetive Marking (by %)
									<i
                                    class="ti ti-help text-muted ti-xs"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Enter 0-100 as percentage of marks per question."></i>
								</label>
								<div class="btn-group have-negative-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_negative_marks[{{$i}}]" id="have_negative_marks0{{$i}}" value="on" {{$have_negative_marks == 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary btn-sm waves-effect" for="have_negative_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_negative_marks[{{$i}}]" id="have_negative_marks1{{$i}}"  value="off" {{$have_negative_marks != 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary btn-sm waves-effect" for="have_negative_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<input value="{{$negative_marks}}" name="negative_marks[{{$i}}]" step="0.01" min="0" max="100" type="number" class="form-control effect_on negative-marks" placeholder="Enter a negetive mark %" @if($have_negative_marks == 'off') disabled="disabled" @endif pattern="[0-9.]+" />
					</div>
				</div>
				<div class="col-md-6 col-xs-12 partial-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_partial_marks">Partial Marking Rules
									<i
                                    class="ti ti-help text-muted ti-xs"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Marks given to response when not all the correct options are chosen.">
									</i>
								</label>
								<div class="btn-group have-partial-marks" role="group" aria-label="Basic radio toggle button group">
										<input type="radio" class="btn-check" name="have_partial_marks[{{$i}}]" id="have_partial_marks0{{$i}}" value="on" {{$have_partial_marks == 'on' ? 'checked' : ''}}>
										<label class="btn btn-outline-primary btn-sm waves-effect" for="have_partial_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
										<input type="radio" class="btn-check" name="have_partial_marks[{{$i}}]" id="have_partial_marks1{{$i}}" value="off" {{$have_partial_marks != 'on' ? 'checked' : ''}}>
										<label class="btn btn-outline-primary btn-sm waves-effect" for="have_partial_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<select name="partial_mark_rule_id[{{$i}}]" id="partial_mark_rule_id{{$i}}" class="form-select form-select-sm select2 partial-marks" {{$have_partial_marks == 'off' ? 'disabled' : ''}}>
							<option value="">Select partial mark rules</option>
							@foreach($partial_mark_rules as $rule)
							<option value="{{ $rule->partial_mark_rules_id }}" 
							{{$partial_marks == $rule->partial_mark_rules_id ? 'selected' : ''}}>
									{{ $rule->name }}
							</option>
							@endforeach
						</select>
					</div>
				</div>
			</div>
			<div class="row mt-4">
				<div class="col-md-6 col-xs-12 same-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_same_marks">Same Marks for all Questions <span class="text-danger">*</span></label>
								<div class="btn-group have-same-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_same_marks[{{$i}}]" id="have_same_marks0{{$i}}" value="on" {{$have_same_marks == 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary btn-sm waves-effect" for="have_same_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_same_marks[{{$i}}]" id="have_same_marks1{{$i}}"  value="off" {{$have_same_marks != 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary btn-sm waves-effect" for="have_same_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<input class="form-control effect_on question-marks" type="number" step="1" min="1" name="question_marks[{{$i}}]" value="{{$question_marks}}" placeholder="Enter the marks for each question" {{$have_same_marks != 'on' ? 'disabled' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
					</div>
				</div>
			</div>
		</div>
	</div>
@else
	@for ($i = 0; $i < $number_of_section; $i++)
	@php
	$examination_configuration_details_id  = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->examination_configuration_details_id  : '';
	$course_id = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->course_id : '';

	$total_number_question = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->total_number_question : '';
	$pass_marks = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->pass_marks : '';
	$have_same_marks = isset($examination_configuration_details[$i]) ? ($examination_configuration_details[$i]->question_marks ? 'on' : 'off') : '';
	$question_marks = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->question_marks : '';
	$have_negative_marks = isset($examination_configuration_details[$i]) ? ($examination_configuration_details[$i]->negative_marks ? 'on' : 'off') : 'off';
	$negative_marks = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->negative_marks : '';
	$have_partial_marks = isset($examination_configuration_details[$i]) ? ($examination_configuration_details[$i]->partial_marks ? 'on' : 'off') : 'off';
	$partial_marks = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->partial_marks : '';
	$duration = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->duration_in_minutes : '';

	$endtimealert_duration = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->endtimealert_duration : '';

	$group_name = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->group_name : '';
	$max_attempt_question = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->max_attempt_question : '';
	$note = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->note : '';
	$class = ($exam_template_type != 'snt') ? 'col-md-2' : 'col-md-3';
	@endphp
	<input type="hidden" name="examination_configuration_details_id[{{$i}}]" value="{{$examination_configuration_details_id}}">
	<div class="card mt-3">
		<div class="card-body">
			<div class="col-12">
					<label class="form-label" for="total_number_question">Section Name<span class="text-danger">*</span></label>
					<textarea id="group_name_{{$i}}" class="form-control <?=$exam_method == 'on' ? '' : 'text-editor'?>" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" name="group_name[{{$i}}]" required="">{{ $group_name !='' ? $group_name  : 'Section 0'.($i+1)}}</textarea>
				<hr class="mt-3" />
			</div>
			<div class="row px-1">


				<div class="col-md-3 col-xs-12">
					<label class="form-label" for="have_grace_time">{{__('adminstaticword.Term')}} <i class="ti ti-help text-muted ti-xs" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Searching Parameter Only" data-bs-original-title="Searching Parameter Only" aria-describedby="tooltip587254"></i></label>
					<select id="term_id_{{$i}}" data-id="term_id" name="term_id[{{$i}}]" class="form-select filter_data select2" data-allow-clear="true" data-placeholder="All {{ __('adminstaticword.Term') }}" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" data-allow-clear="true" data-next-id="course_id_{{$i}}">
						<option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
						@foreach($terms as $term)
						<option value="{{$term->term_id}}">{{$term->term_name}}</option>
						@endforeach
					</select>
				</div>


				<div class="{{($exam_template_type != 'snt') ? 'col-md-4' : 'col-md-3'}} col-xs-12">
					<label class="form-label" for="have_grace_time">{{__('adminstaticword.Course')}} {{--<span class="text-danger">*</span>!--}}</label>
					<select id="course_id_{{$i}}" name="course_id[{{$i}}]" class="form-select select2" data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}">
						<option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
						@foreach($client_course as $course)
						<option value="{{$course->id}}" {{$course_id == $course->id ? 'selected' : ''}}>{{$course->title}}</option>
						@endforeach
					</select>
				</div>
				
				<div class="{{$class}} col-xs-12 online_off_line">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.Total')}} {{__('adminstaticword.question')}} <span class="text-danger">*</span></label>
					<input  required name="total_number_question[{{$i}}]" type="number" value="{{$total_number_question}}" data-index="{{$i}}" class="form-control total-number-question clear_txt" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" placeholder=""/>
				</div>
				<div class="{{$class}} col-xs-12 online_off_line">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.Pass')}} {{__('adminstaticword.Marks')}} <span class="text-danger">*</span></label>
					<input value="{{$pass_marks}}" name="pass_marks[{{$i}}]" type="number" class="form-control" min="1" placeholder="" required />
				</div>
				<div class="{{$class}} col-xs-12 online_off_line">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.MaxAttemptQuestion')}} <span class="text-danger">*</span></label>
					<input value="{{$max_attempt_question}}" name="max_attempt_question[{{$i}}]" type="number" class="form-control effect_on" id="max_attempt_question{{$i}}" placeholder=""  min="1" required  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
				</div>
				@if($exam_template_type != 'snt')
				<div class="col-md-2 col-xs-12 online_off_line">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.Duration')}} {{__('adminstaticword.InMinutes')}} <span class="text-danger">*</span></label>
					<input type="number" step="1" min="1" value="{{$duration}}" name="duration[{{$i}}]" id="duration" class="form-control" placeholder="" required>
				</div>
				@endif
				
			</div>
			<div class="row mt-4 online_off_line">
				<div class="col-md-6 col-xs-12 negative-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_negative_marks">Negetive Marking (by %) <span class="text-danger">*</span>
									<i
                                    class="ti ti-help text-muted ti-xs"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Enter 0-100 as percentage of marks per question."></i>
								</label>
								<div class="btn-group have-negative-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_negative_marks[{{$i}}]" id="have_negative_marks0{{$i}}" value="on" {{$have_negative_marks == 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary btn-sm waves-effect" for="have_negative_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_negative_marks[{{$i}}]" id="have_negative_marks1{{$i}}"  value="off" {{$have_negative_marks != 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary btn-sm waves-effect" for="have_negative_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<input value="{{$negative_marks}}" name="negative_marks[{{$i}}]" type="number" step="0.01" min="0" class="form-control effect_on negative-marks" placeholder="Enter a negetive mark %" @if($have_negative_marks == 'off') disabled="disabled" @endif pattern="[0-9.]+" />
					</div>
				</div>
				<div class="col-md-6 col-xs-12 partial-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_partial_marks">Partial Marking Rules <span class="text-danger">*</span>
									<i
                                    class="ti ti-help text-muted ti-xs"
                                    data-bs-toggle="tooltip"
                                    data-bs-placement="top"
                                    title="Marks given to response when not all the correct options are chosen.">
									</i>
								</label>
								<div class="btn-group have-partial-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_partial_marks[{{$i}}]" id="have_partial_marks0{{$i}}" value="on" {{$is_fixed_end_time == 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary btn-sm waves-effect" for="have_partial_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_partial_marks[{{$i}}]" id="have_partial_marks1{{$i}}" value="off" {{$is_fixed_end_time != 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary btn-sm waves-effect" for="have_partial_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<!-- <div class="form-group mt-2 px-1">
						<input value="{{$partial_marks}}" name="partial_marks[{{$i}}]" type="number" step="0.01" min="0" class="form-control partial-marks effect_on" placeholder="Enter a partial mark %" @if($have_partial_marks == 'off') disabled="disabled" @endif />
					</div> -->
					<div class="form-group mt-2 px-1">
						<select name="partial_mark_rule_id[{{$i}}]" id="partial_mark_rule_id{{$i}}" class="form-select form-select-sm select2 partial-marks" {{$have_partial_marks == 'off' ? 'disabled' : ''}}>
							<option value="">Select partial mark rules</option>
							@foreach($partial_mark_rules as $rule)
							<option value="{{ $rule->partial_mark_rules_id }}" 
							{{$partial_marks == $rule->partial_mark_rules_id ? 'selected' : ''}}>
									{{ $rule->name }}
							</option>
							@endforeach
						</select>
					</div>
				</div>
			</div>
			<div class="row mt-4 online_off_line">
				<div class="col-md-6 col-xs-12 same-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_same_marks">Same Marks for all Questions</label>
								<div class="btn-group have-same-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_same_marks[{{$i}}]" id="have_same_marks0{{$i}}" value="on" {{$have_same_marks == 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary btn-sm waves-effect" for="have_same_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_same_marks[{{$i}}]" id="have_same_marks1{{$i}}"  value="off" {{$have_same_marks != 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary btn-sm waves-effect" for="have_same_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<input class="form-control effect_on question-marks" type="number" step="1" min="1" name="question_marks[{{$i}}]" value="{{$question_marks}}" placeholder="Enter the marks for each question" {{$have_same_marks != 'on' ? 'disabled' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
					</div>
				</div>
			</div>
		</div>
	</div>
	@endfor
@endif
<div class="col-12">
	<button type="submit" class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
		Proceed to add questions
	</button>
	{{-- <a href="{{ route('exam_setup.create', ['type' => 'exam']) }}">
    <button type="button" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">
        Clear All
    </button>
	</a> --}}

	<button type="reset" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end" onclick="location.reload();">Clear All</button>
</div>