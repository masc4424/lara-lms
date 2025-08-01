@extends(view_student.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Exam Enrollment</a>
</li>
@endsection
@section('title',  'Review Exam Enrollment')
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
@if ($errors->any())
  <div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
  </div>
@endif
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
@php
$firstCourse = $selectedCourses->first();
$firstBacklogCourse = $selectedBacklogCourses->first();
@endphp
    <div class="d-flex justify-content-between gap-1 mb-3">
      <div class="d-flex">
        <a href="{{route('student.exam-enrollment.index')}}">
          <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow">
        </a>
        <h4 class="card-header">Review Exam Enrollment</h4>
      </div>
      @if($is_enrollment_finalise == 'n' && \Carbon\Carbon::parse($application_end_date)->isFuture())
        {{-- @if ($firstCourse && $firstCourse->is_approved == 'n') --}}
        <div class="float-end">
          <a href="{{ route('student.exam-enrollment.new_enrollment', ['examination_schedule_id' => $examination_schedule_id]) }}"
            class="btn btn-primary @if ($firstCourse && $firstCourse->is_approved == 'y') disabled @endif"
            @if ($firstCourse && $firstCourse->is_approved == 'y') onclick="return false;" @endif>            
            <i class="ti ti-plus me-1"></i>Add More Courses
          </a>
        </div>
        {{-- @endif --}}
      @endif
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
                  <div class="row justify-content-center1">                
                    @foreach($selectedCourses as $selectedCourse)
                        <div class="col-md-12 mb-2">
                          <div class="card">
                            <div class="card-body">
                              <div class="row">
                                <div class="col-md-4">
                                  <small class="text-secondary">Course Name</small>
                                  <div>
                                      <h6 class="mb-0">{{ $selectedCourse->course_name ?? 'N/A' }}</h6>
                                  </div>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-secondary">Course Code</small>
                                    <div>
                                        <h6>{{ $selectedCourse->course_code }}</h6>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                  <button class="btn btn-primary" disabled>Selected</button>
                                  @if($is_enrollment_finalise == 'n' && \Carbon\Carbon::parse($application_end_date)->isFuture())
                                    @if ($firstCourse && $firstCourse->is_approved == 'n')
                                    <a href="javascript:void(0);" class="btn-sm btn-icon text-danger delete-course-btn" data-application-id="{{ $selectedCourse->examination_schedule_applicnt_course_id }}">
                                        <i class="ti ti-trash"></i>
                                      </a>
                                    @endif
                                  @endif
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                    @endforeach
                  </div>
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
  @if($selectedBacklogCourses->count() > 0)
    <div class="row g-2 mb-2">
      <div class="col">
        <div class="accordion" id="accordionExample">
          <div class="card accordion-item">
            <h6 class="accordion-header" id="headingTwo">
              <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo1" aria-expanded="true" aria-controls="accordionTwo1">
                <div>
                  <div>
                      <h5 id="accordionHeaderText">Selected Backlog Courses ({{ $selectedBacklogCourses->count() }})</h5>
                  </div>
                </div>
              </button>
            </h6>
            <div id="accordionTwo1" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                <div class="row justify-content-center1">                
                  @if($selectedBacklogCourses->count() > 0)
                    <div class="row justify-content-center1">                
                      @foreach($selectedBacklogCourses as $selectedBacklogCourse)
                          <div class="col-md-12 mb-2">
                            <div class="card">
                              <div class="card-body">
                                <div class="row">
                                  <div class="col-md-4">
                                    <small class="text-secondary">Course Name</small>
                                    <div>
                                        <h6 class="mb-0">{{ $selectedBacklogCourse->course_name ?? 'N/A' }}</h6>
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                      <small class="text-secondary">Course Code</small>
                                      <div>
                                          <h6>{{ $selectedBacklogCourse->course_code }}</h6>
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                    <button class="btn btn-primary" disabled>Selected</button>
                                    @if($is_enrollment_finalise == 'n' && \Carbon\Carbon::parse($application_end_date)->isFuture())
                                      @if ($firstBacklogCourse && $firstBacklogCourse->is_approved == 'n')
                                      <a href="javascript:void(0);" class="btn-sm btn-icon text-danger delete-course-btn" data-application-id="{{ $selectedBacklogCourse->examination_schedule_applicnt_course_id }}">
                                          <i class="ti ti-trash"></i>
                                        </a>
                                      @endif
                                    @endif
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                      @endforeach
                    </div>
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
  @endif
    {{-- @if($selectedCourses->count() > 0)
        <div class="alert alert-info">
            <i class="ti ti-info-circle me-2"></i>
            <strong>Important:</strong> Once you click "Submit Application", your course selection will be finalized and submitted for approval. Make sure you have selected all the courses you want to enroll for.
        </div>
    @endif --}}
    @if($is_enrollment_finalise == 'n' && \Carbon\Carbon::parse($application_end_date)->isFuture())
      @if (($firstCourse && $firstCourse->is_approved == 'n') || ($firstBacklogCourse && $firstBacklogCourse->is_approved == 'n'))
        <div class="d-flex float-end mt-2">
          @if($selectedCourses->count() > 0)
              <button type="submit"  class="btn btn-primary">
                  Submit Final Application
              </button>
          @else
              <button type="button"  class="btn btn-primary" disabled>
                Submit Final Application
              </button>
          @endif
        </div>
      @endif
    @endif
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