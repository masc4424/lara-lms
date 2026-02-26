<div class="row">
  <div class="mb-3">
    <div class="form-group">
      <label for="term_name" class="form-label">{{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Enter the name of the library" value="" required maxlength="150">
    </div>
  </div>

  <div class="mb-3">
    <div class="form-group">
      <label for="term_name" class="form-label">{{ __('adminstaticword.Description') }} </label>
      <input type="text" maxlength="256" id="description" name="description" class="form-control" placeholder="Enter description here" value="">
    </div>
  </div>


  <div class="mb-3">
    <div class="form-group">
      <label for="term_name" class="form-label">{{ __('adminstaticword.Course') }}</label>
      <select class="form-select select2 select2-hidden-accessible" data-allow-clear="true" name="courses_id[]" multiple >
      <option  disabled="none" value="">Select Course</option>
      @foreach($course_list as $key=>$value)
        <option value="{{$value->mst_courses_id}}">
            {{$value->title ?: $value->course_name ?: $value->name}} ({{$value->course_code}})
        </option>
      @endforeach
    </div>
  </div>


</div>

