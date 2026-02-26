@extends(view_student.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')
@php
use Carbon\Carbon;
@endphp

<div class="d-flex justify-content-between align-items-center">
  <div class="row">
    <div class="d-flex justify-content-between">
      <h4>
        <a href="{{ route('student.myclass.completed.index') }}">
          <i class="ti ti-arrow-left text-black"></i>
        </a>  
        {{ \Carbon\Carbon::parse($routine_details->date)->format('d M, Y') }} at 
        {{ \Carbon\Carbon::parse($routine_details->start_time)->format('h:i A') }}
      </h4>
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
    </div>
  </div>
  <div>
    @if($session->is_leaderboard_publish == 'y')
      @if(permissionCheck(['student_view_leaderboard','All Permission'])) 
        <a href="{{ route('student.routine.view_leaderboard', ['course_id' => $course_id, 'tlpcs_id' => $teacher_lesson_plan_course_session_id]) }}" class="btn bg-label-primary">

          <img src="{{ asset('images/default/G2.svg') }}" class="img-fluid">
            View Leaderboard
        </a>
      @endif
    @endif
  </div>
</div>
<div class="card">
  <div class="card-body">
    @foreach($lesson_plans as $lesson)
      <div class="d-flex justify-content-between">
        <b><h5 class="mb-0">{{ $lesson->module_title }}</h5></b>
      </div>
      <div class="mb-2 mt-2">
        <small class="fw-bold"> LEARNING OUTCOME</small>
      </div>
      <div class="mb-2">
        <p>{{ $lesson->learning_outcome }}</p>
      </div>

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

      @if(!$PopQuiz->isEmpty())
        <div class="mb-2">
          <small>POP QUIZZES</small>
        </div>

        <div class="row mt-2">
          @foreach($PopQuiz as $val)

            @php
            $exam_status = getLessonPlanexaminationStateForStudent($val->examination_id, $val->examination_lesson_plan_id);
            //dd($exam_status);
            @endphp

            <div class="col-md-4 col-sm-12 mb-2">
              <div class="border-1 card shadow-none">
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
                          {{ $val->validity != null ? $val->validity : 0 }} {{$duration_type}}
                        </span>
                      </div>
                      <h6 class="card-title">{{$val->name}}</h6>
                      <span class="text-black"><i class="ti ti-book mb-1 text-primary"></i> {{$val->total_questions}} questions</span>
                      <div class="mt-2 gap-2 align-items-center d-flex">




                      
                        @if($exam_status->exam_scheduled_status == 'yet_to_start')
                        <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.preprocessing", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                          {{ csrf_field() }}
                          <button type="submit" name="processed_examination" class="btn btn-sm me-1 btn-label-primary">{{ __('Start') }}</button>
                        </form>
                        @elseif($exam_status->exam_scheduled_status == 'resume_exam')
                        <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.resume_exam", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                          {{ csrf_field() }}
                          <button type="submit" name="processed_examination" class="btn btn-sm me-1 btn-label-primary">{{ __('Resume Exam') }}</button>
                        </form>
                        @elseif($exam_status->exam_scheduled_status == 'expired')
                        <button type="button" name="processed_examination" class="btn btn-sm me-1 btn-label-danger flex-fill w-100">{{ __('Expired') }}</button>
                        @elseif($exam_status->exam_scheduled_status == 'upcoming')
                        <button type="button" name="processed_examination" class="btn btn-sm me-1 btn-label-info flex-fill w-100 ">{{ __('Upcoming') }}</button>
                        @elseif($exam_status->exam_scheduled_status == 'completed')
                          @if ($exam_status->result_publish_type == 'i' || $exam_status->result_process_status == 'c')
                            @if ($exam_status->exam_review_by_student == 'y')
                              <a href="{{ route("myexams.view_exam_paper", $exam_status->assign_exam_student_id) }}" class="btn btn-sm me-1 btn-label-success w-100" title="{{ __('View Solution') }}">
                                <i class="fa fa-id-card-o"></i> {{ __('View Exam Paper') }}
                              </a>
                            @endif
                            <a href="{{ route("myexams.result", $exam_status->assign_exam_student_id) }}" class="btn btn-sm me-1 btn-label-success w-100" title="{{ __('Show Result') }}">
                              <i class="fa fa-id-card-o"></i> {{ __('Show Result') }}
                            </a>
                            {{-- <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.reattempt_exam", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id]) }}">
                              {{ csrf_field() }}
                              <button type="submit" name="processed_examination" class="btn btn-sm me-1 btn-label-primary">{{ __('Reattempt Exam') }}</button>
                            </form> --}}
                          @else
                          <button type="button" class="btn btn-sm me-1 btn-label-warning flex-fill w-100">{{ __('Result Not Yet Published') }}</button>
                          @endif
                        @else
                          <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.preprocessing", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                            {{ csrf_field() }}
                            <button type="submit" name="processed_examination" class="btn btn-primary flex-fill w-100">{{ __('Start') }}</button>
                          </form>
                        @endif
                        
                        
                        {{--<form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ route('myexams.preprocessing', ['slug' => str_slug($val->name), 'id' => $val->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                          @csrf
                          <div class="text-right mt-0">
                            
                            <button type="submit" name="processed_examination" class="btn btn-primary flex-fill w-100">
                              Start
                            </button>

                          </div>
                        </form>--}}


                      </div>
                  </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif

    @if($session->partial_status == 'c')
      @if(!$assesment->isEmpty())
        <div class="mb-2">
          <small> ASSIGNMENTS</small>
        </div>

        <div class="row">
          @foreach($assesment as $val)

            @php
            $exam_status = getLessonPlanexaminationStateForStudent($val->examination_id, $val->examination_lesson_plan_id);
            //dd($exam_status);
            @endphp
         
            <div class="col-md-4 col-sm-12 mb-2">
              <div class="border-1 card shadow-none">
                  <div class="card-body">
                      <div class="d-flex justify-content-between">
                        <span class="badge btn bg-label-info mb-2">{{ $val->validity_type == 'd' ? $val->validity. ' Days' : $val->validity. ' Hours' }}</span>
                      </div>
                      <h6 class="card-title">{{$val->name}}</h6>
                      <span class="text-black"><i class="ti ti-book mb-1 text-primary"></i> {{$val->total_marks}} marks</span>
                      <div class="mt-2 gap-2 align-items-center d-flex">




                       
                        @if($exam_status->exam_scheduled_status == 'yet_to_start')
                        <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.preprocessing", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                          {{ csrf_field() }}
                          <button type="submit" name="processed_examination" class="btn btn-sm me-1 btn-primary w-100">{{ __('Upload') }}</button>
                        </form>
                        @elseif($exam_status->exam_scheduled_status == 'resume_exam')
                        <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.resume_exam", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                          {{ csrf_field() }}
                          <button type="submit" name="processed_examination" class="btn btn-sm me-1 btn-label-primary">{{ __('Resume Exam') }}</button>
                        </form>
                        @elseif($exam_status->exam_scheduled_status == 'expired')
                        <button type="button" name="processed_examination" class="btn btn-sm me-1 btn-label-danger flex-fill w-100">{{ __('Expired') }}</button>
                        @elseif($exam_status->exam_scheduled_status == 'upcoming')
                        <button type="button" name="processed_examination" class="btn btn-sm me-1 btn-label-info flex-fill w-100 ">{{ __('Upcoming') }}</button>
                        @elseif($exam_status->exam_scheduled_status == 'completed')
                          @if ($exam_status->result_publish_type == 'i' || $exam_status->result_process_status == 'c')
                            @if ($exam_status->exam_review_by_student == 'y')
                              <a href="{{ route("myexams.view_exam_paper", $exam_status->assign_exam_student_id) }}" class="btn btn-sm me-1 btn-label-success w-100" title="{{ __('View Solution') }}">
                                <i class="fa fa-id-card-o"></i> {{ __('View Exam Paper') }}
                              </a>
                            @endif
                            <a href="{{ route("myexams.result", $exam_status->assign_exam_student_id) }}" class="btn btn-sm me-1 btn-label-success w-100" title="{{ __('Show Result') }}">
                              <i class="fa fa-id-card-o"></i> {{ __('Show Result') }}
                            </a>
                            {{-- <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.reattempt_exam", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id]) }}">
                              {{ csrf_field() }}
                              <button type="submit" name="processed_examination" class="btn btn-sm me-1 btn-label-primary">{{ __('Reattempt Exam') }}</button>
                            </form> --}}
                          @else
                          <button type="button" class="btn btn-sm me-1 btn-label-warning flex-fill w-100">{{ __('Result Not Yet Published') }}</button>
                          @endif
                        @else
                          <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.preprocessing", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                            {{ csrf_field() }}
                            <button type="submit" name="processed_examination" class="btn btn-primary flex-fill w-100">{{ __('Upload') }}</button>
                          </form>
                        @endif
                        
                        
                        {{--<form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ route('myexams.preprocessing', ['slug' => str_slug($val->name), 'id' => $val->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                          @csrf
                          <div class="text-right mt-0">
                            
                            <button type="submit" name="processed_examination" class="btn btn-primary flex-fill w-100">
                              Start
                            </button>

                          </div>
                        </form>--}}


                      </div>
                  </div>
              </div>
            </div>
          @endforeach
        </div> 
      @endif  
    @endif
    @endforeach
  </div>
</div>
@endsection
@section('scripts')   
@endsection