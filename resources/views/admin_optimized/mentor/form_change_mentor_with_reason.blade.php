<div class="row mb-4">
  <div class="col-6 border-end">
    <p class="text-muted mb-1 fw-semibold">Student</p>
    <div class="d-flex align-items-center">
      @if(!empty($student_profile_data['user_img']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$student_profile_data['user_img']))
        <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/'.$student_profile_data['user_img']) }}" alt="user-avatar" class="rounded-circle me-2 w-px-40 h-px-40 rounded" id="uploadedAvatar">
      @else
        {!! default_user_profile_image($student_profile_data['short_name'],'rounded-circle me-2 w-px-40 h-px-40','uploadedAvatar') !!}
      @endif
    <div>
        <p class="mb-0 fw-semibold text-dark">{{ $student_profile_data['full_name'] }}</p>
        <small class="text-muted">{{ $student['identification_number'] }}</small>
      </div>
    </div>
  </div>

  <div class="col-6 text-start">
    <p class="text-muted mb-1 fw-semibold">{{__('adminstaticword.Current')}} {{__('adminstaticword.Mentor')}}</p>
    <div class="d-flex align-items-center">
      @if(!empty($mentor_data['user_img']) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$mentor_data['user_img']))
        <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/'.$mentor_data['user_img']) }}" alt="user-avatar" class="rounded-circle me-2 w-px-40 h-px-40 rounded" id="uploadedAvatar">
      @else
        {!! default_user_profile_image($mentor_data['short_name'],'rounded-circle me-2 w-px-40 h-px-40','uploadedAvatar') !!}
      @endif
      <div>
        <p class="mb-0 fw-semibold text-dark">{{ $mentor_data['full_name'] }}</p>
        <small class="text-muted">{{ $mentor['employee_id'] }}</small>
      </div>
    </div>
  </div>

  <div class="col-12 text-start">
    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Reason') }}</label>
    <p class="text-muted">
      {{$mentor_info->change_mentor_reason}}
    </p>
  </div>
</div>

<div class="mb-3">
  <label class="form-label" for="formValidationName">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Mentor') }}</label>
  <div class="form-group">
    <select id="mentor_id" name="mentor_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Mentor') }}" >
      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Mentor') }}</option>
      @foreach($mentor_list as $key=>$value)
        <option value="{{$value->id}}" {{(isset($row) && ($value->id==$row->id)) ? 'selected="selected"' : ''}}> {{$value->full_name}}</option>
      @endforeach
    </select>
  </div>
</div>

<div class="mb-3">
  <label class="form-label" for="formValidationName">Rejection {{ __('adminstaticword.Reason') }} <span class="text-danger">*</span></label>
  <div class="form-group">
    <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3" placeholder="Write rejection reason"></textarea>
  </div>
</div>