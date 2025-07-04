<div class="card-header bg-white question-number">
	@if($question->contain)
	<div class="question_passage">
		<h5 class="question-heading text-uppercase">Passage : </h5>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->contain) !!}
	</div>
	@endif
	<div class="question_number pull-left">
		<h5 class="question-heading text-uppercase">{{ __('frontstaticword.Question') }} {{ __('frontstaticword.No') }}: {{$question->sequence_number}}</h5>
		<div class="question">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->question_txt) !!}</div>
	</div>
	<div class="pull-right">
		{{ __('frontstaticword.marks') }} <button type="button" class="btn btn-question-number-block btn-answered">+{{(int)$question->weightage}}</button>
	</div>
	<div class="clearfix"></div>
</div>
<div class="card-text">
	<form class="examination" id="examination_{{$question->sequence_number}}" name="examination" method="post">
		{{ csrf_field() }}
		<input type="hidden" name="sequence_number" value="{{$question->sequence_number}}">
		<input type="hidden" name="student_examination_id" value="{{$question->student_examination_id}}">
		<input type="hidden" name="question_type" value="{{$question->question_type_id}}">
		<input type="hidden" name="question_group" value="{{$question->examination_configuration_details_id}}">
		<div class="row">
			<div class="col-md-12">
				<h5 class="response-text text-uppercase mt-3">{{$question->question_type_desc}}</h5>
				@switch($question->question_type_id)
					@case(1)
						<div class="answer-block">
							@for($i=1;$i<=$question->maxoption;$i++)
							@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; @endphp
							@if($question->$option_id)
							<div class="form-group mb-2">
								<div class="form-check answer-option-block">
									<input type="radio" class="answer-option form-check-input" id="answer_option{{$question->sequence_number}}{{$i}}" name="answer_option[{{$question->sequence_number}}]" value="{{$question->$option_id}}" @if($question->$option_id==$question->ans1) checked @endif>
									<label class="form-check-label" for="answer_option{{$question->sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!}</span></label>
								</div>
							</div>
							@endif
							@endfor
						</div>
						@break
					@case(2)
						<div class="answer-block">
							@for($i=1;$i<=$question->maxoption;$i++)
							@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
							@if($question->$option_id)
							<div class="form-group mb-2">
								<div class="form-check answer-option-block">
									<input type="checkbox" class="answer-option form-check-input" id="answer_option{{$question->sequence_number}}{{$i}}" name="answer_option[{{$question->sequence_number}}][]" value="{{$question->$option_id}}" @if($question->$option_id==$question->$ans) checked @endif>
									<label class="form-check-label" for="answer_option{{$question->sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!}</span></label>
								</div>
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
												<th style="width:45%">Left Column Value</th>
												<th style="width:5%"></th>
												<th style="width:45%">Right Column Value</th>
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
								<div class="answer-block">
									@for($i=1;$i<=$question->maxoption;$i++)
									@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; @endphp
									@if($question->$option_id)
									<div class="form-group mb-2">
										<div class="form-check answer-option-block">
											<input type="radio" class="answer-option form-check-input" id="answer_option{{$question->sequence_number}}{{$i}}" name="answer_option[{{$question->sequence_number}}]" value="{{$question->$option_id}}" @if($question->$option_id==$question->ans1) checked @endif>
											<label class="form-check-label" for="answer_option{{$question->sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!}</span></label>
										</div>
									</div>
									@endif
									@endfor
								</div>
							</div>
						</div>
						@break
          @case(5)
            @if($question->is_numeric_or_single_word=='n')
						<div class="row">
							<div class="col-md-8">
								<div class="form-group mt-3">
									<input type="text" class="answer-option form-control input-text" id="answer_option{{$sequence_number}}" name="answer_option[{{$sequence_number}}]" value="{{$question->ans1}}" placeholder="Write your answer here" autocomplete="off">
								</div>
							</div>
						</div>
            @else
            <div class="row">
							<div class="col-md-8">
								<div class="form-group mt-3">
									<input type="number" class="answer-option form-control input-text" step="any" id="answer_option{{$sequence_number}}" name="answer_option[{{$sequence_number}}]" value="{{$question->ans1}}" placeholder="Write your answer here" autocomplete="off">
								</div>
							</div>
						</div>
            @endif
						@break
					@case(6)
						<div class="row">
							<div class="col-md-12">
								<textarea id="answer_option{{$question->sequence_number}}" name="answer_option[{{$question->sequence_number}}]" rows="2" class="answer-option form-control editor" placeholder="">{{$question->desc_ans1}}</textarea>
							</div>
						</div>
						@break
					@case(7)
						<div class="row">
							<div class="col-md-4">
								<div class="answer-block">
									<div class="form-group mb-2">
										<div class="form-check answer-option-block">
											<input type="radio" class="answer-option form-check-input" id="answer_option{{$question->sequence_number}}1" name="answer_option[{{$question->sequence_number}}]" value="True" @if($question->ans1 == 'True') checked @endif>
											<label class="form-check-label" for="answer_option{{$question->sequence_number}}1"> <span class="answer"><p>True</p></span></label>
										</div>
									</div>
									<div class="form-group mb-2">
										<div class="form-check answer-option-block">
											<input type="radio" class="answer-option form-check-input" id="answer_option{{$question->sequence_number}}2" name="answer_option[{{$question->sequence_number}}]" value="False" @if($question->ans1 == 'False') checked @endif>
											<label class="form-check-label" for="answer_option{{$question->sequence_number}}2"> <span class="answer"><p>False</p></span></label>
										</div>
									</div>
								</div>
							</div>
						</div>
						@break
				@endswitch
			</div>
		</div>
	</form>
</div>
<div class="question_review mt-2">
	@if(!empty($question->student_remark)) 
	<b>Review : </b> {{$question->student_remark}}
	@endif
</div>