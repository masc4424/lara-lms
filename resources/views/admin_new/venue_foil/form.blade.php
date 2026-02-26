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
          <div class="col-md-6 mb-2">
            <label for="term_name" class="form-label">{{ __('adminstaticword.Number') }} {{ __('adminstaticword.Of') }} {{ __('adminstaticword.Student') }} <span class="text-danger">*</span></label>
            <div class="form-group">
              
              <input type="text" id="number_of_student" name="number_of_student" class="form-control" placeholder="{{ __('adminstaticword.Number') }} {{ __('adminstaticword.Of') }} {{ __('adminstaticword.Student') }}" value="" maxlength="50" required>
            </div>
          </div>
        </div>
      </li>
    </ul>
  </div>
</div>