<div>
  <div class="d-flex justify-content-between">
    <div>
      <h6><b>Schedule From :</b> {{date('M d, Y',strtotime($routine_header->start_date))}} at {{date('h:i A',strtotime($routine_header->start_time))}} </h6>
      <h6><b>Schedule To :</b> {{date('M d, Y',strtotime($routine_header->end_date))}} at {{date('h:i A',strtotime($routine_header->end_time))}}</h6>
    </div>
    <div>
      <h6><b>Assigned Teacher :</b> {{ $routine_header->teacher }}</h6>
      <h6><b>Last Attendance taken on :</b> {{date('M d, Y',strtotime($routine_header->last_attendance_routine_date))}}</h6>
    </div>
  </div>
</div>
<div class="text-center">
  <div class="form-group">
    <div class="input-group datepicker-enable-range" id="datepickerStart" data-from-date="{{ date('d-m-Y', strtotime($routine_header->last_attendance_routine_date . ' +1 day')) }}" data-to-date="{{date('d-m-Y',strtotime($routine_header->end_date))}}">
      <span class="input-group-text cursor-pointer" data-toggle>You will be able to delete the schedule from</span>
      <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" value="{{ date('d-m-Y', strtotime($routine_header->last_attendance_routine_date . ' +1 day')) }}" autocomplete="off" data-input>
      <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
    </div>
  </div>
</div>