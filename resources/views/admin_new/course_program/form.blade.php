


<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Title') }}  <span class="text-danger">*</span></label>
    <input type="text" id="name" class="form-control" maxlength="150" required placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Title') }}" name="name" @if(!empty($row->name)) value="{{$row->name}}" @endif />
  </div>
</div>

<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
    <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="description">@if(!empty($row->description)) {{$row->description}} @endif</textarea>
  </div>
</div>

