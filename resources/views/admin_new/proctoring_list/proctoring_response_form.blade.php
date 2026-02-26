<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">{{ __('adminstaticword.Value') }} <span class="text-danger">*</span></label>
        <input type="text" id="value" name="value" class="form-control required" placeholder="Enter the value" value="{{isset($row) ? $row->value : ''}}" maxlength="50">
      </div>
    </div>
  </div>
</div>



