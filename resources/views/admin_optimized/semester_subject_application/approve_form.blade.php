<div class="mb-3">
  <label for="section_id" class="form-label">{{ __("adminstaticword.Select") }} {{ __("adminstaticword.Section") }} <span class="text-danger">*</span></label>
  <select name="section_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Term" style="width:100%" required>
    <option value="">{{ __("adminstaticword.Select") }} {{ __("adminstaticword.Section") }}</option>
    @foreach ($sections as $section)
      <option value="{{ $section->section_id }}">{{ $section->name }}</option>
    @endforeach
  </select>
</div>
