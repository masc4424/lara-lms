<div class="row">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="name">Criterion Name </label>
      <input type="text" name="name" value="{{ isset($row) ? $row->name : '' }}" class="form-control" placeholder="{{ __('adminstaticword.Enter')}} here">
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="points">Points </label>
      <input type="number" name="points" min="0" value="{{ isset($row) ? $row->points : '' }}" class="form-control" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required>
    </div>
  </div>

  <div class="col-md-12">
    <div class="form-group">
      <label class="form-label" for="description">Description </label>
      <textarea name="description" rows="5" class="form-control" placeholder="Start writing here..." required>{{ isset($row) ? $row->description : '' }}</textarea>
    </div>
  </div>
</div>
