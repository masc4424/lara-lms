<div class="row param-row">
  <label class="form-label">
    {{ __('adminstaticword.APIParamKey') }} & {{ __('adminstaticword.APIParamValue') }} 
    <span class="text-danger">*</span>
  </label>
  <div class="input-group mb-2">
    <input type="text" name="param_key[]" class="form-control" placeholder="Enter the param key" required>
    <input type="text" name="param_value[]" class="form-control" placeholder="Enter the param value" required>
    <button type="button" class="btn btn-danger btn-sm remove-param"><i class="ti ti-trash"></i></button>
  </div>
</div>

