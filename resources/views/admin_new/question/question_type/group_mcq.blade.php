<div class="row">
    <div class="col-md-6">
    	<div class="pull-right">
        	 <a data-toggle="modal" data-target="#myModalJ" href="#" id="today_add_qustion" class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> View Added Question</a>
    	</div>
    </div>
</div>
<!-- Question -->
<div class="d-flex">
	<div class="col-md-9">
		<div class="form-group wizerd-input">
			<h6>{{ __('adminstaticword.Question') }}123 <span class="text-danger">*</span></h6>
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

<!-- Question Option -->
<div class="row">
	<div class="col-md-12">
		<div class="box box-custom">
			<div class="box-header with-border mt-4">
				<label class="text-uppercase float-start" for="exampleInputDetails">{{ __('adminstaticword.options') }} :</label>
				<div class="box-tools pull-right text-end mb-2">
					<input type="hidden" id="i" @if(isset($question_array->maxoption)) value="{{$question_array->maxoption}}" @else value="2" @endif>
					<button type="button" name="btn_add" id="add_qua" class="btn btn-primary btn-sm waves-effect waves-light" data-repeater-create>
            <i class="ti ti-plus me-1"></i>
            <span class="align-middle">{{__('adminstaticword.Add')}} {{__('adminstaticword.More')}}</span>
          </button>
          <button type="button" name="btn_rem" id="rem_qua" class="btn btn-warning btn-sm waves-effect waves-light" data-repeater-create>
            <i class="ti ti-x me-1"></i>
            <span class="align-middle">{{__('adminstaticword.remove')}}</span>
          </button>
				</div>
			</div>
			<div class="box-body">
				<div class="form-group">
					<div class="table-responsive">
						<table id="dynamic_table" class="table table-bordered">
							<thead class="table-light">
							<tr>
								<th style="width:10%">Sr No.</th>
								<th style="width:70%">{{ __('adminstaticword.option') }} :</th>
								<th style="width:20%">{{ __('adminstaticword.Action') }}</th>
							</tr>
							</thead>
							<tbody>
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
									<textarea name="option[]" id="editor{{$i+2}}" class="form-control text-editor clear_txt height-34" placeholder="Enter option {{$option_number}}" required>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_array->$option) !!}</textarea>
								</td>
								<td class="text-center1">
									<div class="radio">
										<label><input class="form-check-input" type="radio" name="is_correct" id="inlineRadio{{$i}}" value="{{$option_number}}" @if($question_array->$correct=='on') checked @endif> Mark as correct</label>
									</div>
								</td>
							</tr>
							@endfor
							@else
							<tr>
								<td>1</td>
								<td>
									<textarea name="option[]" id="editor3" class="form-control text-editor clear_txt height-34" placeholder="Enter option 1" required/></textarea>
								</td>
								<td class="text-center1">
									<div class="radio">
										<label><input class="form-check-input" type="radio" name="is_correct" id="inlineRadio1" value="1" checked> Mark as correct</label>
									</div>
								</td>
							</tr>
							<tr>
								<td>2</td>
								<td>
									<textarea name="option[]" id="editor4" class="form-control text-editor clear_txt height-34" placeholder="Enter option 2" required/></textarea>
								</td>
								<td class="text-center1">
									<div class="radio">
										<label><input class="form-check-input" type="radio" name="is_correct" id="inlineRadio2" value="2"> Mark as correct</label>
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
</div>



<!-- Question - Course Mapping -->
{!!$course_question_difficulty_html!!}