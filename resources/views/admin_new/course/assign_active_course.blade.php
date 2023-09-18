


<div class="row g-2">
  <div class="col mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
    <div class="form-group mb-2">
      <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a template">
        <option value="">Select a Program</option>
        @foreach($program_list as $value)
        <option value="{{$value->program_id }}" {{(isset($row) && ($value->program_id==$row->program_id)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>


<div class="row g-2">
  <div class="col mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Course') }} <span class="text-danger">*</span></label>
    <div class="form-group mb-2">
      <select id="course_id" name="course_id[]" class="form-select select2 js-example-basic-single" data-allow-clear="true" data-placeholder="Select a template" multiple="multiple">
        <option value="">Select a Course</option>
        @foreach($course_list as $value)
        <option value="{{$value->mst_courses_id}}" {{(isset($row) && ($value->id==$row->mst_courses_id)) ? 'selected="selected"' : ''}}>{{$value->title}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>
