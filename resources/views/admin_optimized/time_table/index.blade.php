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
    <div class="d-flex align-items-center gap-2">
      <button type="button" id="prevWeekBtn" class="btn btn-outline-primary" disabled>
        <i class="ti ti-chevron-left"></i>
      </button>
      
      <div id="weekRangeDisplay" class="px-4 py-2 bg-light rounded border">
        Select Term to view weeks
      </div>
      
      <button type="button" id="nextWeekBtn" class="btn btn-outline-primary" disabled>
        <i class="ti ti-chevron-right"></i>
      </button>
    </div>

    <div>
      <a href="{{route('timetable.create')}}" class="btn btn-primary"> 
        <i class="ti ti-plus me-1"></i> Add New TimeTable 
      </a>
    </div>
  </div>
</div>

<!-- Timetable Card -->
<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table table-bordered" id="timetableGrid">
        <thead class="table-light">
          <tr>
            <th>Day / Period</th>
            @if(!empty($period_schedule) && count($period_schedule) > 0)
              @foreach($period_schedule as $period)
                <th class="text-center">
                  <div class="fw-bold">{{ $period['period_name'] }}</div>
                  <small class="text-muted">{{ $period['display_time'] }}</small>
                </th>
              @endforeach
            @endif
          </tr>
        </thead>
        <tbody id="timetableBody">
          @if(!empty($period_schedule) && count($period_schedule) > 0)
            @foreach(['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'] as $day)
              <tr>
                <th class="table-light">{{ ucfirst($day) }}</th>
                @foreach($period_schedule as $period)
                  <td class="align-top" data-period="{{ $period['period_id'] }}" data-day="{{ $day }}">
                    @php
                      $dayData = collect($timetable_data)->firstWhere('day', $day);
                      if ($dayData) {
                        $periodData = collect($dayData['periods'])->firstWhere('period_id', $period['period_id']);
                        if ($periodData && !empty($periodData['courses'])) {
                          foreach($periodData['courses'] as $course) {
                            echo '<div class="badge bg-label-primary mb-1 d-block text-start">';
                            echo '<div class="fw-semibold">' . $course['course_name'] . '</div>';
                            echo '<small>' . $course['course_code'] . '</small>';
                            echo '</div>';
                          }
                        }
                      }
                    @endphp
                  </td>
                @endforeach
              </tr>
            @endforeach
          @else
            <tr>
              <td colspan="100%" class="text-center py-4 text-muted">
                <i class="ti ti-calendar-off ti-lg mb-2"></i>
                <p class="mb-0">No timetable data available. Please select filters and search.</p>
              </td>
            </tr>
          @endif
        </tbody>
      </table>
    </div>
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
'use strict';
let holidays = JSON.parse(`<?php echo $holidays ?>`);
var term_details = "{{route('ajax.getTermDetails')}}"
</script>
<script src='{{asset(theme."assets/page/time_table/time_table.js?v=".RELEASE_VERSION)}}'></script>
@endsection