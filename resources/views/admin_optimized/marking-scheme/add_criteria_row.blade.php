<div class="performance-block mb-3 border rounded p-3">
  <div class="row position-relative">
    <div class="col-12">
      <p class="text-end mb-0">
        <a href="javascript:void(0);" class="btn-icon btn-label-primary rounded-pill w-auto h-auto remove-performance">
          <i class="ti ti-x m-1"></i>
        </a>
      </p>
    </div>
    <div class="col-md-6 mb-2">
      <label><small>{{ __('adminstaticword.Performance') }} {{ __('adminstaticword.Title') }}</small></label>
      <input type="text" name="performance_title[]" class="form-control" />
    </div>
    <div class="col-md-6 mb-2">
      <label><small>{{ __('adminstaticword.Maximum') }} {{ __('adminstaticword.Marks') }}</small></label>
      <input type="number" name="performance_marks[]" class="form-control" />
    </div>
  </div>
  <div class="col-md-12 mb-2">
    <label><small>{{ __('adminstaticword.Description') }}</small></label>
    <textarea name="performance_description[]" class="form-control" rows="3"></textarea>
  </div>
</div>