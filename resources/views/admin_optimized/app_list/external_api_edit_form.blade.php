<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="api_domain_name" class="form-label">
          {{ __('adminstaticword.APIDomainName') }} <span class="text-danger">*</span>
        </label>
        <input type="text"
              id="api_domain_name"
              name="api_domain_name"
              class="form-control"
              placeholder="Enter the API domain name"
              value="{{ isset($row) ? $row->api_domain_name : '' }}"
              required>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="api_endpoint" class="form-label">{{ __('adminstaticword.APIEndpoint') }} <span class="text-danger">*</span></label>
        <input type="text" id="api_endpoint" name="api_endpoint" class="form-control" placeholder="Enter the API end point" value="{{isset($row) ? $row->api_endpoint : ''}}" required>
      </div>
    </div>
  </div>
</div>

<div class="text-end mt-2">
  <button type="button" id="add-param-btn" class="btn btn-sm btn-primary">
    <i class="fa-solid fa-plus"></i>
  </button>
</div>

<div id="param-container">
  @if(isset($param) && count($param) > 0)
    @foreach($param as $p)
      <div class="row param-row">
        <label class="form-label">
          {{ __('adminstaticword.APIParamKey') }} & {{ __('adminstaticword.APIParamValue') }} 
          <span class="text-danger">*</span>
        </label>
        <div class="input-group mb-2">
          <input type="hidden" name="param_id[]" value="{{ $p->external_api_parameters_id }}">
          <input type="text" name="param_key[]" class="form-control" placeholder="Enter the param key" value="{{ $p->param_key }}" required>
          <input type="text" name="param_value[]" class="form-control" placeholder="Enter the param value" value="{{ $p->param_value }}" required>
          <button type="button" class="btn btn-danger btn-sm remove-param"><i class="ti ti-trash"></i></button>
        </div>
      </div>
    @endforeach
  @else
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
  @endif
</div>