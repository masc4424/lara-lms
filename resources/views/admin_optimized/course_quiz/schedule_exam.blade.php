<input name="examination_id" type="hidden" value="{{$id}}">
<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="start_time" class="form-label">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.From') }} <span class="text-danger">*</span></label>
      <input type="text" id="start_time" name="start_time" class="form-control datetimepicker" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? $row->title : ''}}">
    </div>
  </div>
  <div class="col mb-3">
    <div class="form-group">
      <label for="end_at" class="form-label">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.To') }}</label>
      <input type="text" id="end_at" name="end_at" class="form-control datetimepicker" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? date('d-m-Y', strtotime($row->publish_on)) : ''}}">
    </div>
  </div>
</div>