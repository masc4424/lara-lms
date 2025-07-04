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
  <span class="alert-icon alert-icon-lg text-primary me-2">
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

<div class="mb-0">
  <div class="d-flex justify-content-between">
    <h4>
      <a href="{{ route('teacher.routine.post_quiz_review', [$routine_lesson_plan_session_id, $examination_lesson_plan_id]) }}">
        <i class="ti ti-arrow-left text-black"></i>
      </a>  {{ $details['title'] }}
    </h4>
  </div>
  <div class="d-flex justify-content-between mx-4 mt-xl-n2">
    <h6>{{ $details['date'] }} &bull; Student Responses &bull; 
      <span class="text-primary" data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" data-bs-content="<div style='display: flex; gap: 10px;'>{{ implode('</div><div>', explode(',', $details['section_name'])) }}</div>" data-bs-trigger="hover focus">
        <b>{{ $details['section'] }} Sections</b>
      </span>
    </h6>
  </div>
  <div class="container">
    <ul class="nav nav-tabs" id="quizTabs">
      <li class="nav-item">
        <a class="nav-link active" id="attempted_students_tab" data-bs-toggle="tab" href="#attempted_students">Attempted ({{ $details['attempted_students_count'] }})</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" id="not_attempted_students_tab" data-bs-toggle="tab" href="#not_attempted_students">Not attempted ({{ $details['not_attempted_students_count'] }})</a>
      </li>
    </ul>

    <div class="tab-content px-0 bg-transparent">    
      <!-- Attempted Students Tab -->
      <div class="tab-pane fade show active" id="attempted_students">
        <div class="col-md-3 mb-3">
          <input id="search_attempted" class="form-control" placeholder="Search students here">
        </div>
        <div class="row g-3">
          @foreach($attempted_students as $student)
          <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="card text-center py-0">
              <div class="d-flex justify-content-center mt-2 mb-2">
                @if(!empty($student['profile_img']))
                  <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/'.$student['profile_img']) }}" class="avatar rounded-circle img-fluid align-content-center">
                @else
                  <span class="avatar rounded-circle img-fluid bg-label-success align-content-center">{{ strtoupper($student['student_short_name']) }}</span>
                @endif
              </div>
              <p class="fw-semibold mb-1 student_name">{{ $student['user_name'] }}</p>
              <p class="text-muted mb-1">SCORE</p>
              <p class="fw-bold mb-2 text-primary">
                <span class="display-6">{{ $student['obtained_marks'] }}</span><span class="fs-5">/{{ $student['total_marks'] }}</span>
              </p>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      <!-- Not Attempted Students Tab -->
      <div class="tab-pane fade" id="not_attempted_students">
        <div class="col-md-3 mb-3">
          <input id="search_not_attempted" class="form-control" placeholder="Search students here">
        </div>
        <div class="row g-3">
          @foreach($not_attempted_students as $student)
          <div class="col-6 col-md-4 col-lg-2 mb-3">
            <div class="card text-center py-0">
              <div class="d-flex justify-content-center mt-2 mb-2">
                @if(!empty($student['profile_img']))
                  <img src="{{ App\Helpers\ImageHelper::file_get_path('profile_img/'.$student['profile_img']) }}" class="avatar rounded-circle img-fluid align-content-center">
                @else
                  <span class="avatar rounded-circle img-fluid bg-label-success align-content-center">{{ strtoupper($student['student_short_name']) }}</span>
                @endif
              </div>
              <p class="fw-semibold mb-1 student_name">{{ $student['user_name'] }}</p>
              <p class="text-muted mb-1">STATUS</p>
              <p class="fw-bold mb-2 text-warning">
                <span class="fs-3">{{ $student['obtained_marks'] }}</span>
              </p>
            </div>
          </div>
          @endforeach 
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')   
<script src='{{asset(theme."assets/page/teacher/lesson_plan_view_results.js")}}'></script>
@endsection