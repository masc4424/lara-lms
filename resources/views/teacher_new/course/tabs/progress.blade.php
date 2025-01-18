<div class="d-flex align-items-sm-start align-items-center justify-content-between flex-md-row flex-column mt-2 mb-3">
  <div class="d-flex gap-2 justify-content-start">
    <a href="" class="show-listView"><i class="fas fa-arrow-left text-muted mt-1"></i></a>
    <h5>Student Progress</h5>
  </div>
  <div class="d-flex gap-2">
    <button class="btn btn-secondary h-px-40"><i class="ti ti-eye"></i> Certificate</button>
    <div class="mb-2">
      <select id="section_id" name="section_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="All">
        <option value="">All</option>
      </select>
    </div>
    <div class="mb-2">
      <select id="section_id" name="section_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="All">
        <option value="">All</option>
      </select>
    </div>
  </div>
</div> 

<div id="std_progress">

</div>


<script>
  var student_id = "{{$student_id}}";
  var course_id = "{{$cid}}";
  var std_progress_url = "{{route('teacher.course.fetch_student_progress')}}"
</script>

