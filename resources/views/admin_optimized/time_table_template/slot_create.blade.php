<div class="card mb-4">
  <div class="card-body">
    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">Enter Slot Name<span class="text-danger">*</span></label>
        <input 
          type="text" 
          class="form-control" 
          name="slot_name" 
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
        <input 
          type="text" 
          class="form-control timepicker" 
          name="start_time" 
          required
        >
        </div>

        <div class="col-md-4 mb-2">
          <label class="form-label">Duration<span class="text-danger">*</span></label>
          <input 
            type="text" 
            class="form-control" 
            name="duration" 
            placeholder=" "
            required
          >
        </div>
      </div>
   </div>
  </div>
  
</div>
