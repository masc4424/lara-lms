@if($question->contain)
<div class="question-passage">
	<strong>Passage : </strong>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->contain )!!}
</div>
@endif

<h5 class="question-number">{{ __('frontstaticword.Question') }} {{$question->sequence_number}}</h5>
{{-- <small> ({{$question->question_type_name}})</small> !--}}
<div class="row">
	<div class="col-md-6">
			<div class="question">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->question_txt) !!}</div>
	</div>
	<div class="col-md-6">
		<div class="question-marks float-right">[{{(int)$question->weightage}}]</div>
	</div>
</div>


@switch($question->question_type_id)
	@case(1)
		<div class="row">
			@for($i=1;$i<=$question->maxoption;$i++)
				@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; @endphp
				@if($question->$option_id)
				<div class="col-md-6">

					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}">
						{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$is_correct == 'on' ? '<i class="fa fa-check mt-1" style="color: #1da30e;" aria-hidden="true"></i>' : '') !!}  


									@if($question->$option_id==$question->ans1)
									@if($question->student_give_ans_status == 'c')
									<span class="col-sm-1 response-msg text-success" title="{{ __('adminstaticword.YourAnswerCorrect') }}"><i class="fa fa-check-circle"></i> </span>
									@else
									<span class="col-sm-1 response-msg text-danger" title="{{ __('adminstaticword.YourAnswerIncorrect') }}"><i class="fa fa-times-circle"></i> </span>
									@endif
									@endif

						<b>{{NUMTOALPHACAP[$i]}})</b> <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!} </span></label>
				</div>
				@endif
			@endfor
		</div>
		@break
	@case(2)
		<div class="row">
			@php
			$option_id_array = array();
							@endphp

							@for($i=1;$i<=$question->maxoption;$i++)
								@php
								$ans = 'ans'.$i ;
								$ans_id_array[] = $question->$ans;
								@endphp

						  @endfor


			@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; @endphp
			@if($question->$option_id)

				<div class="col-md-6">
					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}">


						


									@if($question->$is_correct == 'on')
									
									<span class="col-sm-1 response-msg text-success" title="{{ __('adminstaticword.YourAnswerCorrect') }}"><i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i></span>

											@if(in_array($question->$option_id,$ans_id_array))
											<i class="fa fa-check-circle mt-1 mr-1" style="color: #1da30e;" aria-hidden="true"></i>
											@endif
									@else
											@if($question->$is_correct == 'off' && in_array($question->$option_id,$ans_id_array))

											<span class="col-sm-1 response-msg text-danger" title="{{ __('adminstaticword.YourAnswerIncorrect') }}"><i class="fa fa-times-circle"></i> </span>

											@elseif(in_array($question->$option_id,$ans_id_array))
											<i class="fa fa-check-circle" style="color: #1da30e;" aria-hidden="true"></i>
											@endif
									

									@endif


						<b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value )!!}</span></label>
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
									{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$left_matching) !!}
								</td>
								<td>{{NUMTOALPHACAP[$i]}}.</td>
								<td>
									{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$right_matching) !!}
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
				<label class="form-check-label mb-4 d-flex" for="answer_option{{$question->sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}})</b> <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!}</span></label>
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

					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}">

					{{--	{!! $question->$is_correct == 'on' ? '<i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i>' : '' !!}   !--}}

						@if($question->$option_id==$question->ans1)
						@if($question->student_give_ans_status == 'c')
					{{--	<span class="col-sm-1 response-msg text-success" title="{{ __('adminstaticword.YourAnswerCorrect') }}"><i class="fa fa-check-circle"></i> </span>!--}}
						@else
						{{--<span class="col-sm-1 response-msg text-danger" title="{{ __('adminstaticword.YourAnswerIncorrect') }}"><i class="fa fa-times-circle"></i> </span>!--}}
						@endif
						@endif 

						Correct answer is :<span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!} </span></label>


						@if($question->is_student_answered == 'y')

										@if($question->student_give_ans_status == 'c')
										<div class="response-msg text-success"><i class="fa fa-check-circle"></i> {{ __('adminstaticword.YourAnswerCorrect') }}</div>
										@else
										<div class="response-msg text-danger"><i class="fa fa-times-circle"></i> {{ __('adminstaticword.YourAnswerIncorrect') }}</div>

										<div class="response-msg text-danger"><i class="fa fa-times-circle"></i> Your answer is - {{$question->ans1}} </div>


										@endif

									@else
										
										<div class="response-msg text-danger"><i class="fa fa-times-circle"></i> {{ __('adminstaticword.ThisAnsweris') }} - {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( html_entity_decode($question->option_1)) !!}</div>


									@endif


					 

				
				</div>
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
							<input type="radio" class="answer-option form-check-input" id="answer_option{{$question->sequence_number}}1" name="answer_option[{{$question->sequence_number}}]" value="True" @if($question->option_1 == 'True') checked @endif>
							<label class="form-check-label" for="answer_option{{$question->sequence_number}}1"> <span class="answer"><p>True</p></span></label>
						</div>
						@if($question->is_student_answered == 'y') 
											 	@if($question->ans1 == 'True') 
											 		<span class="col-sm-1 response-msg text-success"><i class="fa fa-check-circle" title="{{ __('adminstaticword.YourAnswerCorrect') }}"></i> </span>
											 	@endif
											@endif
					</div>
					<div class="form-group col-md-4 float-right">
						<div class="form-check answer-option-block">
							<input type="radio" class="answer-option form-check-input" id="answer_option{{$question->sequence_number}}2" name="answer_option[{{$question->sequence_number}}]" value="False" @if($question->option_1 == 'False') checked @endif>
							<label class="form-check-label" for="answer_option{{$question->sequence_number}}2"> <span class="answer"><p>False</p></span></label>
						</div>
						@if($question->is_student_answered == 'y') 
											 	@if($question->ans1 == 'False')
											 		<span class="col-sm-1 response-msg text-danger" title="{{ __('adminstaticword.YourAnswerIncorrect') }}"><i class="fa fa-times-circle"></i> </span>
											 	@endif
											@endif
					</div>
				</div>
			</div>
		</div>
		@break
@endswitch