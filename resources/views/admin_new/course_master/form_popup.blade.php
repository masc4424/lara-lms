

<div class="row">

  <div class="col mb-3">
    <div class="form-group">
      <label for="course_code" class="form-label">{{ __('adminstaticword.Award') }} </label>
        <div class="form-group">
          <select id="award_id" name="award_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
            <option value="">Select Course of Award</option>
            
            @foreach($award_list as $award)
              <option value="{{$award->award_id}}" >{{$award->name}}</option>
            @endforeach
        
          </select>
        </div>
    </div>
  </div>

  <div class="col mb-3">
    <div class="form-group">
      <label for="course_code" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
        <div class="form-group">
          <select id="course_type_id" name="course_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
            <option value="">Select a Course Type</option>
            
            @foreach($course_type_list as $course_type)
              <option value="{{$course_type->course_type_id}}" >{{$course_type->name}}</option>
            @endforeach
        
          </select>
        </div>
    </div>
  </div>

  <div class="col mb-3">
    <div class="form-group">

      <div class="form-check mt-3">
        <input class="form-check-input" name="is_elective_course" type="checkbox" value="y" id="is_elective_course">
        <label class="form-check-label" for="is_elective_course"> This is an elective Course </label>
      </div>

     
    </div>
  </div>


 

</div>

<div class="row">
  <div class="col mb-3">
    <label for="account" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</label>
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">
          <div class="col-md-6 mb-2">
            <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }}<span class="text-danger">*</span></label>
            <div class="form-group">
              <select id="academic_group_id" name="academic_group_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }}">
                <option value="">Select a {{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }} </option>
                @foreach($academic_structure_group as $group)
                <option value="{{$group->academic_group_id}}" {{(isset($row) && ($group->academic_group_id==$row->academic_group_id)) ? 'selected="selected"' : ''}}>{{$group->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-6 mb-2">
            <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Level') }} <span class="text-danger">*</span></label>
            <div class="form-group">
              <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                <option value="">Select a level</option>
                @if(isset($row) && $row->academic_struct_id)
                @foreach($academic_structure as $struct)
                  <option value="{{$struct->academic_struct_id}}" {{($row->academic_struct_id == $struct->academic_struct_id) ? 'selected="selected"' : ''}}>{{$struct->struct_name}}</option>
                @endforeach
                @endif
              </select>
            </div>
          </div>
        </div>
      </li>
    </ul>
  </div>
</div>

<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="title" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
      <input type="text" id="title" name="title" class="form-control" placeholder="Enter a course title" value="{{isset($row) ? $row->title : ''}}" maxlength="150">
    </div>
  </div>
</div>

<div class="row g-2">
  <div class="col mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Template') }} <span class="text-danger">*</span></label>
    <div class="form-group mb-2">
      <select id="course_template_header_id" name="course_template_header_id" class="form-select select2">
        <option value="">Select a template</option>
        @foreach($templates as $template)
        <option value="{{$template->course_template_header_id}}" {{(isset($row) && ($template->course_template_header_id==$row->course_template_header_id)) ? 'selected="selected"' : ''}}>{{$template->name}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>


<div class="row g-2">
  <div class="col mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Section') }} {{ __('adminstaticword.Create') }} {{ __('adminstaticword.By') }}<span class="text-danger">*</span></label>
    <div class="form-group mb-2">

      <div class="form-check form-check-inline mt-1">
        <input class="form-check-input" type="radio" name="section_create_methode" id="section_create_methode_sys" value="s" checked }}>
        <label class="form-check-label" for="common">{{ __('adminstaticword.System') }} {{ __('adminstaticword.Generated') }}</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="section_create_methode" id="section_create_methode_custom" value="c" >
        <label class="form-check-label" for="unique">{{ __('adminstaticword.Custom') }}</label>
      </div>

    </div>
  </div>
</div>



<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="course_code" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }} <span class="text-danger">*</span></label>
      <input type="text" id="course_code" name="course_code" class="form-control" placeholder="Enter course code" value="{{isset($row) ? $row->course_code : ''}}" maxlength="20">
    </div>
  </div>
  <div class="col mb-3">
    <div class="form-group">
      <label for="course_credits" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Credits') }} <span class="text-danger">*</span></label>
      <input type="number" step="0.01" id="course_credits" name="course_credits" class="form-control" placeholder="Enter course credits" value="{{isset($row) ? $row->course_credits : ''}}" maxlength="20" required>
    </div>
  </div>
</div>

  <div class="row">
    <div class="col-md-6 col-xs-12">
      <div class="card m-1">
        <div class="card-body px-2 py-2">
          <div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
            <label class="form-label" for="have_theory_marks">Have {{ __('adminstaticword.Theory') }} Marks? <span class="text-danger">*</span></label>
            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check" name="have_theory_marks" id="have_theory_marks1" value="on">
              <label class="btn btn-outline-primary btn-sm waves-effect" for="have_theory_marks1">Yes</label>
              <input type="radio" class="btn-check" name="have_theory_marks" id="have_theory_marks2" value="off" checked="">
              <label class="btn btn-outline-primary btn-sm waves-effect" for="have_theory_marks2">No</label>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group mt-2 px-1">
        <input type="number" step="1" min="1" name="theory_marks" value="off" id="theory_marks" class="form-control" placeholder="Enter Theory Marks" disabled="disabled">
      </div>
    </div>
    <div class="col-md-6 col-xs-12">
      <div class="card m-1">
        <div class="card- px-2 py-2">
          <div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
            <label class="form-label" for="have_practical_marks">Have Practical Marks? <span class="text-danger">*</span></label>
            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check" name="have_practical_marks" id="have_practical_marks1" value="on">
              <label class="btn btn-outline-primary btn-sm waves-effect" for="have_practical_marks1">Yes</label>
              <input type="radio" class="btn-check" name="have_practical_marks" id="have_practical_marks2" value="off" checked="">
              <label class="btn btn-outline-primary btn-sm waves-effect" for="have_practical_marks2">No</label>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group mt-2 px-1">
        <input type="number" step="1" min="1" value="" name="practical_marks" id="practical_marks" class="form-control" placeholder="Enter Practical Marks" disabled="disabled">
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 col-xs-12">
      <div class="card m-1">
        <div class="card-body px-2 py-2">
          <div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
            <label class="form-label" for="have_viva_marks">Have Viva Marks? <span class="text-danger">*</span></label>
            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check" name="have_viva_marks" id="have_viva_marks1" value="on">
              <label class="btn btn-outline-primary btn-sm waves-effect" for="have_viva_marks1">Yes</label>
              <input type="radio" class="btn-check" name="have_viva_marks" id="have_viva_marks2" value="off" checked="">
              <label class="btn btn-outline-primary btn-sm waves-effect" for="have_viva_marks2">No</label>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group mt-2 px-1">
        <input type="number" step="1" min="1" name="viva_marks" value="off" id="viva_marks" class="form-control" placeholder="Enter Practical Marks" disabled="disabled">
      </div>
    </div>
    <div class="col-md-6 col-xs-12">
      <div class="card m-1">
        <div class="card- px-2 py-2">
          <div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
            <label class="form-label" for="have_internal_marks">Have Internal Marks? <span class="text-danger">*</span></label>
            <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
              <input type="radio" class="btn-check" name="have_internal_marks" id="have_internal_marks1" value="on">
              <label class="btn btn-outline-primary btn-sm waves-effect" for="have_internal_marks1">Yes</label>
              <input type="radio" class="btn-check" name="have_internal_marks" id="have_internal_marks2" value="off" checked="">
              <label class="btn btn-outline-primary btn-sm waves-effect" for="have_internal_marks2">No</label>
            </div>
          </div>
        </div>
      </div>
      <div class="form-group mt-2 px-1">
        <input type="number" step="1" min="1" value="" name="internal_marks" id="internal_marks" class="form-control" placeholder="Enter Internal Marks" disabled="disabled">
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
              <input type="text" name="Periods_per_week_L" id="Periods_per_week_L" class="form-control">
            </div>
          </div>
          <div class="col-md-4 mb-2">
            <label for="dobBackdrop" class="form-label">T</label>
            <div class="form-group">
              <input type="text" name="Periods_per_week_T" id="Periods_per_week_T" class="form-control">
            </div>
          </div>
          <div class="col-md-4 mb-2">
            <label for="dobBackdrop" class="form-label">P</label>
            <div class="form-group">
              <input type="text" name="Periods_per_week_P" id="Periods_per_week_P" class="form-control">
            </div>
          </div>
        </div>
      </li>
    </ul>
  </div>
  <div class="col-md-6 mb-3">
    <label for="account" class="form-label">&nbsp;</label>
    <div class="form-group">
      <textarea id="detail" rows="3" class="form-control" placeholder="Write a brief description for this course"  name="short_detail">@if(!empty($row->short_detail)) {{$row->short_detail}} @endif</textarea>
    </div>
  </div>
</div>


<hr />

<script>
  $(document).ready(function() {
    $('.select2').select2({
        dropdownParent: $('#academic_struct_id').parent()
    });
  });
</script>



