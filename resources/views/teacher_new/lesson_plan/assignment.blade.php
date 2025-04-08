<div class="tab-pane fade show active" id="assignment" role="tabpanel">
  

@if(isset($get_assesment) && $get_assesment->isNotEmpty())
  
    <div class="row">
      <div class="col-md-6">
        <h6 class="mb-0">Assignment</h6>
      </div>
      <div class="col-md-6 text-end">
        <a href="{{route('teacher.lesson_plan.assignment_create', ['mst_courses_id' => $mst_courses_id, 'lesson_plan_id' => $lesson_plan_id])}}" class="btn btn-primary">
          <i class="fas fa-plus"></i> Create
        </a>
      </div>
      @foreach($get_assesment as $val)
      <div class="col-md-4 col-sm-12 mb-4">
        <div class="card border shadow-none">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <span class="badge btn bg-label-info mb-2">Valid for {{ $val->validity_type == 'd' ? $val->validity. ' Days' : $val->validity. ' Hours' }}</span>
              <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('teacher.lesson_plan.assignment_edit', ['mst_courses_id' => $mst_courses_id, 'lesson_plan_id' => $lesson_plan_id,'examination_id' => $val->examination_id]) }}" class="text-black"><i class="ti ti-pencil"></i></a>
                <a href="javascript:void(0);" class="text-black"><i class="ti ti-trash"></i></a>
              </div>
            </div>
            <h6 class="card-title">{{$val->name}}</h6>
            <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> {{$val->total_questions}} questions</span>
            <div class="mt-3">
              <a href="{{ route('myexams.questionPaperTemplate',[$val->examination_id,'woa']) }}" class="btn bg-label-primary btn-sm w-100 shadow-none">View <i class="ti ti-eye me-1"></i></a>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>

@else
  <div class="row">
    <div class="text-center">
      <div class="d-flex flex-column align-items-center justify-content-center mb-4">
        <h5>Create assignment for an immersive learning experience for students</h5>
        <img src="{{ asset('images/lesson_plan/Group.png') }}" alt="No {{ __('adminstaticword.Discussions') }} found" class="img-fluid mb-4" style="width: 100px;">
        <p class="mt-2 mb-4">You can create assignments to</p>
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
          <span class="badge rounded-pill bg-label-secondary text-body">
            <img src="{{ asset('images/lesson_plan/fi_18739995.svg') }}" alt="Q&A" class="me-1"> Identify Knowledge Gaps
          </span>
          <span class="badge rounded-pill bg-label-secondary text-body">
            <img src="{{ asset('images/lesson_plan/fi_10433945.svg') }}" alt="Q&A" class="me-1"> Boost Student Focus
          </span>
        </div>
        <a href="{{route('teacher.lesson_plan.assignment_create', ['mst_courses_id' => $mst_courses_id, 'lesson_plan_id' => $lesson_plan_id])}}" class="btn btn-primary">
          <i class="fas fa-plus"></i> Create
        </a>
      </div>
    </div>
  </div>
@endif

</div>