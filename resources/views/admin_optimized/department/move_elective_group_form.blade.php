<div class="row">
  <div class="col-md-6 mb-3">
    <label>From</label>
    <input type="text" class="form-control" value="Elective {{ $fromGroup }}" disabled>
  </div>

  <div class="col-md-6 mb-3">
    <label>To</label>
    <select name="university_program_semester_elective_group_id" class="form-control select2">
      <option value="">Select Elective Course Group</option>
      @foreach($groups as $id => $name)
        @if($id != $course->from_group_id) 
          <option value="{{ $id }}">Elective {{ $name }}</option>
        @endif
      @endforeach
    </select>
  </div>
</div>
