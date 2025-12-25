@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Examinations</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Exam Enrollment</a>
</li>
@endsection
@section('title',  'Student Details')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' /> 
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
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
<style type="text/css">
.text-truncate
{
  vertical-align: top;
}
.remov_buttom_line {
    border-bottom: 1px;
}
.scroll-y-course-details
{
  overflow-x: auto;
}
</style>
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
  <span class="text-body d-flex justify-content-between">
    <span class="d-flex gap-3">
      <a href="{{ session('back_url', route('exam-enrollment.index')) }}">
        <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="me-1">
      </a>
    </span>
  </span> 
  <!-- User-detail Sidebar -->
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
    {!! $profile_leftbar !!}
  </div>
  <!--/ User Sidebar -->
  <!-- User Content -->
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
    <div class="row g-2 mb-2">
      <div class="col">
        <form method="POST" action="{{ route('exam-enrollment.submit') }}">
          @csrf 
          <input type="hidden" name="examination_schedule_id" value="{{ request()->examination_schedule_id }}"> 
          <input type="hidden" name="student_id" value="{{ request()->student_id }}">   
          @if(isset($application_id))
            <input type="hidden" id="application_id" value="{{ $application_id }}">
          @endif              
          <div class="accordion" id="accordionExample" class="">
            <div class="card accordion-item">
              <h6 class="accordion-header" id="headingTwo">
                <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
                  <div>
                    <div>
                      <h5 id="accordionHeaderText">Courses ({{$count}})</h5>
                    </div>
                    {{-- <div>
                      <span class="text-secondary">You have to select All Subjects</span>
                    </div> --}}
                  </div>
                </button>
              </h6>
              <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                      <div class="row justify-content-center1">
                        @foreach($courses as $course)
                          <div class="col-md-12 mb-2">
                            <div class="card">
                              <div class="card-body">
                                <div class="row">
                                  <div class="col-md-4">
                                    <small class="text-secondary">
                                      Course Name
                                    </small>
                                    <div>
                                      <h6>{{ $course->course_name }}</h6>
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <small class="text-secondary">
                                      Course Code
                                    </small>
                                    <div>
                                      <h6>{{ $course->course_code }}</h6>
                                    </div>
                                  </div>
                                  {{-- <div class="col-md-2">
                                    <small class="text-secondary">
                                      Exam Credit
                                    </small>
                                    <div>
                                      <h6>{{ $course->course_credits }}</h6>
                                    </div>
                                  </div> --}}
                                  {{-- <div class="col-md-2">
                                    <small class="text-secondary">
                                      Attendance
                                    </small>
                                    <div>
                                      <h6>75%</h6>
                                    </div>
                                  </div> --}}
                                  @if($is_enrollment_finalise == 'n')
                                    <div class="col-md-4">
                                      @if($course->selected)
                                        @if ($exam_enrolment_student_method == 'dabs')
                                          @if(permissionCheck(['exam_enrollment_delete_course','All Permission']))
                                            <a href="javascript:void(0);" class="btn-sm btn-icon text-danger delete-course-btn" data-application-id="{{ $course->selected }}">
                                              <i class="ti ti-trash"></i>
                                            </a>
                                          @endif
                                        @endif
                                      @else    
                                        @if ($exam_enrolment_student_method == 'dabs')
                                          @if(permissionCheck(['exam_enrollment_select_course','All Permission']))                              
                                            <button type="button" class="btn btn-outline-primary select-btn" data-id="{{ $course->mst_courses_id }}">
                                              Select
                                            </button>
                                          @endif
                                        @endif
                                      @endif
                                    </div>
                                  @endif
                                </div>
                              </div>
                            </div>
                          </div>
                        @endforeach
                      </div>
                  </div>
              </div>
            </div>
          </div>
          @if ($backlogcourses_count > 0)
          <div class="accordion mt-2" id="accordionExample">
            <div class="card accordion-item">
              <h6 class="accordion-header" id="headingTwo">
                <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo1" aria-expanded="true" aria-controls="accordionTwo1">
                  <div>
                    <div>
                      <h5 id="accordionHeaderText">Backlog Courses ({{$backlogcourses_count}})</h5>
                    </div>
                    {{-- <div>
                      <span class="text-secondary">You have to select All Subjects</span>
                    </div> --}}
                  </div>
                </button>
              </h6>
              <div id="accordionTwo1" class="accordion-collapse show" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                  <div class="accordion-body">
                      <div class="row justify-content-center1">
                        @foreach($backlogcourses as $backlogcourse)
                          <div class="col-md-12 mb-2">
                            <div class="card">
                              <div class="card-body">
                                <div class="row">
                                  <div class="col-md-4">
                                    <small class="text-secondary">
                                      Course Name
                                    </small>
                                    <div>
                                      <h6>{{ $backlogcourse->course_name }}</h6>
                                    </div>
                                  </div>
                                  <div class="col-md-4">
                                    <small class="text-secondary">
                                      Course Code
                                    </small>
                                    <div>
                                      <h6>{{ $backlogcourse->course_code }}</h6>
                                    </div>
                                  </div>
                                  @if($is_enrollment_finalise == 'n')
                                    <div class="col-md-4">
                                      @if($backlogcourse->selected)
                                        @if ($exam_enrolment_student_method == 'dabs')
                                          @if(permissionCheck(['exam_enrollment_delete_course','All Permission']))
                                            <a href="javascript:void(0);" class="btn-sm btn-icon text-danger delete-course-btn" data-application-id="{{ $backlogcourse->selected }}">
                                              <i class="ti ti-trash"></i>
                                            </a>
                                          @endif
                                        @endif
                                      @else  
                                        @if ($exam_enrolment_student_method == 'dabs')
                                          @if(permissionCheck(['exam_enrollment_select_course','All Permission']))                                                              
                                            <button type="button" class="btn btn-outline-primary select-btn" data-id="{{ $backlogcourse->mst_courses_id }}">
                                              Select
                                            </button>
                                          @endif
                                        @endif
                                      @endif
                                    </div>
                                  @endif
                                </div>
                              </div>
                            </div>
                          </div>
                        @endforeach
                      </div>
                  </div>
              </div>
            </div>
          </div>
          @endif
          <div id="selected-courses-container"></div>
          @if($is_enrollment_finalise == 'n')

          <div class="d-flex float-end mt-2">
            @if ($exam_enrolment_student_method == 'dabs')
              @if(permissionCheck(['exam_enrollment_reject_application','All Permission']))                              
                <a href="javascript:void(0);" 
                  class="btn btn-label-danger waves-effect waves-light me-2 form-open" 
                  data-action="{{ route('exam-enrollment.reject') }}" 
                  data-title="Reject Application"
                  data-application-id="{{ $application_id }}">
                  Reject
                </a>
              @endif
            @endif
            
            @if ($exam_enrolment_student_method == 'dabs')
              @if(permissionCheck(['exam_enrollment_approve_application','All Permission']))                              
                <button type="submit"  class="btn btn-primary me-2">Approve</button>
              @endif
            @endif
            {{-- <a class="side_modal_open btn btn-success text-white me-2" data-action="{{ route('exam-enrollment.after-approval-info', [$student_id, $examination_schedule_id]) }}">
              Pay Now
            </a> --}}
            @if(permissionCheck(['exam_enrollment_pay_now','All Permission']))                              
              <a class="btn btn-success text-white me-2" href="{{route('exam-enrollment.pay_now', [$student_id, $examination_schedule_id])}}">Pay And Complete Process</a>
            @endif
          </div>
          @endif
        </form>
      </div>
    </div>
  </div>
</div>

@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/exam_enrollment.js?v=".RELEASE_VERSION)}}'></script>
@endsection