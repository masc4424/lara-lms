<div class="box-custom">
<hr class="mt-2" />
<div class="col-12 p-1 text-warning">
  {{ __('adminstaticword.Course_Mapping') }} {{$i}} :
</div>
                  
<div data-repeater-list="group-a"> <!-- class="box-custom" -->
	<div data-repeater-item>

			<div class="row">
	    <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
	      <label class="form-label" for="form-repeater-1-1">Question Categories :</label>
	     
			<select class="form-select select2 question_categories" name="question_categories[{{$i}}]" id="question_categories_{{$i}}" data-row="{{$i}}">

				<option value="" selected >Select a {{ __('adminstaticword.QuestionCategories')}}</option>

				@foreach($question_categories_list as $key => $value)
				<option value="{{$value->question_categories_id }}" >{{$value->name}}</option>
				@endforeach
				
			</select>




	    </div>

	    <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
	      <label class="form-label" for="form-repeater-1-1">Difficulty :</label>
	      	<select class="form-select select2 question_difficulty_id" name="question_difficulty_id[{{$i}}]" id="question_difficulty_id_{{$i}}">
				@foreach($question_difficulty_option as $key=>$value)
				<option value="{{$value->id}}">{{$value->name}}</option>
				@endforeach
			</select>
	    </div>

	    <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
	      <label class="form-label" for="form-repeater-1-1">Marks :</label>
	      <input type="number" step=".1" name="marks[{{$i}}]" id="marks_{{$i}}" value="" class="form-control" placeholder="Enter marks here" >
	     
	    </div>

	  </div>


	    <div class="row">
	    		<div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
            <label class="form-label" for="form-repeater-1-1">{{__('adminstaticword.Programs')}} :</label>
            <select id="university_program_id_{{$i}}" data-id="university_program_id" data-row="{{$i}}" name="university_program_id[{{$i}}]" class="form-select filter_data select2 select2-hidden-accessible"  data-allow-clear="true" data-next-url="{{route('question.getCourseByProgramNew_for_question')}}" data-allow-clear="true" data-next-id="course_id_{{$i}}">
              <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
              @foreach($university_programs as $program)
              <option value="{{$program->university_program_id}}">{{$program->name}}</option>
              @endforeach
            </select>
          </div>

	        <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
	          <label class="form-label" for="form-repeater-1-1">Examination :</label>
						<select class="form-select examination select2" name="examination[{{$i}}]" id="examination_{{$i}}" data-row="{{$i}}">
							<option value="null" selected >Select a {{ __('adminstaticword.Examination')}}</option>
								@foreach($examination_name_list as $key => $value)
								<option value="{{$value->examination_name_id }}">{{$value->name}}</option>
								@endforeach			
						</select>
	        </div>

	   {{--     <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
            	<label class="form-label" for="form-repeater-1-1">{{ __('adminstaticword.Semester')}} :</label>
								<select class="form-select select2" name="program_term_id[{{$i}}]" id="program_{{$i}}" data-row="{{$i}}">
									<option value="" selected >Select a {{ __('adminstaticword.Semester')}}</option>
									@foreach($program_list as $key => $value)
									<option value="{{$value->program_id.'###'.$value->term_id }}">{{$value->name}} - {{$value->t_name}}</option>
									@endforeach
								</select>
          	</div>  !--}}

	        <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0 wizerd-input">
	          <label class="form-label" for="form-repeater-1-1">{{ __('adminstaticword.Course')}} <span class="text-danger">*</span> :</label>
							<select class="form-select select2 course_id hierarch_tagging"  data-name="course" name="courses_id[{{$i}}]" id="course_id_{{$i}}" data-row="{{$i}}">
								
							</select>
	        </div>
	    </div>

		<div id="dynamic_course_Structure_{{$i}}">


		</div>

	  

	  <hr />
	</div>
</div>

</div>
                   