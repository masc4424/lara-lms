<div class="row medical-incident-item mb-3">
  <div class="col-md-6">
    <label class="form-label">{{ __('adminstaticword.Explain') }} {{ __('adminstaticword.Medical') }} {{ __('adminstaticword.Incident') }}</label>
    <textarea name="medical_incidents[][desc]" class="form-control" rows="2" placeholder="{{ __('adminstaticword.Write') }}"></textarea>
  </div>
  <div class="col-md-6">
    <label class="form-label">{{ __('adminstaticword.Incident') }} {{ __('adminstaticword.Date') }}</label>
    <input type="date" name="medical_incidents[][date]" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Incident') }} {{ __('adminstaticword.Date') }}" />
  </div>
  <div class="col-12 mt-2 d-flex float-end">
    <button type="button" class="btn btn-sm btn-danger remove-medical-incident">
      <i class="ti ti-trash"></i> {{ __('adminstaticword.Remove') }}
    </button>
  </div>
</div>