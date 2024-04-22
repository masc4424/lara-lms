<div class="row">
  <div class="col mb-3">
    <label for="account" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}</label>
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">
          <div class="col-md-6 mb-2">
            <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Name') }}<span class="text-danger">*</span></label>
            <div class="form-group">
              <select id="schedule_id" name="schedule_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Schedule') }}" required>
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Schedule') }}</option>
                @foreach($schedule_list as $val)
                <option value="{{$val->examination_schedule_id}}">{{$val->schedule_title}}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
      </li>
    </ul>
  </div>
</div>