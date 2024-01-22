@php

//dd($question);
@endphp


<div class="row align-items-center">
	<div class="col-md-10">
			<div class="question d-flex"> <span class="num"><b>{{$question->off_line_question_sl}}</b></span> <div class="inline-text">{!! $question->question_txt !!}</div></div>
	</div>
	<div class="col-md-2">
		<div class="question-marks float-right">
			[{{(int)$question->weightage}}]

			 <a href="{{route('question.edit',[$question->question_id,$question->examination_id]) }}" class="btn "><i class="fa fa-pen" aria-hidden="true"></i></a>

			  <a href="{{ route('exam_setup.removeExamQuestion',$question->examination_question_id) }}" class="btn " style="color:red"><i class="fa fa-trash" aria-hidden="true"></i></a> 
		</div>
	</div>
</div>


@switch($question->question_type_id)
	@case(1)
		<div class="row mx-5">
			@for($i=1;$i<=$question->maxoption;$i++)
				@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; @endphp
				@if($question->$option_id)
				<div class="col-md-6">

					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}">   <b>{{NUMTOALPHACAP[$i]}})</b> <span class="answer ml-2">{!! $question->$option_value !!} </span></label>
				</div>
				@endif
			@endfor
		</div>
		@break
	@case(2)
		<div class="row">
			@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)

				<div class="col-md-6">
					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! $question->$option_value !!}</span></label>
				</div>
			@endif
			@endfor
		</div>
		@break
	@case(3)
		<div class="row">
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
		<div class="row mx-5 d-block">
			@for($i=1;$i<=$question->maxoption;$i++)
				@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; @endphp
				@if($question->$option_id)
				{!! $question->$option_value !!}
				@endif
			@endfor
		</div>


		@break
	@case(7)
		<div class="row">
			<div class="col-md-4">
				<div class="answer-block row">
					<div class="form-group col-md-3">
						<div class="form-check answer-option-block">
							<input type="radio" class="answer-option form-check-input">
							<label class="form-check-label" > <span class="answer"><p>True</p></span></label>
						</div>
					</div>
					<div class="form-group col-md-4 float-right">
						<div class="form-check answer-option-block">
							<input type="radio" class="answer-option form-check-input">
							<label class="form-check-label"> <span class="answer"><p>False</p></span></label>
						</div>
					</div>
				</div>
			</div>
		</div>
		@break
@endswitch