<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="course_code" class="form-label">{{ __('adminstaticword.Award') }} </label>
        <div class="form-group">
          <select id="award_id" name="award_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
            <option value="">Select Course of Award</option>
            
            @foreach($award_list as $award)
              <option value="{{$award->award_id}}" {{$per_info->award_id == $award->award_id ? 'selected="selected"' : ''}}>{{$award->name}}</option>
            @endforeach
        
          </select>
        </div>
    </div>
  </div>
  <div class="col mb-3">
    <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Account') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}">
        <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
        @if(isset($academic_structure) && !empty($academic_structure))
          @foreach($academic_structure as $strc)
          <option value="{{$strc->academic_struct_id}}" {{(isset($per_info) && ($strc->academic_struct_id==$per_info->academic_struct_id)) ? 'selected="selected"' : ''}}>{{$strc->name}}</option>
          @endforeach
        @endif
      </select>
    </div>
  </div>
  <div class="col md-4">
    <div class="form-group">
      <label class="form-label">Department </label>
      <select id="department_id" name="department_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} Department">
        <option value="">{{ __('adminstaticword.Select') }} Department</option>
        @if(isset($departments) && !empty($departments))
          @foreach($departments as $department)
          <option value="{{$department->academic_struct_id}}"  {{(isset($per_info) && ($department->academic_struct_id==$per_info->department_id)) ? 'selected="selected"' : ''}}>{{$department->name}}</option>
          @endforeach
        @endif
      </select>
    </div>
  </div>
</div>
<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="course_code" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Type') }} </label>
        <div class="form-group">
          <select id="course_type_id" name="course_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Type') }}">
            <option value="">Select a {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Type') }}</option>
            @foreach($course_type_list as $course_type)
              <option value="{{$course_type->course_type_id}}" {{$per_info->course_type_id == $course_type->course_type_id ? 'selected="selected"' : ''}} >{{$course_type->name}} </option>
            @endforeach
          </select>
        </div>
    </div>
  </div>
  <div class="col mb-3">
    <div class="form-group">
      <label for="course_category_id" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}</label>
        <div class="form-group">
          <select id="course_category_id" name="course_category_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}">
            <option value="">{{ __('adminstaticword.Select') }} a {{ __('adminstaticword.Course') }} {{ __('adminstaticword.category') }}</option> 
            @foreach($course_category_list as $course_category)
              <option value="{{$course_category->course_category_id}}" {{$per_info->course_category_id == $course_category->course_category_id ? 'selected="selected"' : ''}} >{{$course_category->name}}</option>
            @endforeach
          </select>
        </div>
    </div>
  </div>
  <div class="col mb-4">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Template') }} <span class="text-danger">*</span></label>
    <div class="form-group mb-2">
      <select id="course_template_header_id" name="course_template_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a template">
        <option value="">Select a template</option>
        @foreach($templates as $template)
        <option value="{{$template->course_template_header_id}}" {{$template->course_template_header_id==$per_info->course_template_header_id ? 'selected="selected"' : ''}}>{{$template->name}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>
<div class="row">
  <div class="col mb-4">
    <label for="courrse_duration_months" class="form-label">Duration Months <span class="text-danger">*</span></label>
    <input type="text" id="courrse_duration_months" name="courrse_duration_months" class="form-control" placeholder="Enter course duration months" value="{{isset($row) ? $row->courrse_duration_months : ''}}">
  </div>
</div>
<div class="row">
  <div class="col mb-4">
    <div class="form-group">
      <label for="title" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
      <input type="text" id="title" name="title" class="form-control" placeholder="Enter a course title" value="{{$per_info->course_name}}">
    </div>
  </div>
</div>
<div class="row g-2">
  <div class="col-md-4">
    <div class="form-group">
      <div class="form-check mt-3">
        <input class="form-check-input" name="is_elective_course" type="checkbox" value="y" id="is_elective_course" {{$per_info->is_elective_course == 'y' ? 'checked' : '' }} >
        <label class="form-check-label" for="is_elective_course"> This is an elective course </label>
      </div>
    </div>
  </div>
  @if(permissionCheck(['course_master_section_system_generated','course_master_section_custom','All Permission']))
    <div class="col-md-4 mb-0 pe-0">
      <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Section') }} {{ __('adminstaticword.Create') }} {{ __('adminstaticword.By') }} <span class="text-danger">*</span></label>
      <div class="form-group mb-2">
        @if(permissionCheck(['course_master_section_system_generated','All Permission']))
        <div class="form-check form-check-inline mt-1">
          <input class="form-check-input" type="radio" name="section_create_methode" id="section_create_methode_sys" value="s" {{ $per_info->section_create_methode == 's' ? 'checked' : '' }}>
          <label class="form-check-label" for="common">{{ __('adminstaticword.System') }} {{ __('adminstaticword.Generated') }}</label>
        </div>
        @endif
        @if(permissionCheck(['course_master_section_custom','All Permission']))
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="section_create_methode" id="section_create_methode_custom" value="c" {{   $per_info->section_create_methode == 'c' ? 'checked' : '' }} >
          <label class="form-check-label" for="unique">{{ __('adminstaticword.Custom') }}</label>
        </div>
        @endif
      </div>
    </div>
  @endif
  <div class="col-md-4 mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Grading_Scheme') }} </label>
    <div class="form-group mb-2">
      <select id="result_formate_header_id" name="result_formate_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Grading_Scheme') }}">
        <option value="">Select {{ __('adminstaticword.Grading_Scheme') }}</option>
        @foreach($grading_schemes as $grading_scheme)
        <option value="{{$grading_scheme->result_formate_header_id}}" {{$grading_scheme->result_formate_header_id==$per_info->result_formate_header_id ? 'selected="selected"' : ''}}>{{$grading_scheme->name}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>

<div class="col-md-6 mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.MarkingScheme') }} </label>
    <div class="form-group mb-2">
      <select id="gc_marking_scheme_header_id" name="gc_marking_scheme_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.MarkingScheme') }}">
        <option value="">Select {{ __('adminstaticword.MarkingScheme') }}</option>
        @foreach($marking_schemes as $mscheme)
        <option value="{{$mscheme->gc_marking_scheme_header_id}}" {{isset($tagged_marking_schemes->gc_marking_scheme_header_id) && $mscheme->gc_marking_scheme_header_id==$tagged_marking_schemes->gc_marking_scheme_header_id ? 'selected="selected"' : ''}} >{{$mscheme->name}}</option>
        @endforeach
      </select>
    </div>
  </div>

<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="course_code" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }} <span class="text-danger">*</span></label>
      <input type="text" id="course_code" name="course_code" class="form-control" placeholder="Enter course code" value="{{$per_info->course_code}}">
    </div>
  </div>
  <div class="col mb-3">
    <div class="form-group">
      <label for="course_credits" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Credits') }} <span class="text-danger">*</span></label>
      <input type="number"  step="1" min="0" id="course_credits" name="course_credits" class="form-control" placeholder="Enter course credits" value="{{ intval($per_info->course_credits) }}">
    </div>
  </div>
</div>
<div class="row">
    <div class="col-md-12 col-xs-12">
      <div class="card m-1">
        <div class="card-body px-2 py-2">
          <div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
            <label class="form-label" for="is_student_assign_semester_split">Is Student Assigned in Semester Split? <span class="text-danger">*</span></label>
            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check" name="is_student_assign_semester_split" id="is_student_assign_semester_split1" value="on" {{ $per_info->is_student_assign_semester_split == "y" ? "checked" : '' }}>
              <label class="btn btn-outline-primary btn-sm waves-effect" for="is_student_assign_semester_split1">Yes</label>
              <input type="radio" class="btn-check" name="is_student_assign_semester_split" id="is_student_assign_semester_split2" value="off" {{ $per_info->is_student_assign_semester_split == "n" ? "checked" : '' }}>
              <label class="btn btn-outline-primary btn-sm waves-effect" for="is_student_assign_semester_split2">No</label>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-12 col-xs-12">
      <div class="card m-1">
        <div class="card-body px-2 py-2">
          <div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
            <label class="form-label" for="is_non_reviewable">Is Non Reviewable? <span class="text-danger">*</span></label>
            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check" name="is_non_reviewable" id="is_non_reviewable1" value="on" {{ $per_info->is_non_reviewable == "y" ? "checked" : '' }}>
              <label class="btn btn-outline-primary btn-sm waves-effect" for="is_non_reviewable1">Yes</label>
              <input type="radio" class="btn-check" name="is_non_reviewable" id="is_non_reviewable2" value="off" {{ $per_info->is_non_reviewable == "n" ? "checked" : '' }}>
              <label class="btn btn-outline-primary btn-sm waves-effect" for="is_non_reviewable2">No</label>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<hr />
<div class="row">
  <div class="col col-md-6 mb-3">
    <label for="account" class="form-label">{{ __('adminstaticword.Periods_per_week') }}</label>
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">
          <div class="col-md-4 mb-2">
            <label for="emailBackdrop" class="form-label">L</label>
            <div class="form-group">
              <input type="text" name="Periods_per_week_L" id="Periods_per_week_L" class="form-control" value="{{intval($per_info->l)}}">
            </div>
          </div>
          <div class="col-md-4 mb-2">
            <label for="dobBackdrop" class="form-label">T</label>
            <div class="form-group">
              <input type="text" name="Periods_per_week_T" id="Periods_per_week_T" class="form-control" value="{{intval($per_info->t)}}">
            </div>
          </div>
          <div class="col-md-4 mb-2">
            <label for="dobBackdrop" class="form-label">P</label>
            <div class="form-group">
              <input type="text" name="Periods_per_week_P" id="Periods_per_week_P" class="form-control" value="{{intval($per_info->p)}}">
            </div>
          </div>
        </div>
      </li>
    </ul>
  </div>
  <div class="col-md-6 mb-3">
    <label for="account" class="form-label">&nbsp;</label>
    <div class="form-group">
      <textarea id="detail" rows="3" class="form-control" placeholder="Write a brief description for this course"  name="short_detail"> {{$per_info->short_detail}} </textarea>
    </div>
  </div>
</div>
<hr />