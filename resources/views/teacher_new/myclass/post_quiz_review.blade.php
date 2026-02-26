@extends(view_teacher.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')
@php
use Carbon\Carbon;
@endphp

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
<div class="container mt-1">
  <div class="d-flex align-items-center justify-content-between">
    <div class="d-flex align-items-center">
      {{-- <a href="{{ route('teacher.routine.completed_lesson_plan', $routine_id)}}" class="me-2 text-dark">
        <i class="ti ti-arrow-left text-black"></i>
      </a> --}}
      <h4 class="mb-0">{{ $quiz_details['title'] }}</h4>
    </div>
    <a href="{{ route('teacher.routine.view_results', [$routine_lesson_plan_session_id, $examination_lesson_plan_id]) }}" class="btn bg-label-primary d-flex align-items-center">
      <img src="{{ asset('images/default/Group_1.svg') }}" class="img-fluid me-1" alt="icon" />
      Student Responses
    </a>
  </div>

  <div class="d-flex align-items-center mb-2">
    @if($quiz_details['is_finished'] == 'y')
      <span class="badge bg-label-success me-2">Finished</span>
    @endif
    <small class="me-2">&bull; {{ $quiz_details['number_student'] }} Students</small>
    <small class="text-primary">&bull; 
      <span class="text-primary" data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" data-bs-content="<div style='display: flex; gap: 10px;'>{{ implode('</div><div>', explode(',', $quiz_details['section_name'])) }}</div>" data-bs-trigger="hover focus">
        <b>{{ $quiz_details['section'] }} Sections</b>
      </span>
    </small>
  </div>

  @foreach($quiz_questions as $question)
    <div class="card mb-4">
      <div class="card-body">
        <h6>{{ $question['question'] }}</h6>
        @foreach($question['option'] as $option)
          @php
            $percentage = $option['option_attemp_percentage'];
            $progressClass = 'bg-primary';
            if ($percentage < 30) {
                $progressClass = 'bg-danger';
            } elseif ($percentage >= 50) {
                $progressClass = 'bg-success';
            }
          @endphp

          <div class="">
            <span class="d-flex justify-content-between">
              <span>{{ $option['option'] }}</span>
              <span class="bg-label-primary p-1">{{ $percentage }}%</span>
            </span>
            <div class="progress mt-2 mb-2">
              <div class="progress-bar {{ $progressClass }}" role="progressbar"
                  style="width: {{ $percentage }}%;"
                  aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  @endforeach
</div>
@endsection
