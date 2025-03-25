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
        <a href="{{ route('student.myclass.scheduled.index') }}">
          <i class="ti ti-arrow-left text-black"></i>
        </a>  
        {{ \Carbon\Carbon::parse($routine_details->date)->format('d M, Y') }} at 
        {{ \Carbon\Carbon::parse($routine_details->start_time)->format('h:i A') }}
      </h5>
    </div>
    <div class="d-flex justify-content-between">
      <h6 class="mx-4 mt-xl-n3 text-muted">
        {{ $routine_details->class_name }} &bull; 
        {{ $routine_details->mode }} 
      </h6>
    </div>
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
    @endforeach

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
    </div>
  </div>
</div>
@endsection