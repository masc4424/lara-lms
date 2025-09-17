@if($question->contain)
<div class="question-passage">
	<strong>Passage : </strong>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->contain) !!}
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

					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$is_correct == 'on' ? '<i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i>' : '' )!!}   <b>{{NUMTOALPHACAP[$i]}})</b> <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value )!!} </span></label>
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



						@if($question->$is_correct == 'on')
						<i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i>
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
				<label class="form-check-label mb-4 d-flex" for="answer_option{{$question->sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}})</b> <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value )!!}</span></label>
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

					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$is_correct == 'on' ? '<i class="fa fa-check" style="color: #1da30e;" aria-hidden="true"></i>' : '') !!}    <span class="answer ml-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!} </span></label>

				
				</div>
				@endif
			@endfor
		</div>
		@break
	@case(6)
		{{-- Subjective Question --}}
		<div class="row">
			<div class="col-md-12">
				<div class="question-hint mb-3">
					@if($question->question_hint_txt)
						<small class="text-muted">
							<i class="fa fa-lightbulb-o" aria-hidden="true"></i>
							<strong>Hint:</strong> <b>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->question_hint_txt ) !!}</p>
						</small>
					@else
						<small class="text-muted">
							<strong>No answer available</strong>
						</small>
					@endif
				</div>
			</div>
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
					</div>
					<div class="form-group col-md-4 float-right">
						<div class="form-check answer-option-block">
							<input type="radio" class="answer-option form-check-input" id="answer_option{{$question->sequence_number}}2" name="answer_option[{{$question->sequence_number}}]" value="False" @if($question->option_1 == 'False') checked @endif>
							<label class="form-check-label" for="answer_option{{$question->sequence_number}}2"> <span class="answer"><p>False</p></span></label>
						</div>
					</div>
				</div>
			</div>
		</div>
		@break
@endswitch