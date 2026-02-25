<input type="hidden" name="course_structure_id" value="">
<input type="hidden" name="course_template_id" value="">
<input type="hidden" name="course_id" value="{{$id}}">
<input type="hidden" name="parent_course_structure_id" value="">
<input type="hidden" name="section_id" value="">
<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="title" class="form-label">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
      <input type="text" id="title" name="title" class="form-control" placeholder="Enter the title" value="{{isset($row) ? $row->title : ''}}">
    </div>
  </div>
</div>
@if($parent_template == 0 && Auth::User()->user_type != 't' && Auth::User()->user_type != 's')
<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="title" class="form-label">CO</label>
      <select id="co_id" name="co_id[]" class="form-select select2" data-allow-clear="true" data-placeholder="Select CO">
        <option value="">Select CO</option>
        @foreach($co_lists as $co)
        <option value="{{$co->co_id}}" {{in_array($co->co_id,$co_mapped) ? 'selected' : ''}}>CO{{$co->co_order}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col mb-3">
    <div class="form-group">
      <label for="estimated_hour" class="form-label">Estimated Time (In Hour)</label>
      <input type="number" step="0.1" min="0.0" id="estimated_hour" name="estimated_hour" class="form-control" placeholder="Enter estimated hour" value="{{(isset($row) && $row->estimated_hour) ? formatNumber($row->estimated_hour) : ''}}">
    </div>
  </div>
</div>
@endif