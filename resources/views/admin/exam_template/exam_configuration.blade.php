@php

$question_navigation = $exam_info ? $exam_info->question_navigation : '';
$shuffle_question = $exam_info ? $exam_info->shuffle_question : '';
$exam_review_by_student = $exam_info ? $exam_info->exam_review_by_student : '';

$have_grace_time = $exam_info ? $exam_info->have_grace_time : '';
$grace_time = $exam_info ? $exam_info->grace_time : '';
$is_fixed_end_time = $exam_info ? $exam_info->is_fixed_end_time : '';

@endphp
<div class="row">
	<div class="col-md-12">
		<div class="box box-default">
			<div class="card-body">
			
				<div class="row">
					<div class="col-sm-4">
						<div class="form-group mb-3">
							<label>{{ __('adminstaticword.question_navigation') }} <span class="text-danger">*</span> </label>
							<select class="form-control js-example-basic-single" name="question_navigation" style="width: 100%;">
								<option value="y" {{$question_navigation == 'y' ? 'selected' : ''}}>{{ __('adminstaticword.allow') }}</option>
								<option value="n" {{$question_navigation == 'n' ? 'selected' : ''}}>{{ __('adminstaticword.not_allow') }}</option>
							</select>
						</div>
					</div>
					<div class="col-sm-4">
						<div class="form-group mb-3">
							<label>{{ __('adminstaticword.shuffle_questions') }} <span class="text-danger">*</span> </label>
							<select class="form-control js-example-basic-single" name="shuffle_question" style="width: 100%;">
								<option value="y" {{$shuffle_question == 'y' ? 'selected' : ''}}>{{ __('adminstaticword.Yes') }}</option>
								<option value="n" {{$shuffle_question == 'n' ? 'selected' : ''}}>{{ __('adminstaticword.No') }}</option>
							</select>
						</div>
					</div>
					<div class="col-sm-4">
						<div class="form-group mb-3">
							<label>{{ __('adminstaticword.exam_review_by_student') }} <span class="text-danger">*</span> </label>
							<select class="form-control js-example-basic-single" name="exam_review_by_student" style="width: 100%;">
								<option value="y" {{$exam_review_by_student == 'y' ? 'selected' : ''}}>{{ __('adminstaticword.allow') }}</option>
								<option value="n" {{$exam_review_by_student == 'n' ? 'selected' : ''}}>{{ __('adminstaticword.not_allow') }}</option>
							</select>
						</div>
					</div>
				</div>

				@if($exam_template_type == 'ns' || $exam_template_type == 'snt')

				@php

				if($exam_template_type == 'snt')
				{
					$duration = isset($examination_configuration_details) ? $examination_configuration_details[0]->duration_in_minutes : '';
				}
				else
				{
					$duration = isset($examination_configuration_details) ? $examination_configuration_details->duration_in_minutes : '';
				}
				
				@endphp

				<div class="row">
					@if($schedule_type != 'nt')
					<div class="col-md-6 ">
						<div class="form-group mb-3">
							<label for="exampleInputDetails">{{__('adminstaticword.HaveGraceTime')}}  <span class="text-danger">*</span>  </label>
							<select class="form-control js-example-basic-single" name="have_grace_time" id="have_grace_time" required>
								<option value="off" {{$have_grace_time == 'off' ? 'selected' : ''}}>{{ __('adminstaticword.No') }}</option>
								<option value="on" {{$have_grace_time == 'on' ? 'selected' : ''}}>{{ __('adminstaticword.Yes') }}</option>
							</select>
						</div>
						<div class="form-group mb-3">
							<label for="exampleInputDetails">{{__('adminstaticword.GraceTime')}} {{__('adminstaticword.InMinutes')}}</label>
							<input type="number" step="1" min="1" name="grace_time" value="{{$grace_time}}" id="grace_time" class="form-control" placeholder=""  {{$have_grace_time == 'on' ? '' : 'disabled'}}  required>
						</div>
					</div>
					
					<div class="col-md-6 ">
						<div class="form-group mb-3">
							<label for="exampleInputDetails">{{__('adminstaticword.Is')}} {{__('adminstaticword.Fixed')}} {{__('adminstaticword.EndTime')}}  <span class="text-danger">*</span>  </label>
							<select class="form-control js-example-basic-single" name="is_fixed_end_time" id="is_fixed_end_time" required>
								<option value="off" {{$is_fixed_end_time == 'of' ? 'selected' : ''}}>{{ __('adminstaticword.No') }}</option>
								<option value="on" {{$is_fixed_end_time == 'on' ? 'selected' : ''}}>{{ __('adminstaticword.Yes') }}</option>
							</select>
						</div>
						<div class="form-group mb-3">
							<label for="exampleInputDetails">{{__('adminstaticword.Duration')}} {{__('adminstaticword.InMinutes')}} </label>
							<input type="number" step="1" min="1" value="{{$duration}}" name="duration[0]" id="duration" class="form-control" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)">
						</div>
					</div>
					@endif
				</div>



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


				$have_negative_marks = isset($examination_configuration_details) ? ($examination_configuration_details->negative_marks ? 'on' : 'off') : '';

				$negative_marks = isset($examination_configuration_details) ? $examination_configuration_details->negative_marks : '';

				$have_partial_marks = isset($examination_configuration_details) ? ($examination_configuration_details->partial_marks ? 'on' : 'off') : '';



				$partial_marks = isset($examination_configuration_details) ? $examination_configuration_details->partial_marks : '';



				$max_attempt_question = isset($examination_configuration_details) ? $examination_configuration_details->max_attempt_question : '';

				$note = isset($examination_configuration_details) ? $examination_configuration_details->note : '';


				//dd($examination_configuration_details);
				$i=0;

				@endphp


				

				<input type="hidden" name="examination_configuration_details_id[{{$i}}]" value="{{$examination_configuration_details_id}}">
				<div class="row">
					<div class="col-md-6">
						<div class="form-group mb-3">
							<label for="exampleInputDetails">{{__('adminstaticword.Course')}}</label>
							<select class="form-control js-example-basic-single" name="course_id[0]">
								<option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
								@foreach($client_course as $course)
								<option value="{{$course->id}}" {{$course_id == $course->id ? 'selected' : ''}}>{{$course->title}}</option>
								@endforeach
							</select>
						</div>
					</div>
				</div>






				
				<div class="row">
					<div class="col-md-6 ">
						<div class="form-group mb-3">
							<label for="exampleInputDetails">{{__('adminstaticword.number_of')}} {{__('adminstaticword.question')}}  <span class="text-danger">*</span> </label> 
							<input  required name="total_number_question[{{$i}}]" type="number" value="{{$total_number_question}}" class="form-control number_of_question clear_txt" placeholder="" required min="0" maxlength="60" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
						</div>
						<div class="form-group mb-3">
							<label for="exampleInputDetails">{{__('adminstaticword.Pass')}} {{__('adminstaticword.Marks')}}  <span class="text-danger">*</span> </label>
							<input value="{{!empty($pass_marks) ? $pass_marks : 0}}" name="pass_marks[{{$i}}]" type="number" class="form-control" placeholder="" required  value="0" min="0" maxlength="60" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" />
						</div>
					</div>
					
					<div class="col-md-6  same-marks-container">
						<div class="form-group mb-3">
							<label for="exampleInputDetails">Have Same {{__('adminstaticword.Marks')}}?  <span class="text-danger">*</span> </label>
								<select class="form-control js-example-basic-single have-same-marks effect" name="have_same_marks[{{$i}}]" required>
								<option value="on" {{$have_same_marks == 'on' ? 'selected' : ''}}>Yes</option>
								<option value="off" {{$have_same_marks == 'off' ? 'selected' : ''}}>No</option>
								</select>
						</div>
						<div class="form-group mb-3">
							<label for="exampleInputDetails">{{__('adminstaticword.Marks')}} of Question</label>
							<input class="form-control effect_on question-marks" type="number" min="0" maxlength="60" name="question_marks[{{$i}}]" value="{{$question_marks}}" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
						</div>
					</div>
				</div>

				<div class="row">
					<div class="col-md-6  negative-marks-container">
						<div class="form-group mb-3">
							<label for="exampleInputDetails">Have Negative Marks?  <span class="text-danger">*</span> </label>
								<select class="form-control js-example-basic-single have-negative-marks effect" name="have_negative_marks[{{$i}}]" required>
								<option value="on" {{$have_negative_marks == 'on' ? 'selected' : ''}}>Yes</option>
								<option value="off" {{$have_negative_marks == 'off' ? 'selected' : ''}}>No</option>
								</select>
						</div>
						<div class="form-group mb-3">
							<label for="exampleInputDetails">Negative Marks(%)  </label>
							<input value="{{$negative_marks}}" name="negative_marks[{{$i}}]" type="number" min="0" maxlength="60" max="100" class="form-control effect_on negative-marks" placeholder="" @if($have_negative_marks == 'off') disabled="disabled" @endif oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
						</div>
					</div>
					<div class="col-md-6  partial-marks-container">
						<!-- <div class="form-group mb-3">
							<label for="exampleInputDetails">Have Partial Marks?  <span class="text-danger">*</span> </label>
								<select class="form-control js-example-basic-single have-partial-marks effect" name="have_partial_marks[{{$i}}]" required>
								<option value="on" {{$have_partial_marks == 'on' ? 'selected' : ''}}>Yes</option>
								<option value="off" {{$have_partial_marks == 'off' ? 'selected' : ''}}>No</option>
								</select>
						</div>
						<div class="form-group mb-3">
							<label for="exampleInputDetails">Partial Marks(%)</label>
							<input value="{{$partial_marks}}" name="partial_marks[{{$i}}]" type="number" min="0" maxlength="60" max="100" class="form-control partial-marks effect_on" placeholder=""  @if($have_partial_marks == 'off') disabled="disabled" @endif oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
						</div> -->
						<div class="form-group mb-3">
							<label for="exampleInputDetails">Partial Mark Rules</label>
							<select class="form-control js-example-basic-single" name="partial_marks">
							<option value="">Select partial mark rules</option>
								@foreach($partial_mark_rules as $rule)
									<option value="{{ $rule->partial_mark_rules_id }}" {{ isset($partial_marks) && $partial_marks == $rule->partial_mark_rules_id ? 'selected' : '' }}>
										{{ $rule->name }}
									</option>
								@endforeach
							</select>
						</div>
					</div>


					<div class="col-md-6  partial-marks-container">
						
						<div class="form-group mb-3">
							<label for="exampleInputDetails">{{__('adminstaticword.MaxAttemptQuestion')}}  <span class="text-danger">*</span> </label>
							<input value="{{$max_attempt_question}}" name="max_attempt_question[{{$i}}]" min="0" maxlength="60" type="number" class="form-control check_attempt_question effect_on" placeholder="" required oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
						</div>
					</div>



				</div>
				@endif

				
			</div>
		</div>
	</div>
</div>
@if($exam_template_type == 'st' || $exam_template_type == 'snt')
<div class="row">
	@php
	$j=1;
	@endphp
	@for ($i = 0; $i < $number_of_section; $i++)
	@php
		$examination_configuration_details_id  = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->examination_configuration_details_id  : '';
		$course_id = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->course_id : '';

		$group_name = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->group_name : '';

		$total_number_question = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->total_number_question : '';


		$pass_marks = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->pass_marks : '';

		$have_same_marks = isset($examination_configuration_details[$i]) ? ($examination_configuration_details[$i]->question_marks ? 'on' : 'off') : '';

		$question_marks = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->question_marks : '';


		$have_negative_marks = isset($examination_configuration_details[$i]) ? ($examination_configuration_details[$i]->negative_marks ? 'on' : 'off') : 'off';

		$negative_marks = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->negative_marks : '';

		$have_partial_marks = isset($examination_configuration_details[$i]) ? ($examination_configuration_details[$i]->partial_marks ? 'on' : 'off') : 'off';



		$partial_marks = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->partial_marks : '';



		$duration = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->duration_in_minutes : '';

		$max_attempt_question = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->max_attempt_question : '';

		//$note = isset($examination_configuration_details[$i]) ? $examination_configuration_details[$i]->note : '';


		//dd($examination_configuration_details);

	@endphp

	<input type="hidden" name="examination_configuration_details_id[{{$i}}]" value="{{$examination_configuration_details_id}}">
	<div class="col-md-12">
		<div class="card">
			<div class="card-header">
				
				<h3 class="box-title">Section {{$j}}</h3>
				<!-- <div class="box-tools pull-right">
					<button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
				</div> -->

			</div>
			<div class="card-body">
				<div class="row">
					<div class="col-md-12">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">{{__('adminstaticword.Title')}} </label>
									<input type="text" class="form-control" name="group_name[{{$i}}]" value="{{$group_name}}" placeholder="">
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">{{__('adminstaticword.Course')}}</label>
									<select class="form-control js-example-basic-single" name="course_id[{{$i}}]">
										<option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Course')}}</option>
										@foreach($client_course as $course)
										<option value="{{$course->id}}" {{$course_id == $course->id ? 'selected' : ''}}>{{$course->title}}</option>
										@endforeach
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">{{__('adminstaticword.number_of')}} {{__('adminstaticword.question')}}  <span class="text-danger">*</span> </label> 
									<input  required name="total_number_question[{{$i}}]" type="number" value="{{$total_number_question}}" class="form-control clear_txt" placeholder="" min="0" maxlength="60" required  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">{{__('adminstaticword.Pass')}} {{__('adminstaticword.Marks')}}  <span class="text-danger">*</span> </label>
									<input value="{{!empty($pass_marks) ? $pass_marks : 0}}" name="pass_marks[{{$i}}]" type="number" class="form-control" placeholder="" step="1"  min="0" maxlength="60" required  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
								</div>
							</div>
						</div>

						<div class="row same-marks-container">
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">Have Same {{__('adminstaticword.Marks')}}?  <span class="text-danger">*</span> </label>
									<select class="form-control js-example-basic-single have-same-marks effect" name="have_same_marks[{{$i}}]" required>
										<option value="on" {{$have_same_marks == 'on' ? 'selected' : ''}}>Yes</option>
										<option value="off" {{$have_same_marks == 'off' ? 'selected' : ''}}>No</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">{{__('adminstaticword.Marks')}} of Question   </label>
									<input class="form-control effect_on question-marks" type="number" step="1" name="question_marks[{{$i}}]" value="{{$question_marks}}" placeholder="" min="0" maxlength="60" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
								</div>
							</div>
						</div>

						<div class="row negative-marks-container">
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">Have Negative Marks?  <span class="text-danger">*</span> </label>
									<select class="form-control js-example-basic-single have-negative-marks effect" name="have_negative_marks[{{$i}}]" required>
										<option value="on" {{$have_negative_marks == 'on' ? 'selected' : ''}}>Yes</option>
										<option value="off" {{$have_negative_marks == 'off' ? 'selected' : ''}}>No</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">Negative Marks(%)</label>
									<input value="{{$negative_marks}}" name="negative_marks[{{$i}}]" type="number" class="form-control effect_on negative-marks" step="1" placeholder=""  @if($have_negative_marks == 'off') disabled="disabled" @endif required  min="0" maxlength="60" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
								</div>
							</div>
						</div>

						<div class="row partial-marks-container">
							<!-- <div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">Have Partial Marks?  <span class="text-danger">*</span> </label>
									<select class="form-control js-example-basic-single have-partial-marks effect" name="have_partial_marks[{{$i}}]" required>
										<option value="on" {{$have_partial_marks == 'on' ? 'selected' : ''}}>Yes</option>
										<option value="off" {{$have_partial_marks == 'off' ? 'selected' : ''}}>No</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">Partial Marks(%)</label>
									<input value="{{$partial_marks}}" name="partial_marks[{{$i}}]" type="number" class="form-control partial-marks effect_on" placeholder=""  @if($have_partial_marks == 'off') disabled="disabled" step="1" @endif required min="0" maxlength="60" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
								</div>
							</div> -->
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">Partial Mark Rules</label>
									<select class="form-control js-example-basic-single" name="partial_marks[{{$i}}]">
									<option value="">Select partial mark rules</option>
										@foreach($partial_mark_rules as $rule)
											<option value="{{ $rule->partial_mark_rules_id }}" {{ isset($partial_marks) && $partial_marks == $rule->partial_mark_rules_id ? 'selected' : '' }}>
												{{ $rule->name }}
											</option>
										@endforeach
									</select>
								</div>
							</div>
						</div>

						<div class="row partial-marks-container">
							@if($exam_template_type != 'snt')
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">{{__('adminstaticword.Duration')}} {{__('adminstaticword.InMinutes')}}  <span class="text-danger">*</span> </label>
									<input type="number" step="1" min="1" value="{{$duration}}" name="duration[{{$i}}]" id="duration" class="form-control" placeholder="" required>
									
								</div>
							</div>
							@endif
							<div class="col-md-6">
								<div class="form-group mb-3">
									<label for="exampleInputDetails">{{__('adminstaticword.MaxAttemptQuestion')}}  <span class="text-danger">*</span> </label>
									<input value="{{$max_attempt_question}}" name="max_attempt_question[{{$i}}]" type="number" class="form-control partial-marks effect_on" placeholder="" required min="1" maxlength="60" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)"/>
								
								</div>
							</div>
						</div>

					</div>
					
				</div>
			</div>
		</div>
	</div>
	@php
	$j+=1;
	@endphp
	@endfor
</div>
@endif

<div class="row ">
	<div class="col-md-12 m-lg-2">
		<div class="pull-right">
			<button type="submit" name="submit" value="submit" class="btn btn-primary"><i class="fa fa-floppy-o"></i> Save</button>
			
		</div>
	</div>
</div>

@section('scripts')
<script type="text/javascript">
	
</script>
@endsection