<div class="col">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.scrutinizer') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <select id="scrutinizer" name="scrutinizer" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.scrutinizer') }}" required>
        <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.scrutinizer') }}</option>
        @foreach($users as $key=>$value)
        <option value="{{$value->id}}" {{ (isset($selected_scrutinizer) && $selected_scrutinizer == $value->id) ? 'selected' : '' }}> {{$value->full_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>