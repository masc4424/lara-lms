<div class="col-md-6">
  <div class="form-group mb-3">
    <label class="form-label" for="parent_venue_id">
      Building<span class="text-danger">*</span>
    </label>
    <select id="parent_venue_id" name="parent_venue_id" class="form-select select2" required>
      <option value="">{{ __('adminstaticword.Select') }} Building</option>
      @foreach($venue_types as $val)
        <option value="{{ $val->venue_type_id }}"  @if(isset($selected_parent_id) && $selected_parent_id == $val->venue_type_id) selected @endif>{{ $val->name }}</option>
      @endforeach
    </select>
  </div>
</div>
