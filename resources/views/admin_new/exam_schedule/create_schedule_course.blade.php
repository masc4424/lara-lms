
<div class="row">
  <div class="col-md-6 mb-2">
    <label for="dobBackdrop" class="form-label">Program <span class="text-danger">*</span></label>
    <div class="form-group">

      <select id="university_program_id" name="university_program_id" class="form-control select2">
          <option value="">Select a Program</option>
          @foreach ($universityPrograms as $program)
              <option value="{{ $program->university_program_id }}">{{ $program->name }}</option>
          @endforeach
      </select>

    </div>
  </div>

  <div class="col-md-6 mb-2">
    <label for="dobBackdrop" class="form-label">Semester <span class="text-danger">*</span></label>
    <div class="form-group">
    <select name="program_id" id="program_id" class="form-contro select2">
        <option value="">Select Semester</option>
        @foreach($programs as $program)
          <option value="{{$program->program_id}}">{{$program->name}}</option>
        @endforeach
    </select>


    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 mb-2">
    <label for="dobBackdrop" class="form-label">Course <span class="text-danger">*</span></label>
    <div class="form-group">
      <select id="course_id" name="course_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="Select Course">
        <option value="">Select Course</option>
        @foreach ($courses as $course)
            <option value="{{ $course->mst_courses_id }}">{{ $course->title }}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>
