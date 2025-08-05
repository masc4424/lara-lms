@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.Examination'))
@section('body')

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

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- Search Filters Section -->
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ __("adminstaticword.Examination") }}</h5>
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">

          @php
            $onlyProgram = count($university_program) === 1 ? $university_program[0]->university_program_id : null;
            $onlySemester = isset($semester_list) && count($semester_list) === 1 ? $semester_list[0]->program_id : null;
            $onlyCourse = isset($course_list) && count($course_list) === 1 ? $course_list[0]->course_id : null;
            $onlyExamType = isset($examTypes) && count($examTypes) === 1 ? $examTypes[0]->examination_name_id : null;
          @endphp
          
          <form class="row g-2" method="get" action="#" enctype="multipart/form-data">
            <div class="col-md-2 mb-3">
              <div class="form-group">
                <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"
                  data-next-id="program_id"
                  data-next-url="{{ route('student.course.get_semester_by_program') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>
                  @foreach ($university_program as $program)
                    <option value="{{ $program->university_program_id }}"
                      {{ $onlyProgram == $program->university_program_id ? 'selected' : '' }}>
                      {{ $program->name }}
                    </option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-2 mb-3">
              <div class="form-group">
                <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('student.course.get_course_by_semester')}}" data-success-next-id="exam_id" data-placeholder="Select {{__('adminstaticword.Semester')}}">
                  <option value="">Select {{ __('adminstaticword.Semester') }}</option>
                </select>
              </div>
            </div>

            <div class="col-md-2 mb-3">
              <div class="form-group">
                <select id="course_id" name="course_id" class="form-select select2 filter_multi" data-placeholder="Select {{__('adminstaticword.Course')}}">
                  <option value="">Select Courses</option>
                </select>
              </div>
            </div>

            {{-- <div class="col-md-2 mb-3">
              <div class="form-group">
                <select id="exam_type" name="exam_type" class="form-select select2 filter_multi" data-placeholder="Select {{ __('adminstaticword.category') }}">
                  <option value="">Select Category</option>
                  <option value="e">{{ __('adminstaticword.Examination') }}</option>
                  <option value="q">{{ __('adminstaticword.Quiz') }}</option>
                  <option value="a">{{ __('adminstaticword.Assignment') }}</option>
                </select>
              </div>
            </div> --}}

            <div class="col-md-2 mb-3">               
              <div class="form-group">                 
                  <select id="exam_type" name="exam_type" class="form-select select2 filter_multi" data-placeholder="Select Exam Type">                   
                      <option value="">Select Exam Type</option>
                      @if(isset($examTypes) && count($examTypes) > 0)
                          @foreach($examTypes as $examType)
                              <option value="{{ $examType->examination_name_id }}">{{ $examType->name }}</option>
                          @endforeach
                      @endif                
                  </select>               
              </div>             
            </div>

            <div class="col-md-2 mb-3">
              <div class="form-group">
                <select id="exam_status" name="exam_status" class="form-select select2 filter_multi" data-placeholder="{{ __('adminstaticword.Status') }}">
                  <option value="">{{ __('adminstaticword.Status') }}</option>
                  <option value="completed">{{ __('adminstaticword.Completed') }}</option>
                  <option value="upcoming">{{ __('adminstaticword.Upcoming') }}</option>
                  <option value="expired">{{ __('adminstaticword.Expired') }}</option>
                 {{-- <option value="yet_to_start">{{ __('adminstaticword.Yettostart') }}</option> --}}
                </select>
              </div>
            </div>
            
            <div class="justify-content-center mt-3 text-center">
              <a href="" class="btn btn-label-primary waves-effect">Reset</a>
              <button class="btn btn-primary waves-effect waves-light m-1" type="button" id="filter">
                {{ __('adminstaticword.Search') }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Updated Table with Tabs -->
<div class="card">
  <div class="card-header">
    <ul class="nav nav-tabs card-header-tabs" id="examTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="today-tab" data-bs-toggle="tab" data-bs-target="#today" type="button" role="tab" aria-controls="today" aria-selected="true">
          Today
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button" role="tab" aria-controls="upcoming" aria-selected="false">
          Upcoming
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="expired-tab" data-bs-toggle="tab" data-bs-target="#expired" type="button" role="tab" aria-controls="expired" aria-selected="false">
          Completed
        </button>
      </li>
    </ul>
  </div>
  
  <div class="tab-content" id="examTabsContent">
    <div class="tab-pane fade show active" id="today" role="tabpanel" aria-labelledby="today-tab">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('myexams.show')}}" data-page="{{__('adminstaticword.Examination')}}" data-filter="today">
        <table class="datatables-ajax table nowrap">
          <thead>
            <tr>
              <th>{{ __('adminstaticword.ExaminationName') }}</th>
              <th>{{ __('adminstaticword.Schedule') }}</th>
              <!-- <th>{{ __('adminstaticword.category') }}</th> -->
              <th>Exam Type</th>
              <th>{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Marks') }}</th>
              <th>{{ __('adminstaticword.Status') }}</th>
              <th class="text-center">{{ __('adminstaticword.Action') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
    
    <div class="tab-pane fade" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('myexams.show')}}" data-page="{{__('adminstaticword.Examination')}}" data-filter="upcoming">
        <table class="datatables-ajax table nowrap">
          <thead>
            <tr>
              <th>{{ __('adminstaticword.ExaminationName') }}</th>
              <th>{{ __('adminstaticword.Schedule') }}</th>
              <th>{{ __('adminstaticword.category') }}</th>
              <th>{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Marks') }}</th>
              <th>{{ __('adminstaticword.Status') }}</th>
              <th class="text-center">{{ __('adminstaticword.Action') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
    
    <div class="tab-pane fade" id="expired" role="tabpanel" aria-labelledby="expired-tab">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('myexams.show')}}" data-page="{{__('adminstaticword.Examination')}}" data-filter="expired">
        <table class="datatables-ajax table nowrap">
          <thead>
            <tr>
              <th>{{ __('adminstaticword.ExaminationName') }}</th>
              <th>{{ __('adminstaticword.Schedule') }}</th>
              <th>{{ __('adminstaticword.category') }}</th>
              <th>{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Marks') }}</th>
              <th>{{ __('adminstaticword.Status') }}</th>
              <th class="text-center">{{ __('adminstaticword.Action') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}",
    ajaxUrl = "{{route('myexams.show')}}",
    ajaxUpdateStatusUrl = "{{route('course.change_status')}}",
    getExamMeetingDetails = "{{route('myexams.meet')}}",
    zoomPage = "{{route('myexams.showProcMeeting')}}",
    clearZoomSession = "{{route('myexams.clearsession')}}";
    $('#university_program_id').trigger('change');
</script>
<script src='{{asset(theme."assets/page/student/examination.js")}}'></script>
@endsection