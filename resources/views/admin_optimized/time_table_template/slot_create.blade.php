<div class="card mb-4 slot-item" data-key="{{ $index }}">
  <div class="card-body">
    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">Enter Slot Name<span class="text-danger">*</span></label>
        <input 
          type="text" 
          class="form-control" 
          name="period_name[]" 
          placeholder=" "
          required
        >
      </div>
      <div class="col-md-8 text-end mb-2">
        <button type="button" class="btn btn-sm btn-label-danger remove-row">
          <i class="ti ti-trash"></i> <span>Delete</span> 
        </button>
      </div> 
    
      <div class="col-md-4 mb-3">
        <label class="form-label">Enter Start Time<span class="text-danger">*</span></label>
        <div class="form-group mb-2">
          <input type="text" 
                  name="start_time[]" 
                  class="form-control timepicker-24" 
                  placeholder="00:00 hrs" 
                  value="">
        </div>
      </div>

      <div class="col-md-4 mb-2">
        <label class="form-label">Duration (in minutes)<span class="text-danger">*</span></label>
        <input 
          type="text" 
          class="form-control" 
          name="duration[]" 
          placeholder=" "
          required
        >
      </div>
    </div>
  </div>
</div>