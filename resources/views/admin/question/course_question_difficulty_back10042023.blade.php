
	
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
					<div class="col-md-3">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.course') }} :</label>
							<select class="form-control js-example-basic-single course_id hierarch_tagging" name="courses_id[]" id="course_id_{{$course_difficulty_key+1}}" data-row="{{$course_difficulty_key+1}}" required>
								<option value="null" selected >{{ __('adminstaticword.select_a_course')}} </option>
								@foreach($course_list as $key => $value)
								<option value="{{$value->id}}" @if($course_difficulty_value->courses_id == $value->id) selected @endif>{{$value->title}}</option>
								@endforeach
							</select>
						</div>	
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Subject') }} :</label>
							<select class="form-control js-example-basic-single subject_id hierarch_tagging" name="subject_id[]" id="subject_id_{{$course_difficulty_key+1}}" data-row="{{$course_difficulty_key+1}}">
								<option value="null" selected >{{ __('adminstaticword.select_a_subject')}}</option>
								@foreach($subject_list as $key => $value)
								<option value="{{$value->subject_id}}" @if($course_difficulty_value->subject_id == $value->subject_id) selected @endif>{{$value->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.module') }} :</label>
							<select class="form-control js-example-basic-single hierarch_tagging module_id" name="module_id[]"  id="module_id_{{$course_difficulty_key+1}}" data-row="{{$course_difficulty_key+1}}">
								<option value="null" selected >{{ __('adminstaticword.select_a_module')}}</option>
								@foreach($module_list as $key=>$value)
								<option value="{{$value->module_id}}" @if($course_difficulty_value->module_id == $value->module_id) selected @endif>{{$value->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.chapter') }} :</label>
							<select class="form-control js-example-basic-single hierarch_tagging chapter_id" name="chapter_id[]" id="chapter_id_{{$course_difficulty_key+1}}" data-row="{{$course_difficulty_key+1}}">
								<option value="null" selected >{{ __('adminstaticword.select_a_chapter')}}</option>
								@foreach($chapter_list as $key=>$value)
								<option value="{{$value->chapter_id}}" @if($course_difficulty_value->chapter_id == $value->chapter_id) selected @endif>{{$value->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Topic') }} :</label>
							<select class="form-control js-example-basic-single hierarch_tagging topic_id" name="topic_id[]" id="topic_id_{{$course_difficulty_key+1}}" data-row="{{$course_difficulty_key+1}}">
								<option value="null" selected >{{ __('adminstaticword.select_a_topic')}}</option>
								@foreach($topic_list as $key=>$value)
								<option value="{{$value->topic_id}}" @if($course_difficulty_value->topic_id == $value->topic_id) selected @endif>{{$value->name}}</option>
								@endforeach
							</select>
						</div>	
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.difficulty') }} :</label>
							<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]" id="question_difficulty_id_{{$course_difficulty_key+1}}">
								@foreach($question_difficulty_option as $key=>$value)
								<option value="{{$value->id}}" @if($course_difficulty_value->question_difficulty_id == $value->id) selected @endif>{{$value->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Marks') }} :</label>
							<input type="number" step="1" name="marks[]" id="marks_{{$course_difficulty_key+1}}" value="{{$course_difficulty_value->marks}}" class="form-control" placeholder="Enter marks here" required>
						</div>
					</div>
				</div>
			</div>
		</div>
		@endforeach
		@else	
		<div class="box box-custom">
			<div class="box-header with-border">
				<label class="text-uppercase" for="exampleInputDetails">{{ __('adminstaticword.Course_Mapping') }} 1 :</label>
			</div>
			<div class="box-body">
				<div class="row">
					<div class="col-md-3">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.course') }} :</label>
							<select class="form-control js-example-basic-single course_id hierarch_tagging" name="courses_id[]" id="course_id_1" data-row="1" required>
								<option value="null" selected >{{ __('adminstaticword.select_a_course')}} </option>
								@foreach($course_list as $key => $value)
								<option value="{{$value->id}}">{{$value->title}}</option>
								@endforeach
							</select>
						</div>	
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Subject') }} :</label>
							<select class="form-control js-example-basic-single subject_id hierarch_tagging" name="subject_id[]" id="subject_id_1" data-row="1">
								<option value="null" selected >{{ __('adminstaticword.select_a_subject')}}</option>
								@foreach($subject_list as $key => $value)
								<option value="{{$value->subject_id}}">{{$value->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.module') }} :</label>
							<select class="form-control js-example-basic-single hierarch_tagging module_id" name="module_id[]"  id="module_id_1" data-row="1">
								<option value="null" selected >{{ __('adminstaticword.select_a_module')}}</option>
								@foreach($module_list as $key=>$value)
								<option value="{{$value->module_id}}">{{$value->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="col-md-3">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.chapter') }} :</label>
							<select class="form-control js-example-basic-single hierarch_tagging chapter_id" name="chapter_id[]" id="chapter_id_1" data-row="1">
								<option value="null" selected >{{ __('adminstaticword.select_a_chapter')}}</option>
								@foreach($chapter_list as $key=>$value)
								<option value="{{$value->chapter_id}}">{{$value->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Topic') }} :</label>
							<select class="form-control js-example-basic-single hierarch_tagging topic_id" name="topic_id[]" id="topic_id_1" data-row="1">
								<option value="null" selected >{{ __('adminstaticword.select_a_topic')}}</option>
								@foreach($topic_list as $key=>$value)
								<option value="{{$value->topic_id}}">{{$value->name}}</option>
								@endforeach
							</select>
						</div>	
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.difficulty') }} :</label>
							<select class="form-control js-example-basic-single question_difficulty_id" name="question_difficulty_id[]" id="question_difficulty_id_1">
								@foreach($question_difficulty_option as $key=>$value)
								<option value="{{$value->id}}">{{$value->name}}</option>
								@endforeach
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label  for="exampleInputDetails">{{ __('adminstaticword.Marks') }} :</label>
							<input type="number" step="1" name="marks[]" id="marks_1" value="" class="form-control" placeholder="Enter marks here" required>
						</div>
					</div>
				</div>
			</div>
		</div>
		@endif
	</div>
</div>