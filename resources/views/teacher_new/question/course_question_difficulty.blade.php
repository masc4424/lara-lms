



<div class="col-12 p-1">
  
  <div class="demo-inline-spacing"> 
    	<input type="hidden" id="i_difficulty" value="{{$course_difficulty_count}}">

      <button type="button" name="btn_rem_dificalty" title="Remove Course" id="rem_qua_difficulty" class="btn btn-warning waves-effect waves-light float-end" data-repeater-create>
          <i class="ti ti-x ti-xs"></i>
          <span class="align-middle">Remove</span>
      </button>
      &nbsp;
      <button type="button" name="btn_add_dificalty" title="Add More Course" id="add_qua_difficulty" class="btn btn-primary waves-effect waves-light float-end" data-repeater-create>
        <i class="ti ti-plus me-1"></i>
        <span class="align-middle">{{__('adminstaticword.More')}}</span>
      </button>
  </div>
</div>
<br>

<hr class="mt-2" />



<div class="term1-repeater" id="dynamic_course_mapping">

	@if($course_difficulty)
	@foreach ($course_difficulty as $course_difficulty_key => $course_difficulty_value)


	  <div data-repeater-list="group-a" class=".box-custom">
	    <div data-repeater-item>

	    		<div class="row">
		        <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
					<label class="form-label" for="form-repeater-1-1">Question Categories :</label>
					<select class="form-select question_categories"  name="question_categories[{{$course_difficulty_key+1}}]" id="question_categories_1" data-row="1">

						<option value="" selected >Select a {{ __('adminstaticword.QuestionCategories')}}</option>

						@foreach($question_categories_list as $key => $value)
						<option value="{{$value->question_categories_id }}" @if($course_difficulty_value->question_categories_id == $value->question_categories_id) selected @endif>{{$value->name}}</option>
						@endforeach

					</select>
		        </div>

		        <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
		    		<label class="form-label" for="form-repeater-1-1">Difficulty :</label>
					<select class="form-select question_difficulty_id" name="question_difficulty_id[{{$course_difficulty_key+1}}]" id="question_difficulty_id_{{$course_difficulty_key+1}}">
						@foreach($question_difficulty_option as $key=>$value)
						<option value="{{$value->id}}" @if($course_difficulty_value->question_difficulty_id == $value->id) selected @endif>{{$value->name}}</option>
						@endforeach
					</select>
		        </div>

		        <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
		          <label class="form-label" for="form-repeater-1-1">Marks :</label>
		         

		          <input type="number" step="1" name="marks[{{$course_difficulty_key+1}}]" id="marks_{{$course_difficulty_key+1}}" value="{{$course_difficulty_value->marks}}" class="form-control" placeholder="Enter marks here">
		         
				</div>

		  	</div>



	      {{--	<div class="row">
	          	<div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
	            	<label class="form-label" for="form-repeater-1-1">Examination :</label>
	  							<select class="form-select examination" name="examination[{{$course_difficulty_key+1}}]" data-row="1">
									<option value="null" selected >Select a {{ __('adminstaticword.Examination')}}</option>
										@foreach($examination_name_list as $key => $value)
											<option value="{{$value->examination_name_id }}" @if($course_difficulty_value->examination_name_id == $value->examination_name_id) selected @endif>{{$value->name}}</option>
										@endforeach						
									</select>
	          	</div>

	          	<div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
		    		<label class="form-label" for="form-repeater-1-1">Subject :</label>
					<select class="form-select course_id hierarch_tagging" name="courses_id[{{$course_difficulty_key+1}}]" id="course_id_{{$course_difficulty_key+1}}" data-row="{{$course_difficulty_key+1}}" required>
						<option value="" selected >Select a {{ __('adminstaticword.Course')}} </option>
						@foreach($course_list as $key => $value)
						<option value="{{$value->id}}" @if($course_difficulty_value->courses_id == $value->id) selected @endif>{{$value->title}}</option>
						@endforeach
					</select>
	          	</div>
	      	</div> !--}}

	    		<div class="row">

	      		

	          <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
							<label class="form-label" for="form-repeater-1-1">{{__('adminstaticword.Term')}} :
								<i class="ti ti-help text-muted ti-xs" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Searching Parameter Only" data-bs-original-title="Searching Parameter Only" aria-describedby="tooltip587254"></i>
							</label>
							<select id="term_id_1" data-id="term_id" data-row="1" name="term_id[{{$course_difficulty_key+1}}]" class="form-select filter_multi select2 select2-hidden-accessible"  data-allow-clear="true" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" data-allow-clear="true" data-next-id="course_id_{{$course_difficulty_key+1}}">
								<option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
								@foreach($terms as $term)
								<option value="{{$term->term_id}}">{{$term->term_name}}</option>
								@endforeach
							</select>
						</div>

	      		<div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
	            <label class="form-label" for="form-repeater-1-1">{{__('adminstaticword.Programs')}} :<i class="ti ti-help text-muted ti-xs" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Searching Parameter Only" data-bs-original-title="Searching Parameter Only" aria-describedby="tooltip587254"></i></label>
	            <select id="university_program_id_1" data-id="university_program_id" data-row="1" name="university_program_id[{{$course_difficulty_key+1}}]" class="form-select select2 select2-hidden-accessible filter_multi"  data-allow-clear="true" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" data-allow-clear="true" data-next-id="course_id_{{$course_difficulty_key+1}}" data-next-value="{{$course_difficulty_value->courses_id}}">
	              <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
	              @foreach($university_programs as $program)
	              <option value="{{$program->university_program_id}}" @if($course_difficulty_value->university_program_id == $program->university_program_id) selected @endif>{{$program->name}} ({{$program->code}})</option>
	              @endforeach
	            </select>
	          </div>

						@if(isset($course_program['course_array']) && $course_program['course_array']->isNotEmpty())	
							<div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0 wizerd-input">
								<label class="form-label" for="form-repeater-1-1">{{ __('adminstaticword.Course')}} <span class="text-danger">*</span> :</label>
								<select class="form-select course_id hierarch_tagging select2" name="courses_id[{{$course_difficulty_key+1}}]" id="course_id_{{$course_difficulty_key+1}}" data-row="{{$course_difficulty_key+1}}" data-placeholder="Select a {{ __('adminstaticword.Course')}}">
								<option value="">Select a {{ __('adminstaticword.Course')}} </option>
								@if(isset($course_program))								
									@foreach($course_program as $key => $value_course)									
										@if($course_difficulty_value->university_program_id == $value_course['university_program_id'])										
											@if((isset($value_course['course_array'])) && (count($value_course['course_array']) > 0))											
													@foreach($value_course['course_array'] as $course)
														@endphp
														<option value="{{$course->course_id}}" @if($course_difficulty_value->courses_id == $course->course_id) selected @endif>{{$course->course_name}}</option>
													@endforeach
											@endif
										@endif
									@endforeach
								@endif
								</select>
							</div>

						@else
						
							<div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0 wizerd-input">
								<label class="form-label" for="form-repeater-1-1">{{ __('adminstaticword.Course')}} <span class="text-danger">*</span> :</label>
								<select class="form-select course_id hierarch_tagging select2" name="courses_id[{{$course_difficulty_key+1}}]" id="course_id_{{$course_difficulty_key+1}}" data-row="{{$course_difficulty_key+1}}" data-placeholder="Select a {{ __('adminstaticword.Course')}}">
								<option value="">Select a {{ __('adminstaticword.Course')}} </option>								
									@if(isset($course_list))
										@foreach($course_list as $key => $value)
										<option value="{{$value->id }}" @if($course_difficulty_value->courses_id == $value->id) selected @endif>{{$value->title}}</option>
										@endforeach
									@endif
								</select>
							</div>
						
						@endif

							<div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
	            	<label class="form-label" for="form-repeater-1-1">Examination :</label>
								<select class="form-select examination select2" name="examination[{{$course_difficulty_key+1}}]" data-row="1">
								<option value="null" selected >Select a {{ __('adminstaticword.Examination')}}</option>
									@foreach($examination_name_list as $key => $value)
									<option value="{{$value->examination_name_id }}" @if($course_difficulty_value->examination_name_id == $value->examination_name_id) selected @endif>{{$value->name}}</option>
									@endforeach
								</select>
	          	</div>


						{{--<div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
							<label class="form-label" for="form-repeater-1-1">{{ __('adminstaticword.Semester')}} :</label>


							<select class="form-select select2" name="program_term_id[{{$course_difficulty_key+1}}]" id="program_{{$course_difficulty_key+1}}" data-row="{{$course_difficulty_key+1}}">

							<option value="" selected >Select a {{ __('adminstaticword.Semester')}}</option>

							@foreach($program_list as $key => $value)
							<option value="{{$value->program_id.'###'.$value->term_id }}" @if($course_difficulty_value->program_id == $value->program_id) selected @endif>{{$value->name}} - {{$value->t_name}}</option>
							@endforeach

							</select>

							</div> 



							<div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0 wizerd-input">
								<label class="form-label" for="form-repeater-1-1">{{ __('adminstaticword.Course')}} <span class="text-danger">*</span> :</label>
								<select class="form-select course_id hierarch_tagging select2" name="courses_id[{{$course_difficulty_key+1}}]" id="course_id_{{$course_difficulty_key+1}}" data-row="{{$course_difficulty_key+1}}" data-placeholder="Select a {{ __('adminstaticword.Course')}}">
								<option value="">Select a {{ __('adminstaticword.Course')}} </option>
								@if(isset($course_program))								
									@foreach($course_program as $key => $value_course)									
										@if($course_difficulty_value->university_program_id == $value_course['university_program_id'])										
											@if((isset($value_course['course_array'])) && (count($value_course['course_array']) > 0))											
													@foreach($value_course['course_array'] as $course)
														@endphp
														<option value="{{$course->course_id}}" @if($course_difficulty_value->courses_id == $course->course_id) selected @endif>{{$course->course_name}}</option>
													@endforeach
											@endif
										@endif
									@endforeach
								@endif
								</select>
							</div>--}}

	      	</div>

					{{-- //for adding blooms and CO as discussed with Avik da that whatever is working in Admin should be working in teacher --}}
					<div id="dynamic_course_Structure_{{$course_difficulty_key+1}}"> 

						<div class="row mb-3">
							@php
							$lable =0;
							$label_col = 'label-'.$lable;
							@endphp
		
							@foreach($course_structure[$course_difficulty_key] as $cs_key=>$value)
		
		
		
							<div class="col-md-4">
								<div class="form-group">
									<label class="form-label">{{$value->name}} :</label>
									<select class="form-control select2 course_struct_opt" id="label_{{$course_difficulty_key+1}}_{{$value->course_template_id}}" name="label[{{$course_difficulty_key+1}}][]"  data-row="{{$course_difficulty_key+1}}" data-child="{{$value->child_id}}" data-parent="{{$value->parent_course_template_id}}" data-course_template_id="{{$value->course_template_id}}" data-course="{{$course_difficulty_value->courses_id}}">
		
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
		
							@if(permissionCheck(['add_blooms_taxonomy','All Permission']))
							<div class="col-md-4">
								<div class="form-group mb-3">
									<label class="form-label">Bloom's Taxonomy Level :</label>
									<select class="form-select select2" id="btl_{{$course_difficulty_key+1}}" name="btl[{{$course_difficulty_key+1}}][]" data-row="{{$course_difficulty_key+1}}" multiple data-placeholder="No Data Selected">
										@foreach($btl_array[$course_difficulty_key] as $value)
										<option value="{{$value->blooms_taxonomy_level_id}}" @if(!empty($value->question_btl_tagging_id)) selected @endif>{{$value->name}}</option>
										@endforeach
									</select>
								</div>	
							</div>
							@endif
		
		
							@if(permissionCheck(['add_co','All Permission']))
							<div class="col-md-4">
								<div class="form-group mb-3">
									<label class="form-label">CO : <a href="javascript:void(0);" data-action="{{route('ajax.getCoWithDesc')}}" class="form-open-co" data-rowid="{{$course_difficulty_key+1}}"><i class="ti ti-help text-muted"></i></a></label>
									<select class="form-select select2" id="co_{{$course_difficulty_key+1}}" name="co[{{$course_difficulty_key+1}}][]" data-row="{{$course_difficulty_key+1}}" multiple data-placeholder="No Data Selected">
										@foreach($co_array[$course_difficulty_key] as $value)
										<option value="{{$value->co_id}}" @if(!empty($value->question_co_tagging_id)) selected @endif>CO{{$value->co_order}}</option>
										@endforeach
									</select>
								</div>	
							</div>
							@endif
		
						</div>
		
		
					</div>

		  	

	      <hr />
	    </div>
	  </div>

	@endforeach
		
	@endif  


</div>