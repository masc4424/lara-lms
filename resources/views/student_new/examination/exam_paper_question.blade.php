<style type="text/css">
	.exam-card-body .answer-option-block {
  padding-top: 0px;
}
</style>
	<div class="card-header bg-white question-number">
		<div class="question_number pull-left">
			<h5 class="question-heading text-uppercase">{{ __('frontstaticword.Question') }} {{ __('frontstaticword.No') }}: {{$sequence_number}}</h5>
			<div class="question">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->question_txt) !!}</div>
			@if(!empty($question->question_img) && App\Helpers\ImageHelper::file_exists_check('question_file/'.$question->question_img))
		    <audio class="mt-1 mb-2" id="audioPlayerQuestion_{{$sequence_number}}" src="{{App\Helpers\ImageHelper::file_get_path('question_file/'.$question->question_img)}}" controls></audio>
		    @endif
		</div>
		<div class="pull-right">
			{{ __('frontstaticword.marks') }} <button type="button" class="btn btn-question-number-block btn-question-marks btn-answered">+{{$question->weightage}}</button>
			 &nbsp;
		@php
			$negative_m = ($question->weightage*$nagative_marks)/100;
		@endphp
		@if($negative_m != 0)
		<button type="button" class="btn btn-question-number-block btn-question-marks btn-danger">  
			- {{ number_format($negative_m, 2, '.', ',') }}
		</button>
		@endif
		</div>
		<div class="clearfix"></div>
	</div>
	<div class="card-text">
			<div class="row">
				<div class="col-md-12">
					<h5 class="response-text text-uppercase mt-3">{{ __('adminstaticword.response') }}</h5>

					@switch($question->question_type_id)
					@case(1)
						<div class="answer-block">

							@for($i=1;$i<=$question->maxoption;$i++)
							@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; @endphp
							@if($question->$option_id)

						
						
							<div class="form-group mb-2 @if($question->$is_correct == 'on' && $question->student_give_ans_status != 'c') correct-answer @endif @if($question->$option_id==$question->ans1) @if($question->student_give_ans_status == 'c') correct-answer @else student-response @endif @endif">
								<div class="d-flex"> 
									<div class="form-check answer-option-block col-sm-8">
										<input type="radio" class="answer-option form-check-input" @if($question->$option_id==$question->ans1) checked @endif>
										<label class="form-check-label" ><b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!}</span></label>
									</div>
									@if($question->$is_correct == 'on' && $question->student_give_ans_status != 'c')

									<div class="col-sm-4 response-msg text-success">
										<i class="fa fa-check-circle"></i> {{ __('adminstaticword.ThisisCorrectAnswer') }}
									</div>

									@endif

									@if($question->$option_id==$question->ans1)
									@if($question->student_give_ans_status == 'c')
									<div class="col-sm-4 response-msg text-success"><i class="fa fa-check-circle"></i> {{ __('adminstaticword.YourAnswerCorrect') }}</div>
									@else
									<div class="col-sm-4 response-msg text-danger"><i class="fa fa-times-circle"></i> {{ __('adminstaticword.YourAnswerIncorrect') }}</div>
									@endif
									@endif
								</div>
							</div>
						


							@endif
							@endfor
						</div>
					@break
					@case(2)
						<div class="answer-block">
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
							@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; $ans = 'ans'.$i ;


							@endphp
							@if($question->$option_id)



							
							

					@php

					//echo $question->$option_id;

					/*print_r($option_id_array);
									echo "<pre>";
										print_r($question);
									echo "</pre>";*/
									@endphp


 
							<div class="form-group mb-2 @if($question->$is_correct == 'on') correct-answer @endif  @if($question->$option_id==$question->ans1) @if($question->student_give_ans_status == 'c')  correct-answer @else student-response @endif @endif">
								<div class="d-flex">
									<div class="form-check answer-option-block col-sm-8">
										<input type="checkbox" class="answer-option form-check-input" id="answer_option{{$question->sequence_number}}{{$i}}" name="answer_option[{{$question->sequence_number}}][]" value="{{$question->$option_id}}" 

										@php if(in_array($question->$option_id,$ans_id_array)) echo 'checked'; @endphp



										>
										<label class="form-check-label" for="answer_option{{$question->sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!}</span></label>
									</div>

									@php
								//	echo "<pre>";
								//		print_r($is_correct);
								//		print_r($question);
								//	echo "</pre>";
									@endphp

									@if($question->$is_correct == 'on')
									
									<div class="col-sm-4 response-msg text-success">
										<i class="fa fa-check-circle"></i> {{ __('adminstaticword.YourAnswerCorrect') }}
									</div>

									@elseif($question->$is_correct == 'off' && in_array($question->$option_id,$ans_id_array))

									<div class="col-sm-4 response-msg text-danger"><i class="fa fa-times-circle"></i> {{ __('adminstaticword.YourAnswerIncorrect') }}</div>
									

									@endif

									{{--
									@if($question->student_give_ans_status == 'c')
									<div class="col-sm-4 response-msg text-success"><i class="fa fa-check-circle"></i> {{ __('adminstaticword.YourAnswerCorrect') }}</div>
									@else
									<div class="col-sm-4 response-msg text-danger"><i class="fa fa-times-circle"></i> {{ __('adminstaticword.YourAnswerIncorrect') }}</div>
									@endif
									!--}}
								</div>
							</div>
							@endif
							@endfor
						</div>
					@break
					@case(3)
						<div class="row">
							<div class="col-md-12">
								<div class="matching-block">
									<table id="matching_table" class="table table-bordered">
										<thead>
											<tr>
												<th style="width:5%"></th>
												<th style="width:45%">{{ __('adminstaticword.LeftColumnValue') }}</th>
												<th style="width:5%"></th>
												<th style="width:45%">{{ __('adminstaticword.RightColumnValue') }}</th>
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
							<div class="col-md-12">
								<div class="answer-block">

									

									@for($i=1;$i<=$question->maxoption;$i++)
									@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i;  $is_correct = 'is_correct_'.$i; $ans = 'ans'.$i @endphp
									@if($question->$option_id)




									<div class="form-group mb-2 @if($question->$is_correct == 'on' && $question->student_give_ans_status != 'c') correct-answer @endif @if($question->$option_id==$question->ans1) @if($question->student_give_ans_status == 'c') correct-answer @else student-response @endif @endif">
										<div class="d-flex">
											<div class="form-check answer-option-block col-sm-8">
												<input type="radio" class="answer-option form-check-input" id="answer_option{{$question->sequence_number}}{{$i}}" name="answer_option[{{$question->sequence_number}}]" value="{{$question->$option_id}}" @if($question->$option_id==$question->ans1) checked @endif>
												<label class="form-check-label" for="answer_option{{$question->sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!}</span></label>
											</div>

											@if($question->$is_correct == 'on' && $question->student_give_ans_status != 'c')

											<div class="col-sm-4 response-msg text-success">
												<i class="fa fa-check-circle"></i> {{ __('adminstaticword.ThisisCorrectAnswer') }}
											</div>

											@endif

											@if($question->$option_id==$question->ans1)
											@if($question->student_give_ans_status == 'c')
											<div class="col-sm-4 response-msg text-success"><i class="fa fa-check-circle"></i> {{ __('adminstaticword.YourAnswerCorrect') }}</div>
											@else
											<div class="col-sm-4 response-msg text-danger"><i class="fa fa-times-circle"></i> {{ __('adminstaticword.YourAnswerIncorrect') }}</div>
											@endif
											@endif

										</div>
									</div>
									@endif
									@endfor
								</div>
							</div>
						</div>
						@break
					@case(5)

					


						<div class="row">
							<div class="col-md-12">
								<div class="d-flex">
									<div class="form-group mt-8 col-sm-12 @if($question->is_student_answered == 'y') @if($question->student_give_ans_status == 'c') correct-answer @else student-response @endif @endif">
										<input type="text" class="answer-option answer-option-block form-control input-text" id="answer_option{{$question->sequence_number}}" name="answer_option[{{$question->sequence_number}}]" value="{!! strip_tags($question->ans1) !!}" placeholder="Write your answer here" autocomplete="off">
									</div>
								</div>
									@if($question->is_student_answered == 'y')

										@if($question->student_give_ans_status == 'c')
										<div class="col-sm-4 response-msg text-success"><i class="fa fa-check-circle"></i> {{ __('adminstaticword.YourAnswerCorrect') }}</div>
										@else
										<div class="col-sm-4 response-msg text-danger"><i class="fa fa-times-circle"></i> {{ __('adminstaticword.YourAnswerIncorrect') }}</div>

										<div class="col-sm-12 response-msg text-danger"><i class="fa fa-times-circle"></i> {{ __('adminstaticword.ThecorrectAnsweris') }} - {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( html_entity_decode($question->option_1))!!} </div>


										@endif

									@else
										
										<div class="col-sm-4 response-msg text-danger"><i class="fa fa-times-circle"></i> {{ __('adminstaticword.ThisAnsweris') }} - {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( html_entity_decode($question->option_1)) !!}</div>


									@endif

								</div>
							
							
						</div>
						@break
					@case(6)
						<div class="row">
							<div class="col-md-12">
								<div class="d-flex">
									<div class="form-check answer-option-block col-sm-8">
										<textarea id="answer_option{{$question->sequence_number}}" name="answer_option[{{$question->sequence_number}}]" rows="2" class="answer-option form-control editor" placeholder="">{{$question->desc_ans1}}</textarea>
									</div>
								</div>
							</div>
						</div>
						@break
					@case(7)
						@php
								// For True/False questions, option_1 contains 'T' or 'F'
								// But student answer (ans1) contains 'True' or 'False'
								$correctAnswer = $question->option_1 ?? 'T'; // 'T' or 'F'
								$studentAnswer = $question->ans1; // 'True' or 'False'
								$isStudentAnswered = ($question->is_student_answered == 'y');
								
								// Convert option_1 (T/F) to full word (True/False) for comparison
								$correctAnswerFull = ($correctAnswer == 'T' || $correctAnswer == 'True') ? 'True' : 'False';
						@endphp
						
						<div class="row">
								<div class="col-md-12">
										<div class="answer-block">
												{{-- True Option --}}
												<div class="form-group mb-2 
														@if($isStudentAnswered && $studentAnswer == 'True')
																@if($correctAnswerFull == 'True') correct-answer @else student-response @endif
														@elseif($isStudentAnswered && $correctAnswerFull == 'True' && $studentAnswer != 'True')
																correct-answer
														@endif">
														<div class="d-flex">
																<div class="form-check answer-option-block col-sm-8">
																		<input type="radio" class="answer-option form-check-input" 
																				id="answer_option{{$question->sequence_number}}1" 
																				name="answer_option[{{$question->sequence_number}}]" 
																				value="True" 
																				@if($studentAnswer == 'True') checked @endif>
																		<label class="form-check-label" for="answer_option{{$question->sequence_number}}1">
																				<span class="answer"><p>{{ __('adminstaticword.True') }}</p></span>
																		</label>
																</div>
																
																@if($isStudentAnswered && $studentAnswer == 'True' && $correctAnswerFull == 'True')
																		<div class="col-sm-4 response-msg text-success">
																				<i class="fa fa-check-circle"></i> {{ __('adminstaticword.YourAnswerCorrect') }}
																		</div>
																@elseif($isStudentAnswered && $studentAnswer == 'True' && $correctAnswerFull != 'True')
																		<div class="col-sm-4 response-msg text-danger">
																				<i class="fa fa-times-circle"></i> {{ __('adminstaticword.YourAnswerIncorrect') }}
																		</div>
																@elseif($isStudentAnswered && $correctAnswerFull == 'True' && $studentAnswer != 'True')
																		<div class="col-sm-4 response-msg text-success">
																				<i class="fa fa-check-circle"></i> {{ __('adminstaticword.ThisisCorrectAnswer') }}
																		</div>
																@endif
														</div>
												</div>
												
												{{-- False Option --}}
												<div class="form-group mb-2 
														@if($isStudentAnswered && $studentAnswer == 'False')
																@if($correctAnswerFull == 'False') correct-answer @else student-response @endif
														@elseif($isStudentAnswered && $correctAnswerFull == 'False' && $studentAnswer != 'False')
																correct-answer
														@endif">
														<div class="d-flex">
																<div class="form-check answer-option-block col-sm-8">
																		<input type="radio" class="answer-option form-check-input" 
																				id="answer_option{{$question->sequence_number}}2" 
																				name="answer_option[{{$question->sequence_number}}]" 
																				value="False" 
																				@if($studentAnswer == 'False') checked @endif>
																		<label class="form-check-label" for="answer_option{{$question->sequence_number}}2">
																				<span class="answer"><p>{{ __('adminstaticword.False') }}</p></span>
																		</label>
																</div>
																
																@if($isStudentAnswered && $studentAnswer == 'False' && $correctAnswerFull == 'False')
																		<div class="col-sm-4 response-msg text-success">
																				<i class="fa fa-check-circle"></i> {{ __('adminstaticword.YourAnswerCorrect') }}
																		</div>
																@elseif($isStudentAnswered && $studentAnswer == 'False' && $correctAnswerFull != 'False')
																		<div class="col-sm-4 response-msg text-danger">
																				<i class="fa fa-times-circle"></i> {{ __('adminstaticword.YourAnswerIncorrect') }}
																		</div>
																@elseif($isStudentAnswered && $correctAnswerFull == 'False' && $studentAnswer != 'False')
																		<div class="col-sm-4 response-msg text-success">
																				<i class="fa fa-check-circle"></i> {{ __('adminstaticword.ThisisCorrectAnswer') }}
																		</div>
																@endif
														</div>	
												</div>
										</div>
								</div>
						</div>
						@break
					@case(12)

						<div class="row">
							<div class="col-md-12">
								<div class="answer-block2 mt-3">									
					                  @if($question->desc_ans2 && App\Helpers\ImageHelper::file_exists_check('student_ans_files/'.$question->desc_ans2))
					                  <audio id="audioPlayer_{{$sequence_number}}" src="{{App\Helpers\ImageHelper::file_get_path('student_ans_files/'.$question->desc_ans2)}}" controls></audio>
					                  <input type="hidden" class="answer-option form-control" id="answer_option{{$sequence_number}}" name="answer_option[{{$sequence_number}}]" value="{{App\Helpers\ImageHelper::file_get_path('student_ans_files/'.$question->desc_ans2)}}"> 
					                  @else
					                  <audio id="audioPlayer_{{$sequence_number}}" src="" controls style="display:none"></audio>
					                  <input type="hidden" class="answer-option form-control" id="answer_option{{$sequence_number}}" name="answer_option[{{$sequence_number}}]" value=""> 
					                  @endif
								</div>
							</div>
						</div>
						@break
				@endswitch



	{{--			<div class="answer-block">
							<div class="form-group mb-2 student-response">
								<div class="d-flex">
									<div class="form-check answer-option-block col-sm-8">
										<input type="radio" class="answer-option form-check-input" id="answer_option21" name="answer_option[2]" value="35">
										<label class="form-check-label" for="answer_option21"><b>A.</b> <span class="answer"><p>valid, d)voidable.</p></span></label>
									</div>
									<div class="col-sm-4 response-msg"><i class="fa fa-times-circle"></i> Your Response</div>
								</div>
							</div>

							<div class="form-group mb-2">
								<div class="d-flex">
									<div class="form-check answer-option-block col-sm-8">
										<input type="radio" class="answer-option form-check-input" id="answer_option22" name="answer_option[2]" value="34">
										<label class="form-check-label" for="answer_option22"><b>B.</b> <span class="answer"><p>unlawful because it becomes difficult to be performed</p></span></label>
									</div>
									<div class="col-sm-4 response-msg"></div>
								</div>
							</div>

							<div class="form-group mb-2 correct-answer">
								<div class="d-flex">
									<div class="form-check answer-option-block col-sm-8">
										<input type="radio" class="answer-option form-check-input" id="answer_option23" name="answer_option[2]" value="33">
										<label class="form-check-label" for="answer_option23"><b>C.</b> <span class="answer"><p>unlawful on the ground of public policy</p></span></label>
									</div>
									<div class="col-sm-4 response-msg"><i class="fa fa-check-circle"></i> Correct Answer</div>
								</div>
							</div>
						</div>

						!--}}


				</div>
			</div>
	</div>
	<div class="question_review mt-2"></div>

	<div class="question-hint mb-3">
		@php
			// Get correct answer(s) from question options
			$correctAnswers = [];
			
			// Special handling for True/False questions (type 7)
			if($question->question_type_id == 7) {
				$correctAnswer = $question->option_1 ?? 'T';
				$correctAnswerFull = ($correctAnswer == 'T' || $correctAnswer == 'True') ? 'True' : 'False';
				$correctAnswers[] = $correctAnswerFull;
			}
			// Special handling for Fill in the Blanks (type 5)
			elseif($question->question_type_id == 5) {
				if(!empty($question->option_1)) {
					$cleanAnswer = App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question->option_1);
					$cleanAnswer = strip_tags($cleanAnswer, '<b><strong><i><em><u><span><img>');
					$cleanAnswer = trim($cleanAnswer);
					$correctAnswers[] = $cleanAnswer;
				}
			}
			else {
				// For other question types (MCQ, Multiple Choice, etc.)
				for($i = 1; $i <= $question->maxoption; $i++) {
					$is_correct = 'is_correct_' . $i;
					$option_value = 'option_' . $i;
					
					if(isset($question->$is_correct) && $question->$is_correct == 'on' && isset($question->$option_value)) {
						// Strip block-level tags and clean up the answer
						$cleanAnswer = App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question->$option_value);
						$cleanAnswer = strip_tags($cleanAnswer, '<b><strong><i><em><u><span><img>');
						$cleanAnswer = trim($cleanAnswer);
						$correctAnswers[] = $cleanAnswer;
					}
				}
			}
			
			$hasHint = !empty($question->question_hint_txt);
			$hasAnswer = !empty($correctAnswers);
		@endphp
		
		@if($hasHint || $hasAnswer)
			<small class="text-muted">
				@if($hasHint)
					<div class="mb-2">
						<i class="fa fa-lightbulb-o" aria-hidden="true"></i>
						<strong>Hint:</strong> {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question->question_hint_txt) !!}
					</div>
				@endif
				
				@if($hasAnswer)
					<div class="mb-2">
						<i class="fa fa-check-circle" aria-hidden="true"></i>
						<strong>Correct Answer{{ count($correctAnswers) > 1 ? 's' : '' }}:</strong>
						@if($question->question_type_id == 7 || $question->question_type_id == 5)
							{{-- For True/False and Fill in the Blanks, show without A, B labels --}}
							<span style="margin-left: 5px;">{!! $correctAnswers[0] !!}</span>
						@else
							{{-- For MCQ and other types, show with A, B, C labels --}}
							@foreach($correctAnswers as $index => $answer)
								<span style="margin-left: 5px;">{{ chr(65 + $index) }}. {!! $answer !!}</span>
							@endforeach
						@endif
					</div>
				@endif
			</small>
		@else
			<small class="text-muted">
				<i class="fa fa-info-circle" aria-hidden="true"></i>
				<strong>No hint or answer available</strong>
			</small>
		@endif
	</div>



