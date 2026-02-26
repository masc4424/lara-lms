<div>
  <div class="d-flex justify-content-between">
    <div>
      <h6><b>Course :</b> {{ $routine_header->course_name }}</h6>
      <h6><b>Scheduled from :</b> {{date('M d, Y',strtotime($routine_header->start_date))}} <b>to :</b> {{date('M d, Y',strtotime($routine_header->end_date))}} </h6>
    </div>
    <div>
      <h6><b>Assigned Teacher :</b> {{ $routine_header->teacher }}</h6>
      <h6><b>Last attendance taken on :</b> {{date('M d, Y',strtotime($routine_header->last_attendance_routine_date))}}</h6>
    </div>
  </div>
</div>
<div>
  <p style="font-size: 16px;">Attendance has been recorded for previous classes in this schedule. You can only delete classes and meetings from the selected date onward.</p>
</div>
<div class="text-center">
  <div class="form-group">
    <div class="input-group datepicker-enable-range" id="datepickerStart" data-from-date="{{ date('d-m-Y', strtotime($routine_header->last_attendance_routine_date . ' +1 day')) }}" data-to-date="{{date('d-m-Y',strtotime($routine_header->end_date))}}">
      <span class="input-group-text border-3 cursor-pointer" data-toggle><b>Select date from which deletion will apply</b></span>
      <input type="text" id="start_date" name="start_date" class="form-control border-3" placeholder="DD-MM-YYYY" value="{{ date('d-m-Y', strtotime($routine_header->last_attendance_routine_date . ' +1 day')) }}" autocomplete="off" data-input>
      <span class="input-group-text border-3 cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
    </div>
  </div>
</div>