<div class="row">
  <div class="col mb-3">
    <div class="form-group">

      <div class="form-check mt-3">
        <input class="form-check-input" name="is_elective_course" type="checkbox" value="y" id="is_elective_course" {{$per_info->is_elective_course == 'y' ? 'checked' : '' }} >
        <label class="form-check-label" for="is_elective_course"> This is an elective Course </label>
      </div>

     
    </div>
  </div>
</div>

<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="title" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
      <input type="text" id="title" name="title" class="form-control" placeholder="Enter a course title" value="{{$per_info->title}}">
    </div>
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
      <input type="number"  step="0.01" id="course_credits" name="course_credits" class="form-control" placeholder="Enter course credits" value="{{$per_info->course_credits}}">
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
            <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Group') }} <span class="text-danger">*</span></label>
            <div class="form-group">
              <select id="academic_group_id" name="academic_group_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a group">
                <option value="">Select a group</option>
                @foreach($academic_structure_group as $group)
                <option value="{{$group->academic_group_id}}" {{ $group->academic_group_id==$per_info->academic_group_id ? 'selected="selected"' : ''}}>{{$group->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-6 mb-2">
            <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Level') }} <span class="text-danger">*</span></label>
            <div class="form-group">
              <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                <option value="">Select a level</option>
                @if($per_info->academic_struct_id)
                @foreach($academic_structure as $struct)
                  <option value="{{$struct->academic_struct_id}}" {{($per_info->academic_struct_id == $struct->academic_struct_id) ? 'selected="selected"' : ''}}>{{$struct->struct_name}}</option>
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
<div class="row g-2">
  <div class="col mb-0">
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
<div class="col-md-12">
  <div class="form-group">
    <textarea id="detail" rows="3" class="form-control" placeholder="Write a brief description for this course"  name="short_detail"> {{$per_info->short_detail}} </textarea>
  </div>
</div>