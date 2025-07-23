
<div class="row g-2">
  <div class="col mb-0">
    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
    <div class="form-group mb-2">
      <select id="term" name="term" class="form-select select2" data-allow-clear="true" data-placeholder="Select term" required>
        <option value="">Select a Term</option>
        @foreach($term_list as $value)
        <option value="{{$value->term_id}}" >{{$value->term_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>
