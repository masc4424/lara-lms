<div class="col">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.hoe') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <select id="head_examiner" name="head_examiner" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.hoe') }}" required>
        <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.hoe') }}</option>
        @foreach($users as $key=>$value)
        <option value="{{$value->id}}" {{ (isset($selected_hoe) && $selected_hoe == $value->id) ? 'selected' : '' }}> {{$value->full_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>