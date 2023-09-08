
	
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
	
		<div class="box box-custom">
			<div class="box-header with-border">
				<label class="text-uppercase" for="exampleInputDetails">{{ __('adminstaticword.Course_Mapping') }} 1 :</label>
			</div>
			<div class="box-body">
				<div class="row">

					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Examination') }} :</label>
							<select class="form-control js-example-basic-single examination" name="examination[1]" id="examination_1" data-row="1">

								<option value="" selected >Select a {{ __('adminstaticword.Examination')}}</option>

								@foreach($examination_name_list as $key => $value)
								<option value="{{$value->examination_name_id }}">{{$value->name}}</option>
								@endforeach
								
							</select>
						</div>	
					</div>


					<div class="col-md-3">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Course') }} :<sup class="redstar">*</sup></label>
							<select class="form-control js-example-basic-single course_id hierarch_tagging" name="courses_id[1]" id="course_id_1" data-row="1" required>
								<option value="" selected >Select a {{ __('adminstaticword.Course')}} </option>
								@foreach($course_list as $key => $value)
								<option value="{{$value->id}}">{{$value->title}}</option>
								@endforeach
							</select>
						</div>	
					</div>
					
				</div>


				<div id="dynamic_course_Structure_1">


				</div>	



				<div class="row">
			


					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.QuestionCategories') }} :</label>
							<select class="form-control js-example-basic-single question_categories" name="question_categories[1]" id="question_categories_1" data-row="1">

								<option value="" selected >Select a {{ __('adminstaticword.QuestionCategories')}}</option>

								@foreach($question_categories_list as $key => $value)
								<option value="{{$value->question_categories_id }}" >{{$value->name}}</option>
								@endforeach
								
							</select>
						</div>	
					</div>


					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.difficulty') }} : </label>
							<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[1]" id="question_difficulty_id_1">

								@foreach($question_difficulty_option as $key=>$value)
								<option value="{{$value->id}}">{{$value->name}}</option>
								@endforeach
								
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Marks') }} :</label>
							<input type="number" step="1" name="marks[1]" id="marks_1" value="" class="form-control" placeholder="Enter marks here">
						</div>
					</div>
				</div>
			</div>
		</div>
		
	</div>
</div>