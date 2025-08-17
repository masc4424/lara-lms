<div class="row">
  <div class="col-md-12">
    <div class="col mb-3">
      <div class="form-group">
        <label for="number_of_selectrive_subject" class="form-label">Elective Count <span class="text-danger">*</span></label>
        <input type="number" min=1 id="number_of_selectrive_subject" name="number_of_selectrive_subject" class="form-control" placeholder="Enter the number of elective course(s)" value="{{ old('number_of_selectrive_subject', $number_of_selectrive_subject) }}" maxlength="50" required>
      </div>
    </div>
  </div>
</div>