<div class="bg-white row">
	@if($question->contain)
	<div class="question_passage col-md-12">
		<h5 class="question-heading text-uppercase">Passage : </h5>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->contain) !!}
	</div>
	@endif
	<div class="question_number col-md-9 col-sm-9">
		<h5 class="question-heading text-uppercase">{{ __('frontstaticword.Question') }} {{ __('frontstaticword.No') }}: {{$sequence_number}}</h5>
    <div class="question mt-3">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->question_txt) !!}</div>
    @if(!empty($question->question_img) && App\Helpers\ImageHelper::file_exists_check('question_file/'.$question->question_img))
    <audio class="mt-1 mb-2" id="audioPlayerQuestion_{{$sequence_number}}" src="{{App\Helpers\ImageHelper::file_get_path('question_file/'.$question->question_img)}}" controls></audio>
    @endif
	</div>
	<div class="col-md-3 col-sm-3 text-md-right">
		{{ __('frontstaticword.marks') }} <button type="button" class="btn btn-question-number-block btn-question-marks btn-answered">+{{$question->weightage}}</button> &nbsp;
		@php
			$negative_m = ($question->weightage*$nagative_marks)/100;
		@endphp
		@if($negative_m != 0)
		<button type="button" class="btn btn-question-number-block btn-question-marks btn-danger">  
			- {{ number_format($negative_m, 2, '.', ',') }}
		</button>
		@endif
	</div>
</div>
<div class="card-text">
	<form class="examination" id="examination_{{$sequence_number}}" name="examination" method="post" enctype="multipart/form-data">
		{{ csrf_field() }}
		<input type="hidden" name="sequence_number" value="{{$sequence_number}}">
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
									<input type="radio" class="answer-option form-check-input" id="answer_option{{$sequence_number}}q{{$i}}" name="answer_option[{{$sequence_number}}]" value="{{$question->$option_id}}" @if($question->$option_id==$question->ans1) checked @endif>
									<label class="form-check-label" for="answer_option{{$sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!}</span></label>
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
									<input type="checkbox" class="answer-option form-check-input" id="answer_option{{$sequence_number}}q{{$i}}" name="answer_option[{{$sequence_number}}][{{$i}}]" value="{{$question->$option_id}}" @if($question->$option_id==$question->$ans) checked @endif>
									<label class="form-check-label" for="answer_option{{$sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!}</span></label>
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
											<input type="radio" class="answer-option form-check-input" id="answer_option{{$sequence_number}}q{{$i}}" name="answer_option[{{$sequence_number}}]" value="{{$question->$option_id}}" @if($question->$option_id==$question->ans1) checked @endif>
											<label class="form-check-label" for="answer_option{{$sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->$option_value) !!}</span></label>
										</div>
									</div>
									@endif
									@endfor
								</div>
							</div>
						</div>
						@break
					@case(5)
							@if($question->is_numeric_or_single_word == 'y')
									{{-- Simple text input for numeric or single word answers --}}
									<div class="row">
											<div class="col-md-8">
													<div class="form-group mt-3">
															<input type="text" 
																		class="answer-option form-control input-text" 
																		id="answer_option{{$sequence_number}}" 
																		name="answer_option[{{$sequence_number}}]" 
																		value="{{$question->ans1}}" 
																		placeholder="Write your answer here" 
																		autocomplete="off">
													</div>
											</div>
									</div>
							@else
									{{-- CKEditor for descriptive answers --}}
									<div class="row">
											<div class="col-md-12">
													<div class="form-group mt-3">
															<textarea id="answer_option{{$sequence_number}}" 
																				name="answer_option[{{$sequence_number}}]" 
																				rows="4" 
																				class="answer-option form-control editor" 
																				placeholder="Write your detailed answer here">{{$question->desc_ans1}}</textarea>
													</div>
											</div>
									</div>
							@endif
							@break
					@case(6)
						<div class="row">
							<div class="col-md-12">
								<textarea id="answer_option{{$sequence_number}}" name="answer_option[{{$sequence_number}}]" rows="2" class="answer-option form-control editor" placeholder="">{{$question->desc_ans1}}</textarea>
							</div>
						</div>
						@break
					@case(7)
						<div class="row">
							<div class="col-md-4">
								<div class="answer-block">
									<div class="form-group mb-2">
										<div class="form-check answer-option-block">
											<input type="radio" class="answer-option form-check-input" id="answer_option{{$sequence_number}}1" name="answer_option[{{$sequence_number}}]" value="True" @if($question->ans1 == 'True') checked @endif>
											<label class="form-check-label" for="answer_option{{$sequence_number}}1"> <span class="answer"><p>True</p></span></label>
										</div>
									</div>
									<div class="form-group mb-2">
										<div class="form-check answer-option-block">
											<input type="radio" class="answer-option form-check-input" id="answer_option{{$sequence_number}}2" name="answer_option[{{$sequence_number}}]" value="False" @if($question->ans1 == 'False') checked @endif>
											<label class="form-check-label" for="answer_option{{$sequence_number}}2"> <span class="answer"><p>False</p></span></label>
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
									<div class="form-group  mb-2">
                    <button class="btn btn-primary btn-sm rounded-circle record" type="button" id="record_{{$sequence_number}}" style="padding: 11px 17px; @if($question->desc_ans2 && App\Helpers\ImageHelper::file_exists_check('student_ans_files/'.$question->desc_ans2)) display:none @endif">
                      <i class="speech-to-audio fa fa-microphone fa-sm cursor-pointer me-2"></i>
                    </button>
                    <div class="btn-group" role="group" aria-label="First group" id="recordingScreen_{{$sequence_number}}"  style="display:none">
                      <button type="button" class="btn btn-outline-secondary btn-question-action-6 waves-effect pause" id="pause_{{$sequence_number}}" disabled>
                        <i class="fa fa-pause"></i>
                      </button>
                      <button type="button" class="btn btn-outline-secondary btn-question-action-6 waves-effect resume" id="resume_{{$sequence_number}}" disabled style="display:none">
                        <i class="fa fa-play"></i>
                      </button>
                      <button class="btn btn-primary btn-question-action-6 waves-effect waves-light loadingStatus" id="loadingStatus_{{$sequence_number}}" type="button" disabled="" style="width:207px">
                        <i class="fas fa-sync-alt fa-pulse mr-2"></i> Recording... 
                      </button>
                      <button type="button" class="btn btn-outline-secondary btn-question-action-6 waves-effect stop" id="stop_{{$sequence_number}}" disabled>
                        <i class="fa fa-stop"></i>
                      </button>
                    </div>
									</div>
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
			</div>
		</div>
	</form>
</div>
<div class="question_review mt-2">
	@if(!empty($question->student_remark)) 
	<b>Review : </b> {{$question->student_remark}}
	@endif
</div>