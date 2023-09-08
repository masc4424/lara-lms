<div class="row">

  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
      <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="description">{{$per_info ? $per_info->feedback : ''}}</textarea>
    </div>
  </div>
</div>