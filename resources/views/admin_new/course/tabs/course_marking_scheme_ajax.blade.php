
  <p style="font-size: 11px;">ASSESSMENT TYPES</p>
  <div class="d-flex gap-1 fs-tiny">
    <i class="tf-icons ti ti-clipboard-list fs-6"></i> Exam
    <i class="tf-icons ti ti-clock fs-6"></i> Quiz
    <i class="tf-icons ti ti-writing-sign fs-6"></i> Assignment
  </div>
  <div class="d-flex gap-3">
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button">
        <i class="tf-icons ti ti-clipboard-list"></i>  Mid-Term Examination
        <button class="btn btn-sm btn-label-success mx-2">30%</button>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
        </a>
        <div class="d-flex mx-4"><a href="{{route('exam_setup')}}">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a></div>
      </div>
    </div>
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button">
        <i class="tf-icons ti ti-clock"></i> Quizzes
        <button class="btn btn-sm btn-label-success mx-2">15%</button>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
        </a>
        <div class="d-flex mx-4"><a href="{{route('course.quizzes', $course_id)}}">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a></div>
      </div>
    </div>
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button">
        <i class="tf-icons ti ti-writing-sign"></i> Assignments
        <button class="btn btn-sm btn-label-success mx-2">30%</button>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
        </a>
        <div class="d-flex mx-4"><a href="{{route('course.assignment', $course_id)}}">0<i class="ti ti-chevron-right mt-xxl-n1"></i></a></div>
      </div>
    </div>
  </div>
  <div class="d-flex gap-1 fs-tiny mt-2">
    <i class="tf-icons ti ti-settings fs-6"></i> Custom
  </div>
  <div class="d-flex gap-3">
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button">
        <i class="tf-icons ti ti-settings"></i>  Homework
        <button class="btn btn-sm btn-label-success mx-2">15%</button>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
        </a>
      </div>
    </div>
    <div class="border card mt-2 shadow-none">
      <div class="card-body waves-button">
        <i class="tf-icons ti ti-settings"></i> Class Behaviour
        <button class="btn btn-sm btn-label-success mx-2">10%</button>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30 mx-1" style="background: #E5E2FF;">
        </a>
      </div>
    </div>
  </div>
 