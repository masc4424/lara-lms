<div class="row">
  <div class="col-md-12">
    <div class="col mb-3">
      <div class="form-group">
        <label for="slot_name" class="form-label">{{ __('adminstaticword.slot') }} {{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
        <input type="text" id="slot_name" name="slot_name" class="form-control" value="{{isset($row) ? $row->slot_name : ''}}" maxlength="50" pattern="[^,;\\/]*">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="page_time" class="form-label">{{ __('adminstaticword.Instruction') }} {{ __('adminstaticword.Page') }} {{ __('adminstaticword.Time') }} <span class="text-danger">*</span></label>
        <input type="number" id="page_time" name="page_time" class="form-control" value="{{isset($row) ? $row->page_time : ''}}">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="page_time" class="form-label">{{ __('adminstaticword.Maximum') }} {{ __('adminstaticword.ShowFilesanswer_sheet_upload') }} {{ __('adminstaticword.Time') }} <span class="text-danger">*</span></label>
        <input type="number" id="page_time" name="page_time" class="form-control" value="{{isset($row) ? $row->page_time : ''}}">
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <label for="start_date" class="form-label">{{ __('adminstaticword.start_date') }} & {{ __('adminstaticword.Time') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="datepickerStart" data-enddatepicker=".end-datepicker">
          <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off" data-input>
          <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <label for="end_date" class="form-label">{{ __('adminstaticword.end_date') }} & {{ __('adminstaticword.Time') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="datepickerStart" data-enddatepicker=".end-datepicker">
          <input type="text" id="end_date" name="end_date" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off" data-input>
          <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
        </div>
      </div>
    </div>
  </div>
</div>