<input type="hidden" name="reason" class="form-control" value="{{$reason}}">
<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">University Name <span class="text-danger">*</span></label>
        <input type="text" id="postdoc_university_name" name="postdoc_university_name" class="form-control" placeholder="Enter University Name" value="{{$profile_data->postdoc_university_name ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Posotion <span class="text-danger">*</span></label>
        <input type="text" id="postdoc_position" name="postdoc_position" class="form-control" placeholder="Enter Posotion" value="{{$profile_data->postdoc_position ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Research focus & advisor<span class="text-danger">*</span></label>
        <input type="text" id="postdoc_research_focus_advisor" name="postdoc_research_focus_advisor" class="form-control" placeholder="Enter Title of Thesis" value="{{$profile_data->postdoc_research_focus_advisor ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Duration <span class="text-danger">*</span></label>
        <input type="text" id="postdoc_duration" name="postdoc_duration" class="form-control" placeholder="Enter Duration" value="{{$profile_data->postdoc_duration ?? ''}}" required>
      </div>
    </div>
  </div>

</div>
