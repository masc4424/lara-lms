<div class="row">
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Role') }} {{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
      <input type="text" id="role_name" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Role') }} {{ __('adminstaticword.name') }}" name="role_name" maxlength="32"/>
    </div>
  </div>
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
      <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" name="detail" maxlength="128"></textarea>
    </div>
  </div>
  <div class="col-md-6">
    <label class="switch">
      <input type="checkbox" class="switch-input" name="is_student_specific" value="y">
      <span class="switch-toggle-slider">
        <span class="switch-on"></span>
        <span class="switch-off"></span>
      </span>
      <span class="switch-label">{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Specific') }} ?</span>
    </label>
  </div>

  <div class="col-md-6">
    <label class="switch">
      <input type="checkbox" class="switch-input" name="is_teacher_specific" value="y">
      <span class="switch-toggle-slider">
        <span class="switch-on"></span>
        <span class="switch-off"></span>
      </span>
      <span class="switch-label">{{ __('adminstaticword.Teacher') }} {{ __('adminstaticword.Specific') }} ?</span>
    </label>
  </div>

</div>