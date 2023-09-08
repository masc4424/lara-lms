<div class="row">
  <div class="mb-3">
    <div class="form-group">
      <label for="term_name" class="form-label">{{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Enter the title for the term" value="" required>
    </div>
  </div>

  <div class="mb-3">
    <div class="form-group">
      <label for="term_name" class="form-label">{{ __('adminstaticword.Description') }} </label>
      <input type="text" id="description" name="description" class="form-control" placeholder="Enter the title for the term" value="">
    </div>
  </div>


  <div class="mb-3">
    <div class="form-group">
      <label for="term_name" class="form-label">{{ __('adminstaticword.Course') }}</label>
      <select class="form-select select2 select2-hidden-accessible" data-allow-clear="true" name="courses_id[]" multiple >
      <option  disabled="none" value="">Select Course</option>
      @foreach($course_list as $key=>$value)
      <option value="{{$value->id}}"> {{$value->title}} </option>
      @endforeach
    </div>
  </div>


</div>

