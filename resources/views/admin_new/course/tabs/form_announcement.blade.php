<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="title" class="form-label">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Enter the title" value="{{isset($row) ? $row->name : ''}}">
    </div>
  </div>
  <div class="col mb-3">
    <div class="form-group">
      <label for="course_code" class="form-label">{{ __('adminstaticword.Section') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a section">
          <option value="">Select a section</option>
          @foreach($course_sections as $section)
          <option value="{{$section->section_id}}" {{(isset($row) && $row->section_id == $section->section_id) ? 'selected' : ''}}>{{$section->name}}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="publish_on" class="form-label">Publish on <span class="text-danger">*</span></label>
      <input type="text" id="publish_on" name="publish_on" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->publish_on)) : ''}}">
    </div>
  </div>
  <div class="col mb-3">
    <div class="form-group">
      <label for="publish_on" class="form-label">Upload File</label>
      <div class="input-group">
        <input type="file" class="form-control" id="inputGroupFile04" name="announcement_file" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
      </div>
    </div>
  </div>
</div>
<div class="row g-2">
  <div class="col">
    <div class="form-group mb-3">
      <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
      <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="detail" name="description">{{isset($row) ? $row->description : ''}}</textarea>
    </div>
  </div>
</div>