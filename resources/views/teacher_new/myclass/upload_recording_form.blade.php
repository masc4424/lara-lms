<div class="d-flex justify-content-center">
  <div class="text-center">
      <div class="d-flex justify-content-center">
        <div class="text-center">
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
          <h4 class="text-center">Upload Class Recording</h4>
    
          {{-- <div class="d-flex align-items-center gap-1 mb-4 justify-content-center">
            <h6>Concrete & Raw Materials</h6>
            <i class="text-light ti ti-point-filled ti-sm mt-1 mb-3"></i>
            <h6>12 Jul, 2024</h6>
          </div> --}}
    
          <div class="input-group">
            <input type="file" class="form-control" id="recording_file" name="recording_file" required>
            <label class="input-group-text btn btn-primary" for="recording_file"><i class="fas fa-upload"></i> Upload</label>
          </div>
        </div>
      </div>
    
      {{-- <div class="modal-footer d-flex justify-content-center mt-2">
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      </div> --}}
    {{-- </form> --}}
    
    
  </div>
</div>