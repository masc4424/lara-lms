<div class="border rounded indicator-block mb-3 p-3">
  <div class="row position-relative">
    <div class="col-12">
      <p class="text-end mb-0">
        <a href="javascript:void(0)" class="btn-icon btn-label-primary rounded-pill w-auto h-auto remove-row">
          <i class="ti ti-x m-1"></i>
        </a>
      </p>
    </div>
    <div class="col-md-12 mb-2">
      <label><small>{{ __('adminstaticword.Indicator') }} {{ __('adminstaticword.Name') }}</small></label>
       <input type="hidden" name="indicator_id[]" value="">
      <input type="text" class="form-control" name="indicator_title[]" placeholder="Eg: Poor, Unsatisfactory, Satisfactory, ..."/>
    </div>
    <div class="col-md-12 mb-2">
      <label><small>{{ __('adminstaticword.Description') }}</small></label>
      <textarea class="form-control" rows="3" name="indicator_description[]" placeholder="Eg: 0, <50%, 50–80%, ..."></textarea>
    </div>
  </div>
</div>