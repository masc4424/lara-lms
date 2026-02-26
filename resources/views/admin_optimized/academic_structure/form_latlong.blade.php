<div class="text-center mb-3">
  <a href="javascript:void(0);" id="openMapModal" class="coordinateMap">
    <img src="{{ asset('images/lati_long/google_map.svg') }}" alt="Google Maps">
    Go to Google maps to copy coordinates<i class="ti ti-arrow-up-right"></i>
  </a>
</div>
<div class="row">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Latitude') }} <span class="text-danger">*</span></label>
      <input type="text" id="latitude" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Latitude') }}" name="latitude" @if(!empty($row->latitude)) value="{{$row->latitude}}" @endif/>
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="detail">{{ __('adminstaticword.Longitude') }} <span class="text-danger">*</span></label>
      <input type="text" id="longitude" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Longitude') }}" name="longitude" @if(!empty($row->longitude)) value="{{$row->longitude}}" @endif/>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.distance') }} <span class="text-danger">*</span> <span class=""  data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Minimum distance teacher must be near coordinates to mark attendance." data-bs-original-title="Minimum distance teacher must be near coordinates to mark attendance." aria-describedby="tooltip587254"><i class="ti ti-info-circle"></i></span></label>
      <input type="text" id="distance" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Distance') }}" name="distance" @if(!empty($row->distance)) value="{{formatNumber($row->distance)}}" @endif/>
    </div>
  </div>
</div>