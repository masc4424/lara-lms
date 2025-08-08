<div class="row">
  <div class="col-md-12">
    <div class="col mb-3">
      <div class="form-group">
        <label for="name" class="form-label">{{ __('adminstaticword.slot') }} {{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" class="form-control" value="{{isset($row) ? $row->name : ''}}" maxlength="50">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="instruction_page_duration" class="form-label">{{ __('adminstaticword.Instruction') }} {{ __('adminstaticword.Page') }} {{ __('adminstaticword.Time') }} (mins)<span class="text-danger">*</span></label>
        <input type="number" id="instruction_page_duration" min="0" name="instruction_page_duration" class="form-control" value="{{isset($row) ? $row->instruction_page_duration : ''}}">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="ans_sheet_upload_duration" class="form-label">{{ __('adminstaticword.Maximum') }} {{ __('adminstaticword.ShowFilesanswer_sheet_upload') }} {{ __('adminstaticword.Time') }} <span class="text-danger">*</span></label>
        <input type="number" id="ans_sheet_upload_duration" min="0" name="ans_sheet_upload_duration" class="form-control" value="{{isset($row) ? $row->ans_sheet_upload_duration : ''}}">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <label for="exam_start_at" class="form-label">{{ __('adminstaticword.start_date') }} & {{ __('adminstaticword.Time') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd">
          <input type="text" id="exam_start_at" name="exam_start_at" class="form-control" value="{{ isset($row) ? \Carbon\Carbon::parse($row->exam_start_at)->format('d-m-Y H:i') : '' }}" placeholder="DD-MM-YYYY" autocomplete="off" data-input>
          <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <label for="exam_end_at" class="form-label">{{ __('adminstaticword.end_date') }} & {{ __('adminstaticword.Time') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="dateTimePickerEnd" data-enddatepicker=".end-datepicker">
          <input type="text" id="exam_end_at" name="exam_end_at" class="form-control" value="{{ isset($row) ? \Carbon\Carbon::parse($row->exam_end_at)->format('d-m-Y H:i') : '' }}" placeholder="DD-MM-YYYY" autocomplete="off" data-input>
          <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
        </div>
      </div>
    </div>
  </div>
</div>