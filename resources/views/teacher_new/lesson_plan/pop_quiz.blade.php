<div class="tab-pane fade show active" id="pop-quiz" role="tabpanel">
  
@if(isset($getPopQuiz) && $getPopQuiz->isNotEmpty())


  <div class="row">
    <div class="col-md-6 mb-2 mt-2">
      <h6 class="mb-0">Pop Quizzes</h6>
    </div>
    <div class="col-md-6 mb-2 text-end">
      <a href="{{route('teacher.lesson_plan.createPOPQuiz',[$mst_courses_id, $lesson_plan_id])}}" class="btn btn-primary pop_quiz" >
        <i class="fas fa-plus"></i> Create
      </a>
    </div>

    
    @foreach($getPopQuiz as $val)
      <div class="col-md-4 col-sm-12 mb-4">
        <div class="card border shadow-none">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <span class="badge btn bg-label-info mb-2">
                @php $duration_type = ""; @endphp
                @if($val->validity_type == "m")
                  @php $duration_type = "Min(s)"; @endphp
                @elseif($val->validity_type == "d")
                  @php $duration_type = "Day(s)"; @endphp
                @elseif($val->validity_type == "h")
                  @php $duration_type = "Hours(s)"; @endphp
                @endif
                {{ $val->validity != null ? $val->validity : 0 }} {{$duration_type}}</span>
              <div class="d-flex justify-content-end gap-2">
                  <a href="{{route('teacher.lesson_plan.assignQuestionSelection', [$mst_courses_id, $lesson_plan_id, $val->examination_id])}}" class="text-black"><i class="ti ti-pencil"></i></a>
                 

                  <form class="pop-quiz-lesson-form-delete mt-md-n1" id="form_delete_{{$val->examination_lesson_plan_id}}" data-title="{{ $val->name }}" action="{{ route('teacher.lesson_plan.delete_pop_quiz_lesson_plan',$val->examination_lesson_plan_id) }}" method="post">
                   @csrf
                    <button type="submit" class="dropdown-item"><i class="ti ti-trash"></i></button>
                  </form>



              </div>
            </div>
            <h6 class="card-title">{{$val->name}}</h6>
            <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> {{$val->total_questions}} questions</span>
            <div class="mt-3">
              @if($val->total_questions > 0)
                <a href="{{ route('myexams.questionPaperTemplate',[$val->examination_id,'woa']) }}" class="btn bg-label-primary btn-sm w-100 shadow-none">
                  View <i class="ti ti-eye me-1"></i>
                </a>
              @else
                <button class="bg-secondary border btn btn-sm shadow-none text-white w-100 waves-effect waves-light" disabled>
                  View <i class="ti ti-eye me-1"></i>
                </button>
              @endif
            </div>
          </div>
        </div>
      </div>

    @endforeach

  </div>
  @else

  <div class="row">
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
        <a href="{{route('teacher.lesson_plan.createPOPQuiz',[$mst_courses_id, $lesson_plan_id])}}" class="btn btn-primary pop_quiz" >
          <i class="fas fa-plus"></i> Create
        </a>
      </div>
    </div>
  </div>
  @endif


</div>

