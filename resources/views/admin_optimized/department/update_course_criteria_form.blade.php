<h6>{{$program->name}} , {{$semester->name}}</h6>
<hr class="mt-0" />
<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="number_of_core_course" class="form-label">Number of Core Courses <span class="text-danger">*</span></label>
        <input type="number" min=0 id="number_of_core_course" name="number_of_core_course" class="form-control" placeholder="Enter the number of Core Courses" value="{{isset($row) ? $row->number_of_core_course : ''}}" maxlength="50" required>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="number_of_elective_course" class="form-label">Number of Elective Courses <span class="text-danger">*</span></label>
        <input type="number" min=0 id="number_of_elective_course" name="number_of_elective_course" class="form-control" placeholder="Enter the number of Elective Courses" value="{{isset($row) ? $row->number_of_elective_course : ''}}" maxlength="50" required>
      </div>
    </div>
  </div>
</div>