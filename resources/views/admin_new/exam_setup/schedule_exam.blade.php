<input name="examination_id" type="hidden" value="{{$id}}">
<div class="row">
  <div class="col mb-3">
    <label for="start_time" class="form-label">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.From') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <div class="input-group datetimepicker has-end-datetimepicker datetimepicker-disable-past" id="dateTimePickerStart"  data-enddatetimepicker="#dateTimePickerEnd">
        <input type="text" id="start_time" name="start_time" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? $row->start_time : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div> --}}

      <div class="input-group datetimepicker datetimepicker-disable-past" id="datepickerStart" data-enddatepicker=".end-datepicker">
        <input type="text" id="start_date" name="start_time" class="form-control flatpickr-input" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? $row->start_time : ''}}" autocomplete="off" data-input="" readonly="readonly">
        <span class="input-group-text cursor-pointer" data-toggle=""><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  <div class="col mb-3">
    <label for="end_at" class="form-label">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.To') }}</label>
    <div class="form-group">
      <div class="input-group datetimepicker datetimepicker-disable-past" id="dateTimePickerEnd">
        <input type="text" id="end_at" name="end_at" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? date('d-m-Y', strtotime($row->end_at)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div> --}}

      <div class="input-group datetimepicker datetimepicker-disable-past" id="dateTimePickerEnd" data-enddatepicker=".end-datepicker">
        <input type="text" id="end_at" name="end_at" class="form-control flatpickr-input active" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? date('d-m-Y', strtotime($row->end_at)) : ''}}" autocomplete="off" data-input="" readonly="readonly">
        <span class="input-group-text cursor-pointer" data-toggle=""><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
</div>