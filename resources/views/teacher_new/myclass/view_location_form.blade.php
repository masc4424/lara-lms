<div class="d-flex justify-content-center">
  <div class="text-center">

    <div class="d-flex align-items-center gap-1 mb-4 justify-content-center">

      @php 
      $current_time = str_replace(':','',date("H:i:s"));
      $start_time = str_replace(':','',$routin_data->start_time);
      $end_time = str_replace(':','',$routin_data->end_time);
      if(($current_time > $start_time)&&($current_time < $end_time)){
        $status = "Ongoing";
        } elseif(($current_time > $end_time)){
          $status = "Finished";
        } elseif(($current_time < $start_time)){
          $status = "Not Yet Started";
        } else {
          $status = "--";
        }
      @endphp


      <h6 class="btn btn-sm btn-label-warning">{{$status}}</h6>
      <i class="text-light ti ti-point-filled ti-sm mt-1 mb-3"></i>
      <h6>{{date("h:i A", strtotime($routin_data->start_time))}}</h6>
    </div>

    <p class="text-center">Location</p>
    <h5 class="text-center">{{$routin_data->location}}</h5>
  </div>
</div>

<div class="modal-footer d-flex justify-content-center">
  <button type="button" class="btn btn-primary okay-button" data-bs-dismiss="modal">Okay</button>
</div>
