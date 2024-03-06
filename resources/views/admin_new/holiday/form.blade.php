<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="term_name" class="form-label">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
      <input type="text" id="term_name" name="term_name" class="form-control" placeholder="Enter the title for holiday" value="{{isset($row) ? $row->term_name : ''}}">
    </div>
  </div>
</div>


<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="term_name" class="form-label">{{ __('adminstaticword.Holiday') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
        <select id="holy_type_id" name="holy_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Holiday Type">
          <option value="">Select</option>
         
          @foreach($holiday_type as $struct)
            <option value="{{$struct->holy_type_id}}" >{{$struct->name}}</option>
          @endforeach
     
        </select>
    </div>
  </div>
</div>


<div class="row g-2">
  <div class="col mb-0">
    <label for="start_date" class="form-label"> {{ __('adminstaticword.StartsOn') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <div class="input-group datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
        <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->start_date)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  <div class="col mb-0">
    <label for="end_date" class="form-label">{{ __('adminstaticword.EndsOn') }} </label>
    <div class="form-group">
      <div class="input-group datepicker end-datepicker" id="datepickerEnd">
        <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->end_date)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
</div>