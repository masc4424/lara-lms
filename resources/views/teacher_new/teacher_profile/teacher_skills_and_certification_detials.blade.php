<input type="hidden" name="reason" class="form-control" value="{{$reason}}">
<div class="row">
  <div class="col-md-12">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">Name  <span class="text-danger">*</span></label>
        <input type="text" id="skills_and_certification_name" name="skills_and_certification_name" class="form-control" placeholder="Enter Name" value="{{$profile_data->skills_and_certification_name ?? ''}}" required>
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
            <input type="text" id="skills_and_certification_from" name="skills_and_certification_from" class="form-control" placeholder="Enter From" @if(!empty($profile_data->skills_and_certification_from)) value="{{date('d-m-Y',strtotime($profile_data->skills_and_certification_from))}}" @else value="{{old('skills_and_certification_from')}}" @endif data-input required>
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
         data-startafter="#skills_and_certification_from">
          <input type="text" id="skills_and_certification_to" name="skills_and_certification_to" class="form-control" placeholder="Enter To" @if(!empty($profile_data->skills_and_certification_to)) value="{{date('d-m-Y',strtotime($profile_data->skills_and_certification_to))}}" @else value="{{old('skills_and_certification_to')}}" @endif data-input required>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-12">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Platform<span class="text-danger">*</span></label>
        <input type="text" id="skills_and_certification_platform" name="skills_and_certification_platform" class="form-control" placeholder="Enter Platform" value="{{$profile_data->skills_and_certification_platform ?? ''}}" required>
      </div>
    </div>
  </div>

  <div class="col-md-12">
    <div class="col mb-3">
      <div class="form-group datepicker-disable-future">
        <label for="term_name" class="form-label">Sponsored by<span class="text-danger">*</span></label>
        <input type="text" id="skills_and_certification_sponsored_by" name="skills_and_certification_sponsored_by" class="form-control" placeholder="Enter Sponsored by" value="{{$profile_data->skills_and_certification_sponsored_by ?? ''}}" required>
      </div>
    </div>
  </div>

</div>
