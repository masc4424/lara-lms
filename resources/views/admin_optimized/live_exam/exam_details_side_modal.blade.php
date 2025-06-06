<div class="offcanvas-header">
  <div>
    <h5 id="offcanvasEndLabel" class="offcanvas-title">
      {{$examinations->exam_name}}
    </h5>
    <small class="text-muted">{{$examinations->exam_type}}</small>
  </div>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>
<div class="offcanvas-body mx-0 flex-grow-0 mt-xl-n4"> 
  <div class="mb-2">
    <h6>Exam Details</h6>
  </div>
  <div class="row">
    <div class="col-md-4">
      <span class="text-muted">Duration</span>
      <p>{{$examinations->duration}} MIN</p>
    </div>
    <div class="col-md-4">
      <span class="text-muted">Marks</span>
      <p>{{$examinations->total_marks}}</p>
    </div>
    <div class="col-md-4">
      <span class="text-muted">Total Questions</span>
      <p>{{$examinations->total_number_question}}</p>
    </div>
  </div>
  <div class="mb-2 mt-2">
    <h6>Teacher Details</h6>
  </div>
  @foreach ($teachers as $teacher)
  <div class="row">
    <div class="col-md-6">
      <span class="text-muted">Teacher Name</span>
      <p>{{$teacher->teacher_name}}</p>
    </div>
    <div class="col-md-6">
      <span class="text-muted">Students Assigned</span>
      <p>{{$teacher->student_count}}</p>
    </div>
  </div>
  @endforeach
</div>