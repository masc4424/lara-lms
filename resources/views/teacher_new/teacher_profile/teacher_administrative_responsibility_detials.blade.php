<input type="hidden" name="reason" class="form-control" value="{{$reason}}">
<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Designation <span class="text-danger">*</span></label>
        <input type="text" id="administrative_responsibility_designation" name="administrative_responsibility_designation" class="form-control" placeholder="Enter Designation" value="{{$profile_data->administrative_responsibility_designation ?? ''}}" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Department <span class="text-danger">*</span></label>
        <input type="text" id="administrative_responsibility_department" name="administrative_responsibility_department" class="form-control" placeholder="Enter Department" value="{{$profile_data->administrative_responsibility_department ?? ''}}" required>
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
          <input type="text" id="administrative_responsibility_from" name="administrative_responsibility_from" class="form-control" placeholder="Enter From" @if(!empty($profile_data->administrative_responsibility_from)) value="{{date('d-m-Y',strtotime($profile_data->administrative_responsibility_from))}}" @else value="{{old('administrative_responsibility_from')}}" @endif data-input required>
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
          <input type="text" id="administrative_responsibility_to" name="administrative_responsibility_to" class="form-control" placeholder="Enter To" @if(!empty($profile_data->administrative_responsibility_to)) value="{{date('d-m-Y',strtotime($profile_data->administrative_responsibility_to))}}" @else value="{{old('administrative_responsibility_to')}}" @endif data-input required>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-12">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Postion<span class="text-danger">*</span></label>
        <input type="text" id="administrative_responsibility_postion" name="administrative_responsibility_postion" class="form-control" placeholder="Enter Postion" value="{{$profile_data->administrative_responsibility_postion ?? ''}}" required>
      </div>
    </div>
  </div>

</div>
