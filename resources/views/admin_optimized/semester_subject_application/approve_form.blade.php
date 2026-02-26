<div class="mb-3">
  <label for="section_id" class="form-label">{{ __("adminstaticword.Select") }} {{ __("adminstaticword.Section") }} <span class="text-danger">*</span></label>
  <div class="form-group">
    <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a section" required>
      <option value="">Select a section</option>
      @foreach($sections as $section)
      <option value="{{$section->section_id}}">{{$section->name}}</option>
      @endforeach
    </select>
  </div>
</div>
