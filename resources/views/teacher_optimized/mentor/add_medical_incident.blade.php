<div class="row medical-incident-item mb-3" data-key="{{$index}}">
  <div class="col-md-6">
    <label class="form-label">{{ __('adminstaticword.Explain') }} {{ __('adminstaticword.Medical') }} {{ __('adminstaticword.Incident') }} <span class="text-danger">*</span></label>
    <textarea name="medical_incidents[desc][{{$index}}]" class="form-control" rows="2" placeholder="{{ __('adminstaticword.Write') }}" required></textarea>
  </div>
  <div class="col-md-6">
    <label for="medical_incidents[date][]" class="form-label">{{ __('adminstaticword.Incident') }} {{ __('adminstaticword.Date') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <div class="input-group datepicker-disable-future">
        <input type="text" name="medical_incidents[date][{{$index}}]" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off" data-input required>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  <div class="col-12 mt-2 d-flex float-end">
    <button type="button" class="btn btn-sm btn-outline-danger remove-medical-incident">
      <i class="ti ti-trash"></i> {{ __('adminstaticword.Remove') }}
    </button>
  </div>
</div>