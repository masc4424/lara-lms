
@if($question->contain)
<div class="question-passage">
	<strong>Passage : </strong>{!! $question->contain !!}
</div>
@endif

<h5 class="question-number">{{ __('frontstaticword.Question') }} {{$question->sequence_number}}</h5>
{{-- <small> ({{$question->question_type_name}})</small> !--}}
<div class="row">
	<div class="col-md-6">
			<div class="question">{!! $question->question_txt !!}</div>
	</div>
{{--	<div class="col-md-6">
		<div class="question-marks float-right">[{{(int)$question->weightage}}]</div>
	</div> !--}}
</div>

@switch($question->question_type_id)
	@case(1)
		<div class="row">
			
			@for($i=1;$i<=$question->maxoption;$i++)
				@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; @endphp
				@if($question->$option_id)				
				<div class="col-md-6">					
					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}">


									@if($question->$option_id==$question->ans1)
									<i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i>
									@endif

						<b>{{NUMTOALPHACAP[$i]}})</b> <span class="answer ml-2">{!! $question->$option_value !!} </span></label>
				</div>
				@endif
			@endfor
		</div>
		@break
	@case(2)

		<div class="row">
			

			@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; @endphp
			@if($question->$option_id)


				
				<div class="col-md-6">
					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}">
							@if($question->is_student_answered == 'y') 
									<i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i>
							@endif

						<b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! $question->$option_value !!}</span></label>
				</div>
			@endif
			@endfor
		</div>
		@break
	@case(3)
		<div class="row">
			@if($question->is_student_answered == 'y') 
					<i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i>
			@endif
			<div class="col-md-6">
				<div class="matching-block">				
							
					<table id="matching_table" class="table table-bordered">
						<thead>
							<tr>
								<th style="width:5%"></th>
								<th style="width:45%">Left Column</th>
								<th style="width:5%"></th>
								<th style="width:45%">Right Column</th>
							</tr>
						</thead>
						<tbody>
							@for($i=1;$i<=$question->maxmatching;$i++)
							@php $left_matching = 'left_matching_'.$i; $right_matching = 'right_matching_'.$i; @endphp
							@if($question->$left_matching && $question->$right_matching)
							<tr>
								<td>{{$i}}.</td>
								<td>
									{!! $question->$left_matching !!}
								</td>
								<td>{{NUMTOALPHACAP[$i]}}.</td>
								<td>
									{!! $question->$right_matching !!}
								</td>
							</tr>
							@endif
							@endfor
						</tbody>
					</table>
				</div>
			</div>
			<div class="col-md-6">
				@for($i=1;$i<=$question->maxoption;$i++)
				@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; @endphp
				@if($question->$option_id)
				<label class="form-check-label mb-4 d-flex" for="answer_option{{$question->sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}})</b> <span class="answer ml-2">{!! $question->$option_value !!}</span></label>
				@endif
				@endfor
			</div>
		</div>
		@break
	@case(5)			
		<div class="row">
			@for($i=1;$i<=$question->maxoption;$i++)
				@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; @endphp
				@if($question->$option_id)				
				<div class="col-md-6">
					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}">			@if($question->is_student_answered == 'y') 
							<i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i>
							@endif
						<span class="answer ml-2">{!! $question->$option_value !!} </span>
					</label>
				</div>
				@endif
			@endfor
		</div>
		@break
	@case(6)			
		<div class="row">
			<div class="col-md-12">
				@if($question->is_student_answered == 'y') 
				<i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i>
				@endif
			</div>
		</div>
		@break
	@case(7)	
			<div class="row">
				<div class="col-md-4">
					<div class="answer-block row">
						<div class="form-group col-md-3 mr-4">

							

							<div class="form-check answer-option-block">
								
								<label class="form-check-label" for="answer_option{{$question->sequence_number}}1">
									@if($question->is_student_answered == 'y') 
										@if($question->ans1 == 'True')
											<i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i>
										@endif
									@endif
									<span class="answer"><p>True</p></span>
								</label>
							</div>

						</div>
						<div class="form-group col-md-4 float-right ml-4">
							<div class="form-check answer-option-block">
								
								<label class="form-check-label" for="answer_option{{$question->sequence_number}}2">

									@if($question->is_student_answered == 'y') 
										@if($question->ans1 == 'False')
											<i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i>
										@endif
									@endif
								 <span class="answer"><p>False</p></span>
								</label>
							</div>

						</div>
					</div>
				</div>
			</div>
		@break
@endswitch