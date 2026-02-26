<div class="d-flex gap-1 justify-content-end mb-3 mt-2">
  <input type="hidden" id="i_difficulty" value="{{$course_difficulty_count}}">
  <button type="button" name="btn_add_dificalty" title="{{__('adminstaticword.Add')}} {{__('adminstaticword.More')}}" id="add_qua_difficulty" class="btn btn-primary btn-sm waves-effect waves-light" data-repeater-create>
    <i class="ti ti-plus me-1"></i>
    <span class="align-middle">{{__('adminstaticword.Add')}} {{__('adminstaticword.More')}}</span>
  </button>
  <button type="button" name="btn_rem_dificalty" title="{{__('adminstaticword.remove')}}" id="rem_qua_difficulty" class="btn btn-warning btn-sm waves-effect waves-light" data-repeater-create disabled>
    <i class="ti ti-x me-1"></i>
    <span class="align-middle">{{__('adminstaticword.remove')}}</span>
  </button>
</div>
<hr class="mt-2" />
<div class="term1-repeater" id="dynamic_course_mapping">
  <div data-repeater-list="group-a" class="box-custom">
    <div class="col-12 text-warning">
  Course Mapping :
</div>
    <div data-repeater-item>

      <div class="row">
        <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
          <label class="form-label" for="form-repeater-1-1">Question Categories :</label>
          <select class="form-select question_categories select2" name="question_categories[1]" id="question_categories_1" data-row="1">
            <option value="" selected >Select a {{ __('adminstaticword.QuestionCategories')}}</option>
            @foreach($question_categories_list as $key => $value)
            <option value="{{$value->question_categories_id }}" >{{$value->name}}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
          <label class="form-label" for="form-repeater-1-1">Difficulty :</label>
          <select class="form-select question_difficulty_id select2" name="question_difficulty_id[1]" id="question_difficulty_id_1">
            @foreach($question_difficulty_option as $key=>$value)
            <option value="{{$value->id}}">{{$value->name}}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
          <label class="form-label" for="form-repeater-1-1">Marks :</label>
          <input type="number" name="marks[1]" id="marks_1" min="0"
          class="form-control" placeholder="Enter marks here"
          onkeydown="if(['e','E','+','-'].includes(event.key)) return false;">
           </div>
      </div>

      <div class="row">

          
          <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
            <label class="form-label" for="form-repeater-1-1">{{__('adminstaticword.Term')}} :
              <i class="ti ti-help text-muted ti-xs" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Searching Parameter Only" data-bs-original-title="Searching Parameter Only" aria-describedby="tooltip587254"></i>
            </label>
            <select id="term_id_1" data-id="term_id" data-row="1" name="term_id[1]" class="form-select filter_multi select2 select2-hidden-accessible"  data-allow-clear="true" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" data-allow-clear="true" data-next-id="course_id_1">
              <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
              @foreach($terms as $term)
              <option value="{{$term->term_id}}">{{$term->term_name}}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
            <label class="form-label" for="form-repeater-1-1">{{__('adminstaticword.Programs')}} :
              <i class="ti ti-help text-muted ti-xs" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Searching Parameter Only" data-bs-original-title="Searching Parameter Only" aria-describedby="tooltip587254"></i>
            </label>
            <select id="university_program_id_1" data-id="university_program_id" data-row="1" name="university_program_id[1]" class="form-select filter_multi select2 select2-hidden-accessible"  data-allow-clear="true" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" data-allow-clear="true" data-next-id="course_id_1">
              <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
              @foreach($university_programs as $program)
              <option value="{{$program->university_program_id}}">{{$program->name}} ({{$program->code}})</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0 wizerd-input">
            <label class="form-label" for="form-repeater-1-1">{{ __('adminstaticword.Course')}} <span class="text-danger">*</span> :</label>
            <select class="form-select course_id hierarch_tagging select2" name="courses_id[1]" id="course_id_1" data-row="1">
              
              <option value="">Select a {{ __('adminstaticword.Course')}} </option>
              @if(isset($course_list))
                @foreach($course_list as $key => $value)
                <option value="{{$value->id }}">{{$value->title}} / {{$value->course_code}}</option>
                @endforeach
              @endif
              
            </select>
          </div>

          <div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
            <label class="form-label" for="form-repeater-1-1">{{ __('adminstaticword.Examination')}} :</label>
            <select class="form-select examination select2" name="examination[1]" id="examination_1" data-row="1">
              <option value="" selected >Select a {{ __('adminstaticword.Examination')}}</option>
              @foreach($examination_name_list as $key => $value)
              <option value="{{$value->examination_name_id }}">{{$value->name}}</option>
              @endforeach
            </select>
          </div>

        {{--<div class="mb-3 col-lg-4 col-xl-4 col-12 mb-0">
            <label class="form-label" for="form-repeater-1-1">{{ __('adminstaticword.Semester')}} :</label>
            <select class="form-select select2" name="program_term_id[1]" id="program_1" data-row="1">
              <option value="" selected >Select a {{ __('adminstaticword.Semester')}}</option>
              @foreach($program_list as $key => $value)
              <option value="{{$value->program_id.'###'.$value->term_id }}">{{$value->name}} - {{$value->t_name}}</option>
              @endforeach
            </select>
          </div>  !--}}
          
      </div>
			<div id="dynamic_course_Structure_1">
			</div>
      
      <hr />
    </div>
  </div>
</div>