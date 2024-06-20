<input type="hidden" name="course_structure_id" value="">
<input type="hidden" name="course_template_id" value="">
<input type="hidden" name="course_id" value="{{$id}}">
<input type="hidden" name="parent_course_structure_id" value="">
<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="title" class="form-label">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
      <input type="text" id="title" name="title" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} the {{ __('adminstaticword.title') }}" value="{{isset($row) ? $row->title : ''}}">
    </div>
  </div>
</div>