<input type="hidden" name="sl_id" id="sl_id" >
<input type="hidden" name="exam_id" id="exam_id" >
<input type="hidden" name="exam_detail_id" id="exam_detail_id" >
<div class="row">
  <div class="col mb-3">
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">
          <div class="col-md-6 mb-2">
            <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Label_order') }}</label>
            <div class="form-group">
              <input type="text" id="lebel_order_no" name="lebel_order_no" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Label_order') }}" >
            </div>
          </div>
          <div class="col-md-6 mb-2">
            <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.marks_division') }}</label>
            <div class="form-group">
              <input type="text" id="marks_division" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.marks_division') }}" name="marks_division"/>
            </div>
          </div>
          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.total_marks') }}  </label>
            <div class="form-group">
              <input type="number" id="total_marks" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.total_marks') }}" name="total_marks"/>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">Addon OPT<span class="text-danger">*</span></label>
            <div class="form-group">
              <input type="text" id="add_on_opt" class="form-control " placeholder="{{ __('adminstaticword.Enter') }} Adhok OPT" name="add_on_opt" required/>
            </div>
          </div>

          <div class="col-md-12 col-xs-12">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Label_name') }}</label>
            <div class="form-group mb-3">
              <textarea id="lebel_txt" rows="8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="lebel_txt"></textarea>
            </div>
          </div>

        </div>
      </li>
    </ul>
  </div>
</div>
<!-- <div class="row g-2">
  <div class="col mb-0">
    <label for="start_date" class="form-label">{{ __('adminstaticword.Term') }} {{ __('adminstaticword.StartsOn') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <div class="input-group datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
        <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" value="" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  <div class="col mb-0">
    <label for="end_date" class="form-label">{{ __('adminstaticword.Term') }} {{ __('adminstaticword.EndsOn') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <div class="input-group datepicker end-datepicker" id="datepickerEnd">
        <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
</div> -->