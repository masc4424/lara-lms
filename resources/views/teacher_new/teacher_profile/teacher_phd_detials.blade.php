<input type="hidden" name="reason" class="form-control" value="{{$reason}}">
<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">University Name <span class="text-danger">*</span></label>
        <input type="text" id="php_details_university_name" name="php_details_university_name" class="form-control" placeholder="Enter University Name" value="{{$profile_data->php_details_university_name ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Specialisation <span class="text-danger">*</span></label>
        <input type="text" id="php_details_specialisation" name="php_details_specialisation" class="form-control" placeholder="Enter Specialisation" value="{{$profile_data->php_details_specialisation ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Title of Thesis <span class="text-danger">*</span></label>
        <textarea type="text" id="title_of_thesis" name="title_of_thesis" class="form-control" placeholder="Enter Title of Thesis" value="{{$profile_data->title_of_thesis ?? ''}}" required></textarea>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Duration <span class="text-danger">*</span></label>
        <input type="text" id="php_details_duration" name="php_details_duration" class="form-control" placeholder="Enter Duration" value="{{$profile_data->php_details_duration ?? ''}}" required>
      </div>
    </div>
  </div>

</div>
