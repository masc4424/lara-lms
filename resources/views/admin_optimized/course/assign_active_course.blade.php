<div class="row g-2">
  <div class="col mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
    <div class="form-group mb-2">
      <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a {{ __('adminstaticword.Semester') }}">
        <option value="">Select a Program</option>
        @foreach($program_list as $value)
        <option value="{{$value->program_id }}" @if(isset($select_program_id)) {{ $value->program_id==$select_program_id ? 'selected="selected"' : ''}} @endif>{{$value->name}} </option>
        @endforeach
      </select>
    </div>
  </div>
</div>
<div class="row g-2">
  <div class="col mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Course') }}{{ __('adminstaticword.s') }} <span class="text-danger">*</span></label>
    <div class="form-group mb-2">
      <select id="course_id" name="course_id[]" class="form-select select2 js-example-basic-single" data-allow-clear="true" data-placeholder="Select a course" multiple="multiple">
        <option value="">Select a Course</option>
        @foreach($course_list as $value)
        <option value="{{$value->mst_courses_id}}" @if(!empty($select_course_array)) {{in_array($value->mst_courses_id,$select_course_array) ? 'selected="selected"' : ''}} @endif>{{$value->title}} </option>
        @endforeach
      </select>
    </div>
  </div>
</div>