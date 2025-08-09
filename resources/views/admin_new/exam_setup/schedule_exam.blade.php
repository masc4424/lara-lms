<input name="examination_id" type="hidden" value="{{$id}}">
<div class="row">
  <div class="col-md-6 col-12">
    <label for="start_time" class="form-label">Joining At <span class="text-danger">*</span></label>
    <div class="form-group">
      <div class="input-group datetimepicker datetimepicker-disable-past" id="dateTimePickerStart"  data-enddatetimepicker="#dateTimePickerEnd">
        <input type="text" id="start_time" name="start_time" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? $row->start_time : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  @if(isset($row) && $row->is_fixed_end_time == 'on')
  <div class="col-md-6 col-12">
    <label class="form-label" for="end_time">End Time</label>
    <div class="form-group">
      <div class="input-group datetimepicker datetimepicker-disable-past" id="dateTimePickerEnd"  data-enddatetimepicker="#dateTimePickerEnd">
        <input type="text" id="end_time" name="end_time" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? $row->end_time : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  @endif
</div>
<div class="row">
  <div class="col md-6">
    <label for="max_instruction_page_time" class="form-label">Instruction Page Time </label>
    <div class="form-group">
      <input type="number" id="max_instruction_page_time" min="0" name="max_instruction_page_time" class="form-control" placeholder="" value="{{isset($row) ? $row->max_instruction_page_time : ''}}" autocomplete="off" data-input>
    </div>
  </div>
  <div class="col md-6">
    <label for="max_answer_sheet_upload_time" class="form-label">Maximum Answer Sheet Upload Time </label>
    <div class="form-group">
      <input type="number" id="max_answer_sheet_upload_time" min="0" name="max_answer_sheet_upload_time" class="form-control" placeholder="" value="{{isset($row) ? $row->max_answer_sheet_upload_time : ''}}" autocomplete="off" data-input>
    </div>
  </div>
</div>
  {{-- <div class="col mb-3">
    <label for="end_at" class="form-label">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.To') }}</label>
    <div class="form-group">
      <div class="input-group datetimepicker-disable-past" id="dateTimePickerEnd">
        <input type="text" id="end_at" name="end_at" class="form-control" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? date('d-m-Y', strtotime($row->end_at)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div> --}}
</div>