@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Routine Management</a>
</li>
@endsection
@section('title', __('adminstaticword.TimeTable'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/fullcalendar/fullcalendar.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/css/pages/app-calendar.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr.css/flatpickr.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <style>
    .fc-disabled-day {
      background: #e4dddd;
      opacity: .6;
    }
  </style>
@endsection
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
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
  {{-- <div class="card mb-3 p-3">
    <div class="row g-2 mb-3">
      <div class="col-md-12 d-flex align-items-center">
        <span class="me-2">Search By</span>
        <div class="form-check me-3">
          <input class="form-check-input" type="radio" name="searchBy" id="searchByCourse" value="course" checked>
          <label class="form-check-label" for="searchByCourse">Course</label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="searchBy" id="searchByTeacher" value="teacher">
          <label class="form-check-label" for="searchByTeacher">Teacher</label>
        </div>
      </div>
    </div>


      <div class="row g-2 filter-by-course">
        <div class="col-md-2 mb-3">
          <div class="form-group">
            <select id="term_id_1" name="term_id" 
                    class="form-select select2 filter_multi"
                    data-allow-clear="true" 
                    data-placeholder="{{__('adminstaticword.Term')}}" data-id="term_id" data-next-id="university_program" data-next-url="{{ route('ajax.getUniversityProgramByTerm') }}"  data-success-next-id="program" data-success-next-url="{{route('ajax.getProgramListByTerm')}}">
              <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
              @foreach($terms as $term)
                <option value="{{$term->term_id}}" 
                    @if($selected_term_id == $term->term_id) selected @endif>
                    {{$term->term_name}}
                </option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-md-2 mb-3">
          <div class="form-group">
            <select id="university_program" name="university_program" 
                    class="form-select select2 filter_multi "
                    data-allow-clear="true" 
                    data-placeholder="All Programs"
                    data-id="university_program_id"
                    data-next-id="course"
                    data-next-url="{{ route('ajax.getCourseByTermOrUniversityProgram') }}">
              <option value="">{{ __('adminstaticword.Program') }}</option>
              @foreach($university_programs as $id => $name)
                <option value="{{ $id }}" @if($selected_university_program_id == $id) selected @endif>
                  {{ $name }}
                </option>
              @endforeach
            
            </select>
          </div>
        </div>

        <div class="col-md-2 mb-3">
          <div class="form-group">
            <select id="program" name="program" class="form-select select2 filter_data" 
                    data-allow-clear="true" 
                    data-placeholder="{{ __('adminstaticword.Semester') }}">
              <option value="">{{ __('adminstaticword.Semester') }}</option>
              @foreach($programs as $id => $name)
                <option value="{{ $id }}" @if($selected_program_id == $id) selected @endif>
                  {{ $name }}
                </option>
              @endforeach
            
            </select>
          </div>
        </div>

        

        <div class="col-md-2 mb-3">
          <div class="form-group">
            <select id="course" name="course" 
                    class="form-select select2 filter_data"
                    data-allow-clear="true" 
                    data-placeholder="All Courses"
                    data-id="course_id"
                    data-next-id="section"
                    data-next-url="{{ route('ajax.getSectionListByCourse') }}">
              <option value="">Course</option>
              @foreach($courses as $id => $name)
                <option value="{{ $id }}">
                  {{ $name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="col-md-2 mb-3">
          <div class="form-group">
            <select id="section" name="section" 
                    class="form-select select2"
                    data-allow-clear="true" 
                    data-placeholder="All Sections"
                    data-id="section_id"
                    data-next-id="teacher"
                    data-next-url="{{ route('ajax.sectionTeacherFormatted') }}"
                    data-success-next-id="group_id" 
                    data-success-next-url="{{route('ajax.get_group_bysections')}}">
              <option value="">Section</option>
              @foreach($sections as $id => $name)
                <option value="{{ $id }}">
                  {{ $name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>
      </div>

      <div class="row g-2 filter-by-teacher d-none">
        <div class="col-md-3 mb-3">
          <div class="form-group">
            <select id="department" name="department" 
                    class="form-select select2 filter_data"
                    data-allow-clear="true"
                    data-placeholder="{{ __('adminstaticword.Department') }}"
                    data-next-id="teacher"
                    data-next-url="{{ route('ajax.getTeachersByDepartment') }}">
              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Department') }}</option>
              @foreach($departments as $department)
                <option value="{{ $department->academic_struct_id }}" 
                    @if($selected_department_id == $department->academic_struct_id) selected @endif>
                    {{ $department->name }}
                </option>
            
              @endforeach
            </select>
          </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="form-group">
              <select id="teacher" name="teacher" class="form-select select2 filter_data"
                      data-allow-clear="true"
                      data-placeholder="{{ __('adminstaticword.Teacher') }}">
                <option value="">{{ __('adminstaticword.Teacher') }}</option>
                @foreach($teachers as $id => $name)
                    <option value="{{ $id }}">
                        {{ $name }}
                    </option>
                @endforeach
              </select>
            </div>
          </div>
      </div>
      <div class="mt-2 text-center">
        <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1 calender_filter_data">{{ __('adminstaticword.Search') }}</button>
      </div>

  </div> --}}

<div class="card mb-3 p-3">
  <div class="row g-3">
    <div class="col-md-4">
      <div class="form-group">
        <label class="form-label">{{__('adminstaticword.Term')}} <span class="text-danger">*</span></label>
        <select id="term_id_1" name="term_id" 
                class="form-select select2 filter_multi"
                data-allow-clear="true" 
                data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}" 
                data-id="term_id" 
                data-next-id="university_program" 
                data-next-url="{{ route('ajax.getUniversityProgramByTerm') }}"  
                data-success-next-id="program" 
                data-success-next-url="{{route('ajax.getProgramListByTerm')}}">
          <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
          @foreach($terms as $term)
            <option value="{{$term->term_id}}" 
                @if($selected_term_id == $term->term_id) selected @endif>
                {{$term->term_name}}
            </option>
          @endforeach
        </select>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="form-group">
        <label class="form-label">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
        <select id="university_program" name="university_program" 
                class="form-select select2 filter_multi"
                data-allow-clear="true" 
                data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}"
                data-id="university_program_id"
                data-next-id="course"
                data-next-url="{{ route('ajax.getCourseByTermOrUniversityProgram') }}">
          <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>
          @foreach($university_programs as $id => $name)
            <option value="{{ $id }}" @if($selected_university_program_id == $id) selected @endif>
              {{ $name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="col-md-4">
      <div class="form-group">
        <label class="form-label">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
        <select id="program" name="program" 
                class="form-select select2 filter_data" 
                data-allow-clear="true" 
                data-placeholder="{{__('adminstaticword.Select')}} {{ __('adminstaticword.Semester') }}">
          <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
          @foreach($programs as $id => $name)
            <option value="{{ $id }}" @if($selected_program_id == $id) selected @endif>
              {{ $name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="col-md-4">
      <div class="form-group">
        <label class="form-label">Course</label>
        <select id="course" name="course" 
                class="form-select select2 filter_data"
                data-allow-clear="true" 
                data-placeholder="{{__('adminstaticword.Select')}} Course"
                data-id="course_id"
                data-next-id="section"
                data-next-url="{{ route('ajax.getSectionListByCourse') }}">
          <option value="">All Courses</option>
          @foreach($courses as $id => $name)
            <option value="{{ $id }}">
              {{ $name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="col-md-4">
      <div class="form-group">
        <label class="form-label">Section</label>
        <select id="section" name="section" 
                class="form-select select2"
                data-allow-clear="true" 
                data-placeholder="{{__('adminstaticword.Select')}} Section"
                data-id="section_id"
                data-next-id="teacher"
                data-next-url="{{ route('ajax.sectionTeacherFormatted') }}">
          <option value="">All Sections</option>
          @foreach($sections as $id => $name)
            <option value="{{ $id }}">
              {{ $name }}
            </option>
          @endforeach
        </select>
      </div>
    </div>

    <div class="col-md-4">
      <div class="form-group">
        <label class="form-label">Teacher</label>
        <select id="teacher" name="teacher" 
                class="form-select select2"
                data-allow-clear="true" 
                data-placeholder="{{__('adminstaticword.Select')}} Teacher">
          <option value="">All Teachers</option>
          @foreach($teachers as $id => $name)
            <option value="{{ $id }}">
              {{ $name }} 
            </option> 
          @endforeach 
        </select> 
      </div> 
    </div> 
  </div> 
 
  <div class="row mt-3"> 
    <div class="col-12"> 
      <div class="text-center"> 
        <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1 calender_filter_data">{{ __('adminstaticword.Search') }}</button>
      </div> 
    </div> 
  </div> 
</div> 


<!-- Date Range Navigation Card -->
<div class="card mb-3 p-3">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
    <!-- Left: Previous Week Button -->
    <div class="d-flex align-items-center gap-2">
      <button type="button" id="prevWeekBtn" class="btn btn-outline-primary" disabled>
        <i class="ti ti-chevron-left me-1"></i>
      </button>
    </div>

    <!-- Middle: Month Dropdown and Week Date Range Display -->
    <div class="d-flex align-items-center gap-3 flex-grow-1 justify-content-center">
      <!-- Month Dropdown -->
      <select id="monthDropdown" class="form-select" style="width: 150px;">
        <option value="">Select Month</option>
      </select>

      <!-- Week Date Range Display (Read-only) -->
      <div class="d-flex align-items-center">
        <div id="weekRangeDisplay" class="form-control text-center bg-light" style="width: 280px; font-weight: 500; cursor: default;">
          Select a month to view weeks
        </div>
      </div>
    </div>

    <!-- Right: Year Dropdown and Next Week Button -->
    <div class="d-flex align-items-center gap-2">
      <select id="yearDropdown" class="form-select" style="width: 100px;">
        <option value="">Year</option>
      </select>
      
      <button type="button" id="nextWeekBtn" class="btn btn-outline-primary" disabled>
        <i class="ti ti-chevron-right ms-1"></i>
      </button>
    </div>

    <!-- Add New TimeTable Button -->
    <div>
      <a href="{{route('timetable.create')}}" class="btn btn-primary"> 
        <i class="ti ti-plus me-1"></i> Add New TimeTable 
      </a>
    </div>
  </div>
</div>

<div class="card app-calendar-wrapper">
  <div class="row g-0">
    <!-- Calendar & Modal -->
    <div class="col app-calendar-content">
      <div class="card shadow-none border-0">
        <div class="card-body">
          <!-- FullCalendar -->
          <div id="calendar" class="d-none"></div>
        </div>
      </div>
      <div class="app-overlay"></div>
      <!-- FullCalendar Offcanvas -->
      <div
        class="offcanvas offcanvas-end event-sidebar"
        tabindex="-1"
        id="addEventSidebar"
        aria-labelledby="addEventSidebarLabel">
        <div class="offcanvas-header bg-body">
          <h5 class="offcanvas-title" id="addEventSidebarLabel">My Calendar</h5>
          <button
            type="button"
            class="btn-close text-reset"
            data-bs-dismiss="offcanvas"
            aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mt-4 pt-0">
          <div class="card-body p-0">
            <h5 class="card-title mb-2 float-start" id="eventTitleHtml"></h5>
            <div class="float-end" id="eventType"></div>
            <div class="clearfix"></div>
            <div class="text-muted" id="eventTime"></div>
            <div class="mb-3 d-flex justify-content-start my-3">
              <div class="btn-join"></div>
              <div class="mark-attendance"></div>
              @if(permissionCheck(['admin_routine_delete']))
                <div><button class="btn btn-label-danger btn-sm btn-delete-event">Delete</button></div>
              @endif
            </div>
            <div id="eventCenter"></div>
            <div id="eventInstructor"></div>
            <hr style="opacity:0.5">
            <h6 class="eventProgram_parent"><i class="menu-icon tf-icons ti ti-stack-2"></i>  <span id="eventProgram"></span></h6>
            <h6 class="eventCourse_parent"><i class="menu-icon tf-icons ti ti-book-2"></i>  <span id="eventCourse"></span></h6>
            <h6 class="eventSection_parent"><i class="menu-icon tf-icons ti ti-chalkboard"></i> <span id="eventSection"></span></h6>
            <h6 class="eventGroup_parent"><i class="menu-icon tf-icons ti ti-chalkboard"></i> <span id="eventGroup"></span></h6>
          </div>
          <div class="clearfix"></div>
        </div>
      </div>
    </div>
    <!-- /Calendar & Modal -->
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/fullcalendar/fullcalendar.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/moment/moment.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
/**
 * App Calendar Events
 */
'use strict';
let events = [];
let holidays = JSON.parse(`<?php echo $holidays ?>`);
var fetch_events = "{{route('timetable.fetch_events')}}"
var term_details = "{{route('ajax.getTermDetails')}}"
</script>
<script src='{{asset(theme."assets/page/calender_time_table.js?v=".RELEASE_VERSION)}}'></script>
<script src='{{asset(theme."assets/page/time_table/time_table.js?v=".RELEASE_VERSION)}}'></script>
@endsection