<div class="col">
  <div class="form-group mb-3">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Evaluator') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <select id="evaluator" name="evaluator" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Evaluator') }}" required>
        <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Evaluator') }}</option>
        @foreach($users as $key=>$value)
        <option value="{{$value->id}}" {{ (isset($selected_evaluator) && $selected_evaluator == $value->id) ? 'selected' : '' }}> {{$value->full_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>