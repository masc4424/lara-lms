<div class="row mb-4">
  <div class="col-6 border-end mb-3">
    <p class="mb-1">Student</p>
    <div class="d-flex align-items-center">
      <img src="student_avatar.jpg" alt="Student" class="rounded-circle me-2" width="40" height="40">
      <div>
        <p class="mb-0 fw-semibold text-dark">Aisha Singh Rajput</p>
        <small class="text-muted">192UD8E</small>
      </div>
    </div>
  </div>

  <div class="col-6 text-start mb-3">
    <p class="mb-1">{{__('adminstaticword.Current')}} {{__('adminstaticword.Mentor')}}</p>
    <div class="d-flex align-items-center">
      <img src="student_avatar.jpg" alt="Student" class="rounded-circle me-2" width="40" height="40">
      <div>
        <p class="mb-0 fw-semibold text-dark">John Doe</p>
        <small class="text-muted">UD8E192</small>
      </div>
    </div>
  </div>

  <div class="col-12 text-start">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Reason') }}</label>
    <p class="text-muted">
      Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.
    </p>
  </div>
</div>

<div class="mb-3">
  <label class="form-label" for="formValidationName">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Mentor') }}</label>
  <div class="form-group">
    <select id="mentor_id" name="mentor_id" class="form-select" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Mentor') }}" >
      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Mentor') }}</option>
      @foreach($mentor_list as $key=>$value)
        <option value="{{$value->id}}" {{(isset($row) && ($value->id==$row->id)) ? 'selected="selected"' : ''}}> {{$value->full_name}}</option>
      @endforeach
    </select>
  </div>
</div>