

<!-- Question -->
<div class="d-flex">
	<div class="col-md-9">
		<div class="form-group mb-3">
			<h6>{{ __('adminstaticword.Question') }} <span class="text-danger">*</span></h6>
			
			<textarea id="editor1" name="question_txt" rows="2" class="form-control text-editor clear_txt" placeholder="" required>@if(isset($question_header->question_txt)) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_header->question_txt) !!} @endif</textarea>
		</div>
	</div>
	<div class="col-md-3">
		<div class="card mb-4">
			<div class="card-body">
				<div class="dropzone needsclick" id="dropzone-multi">
					<div class="dz-message needsclick">
						Drop audio file or click to upload
						<!-- <span class="note needsclick">(You can only upload one file at once. Make a .zip file if you want to upload multiple files.)</span> -->
					</div>
						<div class="fallback">
							<!-- <input name="attachment" type="file" /> -->
							<input name="file" type="file" />
						</div>
				</div>
			</div>
		</div>

		@if(isset($question_header->question_img) && $question_header->question_img != null)
		<div class="d-flex justify-content-between mb-3 m-3 float-end">
			<audio id="audioPlayer" class="mt-xxl-n3" controls="" style="" src="{{App\Helpers\ImageHelper::file_get_path('question_file/' . $question_header->question_img)}}"></audio>
		</div>
		@endif
		
	</div>
</div>
<!-- Question Matching Option -->


<div class="card">
<div class="card-header demo-inline-spacing">

<input type="hidden" id="i" @if(isset($question_array["matching_option"])) value="{{count($question_array['matching_option'])}}" @else value="4" @endif>

<button type="button" name="btn_rem" id="rem_qua" class="btn btn-warning waves-effect waves-light float-end" data-repeater-create>
<i class="ti ti-x ti-xs"></i>
<span class="align-middle">Remove</span>
</button>
&nbsp;
<button type="button" name="btn_add" id="add_qua" class="btn btn-primary waves-effect waves-light float-end" data-repeater-create>
<i class="ti ti-plus me-1"></i>
<span class="align-middle">{{__('adminstaticword.More')}}</span>
</button>


</div>


	<div class="table-responsive">
		<table id="dynamic_table" class="table table-bordered">
			<thead class="table-light">
				<tr>

					<th style="width:5%">Sr No.</th>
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
							<textarea required name="loption[]" id="editor{{$match_value->sequence_number}}1" class="form-control text-editor clear_txt height-34" placeholder="">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($match_value->left_option) !!}chndkjcnkjd</textarea>
						</td>
						<td>{{NUMTOALPHACAP[$match_key+1]}}.</td>
						<td>
							<textarea required name="roption[]" id="editor{{$match_value->sequence_number}}2" class="form-control text-editor clear_txt height-34" placeholder="">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($match_value->right_option) !!}</textarea>
						</td>

					</tr>
					@endforeach
				@else
					<tr>
						<td>1.</td>
						<td>
							<textarea required name="loption[]" id="editor31" class="form-control text-editor clear_txt height-34" placeholder=""></textarea>
						</td>
						<td>A.</td>
						<td>
							<textarea required name="roption[]" id="editor32" class="form-control text-editor clear_txt height-34" placeholder=""></textarea>
						</td>
					</tr>
					<tr>
						<td>2.</td>
						<td>
							<textarea required name="loption[]" id="editor41" class="form-control text-editor clear_txt height-34" placeholder=""></textarea>
						</td>
						<td>B.</td>
						<td>
							<textarea required name="roption[]" id="editor42" class="form-control text-editor clear_txt height-34" placeholder=""></textarea>
						</td>
					</tr>
					<tr>
						<td>3.</td>
						<td>
							<textarea required name="loption[]" id="editor51" class="form-control text-editor clear_txt height-34" placeholder=""></textarea>
						</td>
						<td>C.</td>
						<td>
							<textarea required name="roption[]" id="editor52" class="form-control text-editor clear_txt height-34" placeholder=""></textarea>
						</td>
					</tr>
					<tr>
						<td>4.</td>
						<td>
							<textarea required name="loption[]" id="editor61" class="form-control text-editor clear_txt height-34" placeholder=""></textarea>
						</td>
						<td>D.</td>
						<td>
							<textarea required name="roption[]" id="editor62" class="form-control text-editor clear_txt height-34" placeholder=""></textarea>
						</td>
					</tr>
				@endif
			</tbody>
		</table>
	</div>




</div>
				
<div class="card">
	<div class="card-header1 demo-inline-spacing mb-2">

		<h6 class="float-start">{{ __('adminstaticword.options') }} :</h6>


		@if($question_array)
			@php 
			$matching_ans_option = $question_array['matching_ans_option'][0];
			@endphp
		@endif			
		<div class="text-end">
			<input type="hidden" id="ans_i" @if(isset($matching_ans_option->maxoption)) value="{{$matching_ans_option->maxoption}}" @else value="2" @endif>
			
			<button type="button" name="btn_rem" id="match_rem_qua" class="btn btn-danger bW" title="Remove Option"><i class="fa fa-minus" aria-hidden="true"></i></button>

			<button type="button" name="btn_add" id="match_add_qua" class="btn btn-success bW" title="Add New Option"><i class="fa fa-plus" aria-hidden="true"></i></button>
		</div>
	</div>


	<div class="table-responsive">
		<table id="dynamic_table_match" class="table table-bordered">
			<thead class="table-light">
				<tr>
					<th style="width:10%">Sr No.</th>
					<th style="width:70%">{{ __('adminstaticword.option') }} :</th>
					<th style="width:20%">Actions</th>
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
				<textarea name="option[]" id="editor{{70+$i+2}}" class="form-control text-editor clear_txt height-34" placeholder="Enter option {{$option_number}}" required>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($matching_ans_option->$option) !!}</textarea>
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
							<textarea name="option[]" id="editor70" class="form-control text-editor clear_txt height-34" placeholder="Enter Answer Option 1" required></textarea>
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
							<textarea name="option[]" id="editor71" class="form-control text-editor clear_txt height-34" placeholder="Enter Answer Option 2" required></textarea>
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

<br>
<!-- Question Hint -->
<div class="col-md-12">
  <div class="form-group mt-3 mb-3">
    <label class="form-label" for="detail">{{ __('adminstaticword.Question') }}  {{ __('adminstaticword.Hint') }} </label>
    <textarea id="editor2" name="question_hint" rows="2"  class="form-control text-editor clear_txt height-34" placeholder="{{__('adminstaticword.Enter')}} {{__('adminstaticword.question')}} {{__('adminstaticword.hint')}}">@if(isset($question_header->question_hint_txt)) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_header->question_hint_txt) !!} @endif</textarea>
  </div>
</div>

<!-- Question - Course Mapping -->
{!!$course_question_difficulty_html!!}