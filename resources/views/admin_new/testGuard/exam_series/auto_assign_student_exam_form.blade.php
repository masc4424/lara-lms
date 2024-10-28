<div class="container">
  <div class="row justify-content-center mb-3">
    <div class="col-auto">
      <button class="btn btn-label-primary waves-effect waves-light">Available Student - 10298</button>
    </div>
  </div>

  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="form-group mb-3">
        <label class="form-label" for="total_students">Students to be assigned</label>
        <input type="number" name="total_students" class="form-control" placeholder="" step="=2" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required>
      </div>
    </div>
  </div>
</div>
