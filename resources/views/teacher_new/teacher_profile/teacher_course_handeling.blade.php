<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Course <span class="text-danger">*</span></label>
        <input type="text" id="course" name="course" class="form-control" placeholder="Enter Course" value="{{$profile_data->course}}">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Course Code <span class="text-danger">*</span></label>
        <input type="text" id="course_code" name="course_code" class="form-control" placeholder="Enter Course Code " value="{{$profile_data->course_code}}">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Programs <span class="text-danger">*</span></label>
        <input type="text" id="programs" name="programs" class="form-control" placeholder="Enter Programs" value="{{$profile_data->programs}}">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Semester <span class="text-danger">*</span></label>
        <input type="text" id="semester" name="semester" class="form-control" placeholder="Enter Semester" value="{{$profile_data->semester}}">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Session <span class="text-danger">*</span></label>
        <input type="text" id="session" name="session" class="form-control required" placeholder="Enter Session" value="{{$profile_data->session}}">
      </div>
    </div>
  </div>



</div>
