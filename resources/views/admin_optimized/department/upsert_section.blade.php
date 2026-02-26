
<div class="row">
  <div class="col-md-12">
    <div class="col mb-3">
      <div class="form-group">
        <label for="no_of_section" class="form-label">Number of Section <span class="text-danger">*</span></label>
        <input type="number" min=0 id="no_of_section" name="no_of_section" class="form-control" placeholder="Enter the number of section" value="{{isset($row) ? $row->no_of_section : ''}}" maxlength="50" required>
      </div>
    </div>
  </div>
</div>