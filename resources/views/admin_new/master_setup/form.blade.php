<input type="hidden" name="header_code" value="{{$header_code}}">
<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.Name') }} <span class="text-danger">*</span></label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Enter the name" value="{{isset($row) ? $row->name : ''}}">
    </div>
  </div>
</div>