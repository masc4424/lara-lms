




<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="detail">{{ __('adminstaticword.PASSAGE') }}</label>
    <textarea rows="3" id="passage" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.PASSAGE') }}"  name="contain">@if(!empty($row->contain)) {{$row->contain}} @endif</textarea>
  </div>
</div>

