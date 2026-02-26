<input name="examination_id" type="hidden" value="{{$id}}">
<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="publish_time" class="form-label">{{ __('adminstaticword.PublishTime') }} <span class="text-danger">*</span></label>
      <input type="text" id="publish_time" name="publish_time" class="form-control datetimepicker" placeholder="DD-MM-YYYY HH:MM" value="{{isset($row) ? $row->title : ''}}">
    </div>
  </div>
</div>