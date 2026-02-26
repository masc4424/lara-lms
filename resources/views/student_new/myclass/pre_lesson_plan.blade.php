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
    @endforeach
  </div>
</div>
@endsection
@section('scripts') 
<script src='{{asset(theme."assets/page/student/stu_reverse_count.js?v=".time())}}'></script>  
@endsection