<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="title" class="form-label">{{ __('adminstaticword.Subject') }} <span class="text-danger">*</span></label>
      <input type="text" id="subject" name="subject" class="form-control" placeholder="Enter {{ __('adminstaticword.Subject') }}" value="{!! !empty($email_data->subject) ? $email_data->subject : '' !!}">
    </div>
  </div>
</div>
<div class="row g-2">
  <div class="col mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Description') }}<span class="text-danger">*</span></label>
    <div class="form-group mb-2">
      <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="body" name="body">{!! !empty($email_data->body) ? $email_data->body : '' !!}</textarea>
    </div>
  </div>
</div>