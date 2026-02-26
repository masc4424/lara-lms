<input type="hidden" name="reason" class="form-control" value="{{$reason}}">
<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">University Name <span class="text-danger">*</span></label>
        <input type="text" id="university_name" name="university_name" class="form-control" placeholder="Enter University Name" value="{{$profile_data->university_name ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Degree <span class="text-danger">*</span></label>
        <input type="text" id="degree" name="degree" class="form-control" placeholder="Enter Degree" value="{{$profile_data->degree ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Specialisation <span class="text-danger">*</span></label>
        <input type="text" id="specialisation" name="specialisation" class="form-control" placeholder="Enter Specialisation" value="{{$profile_data->specialisation ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Year <span class="text-danger">*</span></label>
        <input type="text" id="academic_qualification_year" name="academic_qualification_year" class="form-control" placeholder="Enter Year" value="{{$profile_data->academic_qualification_year ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Class <span class="text-danger">*</span></label>
        <input type="text" id="class" name="class" class="form-control required" placeholder="Enter Class" value="{{$profile_data->class ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Location <span class="text-danger">*</span></label>
        <input type="text" id="academic_qualification_location" name="academic_qualification_location" class="form-control required" placeholder="Enter Location" value="{{$profile_data->academic_qualification_location ?? ''}}" required>
      </div>
    </div>
  </div>



</div>
