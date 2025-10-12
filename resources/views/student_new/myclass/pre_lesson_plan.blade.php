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
      <div id="rev_counter"  data-end-time="{{ \Carbon\Carbon::parse($routine_details->date . ' ' . $routine_details->end_time)->format('Y-m-d H:i:s') }}"></div>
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
    @endforeach
  </div>
</div>
@endsection
@section('scripts') 
<script src='{{asset(theme."assets/page/student/stu_reverse_count.js?v=".time())}}'></script>  
@endsection