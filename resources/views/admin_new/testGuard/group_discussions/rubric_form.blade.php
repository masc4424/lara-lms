
<div class="row">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="name">Criterion Name </label>
      <input type="text" name="name" value="" class="form-control" placeholder="{{ __('adminstaticword.Enter')}} here">
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="name">Points </label>
      <input type="number" name="total_marks" value="" class="form-control" placeholder="" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required>
    </div>
  </div>

  <div class="col-md-12">
    <div class="form-group">
      <label class="form-label" for="detail">Description </label>
      <textarea name="description" rows="5"  class="form-control" placeholder="Start writing here..." required></textarea>
    </div>
  </div>
</div>