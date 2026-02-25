<div class="assignment-entry row gx-3 gy-2 align-items-center mb-2 mt-3">
  <div class="col-md-5">
    <select name="teachers[]" class="form-select select2" data-allow-clear="true">
      <option value="">Select</option>
      @foreach($teacher_info as $teacher)
        <option value="{{ $teacher->id }}">{{ $teacher->full_name }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-5">
    <input type="number" name="assigned_students[]" class="form-control" placeholder="Enter a number">
  </div>
  <div class="col-md-2 mt-auto">
    <button type="button" class="btn btn-label-secondary w-100"><i class="ti ti-eye"></i> View Students</button>
  </div>
</div>