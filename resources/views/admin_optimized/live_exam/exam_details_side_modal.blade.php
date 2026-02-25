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

  @if($examinations->exam_slot_id)
  <!-- Tabs Navigation (Show only when exam_slot_id exists) -->
  <ul class="nav nav-tabs mt-3" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="invigilator-tab" data-bs-toggle="tab" data-bs-target="#invigilator" type="button" role="tab" aria-controls="invigilator" aria-selected="true">
        Invigilator
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="evaluator-tab" data-bs-toggle="tab" data-bs-target="#evaluator" type="button" role="tab" aria-controls="evaluator" aria-selected="false">
        Evaluator
      </button>
    </li>
  </ul>

  <!-- Tabs Content -->
  <div class="tab-content mt-3">
    <!-- Invigilator Tab -->
    <div class="tab-pane fade show active" id="invigilator" role="tabpanel" aria-labelledby="invigilator-tab">
      <div class="mb-2">
        <h6>Teacher Details</h6>
      </div>
      @foreach ($invigilators as $invigilator)
      <div class="row">
        <div class="col-md-6">
          <span class="text-muted">Teacher Name</span>
          <p>{{$invigilator->teacher_name}}</p>
        </div>
        <div class="col-md-6">
          <span class="text-muted">Students Assigned</span>
          <p>{{$invigilator->student_count}}</p>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Evaluator Tab -->
    <div class="tab-pane fade" id="evaluator" role="tabpanel" aria-labelledby="evaluator-tab">
      <div class="mb-2">
        <h6>Teacher Details</h6>
      </div>
      @foreach ($evaluators as $evaluator)
      <div class="row">
        <div class="col-md-6">
          <span class="text-muted">Teacher Name</span>
          <p>{{$evaluator->teacher_name}}</p>
        </div>
        <div class="col-md-6">
          <span class="text-muted">Students Assigned</span>
          <p>{{$evaluator->student_count}}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
  @else
  <!-- Show only Evaluator when exam_slot_id is NULL -->
  <div class="mt-3">
    <div class="mb-2">
      <h6>Teacher Details</h6>
    </div>
    @foreach ($evaluators as $evaluator)
    <div class="row">
      <div class="col-md-6">
        <span class="text-muted">Teacher Name</span>
        <p>{{$evaluator->teacher_name}}</p>
      </div>
      <div class="col-md-6">
        <span class="text-muted">Students Assigned</span>
        <p>{{$evaluator->student_count}}</p>
      </div>
    </div>
    @endforeach
  </div>
  @endif
</div>