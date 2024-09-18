<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label class="form-label" for="start_time">Publish Date<span class="text-danger">*</span></label>
        <div class="input-group datetimepicker datetimepicker-disable-past" id="datepickerStart" data-enddatepicker=".end-datepicker">
          <input type="text" id="start_time" name="start_time" class="form-control" placeholder="DD-MM-YYYY HH:MM" autocomplete="off" data-input value="{{ isset($row) ? \Carbon\Carbon::parse($row->start_time)->format('d-m-Y H:i') : '' }}">
          <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-6">
      <div class="col mb-3">
        <div class="form-group">
          <label class="form-label" for="end_at">End Date<span class="text-danger">*</span></label>
            <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="datepickerStart" data-enddatepicker=".end-datepicker">
              <input type="text" id="end_at" name="end_at" class="form-control" placeholder="DD-MM-YYYY HH:MM"  autocomplete="off" data-input value="{{ isset($row) ? \Carbon\Carbon::parse($row->end_at)->format('d-m-Y H:i') : '' }}">
              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
            </div>
        </div>
      </div>
  </div>
</div>