<div class="row">
  <div class="col-md-4">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Room') }}  <span class="text-danger">*</span></label>
      <select id="venue_id" name="venue_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Room') }}">
        <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Room') }}</option>
        @foreach($venues as  $venue)
        <option value="{{$venue->venue_id}}">{{$venue->name}} </option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-4">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">From Roll No. <span class="text-danger">*</span></label>
      <input type="number" id="from_roll_number" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} From Roll No." name="from_roll_number"/>
    </div>
  </div>
  <div class="col-md-4">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">Total Students <span class="text-danger">*</span></label>
      <input type="number" id="total_students" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} Total Students" name="total_students"/>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Examiner') }} <span class="text-danger"> (Maximum 5 examiners allowed)</span></label>
      <select id="examiner_id" name="examiner_id[]" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Examiner') }}" multiple>
        <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Examiner') }}</option>
        @foreach($examiners as  $examiner)
        <option value="{{$examiner->id}}">{{$examiner->examiner_name}} </option>
        @endforeach
      </select>
    </div>
  </div>
</div>