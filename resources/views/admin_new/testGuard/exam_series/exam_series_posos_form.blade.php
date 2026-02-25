
<div class="row">
  <input type="hidden" name="sc_id" value="{{isset($sc_id) ? $sc_id : ''}}">

  <div class="col-md-12 mb-3">
    <div class="form-group">

      <label for="{{ $name }}" class="form-label">       
        {{ $leble }} 
      </label>

      <div class="input-group datepicker end-datepicker datepicker-disable-past" id="datepickerEnd">
        <input type="text" id="{{ $name }}" name="{{ $name }}" class="form-control datepicker" placeholder="DD-MM-YYYY" autocomplete="off" data-input required>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
</div>