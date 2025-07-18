<div class="row">
	<div class="col-md-6">
		<label>{{$question_type_details->hint_text}}</label>
	</div>
    <div class="col-md-6">
        <a data-toggle="modal" data-target="#myModalJ" href="#" id="today_add_qustion" class="btn btn-info btn-sm pull-right"><i class="fa fa-eye" aria-hidden="true"></i> View Added Question</a>
    </div>
</div>

<!-- Question -->
<div class="row">
	<div class="col-md-12">
		<div class="form-group">
			<label class="text-uppercase" for="exampleInputDetails">{{__('adminstaticword.question')}} :<sup class="redstar">*</sup></label>
			<textarea id="editor1" name="question_txt" rows="2" class="form-control editor clear_txt" placeholder="" required>@if(isset($question_header->question_txt)) {{$question_header->question_txt}} @endif</textarea>
    	</div>
	</div>
</div>

<!-- Question Matching Option -->
<div class="row">
	<div class="col-md-12">
		<div class="box box-custom">
			<div class="box-header with-border">
				<label class="text-uppercase" for="exampleInputDetails">{{ __('adminstaticword.answers') }} :</label>
				<div class="box-tools pull-right">
					<input type="hidden" id="i" @if(isset($question_array["matching_option"])) value="{{count($question_array['matching_option'])}}" @else value="4" @endif>
					<button type="button" name="btn_rem" id="rem_qua" class="btn btn-danger bW" title="Remove Option"><i class="fa fa-minus" aria-hidden="true"></i></button>
					<button type="button" name="btn_add" id="add_qua" class="btn btn-success bW" title="Add New Option"><i class="fa fa-plus" aria-hidden="true"></i></button>
				</div>
			</div>
			<div class="box-body">
				<div class="form-group">
					<div class="table-responsive">
						<table id="dynamic_table" class="table table-bordered">
							<thead>
								<tr>

									<th style="width:5%"></th>
									<th style="width:45%">{{ __('adminstaticword.LeftColumnValue')}}</th>

									<th style="width:5%"></th>
									<th style="width:45%">{{ __('adminstaticword.RightColumnValue')}}</th>
								</tr>
							</thead>
	              			<tbody>
								@if($question_array)
									@foreach($question_array["matching_option"] as $match_key => $match_value)
									<tr>
										<td>{{$match_key+1}}.</td>
										<td>
											<textarea required name="loption[]" id="editor{{$match_value->sequence_number}}1" class="form-control editor clear_txt height-34" placeholder="">{{$match_value->left_option}}</textarea>
										</td>
										<td>{{NUMTOALPHACAP[$match_key+1]}}.</td>
										<td>
											<textarea required name="roption[]" id="editor{{$match_value->sequence_number}}2" class="form-control editor clear_txt height-34" placeholder="">{{$match_value->right_option}}</textarea>
										</td>

									</tr>
									@endforeach
								@else
									<tr>
										<td>1.</td>
										<td>
											<textarea required name="loption[]" id="editor31" class="form-control editor clear_txt height-34" placeholder=""></textarea>
										</td>
										<td>A.</td>
										<td>
											<textarea required name="roption[]" id="editor32" class="form-control editor clear_txt height-34" placeholder=""></textarea>
										</td>
									</tr>
									<tr>
										<td>2.</td>
										<td>
											<textarea required name="loption[]" id="editor41" class="form-control editor clear_txt height-34" placeholder=""></textarea>
										</td>
										<td>B.</td>
										<td>
											<textarea required name="roption[]" id="editor42" class="form-control editor clear_txt height-34" placeholder=""></textarea>
										</td>
									</tr>
									<tr>
										<td>3.</td>
										<td>
											<textarea required name="loption[]" id="editor51" class="form-control editor clear_txt height-34" placeholder=""></textarea>
										</td>
										<td>C.</td>
										<td>
											<textarea required name="roption[]" id="editor52" class="form-control editor clear_txt height-34" placeholder=""></textarea>
										</td>
									</tr>
									<tr>
										<td>4.</td>
										<td>
											<textarea required name="loption[]" id="editor61" class="form-control editor clear_txt height-34" placeholder=""></textarea>
										</td>
										<td>D.</td>
										<td>
											<textarea required name="roption[]" id="editor62" class="form-control editor clear_txt height-34" placeholder=""></textarea>
										</td>
									</tr>
								@endif
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


<!-- Question Option -->
<div class="row">
	<div class="col-md-12">
		<div class="box box-custom">
			<div class="box-header with-border">

				<label class="text-uppercase" for="exampleInputDetails">{{ __('adminstaticword.options') }} :</label>

				<div class="box-tools pull-right">

					@if($question_array)
						@php 
						$matching_ans_option = $question_array['matching_ans_option'][0];
						@endphp
					@endif			

					<input type="hidden" id="ans_i" @if(isset($matching_ans_option->maxoption)) value="{{$matching_ans_option->maxoption}}" @else value="2" @endif>
					
					<button type="button" name="btn_rem" id="match_rem_qua" class="btn btn-danger bW" title="Remove Option"><i class="fa fa-minus" aria-hidden="true"></i></button>

					<button type="button" name="btn_add" id="match_add_qua" class="btn btn-success bW" title="Add New Option"><i class="fa fa-plus" aria-hidden="true"></i></button>

				</div>

			</div>
			<div class="box-body">
				<div class="form-group">
					<div class="table-responsive">
						<table id="dynamic_table_match" class="table table-bordered">
							<thead>
								<tr>
									<th style="width:10%">Sr No.</th>
									<th style="width:70%">{{ __('adminstaticword.option') }} :</th>
									<th style="width:20%"></th>
								</tr>
							</thead>
							<tbody>
								@if($question_array)
								@php 
								$option_number = 0; 
								$matching_ans_option = $question_array['matching_ans_option'][0];
								@endphp
									@for($i=1;$i <= $matching_ans_option->maxoption;$i++)
								@php 
								$option_number = $option_number + 1;
								$option = 'option_'.$option_number;
								$correct = 'courrect_'.$option_number;
								@endphp
								<tr>
								<td>{{$option_number}}</td>
								<td>
								<textarea name="option[]" id="editor{{70+$i+2}}" class="form-control editor clear_txt height-34" placeholder="Enter option {{$option_number}}" required>{{$matching_ans_option->$option}}</textarea>
								</td>
								<td class="text-center">
								<div class="radio">
								<label><input type="radio" name="is_correct" value="{{$i}}" @if($matching_ans_option->$correct=='on') checked @endif>Mark as correct</label>
								</div>
								</td>
								</tr>
								@endfor
								@else
									<tr>
										<td>1</td>
										<td>
											<textarea name="option[]" id="editor70" class="form-control editor clear_txt height-34" placeholder="Enter Answer Option 1" required></textarea>
										</td>
										<td class="text-center">
											<div class="radio">
												<label><input type="radio" name="is_correct" value="1">Mark as correct</label>
											</div>
										</td>
									</tr>
									<tr>
										<td>2</td>
										<td>
											<textarea name="option[]" id="editor71" class="form-control editor clear_txt height-34" placeholder="Enter Answer Option 2" required></textarea>
										</td>
										<td class="text-center">
											<div class="radio">
												<label><input type="radio" name="is_correct" value="2">Mark as correct</label>
											</div>
										</td>
									</tr>
								@endif
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>



<!-- Question Hint -->
<div class="row">
	<div class="col-md-8">
		<div class="form-group">
		<label class="text-uppercase" for="exampleInputDetails">{{__('adminstaticword.question')}} {{__('adminstaticword.hint')}}:</label>
		<textarea id="editor2" name="question_hint" rows="2"  class="form-control editor clear_txt height-34" placeholder="{{__('adminstaticword.Enter')}} {{__('adminstaticword.question')}} {{__('adminstaticword.hint')}}">@if(isset($question_header->question_hint_txt)) {{$question_header->question_hint_txt}} @endif</textarea>
		</div>
	</div>
</div>

<!-- Question - Course Mapping -->
{!!$course_question_difficulty_html!!}