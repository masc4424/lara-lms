<input type="hidden" name="course_id" value="{{$course_id}}">
<div class="text-center mb-4">
  <p class="text-muted"></p>
</div>
<div class="row g-2">
    <div class="col">
      <div class="form-group mb-3">
        <label for="formFile" class="form-label">{{ __('adminstaticword.Upload') }} image: <span class="text-danger">* </span> (File type allowed: JPG / PNG)</label>
        <input class="form-control" type="file" id="preview_image" name="preview_image" accept="image/png,image/jpg,image/jpeg" required>
      </div>
    </div>
</div>