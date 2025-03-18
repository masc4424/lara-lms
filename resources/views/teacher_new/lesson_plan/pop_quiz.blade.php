<div class="tab-pane fade show active" id="pop-quiz" role="tabpanel">
  <div class="text-center">
    <div class="d-flex flex-column align-items-center justify-content-center">
      <h5>Create Pop-quizzes for an immersive learning experience for students</h5>
      <img src="{{ asset('images/lesson_plan/Group.png') }}" alt="No {{ __('adminstaticword.Discussions') }} found" class="img-fluid mb-4">
      <p class="mt-2 mb-4">You can create pop quizzes to</p>
      <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <span class="badge rounded-pill bg-label-secondary text-body">
          <img src="{{ asset('images/lesson_plan/fi_18739995.svg') }}" alt="Q&A" class="me-1"> Identify Knowledge Gaps
        </span>
        <span class="badge rounded-pill bg-label-secondary text-body">
          <img src="{{ asset('images/lesson_plan/fi_10433945.svg') }}" alt="Q&A" class="me-1"> Boost Student Focus
        </span>
      </div>
      <a href="{{route('teacher.lesson_plan.assignQuestionSelection', 17, 2, 45)}}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create
      </a>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <h6 class="mb-0">Pop Quizzes</h6>
    </div>
    <div class="col-md-6 text-end">
      <a href="{{route('teacher.lesson_plan.assignQuestionSelection', 17, 2, 45)}}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create
      </a>
    </div>
    <div class="col-md-4 col-sm-12 mb-4">
      <div class="card border shadow-none">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <span class="badge btn bg-label-info mb-2">2 mins</span>
            <div class="d-flex justify-content-end gap-2">
                <a href="javascript:void(0)" class="text-black"><i class="ti ti-pencil"></i></a>
                <a href="javascript:void(0);" class="text-black"><i class="ti ti-trash"></i></a>
            </div>
          </div>
          <h6 class="card-title">Quiz Title A</h6>
          <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> 5 questions</span>
          <div class="mt-3">
            <a href="javascript:void(0)" class="btn bg-label-primary btn-sm w-100 shadow-none">View <i class="ti ti-eye me-1"></i></a>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4 col-sm-12 mb-4">
      <div class="card border shadow-none">
        <div class="card-body">
          <div class="d-flex justify-content-between">
            <span class="badge btn bg-label-info mb-2">5 mins</span>
            <div class="d-flex justify-content-end gap-2">
              <a href="javascript:void(0)" class="text-black"><i class="ti ti-pencil"></i></a>
              <a href="javascript:void(0);" class="text-black"><i class="ti ti-trash"></i></a>
            </div>
          </div>
          <h6 class="card-title">Quiz Title A</h6>
          <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> 7 questions</span>
          <div class="mt-3">
            <a href="javascript:void(0)" class="btn bg-label-primary btn-sm w-100 shadow-none">View <i class="ti ti-eye me-1"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>