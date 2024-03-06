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

<!-- Question Option -->
<div class="row">
	<div class="col-md-12">
		<div class="box box-custom">
			<div class="box-header with-border">
				<label class="text-uppercase" for="exampleInputDetails">{{ __('adminstaticword.Answer') }} :</label>
			</div>
			<div class="box-body">
				<div class="form-group">
					@if($question_array)
						@php $option = 'option_1'; @endphp
					<div class="radio">
						<label class="mr-10"><input class="minimal" type="radio" name="option[0]" value="True" @if ($question_array->$option == 'True') checked @endif>True</label>
						<label><input class="minimal" type="radio" name="option[0]" value="False" @if ($question_array->$option == 'False') checked @endif>False</label>
					</div>
					@else
					<div class="radio">
						<label class="mr-10"><input class="minimal" type="radio" name="option[0]" value="True">True</label>
						<label><input class="minimal" type="radio" name="option[0]" value="False">False</label>
					</div>
					@endif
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