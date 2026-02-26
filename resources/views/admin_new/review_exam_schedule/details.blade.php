@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('exam_schedule')}}">{{__('adminstaticword.Exam')}} {{__('adminstaticword.Schedule')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('review_exam_schedule', $schedule_id)}}">Review {{__('adminstaticword.Exam')}} {{__('adminstaticword.Schedule')}}</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
<style>
.btn-check:checked + .btn-outline-primary, .btn-check:active + .btn-outline-primary, .btn-outline-primary:active, .btn-outline-primary.active, .btn-outline-primary.dropdown-toggle.show {
  color: #ffffff !important;
  background-color: #7367f0 !important;
  border-color: #7367f0 !important;
}
</style>
@endsection
@section('body')
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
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
    {{-- <div class="d-flex gap-1 justify-content-start mb-3"> --}}
    <div class="d-flex align-items-md-end align-items-sm-start justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">
        <a href="{{route('review_exam_schedule', $schedule_id) }}">
          <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow">
        </a>
        Review {{ __('adminstaticword.Schedule') }} Details
      </h5>
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-schedule-id="{{ $schedule_id }}"  data-term-id="{{ $exam_schedule->term_id }}" data-action="{{route('review_exam_schedule.review_exam_create_schedule_course')}}" data-title="Review Schedule Course">
        <i class="ti ti-plus me-1"></i>Review {{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Course') }}
      </a>
    </div>
 
  </div>
    
  <div class="col-md-4">
    <div class="card mb-4">
      <div class="card-body">
        <div class="col-12">
          <div class="d-flex justify-content-between">
            <div><h6>Review {{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Information') }}</h6></div>
            <!-- <div><a href="javascript:;" class="btn btn-primary btn-xs waves-effect waves-light" data-bs-target="#editUser" data-bs-toggle="modal">Edit</a></div> -->
          </div>
          <hr class="mt-0" />
        </div>
        <div class="info-container">
          <ul class="list-unstyled">
            <li class="mb-2">
              <span class="fw-medium me-1">{{ __('adminstaticword.Examination') }} {{ __('adminstaticword.Name') }}:</span>
              <span>{{$exam_schedule->examination_name}}</span>
            </li>
            <li class="mb-2">
              <span class="fw-medium me-1">{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Title') }}:</span>
              <span>{{$exam_schedule->schedule_title}}</span>
            </li>
            <li class="mb-2 pt-1">
              <span class="fw-medium me-1">{{ __('adminstaticword.StartsOn') }}:</span>
              <span>{{date('d-M-Y',strtotime($exam_schedule->start_date))}}</span>
            </li>
            <li class="mb-2 pt-1">
              <span class="fw-medium me-1">{{ __('adminstaticword.EndsOn') }}:</span>
              <span>{{date('d-M-Y',strtotime($exam_schedule->end_date))}}</span>
            </li>
            <li class="mb-2 pt-1">
              <span class="fw-medium me-1">Term:</span>
              <span>{{$exam_schedule->term_name}}</span>
            </li>
            <li class="mb-2 pt-1">
              <span class="fw-medium me-1">Published On:</span>
              @if($exam_schedule->publish_date)
              <span>{{date('d-M-Y',strtotime($exam_schedule->publish_date))}}</span>
              @else
              <span class="badge bg-label-danger">Not Published</span>
              @endif
            </li>
            <li class="mb-2 pt-1">
              <span class="fw-medium me-1">Status:</span>
              <span class="badge bg-label-success">Active</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <form id="validation-form-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <div class="d-flex justify-content-between">
              <h6>Review {{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Detail') }}</h6>
            </div>
            <hr class="mt-2" />
          </div>

          {{-- 
          <div class="accordion">
            @foreach($exam_schedule_details as $exam_schedule_detail)
            <div class="card accordion-item border">
              <h2 class="accordion-header d-flex align-items-center">
                <i class="ti ti-circle ti-sm ms-2"></i>
                <button type="button" class="accordion-button px-2 radio-course-structure collapsed" data-bs-toggle="collapse" data-bs-target="#collapse{{$exam_schedule_detail['academic_struct_id']}}" aria-expanded="false">{{$exam_schedule_detail['structure_name']}}</button>
                <!-- <button type="button" class="btn btn-label-danger waves-effect btn-sm me-2">
                  <i class="ti ti-trash"></i>
                </button> -->
              </h2>
              <div id="collapse{{$exam_schedule_detail['academic_struct_id']}}" class="accordion-collapse collapse" style="">
                <div class="accordion-body px-2">
                  @foreach($exam_schedule_detail['courses'] as $course)
                  <div class="accordion mt-2 accordion-without-arrow">
                    <div class="card accordion-item border">
                      <h2 class="accordion-header d-flex align-items-center">
                        <i class="ti ti-stack-2 ti-sm ms-3"></i>
                        <button type="button" class="accordion-button px-2 collapsed" data-bs-toggle="collapse" data-bs-target="#collapse49" aria-expanded="true">{{$course['course_name']}}</button>
                        <!-- <button type="button" class="btn btn-label-danger waves-effect btn-sm me-2 change-status">
                          <i class="ti ti-trash"></i>
                        </button> -->
                      </h2>
                    </div>
                  </div>
                  @endforeach
                </div>
              </div>
            </div>
            @endforeach
          </div>
          !--}}



          <!-- <div class="accordion">
            @foreach($final_result as $dept_key=>$dept_name)
            @php $dept_index = $loop->index; @endphp
            <div class="card accordion-item border">
              <h2 class="accordion-header d-flex align-items-center">
                <div class="ms-3 small"><span class="badge bg-label-primary">{{ __('adminstaticword.Department') }}</span></div>
                <button type="button" 
                  class="accordion-button px-2 radio-course-structure collapsed" 
                  data-bs-toggle="collapse" 
                  data-bs-target="#collapse_dept_{{$dept_index}}" 
                  aria-expanded="false">{{$dept_key}}
                </button>
              </h2>
              <div id="collapse_dept_{{$dept_index}}" class="accordion-collapse collapse px-3">
                <div class="accordion-body px-2">
                  @foreach($dept_name as $prog_key=>$program_name)
                  @php $prog_index = $loop->parent->index . '_' . $loop->index; @endphp
                  <div class="card accordion-item border">
                    <h2 class="accordion-header d-flex align-items-center">
                      <div class="ms-3 small"><span class="badge bg-label-primary">{{ __('adminstaticword.Program') }}</span></div>
                      <button type="button" 
                        class="accordion-button px-2 radio-course-structure collapsed" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#collapse_prog_{{$prog_index}}" 
                        aria-expanded="true">{{$prog_key}}
                      </button>
                    </h2>
                    <div id="collapse_prog_{{$prog_index}}" class="accordion-collapse collapse px-3">
                      <div class="accordion-body px-2">    
                        @foreach($program_name as $sem_key=>$semester)
                        @php $sem_index = $prog_index . '_' . $loop->index; @endphp
                        <div class="card accordion-item border">
                          <h2 class="accordion-header d-flex align-items-center">
                            <div class="ms-3 small"><span class="badge bg-label-primary">{{ __('adminstaticword.Semester') }}</span></div>
                            <button type="button" 
                              class="accordion-button px-2 radio-course-structure collapsed" 
                              data-bs-toggle="collapse" 
                              data-bs-target="#collapse_sem_{{$sem_index}}" 
                              aria-expanded="true">{{$sem_key}}
                            </button>
                          </h2>
                          <div id="collapse_sem_{{$sem_index}}" class="accordion-collapse collapse px-3">
                            <div class="accordion-body px-2">
                              
                              @foreach($semester as $course_key => $course)
                              @php $course_index = $sem_index . '_' . $loop->index; @endphp
                              <div class="accordion mt-2 accordion-without-arrow">
                                <div class="card accordion-item "  data-row-course-id="{{ $course->course_id }}">
                                  <h2 class="accordion-header d-flex align-items-center">
                                    <i class="ti ti-book ti-sm ms-3"></i>
                                    <button type="button" class="accordion-button px-2 collapsed" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#collapse_course_{{$course_index}}" 
                                            aria-expanded="true">
                                      {{ $course->course_name }}
                                    </button>
                                    <button type="button" 
                                            class="btn btn-label-danger waves-effect btn-sm me-2 delete-course" 
                                            data-schedule-id="{{ $schedule_id }}" 
                                            data-course-id="{{ $course->course_id }}">
                                      <i class="ti ti-trash"></i>
                                    </button>
                                  </h2>
                                </div>
                              </div>
                              @endforeach
                              
                            </div>
                          </div>
                        </div>
                        @endforeach
                      </div>
                    </div>
                  </div>
                  @endforeach
                </div>
              </div>
            </div>
            @endforeach
          </div> -->

          <div class="accordion">
            @foreach($final_hresult as $dept_key => $dept)
            <div class="card accordion-item border">
              <h2 class="accordion-header d-flex align-items-center">
                <div class="ms-3 small"><span class="badge bg-label-primary">{{ __('adminstaticword.Department') }}</span></div>
                <button type="button" class="accordion-button px-2 radio-course-structure collapsed" 
                  data-bs-toggle="collapse" 
                  data-bs-target="#collapse_dept_{{$dept['department_id']}}" 
                  aria-expanded="false">{{$dept['department_name']}}
                </button>
              </h2>
              <div id="collapse_dept_{{$dept['department_id']}}" class="accordion-collapse collapse px-3">
                <div class="accordion-body px-2">
                  @foreach($dept['program_list'] as $prog_key => $program)
                  <div class="card accordion-item border">
                    <h2 class="accordion-header d-flex align-items-center">
                      <div class="ms-3 small"><span class="badge bg-label-primary">{{ __('adminstaticword.Program') }}</span></div>
                      <button type="button" class="accordion-button px-2 radio-course-structure collapsed" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#collapse_prog_{{$dept['department_id']}}{{$program['program_id']}}" 
                        aria-expanded="true">{{$program['program_name']}}
                      </button>
                    </h2>
                    <div id="collapse_prog_{{$dept['department_id']}}{{$program['program_id']}}" class="accordion-collapse collapse px-3">
                      <div class="accordion-body px-2">
                        @foreach($program['semester_list'] as $sem_key=> $semester)
                        <div class="card accordion-item border">
                          <h2 class="accordion-header d-flex align-items-center">
                            <div class="ms-3 small"><span class="badge bg-label-primary">{{ __('adminstaticword.Semester') }}</span></div>
                            <button type="button" class="accordion-button px-2 radio-course-structure collapsed" 
                              data-bs-toggle="collapse" 
                              data-bs-target="#collapse_sem_{{$dept['department_id']}}{{$program['program_id']}}{{$semester['semester_id']}}" 
                              aria-expanded="true">{{$semester['semester_name']}}
                            </button>
                            {{-- <button type="button" 
                              class="btn btn-label-danger waves-effect btn-sm me-2 delete-semester-courses" 
                              data-schedule-id="{{ $schedule_id }}"
                              data-program-id="{{ $program['program_id'] }}" 
                              data-semester-id="{{ $semester['semester_id'] }}"
                              data-duplicate-count="{{ $semester['semester_duplicate_count'] }}"
                              data-action="{{route('review_exam_schedule.delete_semester')}}">
                              <i class="ti ti-trash"></i>
                            </button> --}}
                          </h2>
                          <div id="collapse_sem_{{$dept['department_id']}}{{$program['program_id']}}{{$semester['semester_id']}}" class="accordion-collapse collapse px-3">
                            <div class="accordion-body px-2">
                              @foreach($semester['course_list'] as $course_key => $course)
                              <div class="accordion mt-2 accordion-without-arrow">
                                <div class="card accordion-item"  data-row-course-id="{{ $course['course_id'] }}">
                                  <h2 class="accordion-header d-flex align-items-center">
                                    <i class="ti ti-book ti-sm ms-3"></i>
                                    <button type="button" class="accordion-button px-2 collapsed" 
                                      data-bs-toggle="collapse" 
                                      data-bs-target="#collapse_course_{{$course_index}}" 
                                      aria-expanded="true">{{ $course['course_name'] }}
                                    </button>
                                    <button type="button" 
                                      class="btn btn-label-danger waves-effect btn-sm me-2 delete-course" 
                                      data-schedule-id="{{ $schedule_id }}" 
                                      data-course-id="{{ $course['course_id'] }}"
                                      data-duplicate-count="{{ $course['course_duplicate_count'] }}"
                                      data-delete-url="{{ route('review-exam-schedule.course.delete', ['review_schedule_id' => $review_schedule_id, 'course_id' => $course['course_id']]) }}">
                                      <i class="ti ti-trash"></i>
                                    </button>
                                  </h2>
                                </div>
                              </div>
                              @endforeach
                              
                            </div>
                          </div>
                        </div>
                        @endforeach
                      </div>
                    </div>
                  </div>
                  @endforeach
                  
                </div>
              </div>
            </div>
            @endforeach
          </div>



        </div>
      </div>
      
    </form>
  </div>
</div>


@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/review_exam_schedule.js?v=".time())}}'></script>
@endsection