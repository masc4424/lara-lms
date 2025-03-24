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
      <h5>
        <a href="{{ route('student.myclass.completed.index') }}">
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
  <!-- <div>
    <button class="btn bg-label-primary">Change Comment</button>
    <button class="btn btn-success ms-2">Mark as Complete</button>
  </div> -->
</div>
<div class="card">
  <div class="card-body">
    @foreach($lesson_plans as $lesson)
      <div class="d-flex justify-content-between">
        <b><h5 class="mb-0">{{ $lesson->module_title }}</h5></b>
      </div>
      <div class="mt-2 mb-4">
        <small class="fw-bold"> LEARNING OUTCOME</small>
      </div>
      <div class="mb-4">
        <p>{{ $lesson->learning_outcome }}</p>
      </div>

      <div class="mt-2 mb-4">
        <small> POP QUIZZES</small>
      </div>

      <div class="row">
        <div class="col-md-4 col-sm-12 mb-4">
          <div class="border-1 card shadow-none">
              <div class="card-body">
                  <div class="d-flex justify-content-between">
                      <span class="badge btn bg-label-info mb-2">2 mins</span>
                  </div>
                  <h6 class="card-title">Quiz Title A</h6>
                  <span class="text-black mb-1"><i class="ti ti-book mb-1 text-primary"></i> 5 questions</span>
                  <div class="mt-2 d-flex gap-2 align-items-center">
                    <a href="" class="btn btn-label-primary flex-fill w-100">
                      <small>View Results</small>
                    </a>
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
                  <h6 class="card-title">Quiz Title A</h6>
                  <span class="text-black mb-1"><i class="ti ti-book mb-1 text-primary"></i> 5 questions</span>
                  <div class="mt-2 d-flex gap-2 align-items-center">
                    <a href="" class="btn btn-label-primary flex-fill w-100">
                      <small>View Results</small>
                    </a>
                  </div>
              </div>
          </div>
        </div>
      </div>

      <div class="mt-2 mb-4">
        <small> ASSIGNMENTS</small>
      </div>

      <div class="row">
        <div class="col-md-4 col-sm-12 mb-4">
          <div class="border-1 card shadow-none">
              <div class="card-body">
                  <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">2 days</span>
                  </div>
                  <h6 class="card-title">Assignment Title</h6>
                  <span class="text-black"><i class="ti ti-book mb-1 text-primary"></i> 30 marks</span>
                  <div class="mt-2 d-flex gap-2 align-items-center">
                    <a href="" class="btn btn-primary flex-fill w-100">
                      <small>Upload</small>
                    </a>
                  </div>
              </div>
          </div>
        </div>
      </div>

      
    @endforeach
  </div>
</div>
@endsection
@section('scripts')   
@endsection