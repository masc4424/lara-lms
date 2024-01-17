<input type="hidden" name="header_code" value="{{$header_code}}">
<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="logo" class="form-label">{{ $row->prop_label }} <span class="text-danger">*</span></label>
      <input type="hidden" name="propkey" value="{{$row->prop_key}}">
      @if($propkey=='logo')
      <input type="file" accept="image/png, image/jpeg, image/jpg" id="logo" name="prop_val" class="form-control" placeholder="Enter the logo" value="{{--isset($row) ? $row->name : ''--}}">
      @else
      <input type="text" id="prop_val" name="prop_val" class="form-control" placeholder="Enter the value" value="{{isset($row) ? $row->prop_value : ''}}">
      @endif
    </div>
  </div>
</div>