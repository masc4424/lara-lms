<div class="row">
  <div class="mb-3">
    <div class="form-group">
      <label for="term_name" class="form-label">{{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Enter the name of the library" value="{{$per_info->name}}" required>
    </div>
  </div>

  <div class="mb-3">
    <div class="form-group">
      <label for="term_name" class="form-label">{{ __('adminstaticword.Description') }} </label>
      <input type="text" id="description" name="description" class="form-control" placeholder="Enter description here" value="{{$per_info->description}}">
    </div>
  </div>

  @php
  $course_subject_array = [];

  foreach($course_subject as $cs=>$cs_value)
  {
    $course_subject_array[] =$cs_value->courses_id;
  }

  



  

  @endphp


 

  <div class="mb-3">
    <div class="form-group">
      <label for="term_name" class="form-label">{{ __('adminstaticword.Course') }}</label>
      <select class="form-select select2 select2-hidden-accessible" data-allow-clear="true" name="courses_id[]" multiple >
      <option  disabled="none" value="">Select Course</option>
      @foreach($course_list as $key=>$value)
      <option value="{{$value->mst_courses_id}}" {{ in_array($value->mst_courses_id,$course_subject_array) ? 'selected' : '' }}> {{$value->title}} ({{$value->course_code}})</option>
      @endforeach
    </div>
  </div>


</div>

