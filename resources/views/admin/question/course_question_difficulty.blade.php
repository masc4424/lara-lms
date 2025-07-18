
	
<div class="row">
	<div class="col-md-12">
		<label class="text-uppercase" for="exampleInputDetails">{{ __('adminstaticword.Course_Mapping') }} :</label>
		<div class="form-group pull-right">
			<input type="hidden" id="i_difficulty" value="{{$course_difficulty_count}}">
			<button type="button" name="btn_rem_dificalty"" title="Remove Course" id="rem_qua_difficulty" class="btn btn-danger bW"><i class="fa fa-minus" aria-hidden="true"></i></button>
			<button type="button" name="btn_add_dificalty"" title="Add More Course" id="add_qua_difficulty" class="btn btn-success bW"><i class="fa fa-plus" aria-hidden="true"></i></button>
		</div>
	</div>
</div>
<div class="row">
	<div class="col-md-12" id="dynamic_course_mapping">
		@if($course_difficulty)
		@foreach ($course_difficulty as $course_difficulty_key => $course_difficulty_value)

		<div class="box box-custom">
			<div class="box-header with-border">
				<label class="text-uppercase" for="exampleInputDetails">{{ __('adminstaticword.Course_Mapping') }} {{$course_difficulty_key+1}} :</label>
			</div>
			<div class="box-body">
				<div class="row">

					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Examination') }} :</label>
							<select class="form-control js-example-basic-single examination" name="examination[{{$course_difficulty_key+1}}]" id="examination_1" data-row="1">

								<option value="null" selected >Select a {{ __('adminstaticword.Examination')}}</option>

								@foreach($examination_name_list as $key => $value)
								<option value="{{$value->examination_name_id }}" @if($course_difficulty_value->examination_name_id == $value->examination_name_id) selected @endif>{{$value->name}}</option>
								@endforeach
								
							</select>
						</div>	
					</div>

					<div class="col-md-3">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Course') }} :<sup class="redstar">*</sup></label>
							<select class="form-control js-example-basic-single course_id hierarch_tagging" name="courses_id[{{$course_difficulty_key+1}}]" id="course_id_{{$course_difficulty_key+1}}" data-row="{{$course_difficulty_key+1}}" required>
								<option value="" selected >Select a {{ __('adminstaticword.Course')}} </option>
								@foreach($course_list as $key => $value)
								<option value="{{$value->id}}" @if($course_difficulty_value->courses_id == $value->id) selected @endif>{{$value->title}}</option>
								@endforeach
							</select>
						</div>	
					</div>
					
				</div>

				<div id="dynamic_course_Structure_{{$course_difficulty_key+1}}">



					<div class="row">
						@php
						$lable =0;
						$label_col = 'label-'.$lable;
						@endphp

						@foreach($course_structure[$course_difficulty_key] as $cs_key=>$value)



						<div class="col-md-4">
							<div class="form-group">
								<label  for="exampleInputDetails">{{$value->name}} :</label>
								<select class="form-control js-example-basic-single course_struct_opt" id="label_{{$course_difficulty_key+1}}_{{$value->course_template_id}}" name="label[{{$course_difficulty_key+1}}][]"  data-row="{{$course_difficulty_key+1}}" data-child="{{$value->child_id}}" data-parent="{{$value->parent_course_template_id}}" data-course_template_id="{{$value->course_template_id}}" data-course="{{$course_difficulty_value->courses_id}}">

									<option value="null" selected >No Data Selected</option>

									@foreach($course_structure_opt[$course_difficulty_key][$cs_key] as $cso_key=>$cso_val)

									



									<option value="{{$cso_val->course_structure_id}}" {{$course_difficulty_value->$label_col == $cso_val->course_structure_id ? 'selected' :''}}>{{$cso_val->title}}</option>

									@endforeach

									

								</select>
							</div>	
						</div>

						@php
						$lable =$lable +1;
						$label_col = 'label-'.$lable;
						@endphp

						@endforeach

					</div>


				</div>	


				<div class="row">


					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.QuestionCategories') }} :</label>
							<select class="form-control js-example-basic-single question_categories" name="question_categories[{{$course_difficulty_key+1}}]" id="question_categories_1" data-row="1">

								<option value="" selected >Select a {{ __('adminstaticword.QuestionCategories')}}</option>

								@foreach($question_categories_list as $key => $value)
								<option value="{{$value->question_categories_id }}" @if($course_difficulty_value->question_categories_id == $value->question_categories_id) selected @endif>{{$value->name}}</option>
								@endforeach
								
							</select>
						</div>	
					</div>

					
					
					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.difficulty') }} :</label>
							<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[{{$course_difficulty_key+1}}]" id="question_difficulty_id_{{$course_difficulty_key+1}}">
								@foreach($question_difficulty_option as $key=>$value)
								<option value="{{$value->id}}" @if($course_difficulty_value->question_difficulty_id == $value->id) selected @endif>{{$value->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Marks') }} :</label>
							<input type="number" step="1" name="marks[{{$course_difficulty_key+1}}]" id="marks_{{$course_difficulty_key+1}}" value="{{$course_difficulty_value->marks}}" class="form-control" placeholder="Enter marks here">
						</div>
					</div>
				</div>
			</div>
		</div>
		@endforeach
		
		@endif
	</div>
</div>