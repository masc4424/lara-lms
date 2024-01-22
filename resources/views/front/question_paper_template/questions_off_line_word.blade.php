<table width="100%">
	<tr>
		<td width="5%" style="vertical-align:top; text-align:left">
			<p class="num"><b>{{$question->off_line_question_sl}}</b></p>
		</td>
		<td width="75%" style="vertical-align:top; text-align:left">
			{!! $question->question_txt !!}
		</td>
		<td width="20%" style="vertical-align:top; text-align:right">
			<p>[{{(int)$question->weightage}}]</p>
		</td>
	</tr>
</table>

@switch($question->question_type_id)
	@case(1)
		<table width="100%">
			@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; @endphp
			@if($question->$option_id)
			<tr>
				<td width="5%"></td>
				<td width="75%">
					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}">   <b>{{NUMTOALPHACAP[$i]}})</b> <span class="answer ml-2">{!! $question->$option_value !!} </span></label>
				</td>
				<td width="20%"></td>
			</tr>
			@endif
			@endfor
		</table>
		@break
	@case(2)
		<table width="100%">
			@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)
			<tr>
				<td width="5%"></td>
				<td width="75%">
					<label class="form-check-label d-flex" for="answer_option{{$question->sequence_number}}{{$i}}"><b>{{NUMTOALPHACAP[$i]}}.</b> <span class="answer">{!! $question->$option_value !!}</span></label>
				</td>
				<td width="20%"></td>
			</tr>
			@endif
			@endfor
		</table>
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
		<table width="100%">
			@for($i=1;$i<=$question->maxoption;$i++)
				@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $is_correct = 'is_correct_'.$i; @endphp
				@if($question->$option_id)
				<tr>
					<td width="5%"></td>
					<td width="75%">
					{!! $question->$option_value !!}
					</td>
					<td width="20%"></td>
				</tr>
				@endif
			@endfor
		</table>
		@break
	@case(7)
	<table width="100%">
		<tr>
			<td width="5%" style="vertical-align:top; text-align:left">
				
			</td>
			<td width="75%" style="vertical-align:top; text-align:left">
				[A] <span class="answer">True</span>
				&nbsp;&nbsp;&nbsp;&nbsp;
				[B] <span class="answer">False</span>
			</td>
			<td width="20%" style="vertical-align:top; text-align:right">
				
			</td>
		</tr>
	</table>
	@break
@endswitch