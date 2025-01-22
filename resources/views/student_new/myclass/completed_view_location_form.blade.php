<div class="d-flex justify-content-center">
  <div class="text-center">
    <h5 class="text-center">{{$meeting_desc}}</h5>

    @if($type == "completed")
    <div class="d-flex align-items-center gap-1 mb-4 justify-content-center">
      
      @if(isset($student_attendance->attendence_type) && $student_attendance->attendence_type == 1)
      <h6 class="btn btn-sm btn-label-success">Present</h6>
      @elseif(isset($student_attendance->attendence_type) && $student_attendance->attendence_type == 0)
      <h6 class="btn btn-sm btn-label-danger">Absent</h6>
      @else
      <h6 class="btn btn-sm btn-label-warning">Not Marked</h6>
      @endif

      <i class="text-light ti ti-point-filled ti-sm mt-1 mb-3"></i>
      <h6>Conducted {{$is_conducted}} ago</h6>
    </div>
    @else
    <div class="d-flex align-items-center gap-1 mb-4 justify-content-center">     
      
      <h6 class="btn btn-sm btn-label-warning">Upcoming</h6>

      <i class="text-light ti ti-point-filled ti-sm mt-1 mb-3"></i>
      <h6>{{$is_conducted}} left</h6>
    </div>

    @endif

    <p class="text-center">Location</p>
    <h5 class="text-center">{{$location}}</h5>
  </div>
</div>

<div class="modal-footer d-flex justify-content-center">
  <button type="button" class="btn btn-primary okay-button" data-bs-dismiss="modal">Okay</button>
</div>
