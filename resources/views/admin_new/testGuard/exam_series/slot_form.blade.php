<div id="slot-dv">

@if (!isset($row)) 
<div class="col-md-12 d-flex justify-content-between align-items-center">
  <h5 class="mb-0">Slot {{$slot_count+1}}</h5>
  <i class="ti ti-x"></i>
</div>
<input type="hidden" name="slot_no[]" value="{{$slot_count+1}}">
@endif
<div class="card border border-label-light mb-3">
  <div class="card-body">
    <div class="row">
      <div class="col-md-6">
        <div class="col mb-3">
          <div class="form-group">
            <label class="form-label" for="start_time">Start Date & Time</label>
            <div class="input-group datetimepicker datetimepicker-disable-past" id="datepickerStart" data-enddatepicker=".end-datepicker">
              <input type="text" id="start_time" name="start_time[]" class="form-control" placeholder="DD-MM-YYYY HH:MM" autocomplete="off" data-input value="{{ isset($row) ? \Carbon\Carbon::parse($row->start_time)->format('d-m-Y H:i') : '' }}" required>
              <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6">
          <div class="col mb-3">
            <div class="form-group">
              <label class="form-label" for="end_at">End Date & Time</label>
                <div class="input-group has-end-datetimepicker datetimepicker datetimepicker-disable-past" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="end_at" name="end_at[]" class="form-control" placeholder="DD-MM-YYYY HH:MM"  autocomplete="off" data-input value="{{ isset($row) ? \Carbon\Carbon::parse($row->end_at)->format('d-m-Y H:i') : '' }}" required>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
            </div>
          </div>
      </div>      
    </div>
  </div>
</div>

</div>
@if (!isset($row))
<a href="javascript:void(0)" id="addSlot" class="text-primary"><b><i class="ti ti-plus me-1 text-primary"></i>New Slot</b></a>
@endif
