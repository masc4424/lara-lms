<div class="d-flex">			
	<div class="col-md-9">
		<div class="form-group mb-3 wizerd-input">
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
<div class="d-flex justify-content-between mb-3 mt-2">
	<h6>{{ __('adminstaticword.Answer') }} {{ __('adminstaticword.option') }} :</h6>
	<div> 
		<input type="hidden" id="i" @if(isset($question_array->maxoption)) value="{{$question_array->maxoption}}" @else value="1" @endif>
		<button type="button" name="btn_add" id="add_qua" class="btn btn-primary btn-sm waves-effect waves-light" data-repeater-create>
			<i class="ti ti-plus me-1"></i>
			<span class="align-middle">{{__('adminstaticword.Add')}} {{__('adminstaticword.More')}}</span>
		</button>
		<button type="button" name="btn_rem" id="rem_qua" class="btn btn-warning btn-sm waves-effect waves-light" data-repeater-create disabled>
			<i class="ti ti-x me-1"></i>
			<span class="align-middle">{{__('adminstaticword.remove')}}</span>
		</button>
	</div>
</div>
<div class="term-repeater">
	<div data-repeater-list="group-a">
		<div data-repeater-item>
			<div class="row">
				<div class="table-responsive text-nowrap">
					<table id="dynamic_table" class="table table-bordered">
						<thead class="table-light">
							<tr>
								<th style="width:10%">Sr No.</th>
								<th style="width:90%">{{ __('adminstaticword.option') }} :</th>
							</tr>
						</thead>
						<tbody class="table-border-bottom-0">										
							@if($question_array)
							@php $option_number = 0; @endphp
							@for($i=1;$i <= $question_array->maxoption;$i++)
							@php 
							$option_number = $option_number + 1;
							$option = 'option_'.$option_number;
							$correct = 'courrect_'.$option_number;
							@endphp
							<tr>
								<td>{{$option_number}}</td>
								<td>
									<div class="wizerd-input">
									@if(isset($question_type_level) && $question_type_level->is_numeric_or_single_word == 'n')
									<textarea name="option[]" id="editor{{$i+2}}" class="form-control text-editor clear_txt height-34" placeholder="Enter option {{$option_number}}" required>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_array->$option) !!}</textarea>
									@else
                  <input name="option[]" id="number{{$i+2}}" type="number" class="form-control clear_txt height-34" step="any" value="{{$question_array->$option}}" placeholder="Enter option {{$option_number}}" />
									@endif
									</div>
								</td>
							</tr>
							@endfor
							@else
							<tr>
								<td>1</td>
								<td>
									<div class="wizerd-input">
										@if(isset($question_type_level) && $question_type_level->is_numeric_or_single_word == 'n')
										<textarea name="option[]" id="editor3" class="form-control text-editor clear_txt height-34" placeholder="Enter option 1" required/></textarea> <!-- editor3 -->
										@else
                    <input name="option[]" id="number3" type="number" class="form-control clear_txt height-34" step="any" value="" placeholder="Enter option 1" />
										@endif
									</div>
								</td>
							</tr>
							@endif
						</tbody>
					</table>
					<div class="invalid-options"></div>
				</div>
			</div>
		</div>
	</div>
</div>
<div class="col-md-12">
	<div class="form-group mt-3 mb-3">
		<label class="form-label" for="detail">{{ __('adminstaticword.Question') }}  {{ __('adminstaticword.Hint') }} </label>
		<textarea id="editor2" name="question_hint" rows="2"  class="form-control text-editor clear_txt height-34" placeholder="{{__('adminstaticword.Enter')}} {{__('adminstaticword.question')}} {{__('adminstaticword.hint')}}">@if(isset($question_header->question_hint_txt)) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_header->question_hint_txt) !!} @endif</textarea>
	</div>
</div>
{!!$course_question_difficulty_html!!}