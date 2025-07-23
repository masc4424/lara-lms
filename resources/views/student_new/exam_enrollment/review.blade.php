@extends(view_student.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Exam Enrollment</a>
</li>
@endsection
@section('title',  'New Exam Enrollment')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('body')
<div class="row">
  <div class="col-12">
      <div class="d-flex gap-1 justify-content-start mb-3">
            <a href="{{ session('back_url', route('exam-enrollment.index')) }}">
              <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow">
            </a>
        <h4 class="card-header">New Exam Enrollment</h4>
      </div>
  </div>
</div>
{{-- <div class="row g-2 mb-2">
  <div class="card">
    <div class="card-body">
      @php
        $firstCourse = $selectedCourses->first();
      @endphp

      @if($firstCourse)
        <div class="row">
          <div class="col-md-3">
            <span class="text-secondary">Exam Type</span>
            <span>{{$firstCourse->exam_type}}</span>
          </div>
          <div class="col-md-3">
            <span class="text-secondary">Term</span>
            <span>{{$firstCourse->term}}</span>
          </div>
          <div class="col-md-3">
            <span class="text-secondary">Start Date</span>
            <span>{{$firstCourse->start_date}}</span>
          </div>
          <div class="col-md-3">
            <span class="text-secondary">End Date</span>
            <span>{{$firstCourse->end_date}}</span>
          </div>
        </div>
      @endif

    </div>
  </div>
</div> --}}
<form method="POST" action="{{ route('student.exam-enrollment.final_submit') }}">
  @csrf
  <input type="hidden" name="examination_schedule_id" value="{{ $examination_schedule_id }}">
  
  <div class="row g-2 mb-2">
    <div class="col">
      <div class="accordion" id="accordionExample">
        <div class="card accordion-item">
          <h6 class="accordion-header" id="headingTwo">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
              <div>
                <div>
                    <h5 id="accordionHeaderText">Selected Courses ({{ $selectedCourses->count() }})</h5>
                </div>
              </div>
            </button>
          </h6>
          <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
            <div class="accordion-body">
                <div class="row justify-content-center1">                
                  @if($selectedCourses->count() > 0)
                    {{-- <div class="row"> --}}
                      @foreach($selectedCourses as $selectedCourse)
                          <div class="col-md-12 mb-2">
                              <div class="card border">
                                  <div class="card-body py-2">
                                      <div class="row align-items-center">
                                          <div class="col-md-4">
                                              <small class="text-secondary">Course Name</small>
                                              <div>
                                                  <h6 class="mb-0">{{ $selectedCourse->course_name ?? 'N/A' }}</h6>
                                              </div>
                                          </div>
                                          <div class="col-md-4">
                                              <small class="text-secondary">Course Code</small>
                                              <div>
                                                  <h6 class="mb-0">{{ $selectedCourse->course_code ?? 'N/A' }}</h6>
                                              </div>
                                          </div>
                                          <div class="col-md-4">
                                              <span class="badge bg-success">Selected</span>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      @endforeach
                    {{-- </div> --}}
                  @else
                      <div class="text-center py-4">
                          <i class="ti ti-book-off text-muted" style="font-size: 3rem;"></i>
                          <h5 class="text-muted mt-2">No courses selected</h5>
                          <p class="text-muted">Please go back and select courses for your examination.</p>
                      </div>
                  @endif
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  {{-- @if($selectedCourses->count() > 0)
      <div class="alert alert-info">
          <i class="ti ti-info-circle me-2"></i>
          <strong>Important:</strong> Once you click "Submit Application", your course selection will be finalized and submitted for approval. Make sure you have selected all the courses you want to enroll for.
      </div>
  @endif --}}
  
  <div class="d-flex justify-content-between mt-3">
      {{-- <a href="{{ route('student.exam-enrollment.new_enrollment', ['examination_schedule_id' => $examination_schedule_id]) }}" 
         class="btn btn-outline-secondary">
          <i class="ti ti-arrow-left me-1"></i>
          Back to Course Selection
      </a> --}}
      
      @if($selectedCourses->count() > 0)
          <button type="submit"  class="btn btn-primary" onclick="return confirm('Are you sure you want to submit your application? This action cannot be undone.')">
              Submit Final Application
          </button>
      @else
          <button type="button"  class="btn btn-primary" disabled>
            Submit Final Application
          </button>
      @endif
  </div>
</form>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student/exam_enrollment.js?v=".RELEASE_VERSION)}}'></script>
@endsection