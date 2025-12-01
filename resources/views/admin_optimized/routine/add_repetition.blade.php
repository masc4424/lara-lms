{{-- <div class="row repetition-item mb-3" data-key="{{$index}}">
  <div class="card mt-2">
    <div class="card-body">
      <div class="row mb-2">
        <div class="col-md-12">
          <label for="" class="form-label">Start Time <span class="text-danger">*</span></label>
          <div class="form-group mb-2">
            <input type="text" id="" name="" class="form-control timepicker-24" placeholder="00:00 hrs" value="">
          </div>
        </div>
      </div>
      <div class="row">
        @foreach($weekdays as $key => $weekday)
        <div class="col-md mb-md-0">
          <div class="form-check custom-option custom-option-icon mb-2">
            <label class="form-check-label custom-option-content" for="customCheckboxIcon{{$key}}">
              <span class="custom-option-body">
                <span class="custom-option-title"> {{ucfirst($weekday)}} </span>
              </span>
              <input class="form-check-input repetition_week" type="checkbox" name="{{$weekday}}" value="y" id="customCheckboxIcon{{$key}}"  
              @if(empty(old($weekday)))
                ""
              @elseif(!empty(old($weekday)) && old($weekday) == 'y')
                checked = "checked"
              @endif
              >
            </label>
          </div>
        </div>
        @endforeach
      </div>
      <div class="col-12 mt-2">
        <button type="button" class="btn btn-sm btn-outline-danger remove-repetition"><i class="ti ti-trash"></i> Delete</button>
      </div>
    </div>
  </div>
</div> --}}

<div class="row repetition-item mb-3" data-key="{{$index}}">
  <div class="card mt-2">
    <div class="card-body">
      <div class="row mb-2">
        <div class="col-md-12">
          <label for="" class="form-label">Start Time <span class="text-danger">*</span></label>
          <div class="form-group mb-2">
            <input type="text" 
                   name="repetition_start_time[]" 
                   class="form-control timepicker-24" 
                   placeholder="00:00 hrs" 
                   value="">
          </div>
        </div>
      </div>
      <div class="row">
        @foreach($weekdays as $key => $weekday)
        <div class="col-md mb-md-0">
          <div class="form-check custom-option custom-option-icon mb-2">
            <label class="form-check-label custom-option-content" for="customCheckboxIcon_{{$index}}_{{$key}}">
              <span class="custom-option-body">
                <span class="custom-option-title"> {{ucfirst($weekday)}} </span>
              </span>
              <input class="form-check-input repetition_week" 
                     type="checkbox" 
                     name="repetition_{{$index}}_{{$weekday}}" 
                     value="y" 
                     id="customCheckboxIcon_{{$index}}_{{$key}}">
            </label>
          </div>
        </div>
        @endforeach
      </div>
      <div class="col-12 mt-2">
        <button type="button" class="btn btn-sm btn-outline-danger remove-repetition">
          <i class="ti ti-trash"></i> Delete
        </button>
      </div>
    </div>
  </div>
</div>