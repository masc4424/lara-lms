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
        <span class="text-primary">
          <b>{{ $routine_details->section_count }} Sections</b>
        </span>
      </h6>
    </div>
  </div>
  <div>
    <a href="{{route('student.routine.view_leaderboard')}}" class="btn bg-label-primary">
      <img src="{{ asset('images/default/G2.svg') }}" class="img-fluid">
        View Leaderboard
    </a>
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

      @if(!$PopQuiz->isEmpty())
        <div class="mb-2">
          <small>POP QUIZZES</small>
        </div>

        <div class="row mt-2">
          @foreach($PopQuiz as $quiz)
            <div class="col-md-4 col-sm-12 mb-4">
              <div class="card shadow-none border">
                <div class="card-body">
                  <div class="d-flex justify-content-between">

                    @php $duration_type = ""; @endphp
                    @if($quiz->validity_type == "m")
                      @php $duration_type = "Min(s)"; @endphp
                    @elseif($quiz->validity_type == "d")
                      @php $duration_type = "Day(s)"; @endphp
                    @elseif($quiz->validity_type == "h")
                      @php $duration_type = "Hours(s)"; @endphp
                    @endif
                    </span>

                    <span class="badge btn bg-label-info mb-2">{{ $quiz->validity != null ? $quiz->validity : 0 }} {{$duration_type}}</span>
                  </div>
                  <h6 class="card-title">{{ $quiz->name}}</h6>
                  <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> {{ $quiz->total_questions }} questions</span>
                  <div class="mt-2 d-flex gap-2 align-items-center">
                    <a href="" class="btn btn-label-primary flex-fill w-100">
                      <small>View Results</small>
                    </a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @endif

      @if(!$assesment->isEmpty())
        <div class="mb-2">
          <small> ASSIGNMENTS</small>
        </div>

        <div class="row">
          @foreach($assesment as $val)
         
            <div class="col-md-4 col-sm-12 mb-2">
              <div class="border-1 card shadow-none">
                  <div class="card-body">
                      <div class="d-flex justify-content-between">
                        <span class="badge btn bg-label-info mb-2">{{ $val->validity_type == 'd' ? $val->validity. ' Days' : $val->validity. ' Hours' }}</span>
                      </div>
                      <h6 class="card-title">{{$val->name}}</h6>
                      <span class="text-black"><i class="ti ti-book mb-1 text-primary"></i> {{$val->total_marks}} marks</span>
                      <div class="mt-2 gap-2 align-items-center">
                        <form class="pre-process-examination" name="pre_process_examination" method="post" action="{{ route('myexams.preprocessing', ['slug' => str_slug($val->name), 'id' => $val->examination_id,'custom_param' => $val->examination_lesson_plan_id]) }}">
                          @csrf
                          <div class="text-right mt-0">
                            <button type="submit" name="processed_examination" class="btn btn-primary flex-fill w-100">
                              Start
                            </button>
                          </div>
                        </form>
                      </div>
                  </div>
              </div>
            </div>
          @endforeach
        </div> 
      @endif  
    @endforeach
  </div>
</div>
@endsection
@section('scripts')   
@endsection