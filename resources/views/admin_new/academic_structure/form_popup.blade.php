
<!-- <input type="hidden" name="is_redirac" id="is_redirect" value="y"> -->
<div class="row">
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
      <input type="text" id="name" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.name') }}" name="name" @if(!empty($row->name)) value="{{$row->name}}" @endif/>
    </div>
  </div>
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="detail">{{ __('adminstaticword.Description') }} <span class="text-danger">*</span></label>
      <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="description">@if(!empty($row->description)) {{$row->description}} @endif</textarea>
    </div>
  </div>
</div>