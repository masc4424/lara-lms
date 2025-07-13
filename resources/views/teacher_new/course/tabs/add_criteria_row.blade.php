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
      <input type="hidden" name="rubric_id[]" value="" />

      <input type="text" class="form-control" name="criterion_name[]" value="" />
    </div>
    <div class="col-md-6 mb-2">
      <label><small>{{ __('adminstaticword.Maximum') }} {{ __('adminstaticword.Marks') }}</small></label>
      <input type="number" min=0 class="form-control" name="criterion_point[]" value="" />
    </div>
  </div>
  <div class="col-md-12 mb-2">
    <label><small>{{ __('adminstaticword.Description') }}</small></label>
    <textarea class="form-control" name="criterion_description[]" rows="3"></textarea>
  </div>
</div>