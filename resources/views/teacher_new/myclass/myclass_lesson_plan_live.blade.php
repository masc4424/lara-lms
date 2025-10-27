@extends(view_teacher.'/layouts.master')
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
@if(Session::has('error'))
<div class="alert alert-warning alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-warning me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

@if($routine_lesson_plan == 0)
  <div class="card text-center mb-2">
    <div class="card-body d-flex flex-column align-items-center justify-content-center">
      <h5>No lesson plans found.</h5>
      <img src="{{ asset('images/default/8961448_3973477 1.svg') }}" alt="No {{ __('adminstaticword.lessonplan') }} found" class="img-fluid mb-4" style="width: 100px;">
      <a href="{{ route('teacher.lesson_plan.add_lesson', ['routine_id' => $routine_id]) }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Lesson Plan
      </a>
    </div>
  </div>
@else
  <div class="">
    <div class="row">
      <div class="d-flex justify-content-between">
        <h5>
          <a href="{{ route('teacher.myclass.scheduled.index') }}">
            <i class="ti ti-arrow-left text-black"></i>
          </a>  
          {{ \Carbon\Carbon::parse($routine_details->date)->format('d M, Y') }} at 
          {{ \Carbon\Carbon::parse($routine_details->start_time)->format('h:i A') }}
        </h5>
      </div>
      <div class="d-flex justify-content-between">
        <h6 class="mx-4 mt-xl-n3 text-muted">
          {{ $routine_details->class_name }} &bull; 
          {{ $routine_details->mode }} &bull; 
          <span class="text-primary" 
              data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" 
              data-bs-content="<div style='display: flex; gap: 10px;'>{{ implode('</div><div>', explode(',', $routine_details->section_names)) }}</div>" 
              data-bs-trigger="hover focus">
            <b>{{ $routine_details->section_count }} Sections</b>
          </span>
        </h6>
        <div class="d-flex gap-2 align-items-center flex-wrap mt-lg-n5">
          @if($settings->lesson_plan_assesment_quiz_assign_student_manually == 'y' && $session->partial_status == 'c')
            <button class="btn bg-label-primary allocate-assignment">
              Allocate Assignment
            </button>
          @endif
          @if(!$session || $session->partial_status !== 'c')
            <form class="mark-complete-form" action="{{ route('teacher.myclass.lesson_plan.mark_complete', $routine_id) }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-label-primary mark-complete-btn" data-routine-id="{{ $routine_id }}">
                {{ __('adminstaticword.Markascomplete') }}
              </button>
            </form>

            <a href="javascript:void(0)" class="btn btn-success waves-effect waves-light form-open" data-action="{{route('teacher.myclass.lesson_plan.routine_incomplete', ['routine_id' => $routine_id])}}" data-title="Routine Partially Complete">
              Partially {{ __('adminstaticword.Incomplete') }}
            </a>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      @foreach($lesson_plans as $lesson)
        <div class="d-flex justify-content-between">
          <b><h5 class="mb-0">{{ $lesson->module_title }}</h5></b>
        </div>
        <p class="text-muted">
          {{ $PopQuizCount }} {{ $PopQuizCount == 1 ? 'Pop Quiz' : 'Pop Quizzes' }} &  
          {{ $assesmentCount }} {{ $assesmentCount == 1 ? 'Assignment' : 'Assignments' }}
        </p>
        @if($last_reason && !empty($last_reason->reason))
          <div class="card mb-3">
            <div class="card-body d-flex p-2 align-items-center gap-2">
              <!-- <img src="{{ asset('images/default/user.png') }}" class="avatar avatar-sm rounded-circle img-fluid"> -->
               @php
                $profileImg = $user['user_img'] ?? null;
                $instructorName = $user->full_name  ?? 'User';
              @endphp

              @if($profileImg && App\Helpers\ImageHelper::file_exists_check('profile_img/' . $profileImg))
                @php
                    $imagePath = App\Helpers\ImageHelper::file_get_path('profile_img/' . $profileImg);
                @endphp
                <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top">
                    <img src="{{ $imagePath }}" alt="Avatar" class="rounded-circle pull-up">
                </div>
              @else
                @php
                  $shortName = strtoupper(substr($instructorName, 0, 1));
                  $imagePath = default_user_profile_image($shortName, "rounded-circle pull-up");
                @endphp
                <div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top">
                  {!! $imagePath !!}
                </div>
              @endif
              <b>{{ $last_reason->reason }}</b>
            </div>
          </div>
        @endif
        <div class="mt-2 mb-4">
          <small class="fw-bold"> LEARNING OUTCOME</small>
        </div>
        <div class="mb-4">
          <p>{{ $lesson->learning_outcome }}</p>
        </div>
      
        <!-- CLASS OUTCOMES start -->
        @if(!$lesson->cos->isEmpty())
          <div class="mt-2 mb-4">
            <small class="fw-bold">CLASS OUTCOMES</small>
          </div>

          <div class="col-md mb-4 mb-md-2">
            <div class="accordion mt-3" id="accordionExample">
              @foreach($lesson->cos as $key => $co)
              <div class="card accordion-item">
                <h2 class="accordion-header" id="heading{{ $co->lesson_plan_cos_id }}">
                  <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordion{{ $co->lesson_plan_cos_id }}" aria-expanded="false" aria-controls="accordion{{ $co->lesson_plan_cos_id }}">    
                    <span>{{ $co->name }}
                      @if(!empty($co->blooms_levels) && $co->blooms_levels->isNotEmpty())
                        - {{ $co->blooms_levels->pluck('name')->implode(', ') }}
                      @endif
                    </span>
                  </button>
                </h2>

                <div
                  id="accordion{{ $co->lesson_plan_cos_id }}"
                  class="accordion-collapse collapse"
                  data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="col-md-12 mb-3">
                        <small class="text-muted">DESCRIPTION</small>
                      </div>
                      <div class="col-md-12 mb-3">
                        <small class="text-muted">{{ $co->description }}</small>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>
        @endif
        <!-- CLASS OUTCOMES end -->

        <!-- BLOOMS TAXONOMY LEVELS -->
        @if(!$lesson->blooms_taxonomy_levels->isEmpty())
          <div class="mt-4 mb-4">
            <small class="fw-bold"> BLOOMS TAXONOMY LEVELS</small>
          </div>
          <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
            @foreach($lesson->blooms_taxonomy_levels as $btl)
              <span class="badge rounded-pill bg-label-secondary text-black">
                {{ $btl->blooms_taxonomy_level_name }}
              </span>
            @endforeach
          </div>
        @endif

        <!-- BLOOMS TAXONOMY LEVELS end -->

        <!-- Units start -->
        @if(!empty($lesson->units) && $lesson->units->count() > 0)
          <div class="mt-2 mb-3">
            <small class="fw-bold">UNITS</small>
          </div>

          <div class="col-md mb-4">
            <div class="accordion mt-3" id="accordionExample">
                @foreach($lesson->units as $unit)
                    <div class="card accordion-item">
                        <h2 class="accordion-header" id="heading{{ $loop->index }}">
                            <button
                                type="button"
                                class="accordion-button collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#accordion{{ $loop->index }}"
                                aria-expanded="false"
                                aria-controls="accordion{{ $loop->index }}">
                                <span>{{ $unit->unit_title }}</span>
                            </button>
                        </h2>
                        <div id="accordion{{ $loop->index }}" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
                                    @foreach($unit->blooms_taxonomy_levels as $btl)
                                        <span class="badge rounded-pill bg-label-secondary text-black">
                                            {{ $btl->blooms_taxonomy_level_name }}
                                        </span>
                                    @endforeach
                                </div>
                                <div class="col-md-12 mb-3">
                                    <small class="text-muted">DESCRIPTION</small>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <small class="text-muted">{{ $unit->unit_learning_outcome }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
          </div>
        @endif

        <!-- Units end -->

        @if(!$assesment->isEmpty())
          <div class="mt-2 mb-4">
            <small> ASSIGNMENTS</small>
          </div>

          <div class="row">
            @foreach($assesment as $val)
              <div class="col-md-4 col-sm-12 mb-4">
                <div class="border-1 card shadow-none">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                          <span class="badge btn bg-label-info mb-2">{{ $val->validity_type == 'd' ? $val->validity. ' Days' : $val->validity. ' Hours' }}</span>
                        </div>
                        <h6 class="card-title">{{$val->name}}</h6>
                        <span class="text-black"><i class="ti ti-book mb-1 text-primary"></i> {{$val->total_marks}} marks</span>
                        <div class="mt-2 d-flex gap-2 align-items-center">
                          <a href="{{ route('myexams.questionPaperTemplate',[$val->examination_id,'woa']) }}" class="btn btn-label-primary flex-fill w-100"><i class="ti ti-eye"></i> 
                            <small>{{ __('adminstaticword.Detail') }}</small>
                          </a>
                          <span class="badge btn-icon btn-secondary flex-fill w-100">
                            <small>Results</small>
                          </span>
                        </div>
                    </div>
                </div>
              </div>
            @endforeach
          </div>
        @endif

        @if(!$PopQuiz->isEmpty())
          <!-- POP Quiz Start -->
          <div class="">
            <small>POP QUIZZES</small>
          </div>

          <div class="row mt-2">
            @foreach($PopQuiz as $quiz)
              <div class="col-md-4 col-sm-12 mb-2">
                <div class="card shadow-none border">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">
                      @php $duration_type = ""; @endphp
                      @if($quiz->validity_type == "m")
                        @php $duration_type = "Min(s)"; @endphp
                      @elseif($quiz->validity_type == "d")
                        @php $duration_type = "Day(s)"; @endphp
                      @elseif($quiz->validity_type == "h")
                        @php $duration_type = "Hours(s)"; @endphp
                      @endif
                      {{ $quiz->validity != null ? $quiz->validity : 0 }} {{$duration_type}}
                    </span>
                    </div>
                    <h6 class="card-title">{{ $quiz->name}}</h6>
                    <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> {{ $quiz->total_questions }} questions</span>
                    <div class="mt-2 d-flex gap-2 align-items-center">
                      <a href="{{ route('myexams.questionPaperTemplate',[$quiz->examination_id,'woa']) }}" class="btn btn-label-primary flex-fill w-100"><i class="ti ti-eye"></i> 
                        <small>{{ __('adminstaticword.Detail') }}</small>
                      </a>
                      {{-- <a href="{{route('teacher.myclass.lesson_plan.startQuiz', [ 'examination_id' => $quiz->examination_id])}}" class="btn btn-primary w-100 flex-fill lesson_quiz">Start</a>--}} 
                      @if($quiz->start_time == null)
                        <a href="javascript:void(0);" class="btn btn-primary w-100 flex-fill lesson_quiz" data-redirect-url="{{route('teacher.myclass.lesson_plan.startQuiz', [ 'examination_id' => $quiz->examination_id, $routine_id])}}">Start</a>
                      @else
                        <a href="{{ route('teacher.routine.post_quiz_review', ['routine_lesson_plan_session_id' => $session->routine_lesson_plan_session_id,'examination_lesson_plan_id' => $quiz->examination_lesson_plan_id]) }}" class="btn btn-primary flex-fill w-100">
                          <small>View Response</small>
                        </a>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
          <!-- POP Quiz end -->
        @endif

        {{-- <div class="row">
          <div class="col-md-4 col-sm-12 mb-4">
            <div class="border-1 card shadow-none">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <span class="badge btn bg-label-info mb-2">2 mins</span>
                    </div>
                    <h6 class="card-title">Quiz Title A</h6>
                    <span class="text-black mb-1"><i class="ti ti-book mb-1 text-primary"></i> 5 questions</span>
                    <div class="mt-2 d-flex gap-2 align-items-center">
                      <a href="javascript:void(0)" aria-controls="offcanvasEnd" data-action="{{ route('teacher.lesson_plan.add_lesson_modal_view', ['routine_id' => $routine_id]) }}" class="btn btn-label-primary flex-fill w-100 side_modal_open"><i class="ti ti-eye"></i> 
                        <small>Details</small>
                      </a>
                      <a href="javascript:void(0)" class="btn btn-primary w-100 flex-fill my_class_first_modal" data-action="{{route('teacher.myclass.lesson_plan.end_quiz', ['routine_id' => $routine_id])}}" data-title="Revision Quiz for Thermodynamics & Kinetic Energy">1:59</a>
                    </div>
                </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-12 mb-4">
            <div class="border-1 card shadow-none">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <span class="badge btn bg-label-info mb-2">2 mins</span>
                    </div>
                    <h6 class="card-title">Quiz Title B</h6>
                    <span class="text-black mb-1"><i class="ti ti-book mb-1 text-primary"></i> 5 questions</span>
                    <div class="mt-2 d-flex gap-2 align-items-center">
                      <a href="javascript:void(0)" aria-controls="offcanvasEnd" data-action="{{ route('teacher.lesson_plan.add_lesson_modal_view', ['routine_id' => $routine_id]) }}" class="btn btn-label-primary flex-fill w-100 side_modal_open"><i class="ti ti-eye"></i> 
                        <small>Details</small>
                      </a>
                      <a href="javascript:void(0)" class="btn btn-primary flex-fill w-100 waves-effect waves-light">Start</a>
                    </div>
                </div>
            </div>
          </div>

          <div class="col-md-4 col-sm-12 mb-4">
            <div class="border-1 card shadow-none">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <span class="badge btn bg-label-info mb-2">2 days</span>
                    </div>
                    <h6 class="card-title"> Quiz Title C</h6>
                    <span class="text-black mb-1"><i class="ti ti-book mb-1 text-primary"></i> 5 questions</span>
                    <div class="mt-3 d-flex">
                      <a href="{{ route('teacher.myclass.lesson_plan.view_quiz_review', ['routine_id' => $routine_id]) }}" class="btn btn-label-primary btn-sm w-100 waves-effect waves-light me-1"> <i class="ti ti-eye mb-1"></i> View Response</a>
                    </div>
                </div>
            </div>
          </div>
        </div> --}}
      @endforeach
    </div>
  </div>
@endif

@endsection

@section('scripts')
<script>
  var markCompleteUrl = "{{ route('teacher.myclass.lesson_plan.mark_complete', ['routine_id' => $routine_id]) }}";
      allocateassignmentUrl = "{{ route('teacher.myclass.lesson_plan.allocate_assignment', ['routine_id' => $routine_id]) }}";
      

      
</script>
<script src='{{asset(theme."assets/page/teacher/myclass_lesson_plan_live.js")}}'></script>
@endsection