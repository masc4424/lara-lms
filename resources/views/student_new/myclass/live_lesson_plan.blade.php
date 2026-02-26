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
        <a href="{{ route('student.myclass.scheduled.index') }}">
          <i class="ti ti-arrow-left text-black"></i>
        </a>  
        {{ \Carbon\Carbon::parse($routine_details->date)->format('d M, Y') }} at 
        {{ \Carbon\Carbon::parse($routine_details->start_time)->format('h:i A') }}
      </h4>
    </div>
    <div class="d-flex justify-content-between">
      <h6 class="mx-4 mt-xl-n3 text-muted">
        {{ $routine_details->class_name }} &bull; 
        {{ $routine_details->mode }} 
      </h6>
    </div>
  </div>
  <div>
    <span class="badge bg-label-primary">
      <div id="rev_counter" data-end-time="{{ \Carbon\Carbon::parse($routine_details->end_time)->format('Y-m-d H:i:s') }}"></div>
    </span>
  </div>
</div>
<div class="card">
  <div class="card-body">
    @foreach($lesson_plans as $lesson)
      <div class="d-flex justify-content-between">
        <b><h5 class="mb-0">{{ $lesson->module_title }}</h5></b>
      </div>
      <div class="mt-2 mb-2">
        <small> LEARNING OUTCOME</small>
      </div>
      <div class="mb-4">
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
    @endforeach

    {{--
      <div class="mt-1 mb-1">
        <small>POP QUIZZES</small>
      </div>
      
      <div class="row">
        <div class="col-md-4 col-sm-12">
          <div class="border-1 card shadow-none">
              <div class="card-body">
                  <div class="d-flex">
                    <img src="{{ asset('images/default/fi_191.jpg') }}" alt="" class="img-fluid mb-2">
                  </div>
                  <small class="">You can attempt pop quizzes only from your mobile.</small>
              </div>
          </div>
        </div>
      </div> --}}
    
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
                    @if($exam_status->exam_scheduled_status == 'resume_exam' || $exam_status->exam_scheduled_status == 'yet_to_start')
                      <span class="badge btn bg-label-primary mb-2">
                      <div class="quiz-countdown" 
                          data-quiz-id="{{ $val->examination_id }}" 
                          data-end-time="{{ $val->end_time ? \Carbon\Carbon::parse($val->end_time)->timezone(config('app.timezone'))->format('Y-m-d H:i:s') : '' }}">
                      </div>
                      </span>
                    @endif
                  </div>
                  <h6 class="card-title">{{$val->name}}</h6>
                  <span class="text-black"><i class="ti ti-book mb-1 text-primary"></i> {{$val->total_questions}} questions</span>
                  <div class="mt-2 gap-2 align-items-center d-flex">                  
                    @if($exam_status->exam_scheduled_status == 'yet_to_start')
                    <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.preprocessing", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                      {{ csrf_field() }}
                      <button type="submit" name="processed_examination" class="btn me-1 mt -2 btn-primary mt-2 w-100">{{ __('Start') }}</button>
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
                      @else
                      <button type="button" class="btn btn-sm me-1 btn-label-warning flex-fill w-100">{{ __('Result Not Yet Published') }}</button>
                      @endif
                    @else
                      <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.preprocessing", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                        {{ csrf_field() }}
                        <button type="submit" name="processed_examination" class="btn btn-primary flex-fill w-100">{{ __('Start') }}</button>
                      </form>
                    @endif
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
                      <button type="submit" name="processed_examination" class="btn me-1 btn-primary w-100">{{ __('Upload') }}</button>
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
                      @else
                      <button type="button" class="btn btn-sm me-1 btn-label-warning flex-fill w-100">{{ __('Result Not Yet Published') }}</button>
                      @endif
                    @else
                      <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ Route("myexams.preprocessing", ["slug" => str_slug($exam_status->name), "id" => $exam_status->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                        {{ csrf_field() }}
                        <button type="submit" name="processed_examination" class="btn btn-primary flex-fill w-100">{{ __('Upload') }}</button>
                      </form>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div> 
      @endif
    @endif
  </div>
</div>
@endsection
@section('scripts') 
<script src='{{asset(theme."assets/page/student/stu_reverse_count.js?v=".time())}}'></script>  
@endsection