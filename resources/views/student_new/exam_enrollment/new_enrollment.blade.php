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
<div class="row">
  <div class="col-12">
      <div class="d-flex gap-1 justify-content-start mb-3">
            <a href="{{ session('back_url', route('student.exam-enrollment.index')) }}">
              <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow">
            </a>
        <h4 class="card-header">New Exam Enrollment</h4>
      </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="card">
    <div class="card-body">
      @php
        $firstCourse = $courses->first();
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
            <span>{{ \Carbon\Carbon::parse($firstCourse->start_date)->format('d-m-Y') }}
            </span>
          </div>
          <div class="col-md-3">
            <span class="text-secondary">End Date</span>
            <span>{{ \Carbon\Carbon::parse($firstCourse->end_date)->format('d-m-Y') }}
            </span>
          </div>
        </div>
      @endif

    </div>
  </div>
</div>
  <div class="row g-2 mb-2">
    <div class="col">
      <div class="accordion" id="accordionExample">
        <div class="card accordion-item">
          <h6 class="accordion-header" id="headingTwo">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
              <div>
                <div>
                  <h5 id="accordionHeaderText">{{ $program_name }}</h5>
                </div>
              </div>
            </button>
          </h6>
          <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
              <div class="accordion-body">
                  <div class="row justify-content-center1">
                    <form method="POST" action="{{ route('student.exam-enrollment.submit') }}">
                      @csrf
                      <input type="hidden" name="examination_schedule_id" value="{{ request()->examination_schedule_id }}">
                      <input type="hidden" name="program_id" value="{{ $current_program_id }}">
                      <input type="hidden" name="university_program_id" value="{{ $courses->first()->university_program_id ?? '' }}">

                      @foreach($courses as $course)
                        <input type="hidden" name="mst_courses_ids[]" value="{{ $course->mst_courses_id }}">
                      @endforeach
                        @foreach($courses as $course)
                          <div class="col-md-12 mb-2">
                            <div class="card">
                              <div class="card-body">
                                  <div class="row">
                                    <div class="col-md-4">
                                      <small class="text-secondary">Course Name</small>
                                      <div>
                                        <h6>{{ $course->course_name }}</h6>
                                      </div>
                                    </div>
                                    <div class="col-md-4">
                                      <small class="text-secondary">Course Code</small>
                                      <div>
                                        <h6>{{ $course->course_code }}</h6>
                                      </div>
                                    </div>
                                  </div>
                              </div>
                            </div>
                          </div>
                        @endforeach
                      {{-- <div class="d-flex justify-content-end mt-3">
                        @php
                          $currentCourseIds = $courses->pluck('mst_courses_id')->toArray();
                          
                          $applicationIds = \App\ExaminationScheduleApplication::where('student_id', Auth::user()->id)
                                            ->where('examination_schedule_id', request()->examination_schedule_id)
                                            ->pluck('examination_schedule_application_id')
                                            ->toArray();
                          
                          $hasAllCurrentCoursesApplied = false;
                          
                          if (!empty($applicationIds)) {
                              $appliedCourseIds = \App\ExaminationScheduleApplicantCourse::whereIn('examination_schedule_application_id', $applicationIds)
                                                  ->pluck('mst_courses_id')
                                                  ->toArray();
                              
                              $hasAllCurrentCoursesApplied = !empty($currentCourseIds) && empty(array_diff($currentCourseIds, $appliedCourseIds));
                          }
                        @endphp
                        
                        @if($hasAllCurrentCoursesApplied)
                          <span class="badge bg-success fs-6 p-3">Application Submitted Successfully!</span>
                        @else
                          <button type="submit" class="btn btn-primary">Apply and Pay Now</button>
                        @endif
                      </div> --}}
                      <div class="d-flex justify-content-end mt-3">
                        @php

                          $application = \App\ExaminationScheduleApplication::where('student_id', Auth::user()->id)
                            ->where('examination_schedule_id',  request()->examination_schedule_id)
                            ->where('program_id', $current_program_id)
                            ->first();
                            $applicationStatus = $application->application_status ?? null;
                            $applicationId = $application->examination_schedule_application_id ?? null;
                        @endphp
                        
                        @if($application)
                          @if($applicationStatus == 'c')
                              <span class="badge bg-success fs-6 p-3">Application Submitted Successfully!</span>
                              <a href="{{route('student.exam-enrollment.status', $applicationId)}}" class="btn btn-sm btn-icon mt-2" title="Review">
                                <i class="ti ti-eye"></i>
                              </a>
                          @else
                              @if ($is_enrollment_finalise == 'n')
                                <button type="submit" class="btn btn-primary">Apply and Pay Now</button>
                              @endif
                              <a href="{{route('student.exam-enrollment.status', $applicationId)}}" class="btn btn-sm btn-icon mt-2" title="Review">
                                <i class="ti ti-eye"></i>
                              </a>
                          @endif
                        @else
                          @if ($is_enrollment_finalise == 'n')
                            <button type="submit" class="btn btn-primary">Apply and Pay Now</button>
                          @endif
                        @endif
                      </div>
                    </form>
                  </div>
              </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  {{-- @if ($backlog_count > 0)
    <div class="card">
      <div class="card-header">Semester Backlogs</div>
      <div class="card-body">
        <div class="row g-2 mb-2">
          <div class="col">
            <div class="accordion" id="backlogProgramsAccordion">
              @foreach($backlog_result as $programId => $backlogCourses)
                @php
                    $programName = $backlogCourses[0]->semester_name ?? "Program {$programId}";
                    $accordionId = 'prog_' . \Illuminate\Support\Str::slug($programName) . "_{$programId}";
                @endphp

                <div class="card accordion-item">
                    <h6 class="accordion-header" id="heading-{{ $accordionId }}">
                        <button class="accordion-button @if(!$loop->first) collapsed @endif"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#{{ $accordionId }}"
                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                aria-controls="{{ $accordionId }}">
                            <div>
                                <h5 class="mb-0">{{ $programName }}</h5>
                            </div>
                        </button>
                    </h6>

                    <div id="{{ $accordionId }}"
                        class="accordion-collapse collapse @if($loop->first) show @endif"
                        aria-labelledby="heading-{{ $accordionId }}"
                        data-bs-parent="#backlogProgramsAccordion">
                        <div class="accordion-body">
                            <form method="POST" action="{{ route('student.exam-enrollment.submit') }}">
                                @csrf
                                <input type="hidden" name="examination_schedule_id" value="{{ request()->examination_schedule_id }}">
                                <input type="hidden" name="program_id" value="{{ $programId }}">
                                <input type="hidden" name="university_program_id" value="{{ $backlogcourses->first()->university_program_id ?? '' }}">


                                @foreach($backlogCourses as $backlogCourse)
                                    <input type="hidden" name="mst_courses_ids[]" value="{{ $backlogCourse->mst_courses_id }}">
                                @endforeach

                                @foreach($backlogCourses as $backlogCourse)
                                    <div class="col-md-12 mb-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row align-items-center">
                                                    <div class="col-md-4">
                                                        <small class="text-secondary">Course Name</small>
                                                        <h6 class="mb-0">{{ $backlogCourse->course_name }}</h6>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <small class="text-secondary">Course Code</small>
                                                        <h6 class="mb-0">{{ $backlogCourse->course_code }}</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="d-flex justify-content-end mt-3">
                                    @php
                                        $application = \App\ExaminationScheduleApplication::where('student_id', Auth::user()->id)
                                        ->where('examination_schedule_id', request()->examination_schedule_id)
                                        ->where('program_id', $programId)
                                        ->first();

                                        $applicationStatus = $application->application_status ?? null;
                                        $applicationId = $application->examination_schedule_application_id ?? null;

                                    @endphp
                                    @if($application)
                                      @if($applicationStatus == 'c')
                                          <span class="badge bg-success fs-6 p-3">Application Submitted Successfully!</span>
                                          <a href="{{route('student.exam-enrollment.status', $applicationId)}}" class="btn btn-sm btn-icon mt-2" title="Review">
                                            <i class="ti ti-eye"></i>
                                          </a>
                                      @else
                                        @if ($is_enrollment_finalise == 'n')
                                          <button type="submit" class="btn btn-primary">Apply and Pay Now</button>
                                          <a href="{{route('student.exam-enrollment.status', $applicationId)}}" class="btn btn-sm btn-icon mt-2" title="Review">
                                            <i class="ti ti-eye"></i>
                                          </a>
                                        @endif
                                      @endif
                                    @else
                                      @if ($is_enrollment_finalise == 'n')
                                        <button type="submit" class="btn btn-primary">Apply and Pay Now</button>
                                      @endif
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
              @endforeach

            </div>
          </div>
        </div>
      </div>
    </div>
  @endif --}}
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