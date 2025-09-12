<div class="row">
	
    <div class="col-md-6">
    	<div class="pull-right">
        	 <a data-toggle="modal" data-target="#myModalJ" href="#" id="today_add_qustion" class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> View Added Question</a>
    	</div>
    </div>
</div>



<!-- Question -->
<div class="row">
	<div class="col-md-12">


		<div class="form-group">
			<label class="text-uppercase" for="exampleInputDetails">1.{{__('adminstaticword.question')}} :<sup class="redstar">*</sup></label>
			<textarea id="editor1" name="question_txt" rows="2" class="form-control editor clear_txt" placeholder="" required>@if(isset($question_header->question_txt)) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_header->question_txt) !!} @endif</textarea>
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
					<input type="hidden" id="i" @if(isset($question_array->maxoption)) value="{{$question_array->maxoption}}" @else value="2" @endif>
					<button type="button" name="btn_rem" id="rem_qua" class="btn btn-danger bW" title="Remove Option" disabled><i class="fa fa-minus" aria-hidden="true"></i></button>
					<button type="button" name="btn_add" id="add_qua" class="btn btn-success bW" title="Add New Option"><i class="fa fa-plus" aria-hidden="true"></i></button>
				</div>
			</div>
			<div class="box-body">
				<div class="form-group">
					<div class="table-responsive">
						<table id="dynamic_table" class="table table-bordered">
							<thead>
							<tr>
								<th style="width:10%">Sr No.</th>
								<th style="width:70%">{{ __('adminstaticword.option') }} :</th>
								<th style="width:20%"></th>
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
									<textarea name="option[]" id="editor{{$i+2}}" class="form-control editor clear_txt height-34" placeholder="Enter option {{$option_number}}" required>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade($question_array->$option) !!}</textarea>
								</td>
								<td class="text-center">
									<div class="radio">
										<label><input type="radio" name="is_correct" value="1" @if($question_array->$correct=='on') checked @endif>Mark as correct</label>
									</div>
								</td>
							</tr>
							@endfor
							@else
							<tr>
								<td>1</td>
								<td>
									<textarea name="option[]" id="editor3" class="form-control editor clear_txt height-34" placeholder="Enter option 1" required/></textarea>
								</td>
								<td class="text-center">
									<div class="radio">
										<label><input type="radio" name="is_correct" value="1" checked>Mark as correct</label>
									</div>
								</td>
							</tr>
							<tr>
								<td>2</td>
								<td>
									<textarea name="option[]" id="editor4" class="form-control editor clear_txt height-34" placeholder="Enter option 2" required/></textarea>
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



<!-- Question - Course Mapping -->
{!!$course_question_difficulty_html!!}