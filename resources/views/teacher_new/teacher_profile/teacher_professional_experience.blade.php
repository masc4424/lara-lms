<input type="hidden" name="reason" class="form-control" value="{{$reason}}">
<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Employer Name <span class="text-danger">*</span></label>
        <input type="text" id="employer_name" name="employer_name" class="form-control" placeholder="Enter Employer Name" value="{{$profile_data->employer_name ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Designation <span class="text-danger">*</span></label>
        <input type="text" id="designation" name="designation" class="form-control" placeholder="Enter Designation" value="{{$profile_data->designation ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">From <span class="text-danger">*</span></label>
        <div class="input-group datepicker has-end-datepicker"
         id="datepickerStart"
         data-startafter="#application_end_date"
         data-enddatepicker="#datepickerEnd">
          
          <input type="text" id="professional_experience_from" name="professional_experience_from" class="form-control required" placeholder="Enter From (DD/MM/YYYY)" @if(!empty($profile_data->professional_experience_from)) value="{{date('d-m-Y',strtotime($profile_data->professional_experience_from))}}" @else value="{{old('professional_experience_from')}}" @endif data-input required autocomplete="off">
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">To <span class="text-danger">*</span></label>
        <div class="input-group datepicker has-end-datepicker"
         id="datepickerEnd"
         data-startafter="#professional_experience_from">
          
          <input type="text" id="professional_experience_to" name="professional_experience_to" class="form-control required" placeholder="Enter To (DD/MM/YYYY)"  @if(!empty($profile_data->professional_experience_to)) value="{{date('d-m-Y',strtotime($profile_data->professional_experience_to))}}" @else value="{{old('professional_experience_to')}}" @endif  data-input required autocomplete="off">
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Location <span class="text-danger">*</span></label>
        <input type="text" id="location" name="location" class="form-control required" placeholder="Enter location" value="{{$profile_data->location ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Type <span class="text-danger">*</span></label>
        <input type="text" id="professional_experience_type" name="professional_experience_type" class="form-control required" placeholder="Enter Type" value="{{$profile_data->professional_experience_type ?? ''}}" required>
      </div>
    </div>
  </div>



</div>
