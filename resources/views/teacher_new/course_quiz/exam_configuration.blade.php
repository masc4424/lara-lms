@php
$question_navigation = $exam_info ? $exam_info->question_navigation : '';
$shuffle_question = $exam_info ? $exam_info->shuffle_question : '';
$exam_review_by_student = $exam_info ? $exam_info->exam_review_by_student : '';
$have_grace_time = $exam_info ? $exam_info->have_grace_time : '';
$grace_time = $have_grace_time == 'off' ? null : ($exam_info ? $exam_info->grace_time : '');
$is_fixed_end_time = $exam_info ? $exam_info->is_fixed_end_time : '';
@endphp

<div class="card mt-3 py-2 px-2 d-none">
	<div class="row g-1">
		<div class="col-md-4 col-xs-12 d-none">
			<div class="card m-1">
				<div class="card-body px-2 py-2">
					<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
						<label class="form-label" for="question_navigation">{{ __('adminstaticword.question_navigation') }} <span class="text-danger">*</span></label>
						<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
							<input type="radio" class="btn-check" name="question_navigation" id="question_navigation1" value="y" checked="">
							<label class="btn btn-outline-primary waves-effect" for="question_navigation1">{{ __('adminstaticword.Yes') }}</label>
							<input type="radio" class="btn-check" name="question_navigation" id="question_navigation2" value="n">
							<label class="btn btn-outline-primary waves-effect" for="question_navigation2">{{ __('adminstaticword.No') }}</label>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-md-4 col-xs-12 d-none">
			<div class="card m-1">
				<div class="card-body px-2 py-2">
					<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
						<label class="form-label" for="template_name">{{ __('adminstaticword.exam_review_by_student') }} <span class="text-danger">*</span></label>
						<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
							<input type="radio" class="btn-check" name="exam_review_by_student" id="exam_review_by_student1" checked="">
							<label class="btn btn-outline-primary waves-effect" for="exam_review_by_student1">{{ __('adminstaticword.Yes') }}</label>
							<input type="radio" class="btn-check" name="exam_review_by_student" id="exam_review_by_student2">
							<label class="btn btn-outline-primary waves-effect" for="exam_review_by_student2">{{ __('adminstaticword.No') }}</label>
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
	<div class="card mt-3 py-2 px-3">
		<div class="row">
			<div class="col-md-6 col-xs-12 d-none">
				<div class="card m-1">
					<div class="card-body px-2 py-2">
						<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
							<label class="form-label" for="have_grace_time">{{ __('adminstaticword.HaveGraceTime') }} <span class="text-danger">*</span></label>
							<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
								<input type="radio" class="btn-check" name="have_grace_time" id="have_grace_time1" value="on" {{$have_grace_time == 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary waves-effect" for="have_grace_time1">{{ __('adminstaticword.Yes') }}</label>
								<input type="radio" class="btn-check" name="have_grace_time" id="have_grace_time2"  value="off" {{$have_grace_time != 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary waves-effect" for="have_grace_time2">{{ __('adminstaticword.No') }}</label>
							</div>
						</div>
					</div>
				</div>
				<div class="form-group mt-2 px-1">
					<input type="number" step="1" min="1" name="grace_time" value="{{$grace_time}}" id="grace_time" class="form-control" placeholder="Duration in mins"  {{$have_grace_time == 'on' ? '' : 'disabled'}} oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)">
				</div>
			</div>
			<div class="col-md-6 col-xs-12">
				<div class="card m-1">
					<div class="card- px-2 py-2">
						<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
							<label class="form-label" for="template_name">{{__('adminstaticword.Is')}} {{__('adminstaticword.Fixed')}} {{__('adminstaticword.EndTime')}} <span class="text-danger">*</span></label>
							<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
								<input type="radio" class="btn-check" name="is_fixed_end_time" id="is_fixed_end_time1" value="on" {{$is_fixed_end_time == 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary waves-effect" for="is_fixed_end_time1">{{ __('adminstaticword.Yes') }}</label>
								<input type="radio" class="btn-check" name="is_fixed_end_time" id="is_fixed_end_time2" value="off" {{$is_fixed_end_time != 'on' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary waves-effect" for="is_fixed_end_time2">{{ __('adminstaticword.No') }}</label>
							</div>
						</div>
					</div>
				</div>
				<div class="form-group mt-2 px-1">
					<input type="number" step="1" min="1" value="{{$duration}}" name="duration[0]" id="duration" class="form-control" placeholder="Duration in mins" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)">
				</div>
			</div>

			<div class="col-md-4 col-xs-12">
				<div class="card m-1">
					<div class="card-body px-2 py-2">
						<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
							<label class="form-label" for="shuffle_question">{{ __('adminstaticword.shuffle_questions') }} <span class="text-danger">*</span></label>
							<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
								<input type="radio" class="btn-check" name="shuffle_question" id="shuffle_question1" value="y" {{$shuffle_question == 'y' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary waves-effect" for="shuffle_question1">{{ __('adminstaticword.Yes') }}</label>
								<input type="radio" class="btn-check" name="shuffle_question" id="shuffle_question2" value="n" {{$shuffle_question != 'y' ? 'checked' : ''}}>
								<label class="btn btn-outline-primary waves-effect" for="shuffle_question2">{{ __('adminstaticword.No') }}</label>
							</div>
						</div>
					</div>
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

	$have_no_of_attempt = isset($examination_configuration_details) ? ($examination_configuration_details->no_of_attempt ? 'on' : 'off') : 'off';
	$no_of_attempt = isset($examination_configuration_details) ? $examination_configuration_details->no_of_attempt : '';


	$i=0;
	@endphp
	<input type="hidden" name="examination_configuration_details_id[{{$i}}]" value="{{$examination_configuration_details_id}}">
	<div class="card mt-3">
		<div class="card-body">
			<div class="row px-1">
				<div class="col-md-3 col-xs-12 d-none">
					<label class="form-label" for="have_grace_time">{{__('adminstaticword.Course')}} <span class="text-danger">*</span></label>
					<select id="course_id_0" name="course_id[0]" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Type') }}">
						<option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
						@foreach($client_course as $course)
						<option value="{{$course->id}}" {{$course_id == $course->id ? 'selected' : ''}}>{{$course->title}}</option>
						@endforeach
					</select>
				</div>
				<div class="col-md-4 col-xs-12">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.Total')}} {{__('adminstaticword.question')}} <span class="text-danger">*</span></label>
					<input  required name="total_number_question[{{$i}}]" type="number" value="{{$total_number_question}}" data-index="{{$i}}" class="form-control total-number-question clear_txt" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
				</div>
				<div class="col-md-4 col-xs-12">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.Pass')}} {{__('adminstaticword.Marks')}} <span class="text-danger">*</span></label>
					<input value="{{$pass_marks}}" name="pass_marks[{{$i}}]" type="text" class="form-control" placeholder="" required oninput="this.value = this.value.match(/^\d*\.?\d{0,2}$/) ? this.value : this.value.slice(0, -1)" />
					
				</div>
				<div class="col-md-4 col-xs-12">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.MaxAttemptQuestion')}} <span class="text-danger">*</span></label>
					<input value="{{$max_attempt_question}}" name="max_attempt_question[{{$i}}]" type="number" class="form-control effect_on" id="max_attempt_question{{$i}}" placeholder="" required oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
				</div>
			</div>
			<div class="row mt-4">
				<div class="col-md-6 col-xs-12 negative-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_negative_marks">Negetive Marking (by %)</label>
								<div class="btn-group have-negative-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_negative_marks[{{$i}}]" id="have_negative_marks0{{$i}}" value="on" {{$have_negative_marks == 'on' ? 'checked' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '')">
									<label class="btn btn-outline-primary waves-effect" for="have_negative_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_negative_marks[{{$i}}]" id="have_negative_marks1{{$i}}"  value="off" {{$have_negative_marks != 'on' ? 'checked' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '')">
									<label class="btn btn-outline-primary waves-effect" for="have_negative_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<input value="{{$negative_marks}}" name="negative_marks[{{$i}}]" type="text" class="form-control effect_on negative-marks" placeholder="Enter a negetive mark %" @if($have_negative_marks == 'off') disabled="disabled" @endif oninput="this.value = this.value.replace(/[^0-9]/g, '')"/>
					</div>
				</div>

				<div class="col-md-6 col-xs-12 partial-marks-container d-none">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_partial_marks">Partial Marking (by %)</label>
								<div class="btn-group have-partial-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_partial_marks[{{$i}}]" id="have_partial_marks0{{$i}}" value="on" {{$is_fixed_end_time == 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary waves-effect" for="have_partial_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_partial_marks[{{$i}}]" id="have_partial_marks1{{$i}}" value="off" {{$is_fixed_end_time != 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary waves-effect" for="have_partial_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<input value="{{$partial_marks}}" name="partial_marks[{{$i}}]" type="text" class="form-control partial-marks effect_on" placeholder="Enter a partial mark %" @if($have_partial_marks == 'off') disabled="disabled" @endif />
					</div>
				</div>

				<!-- -------- -->

				<div class="col-md-6 col-xs-12 same-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_same_marks">Same marks for all questions <span class="text-danger">*</span></label>
								<div class="btn-group have-same-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_same_marks[{{$i}}]" id="have_same_marks0{{$i}}" value="on" {{$have_same_marks == 'on' ? 'checked' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '')">
									<label class="btn btn-outline-primary waves-effect" for="have_same_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_same_marks[{{$i}}]" id="have_same_marks1{{$i}}"  value="off" {{$have_same_marks != 'on' ? 'checked' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '')">
									<label class="btn btn-outline-primary waves-effect" for="have_same_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<input class="form-control effect_on question-marks" type="text" name="question_marks[{{$i}}]" value="{{$question_marks}}" placeholder="Enter the marks for each question" {{$have_same_marks != 'on' ? 'disabled' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '')"/>
					</div>
				</div>


				<!-- ------- -->


			</div>

			<div class="row mt-4">
				<div class="col-md-6 col-xs-12 negative-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_no_of_attempt">Multiple Attempts</label>
								<div class="btn-group have-negative-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_no_of_attempt[{{$i}}]" id="have_no_of_attempt0{{$i}}" value="on" {{$have_no_of_attempt == 'on' ? 'checked' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '')">
									<label class="btn btn-outline-primary waves-effect" for="have_no_of_attempt0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_no_of_attempt[{{$i}}]" id="have_no_of_attempt1{{$i}}"  value="off" {{$have_no_of_attempt != 'on' ? 'checked' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '')">
									<label class="btn btn-outline-primary waves-effect" for="have_no_of_attempt1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<input value="{{$no_of_attempt}}" name="no_of_attempt[{{$i}}]" type="text" class="form-control effect_on negative-marks" placeholder="Enter the number of attempt" @if($have_no_of_attempt == 'off') disabled="disabled" @endif oninput="this.value = this.value.replace(/[^0-9]/g, '')"/>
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
	$group_name = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->group_name : '';
	$max_attempt_question = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->max_attempt_question : '';
	$note = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->note : '';
	$class = ($exam_template_type != 'snt') ? 'col-md-2' : 'col-md-3';
	@endphp
	<input type="hidden" name="examination_configuration_details_id[{{$i}}]" value="{{$examination_configuration_details_id}}">
	<div class="card mt-3">
		<div class="card-body">
			<div class="col-12">
				<div class="col-md-6 col-xs-12 m-1">
					<label class="form-label" for="total_number_question">Section Name<span class="text-danger">*</span></label>
					<input required="" name="group_name[{{$i}}]" type="text" Value="{{ $group_name !='' ? $group_name  : 'Section 0'.($i+1)}}" data-index="1" class="form-control" placeholder="">
				</div>


				<hr class="mt-0" />
			</div>
			<div class="row px-1">
				<div class="{{($exam_template_type != 'snt') ? 'col-md-4' : 'col-md-3'}} col-xs-12">
					<label class="form-label" for="have_grace_time">{{__('adminstaticword.Course')}} <span class="text-danger">*</span></label>
					<select id="course_id_{{$i}}" name="course_id[{{$i}}]" class="form-select select2" data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}">
						<option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
						@foreach($client_course as $course)
						<option value="{{$course->id}}" {{$course_id == $course->id ? 'selected' : ''}}>{{$course->title}}</option>
						@endforeach
					</select>
				</div>
				<div class="{{$class}} col-xs-12">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.Total')}} {{__('adminstaticword.question')}} <span class="text-danger">*</span></label>
					<input  required name="total_number_question[{{$i}}]" type="number" value="{{$total_number_question}}" data-index="{{$i}}" class="form-control total-number-question clear_txt" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
				</div>
				<div class="{{$class}} col-xs-12">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.Pass')}} {{__('adminstaticword.Marks')}} <span class="text-danger">*</span></label>
					<input value="{{$pass_marks}}" name="pass_marks[{{$i}}]" type="number" class="form-control" placeholder="" required oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
				</div>
				<div class="{{$class}} col-xs-12">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.MaxAttemptQuestion')}} <span class="text-danger">*</span></label>
					<input value="{{$max_attempt_question}}" name="max_attempt_question[{{$i}}]" type="number" class="form-control effect_on" id="max_attempt_question{{$i}}" placeholder="" required oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
				</div>
				@if($exam_template_type != 'snt')
				<div class="col-md-2 col-xs-12">
					<label class="form-label" for="total_number_question">{{__('adminstaticword.Duration')}} {{__('adminstaticword.InMinutes')}} <span class="text-danger">*</span></label>
					<input type="number" step="1" min="1" value="{{$duration}}" name="duration[{{$i}}]" id="duration" class="form-control" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)">
				</div>
				@endif
			</div>
			<div class="row mt-4">
				<div class="col-md-6 col-xs-12 negative-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_negative_marks">Negetive Marking (by %) <span class="text-danger">*</span></label>
								<div class="btn-group have-negative-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_negative_marks[{{$i}}]" id="have_negative_marks0{{$i}}" value="on" {{$have_negative_marks == 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary waves-effect" for="have_negative_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_negative_marks[{{$i}}]" id="have_negative_marks1{{$i}}"  value="off" {{$have_negative_marks != 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary waves-effect" for="have_negative_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<input value="{{$negative_marks}}" name="negative_marks[{{$i}}]" type="text" class="form-control effect_on negative-marks" placeholder="Enter a negetive mark %" @if($have_negative_marks == 'off') disabled="disabled" @endif />
					</div>
				</div>
				<div class="col-md-6 col-xs-12 partial-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_partial_marks">Partial Marking (by %) <span class="text-danger">*</span></label>
								<div class="btn-group have-partial-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_partial_marks[{{$i}}]" id="have_partial_marks0{{$i}}" value="on" {{$is_fixed_end_time == 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary waves-effect" for="have_partial_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_partial_marks[{{$i}}]" id="have_partial_marks1{{$i}}" value="off" {{$is_fixed_end_time != 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary waves-effect" for="have_partial_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<input value="{{$partial_marks}}" name="partial_marks[{{$i}}]" type="text" class="form-control partial-marks effect_on" placeholder="Enter a partial mark %" @if($have_partial_marks == 'off') disabled="disabled" @endif />
					</div>
				</div>
			</div>
			<div class="row mt-4">
				<div class="col-md-6 col-xs-12 same-marks-container">
					<div class="card m-1">
						<div class="card-body px-2 py-2">
							<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
								<label class="form-label" for="have_same_marks">Same marks for all questions</label>
								<div class="btn-group have-same-marks" role="group" aria-label="Basic radio toggle button group">
									<input type="radio" class="btn-check" name="have_same_marks[{{$i}}]" id="have_same_marks0{{$i}}" value="on" {{$have_same_marks == 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary waves-effect" for="have_same_marks0{{$i}}">{{ __('adminstaticword.Yes') }}</label>
									<input type="radio" class="btn-check" name="have_same_marks[{{$i}}]" id="have_same_marks1{{$i}}"  value="off" {{$have_same_marks != 'on' ? 'checked' : ''}}>
									<label class="btn btn-outline-primary waves-effect" for="have_same_marks1{{$i}}">{{ __('adminstaticword.No') }}</label>
								</div>
							</div>
						</div>
					</div>
					<div class="form-group mt-2 px-1">
						<input class="form-control effect_on question-marks" type="text" name="question_marks[{{$i}}]" value="{{$question_marks}}" placeholder="Enter the marks for each question" {{$have_same_marks != 'on' ? 'disabled' : ''}} oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
					</div>
				</div>
			</div>
		</div>
	</div>
	@endfor
@endif
<div class="col-12">
	<button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
		Proceed to add questions
	</button>
	<button type="reset" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Clear All</button>
</div>