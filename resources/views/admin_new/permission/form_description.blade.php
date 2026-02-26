
<div class="row">
  <div class="col-md-12">
    <div class="col mb-0">
      <div class="form-group">
        <label for="term_name" class="form-label">{{ __('adminstaticword.Details') }} <span class="text-danger">*</span></label>

        <textarea id="description" name="description" rows="10" class="form-control" required>{{isset($row) ? $row->description : ''}}</textarea>

      </div>
    </div>
  </div>

</div>

