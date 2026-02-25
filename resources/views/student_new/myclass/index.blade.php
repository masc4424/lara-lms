@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.myclass'))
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


<div class="row g-2 mb-2">
  <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
    <h5 class="card-header">{{__('adminstaticword.myclass')}}</h5>   
  </div>

  <!-- Tab -->
  <div class="col-xl-12">
    <div class="nav-align-top nav-tabs-shadow">
      <ul class="nav nav-tabs nav-fill" role="tablist">
        
        <li class="nav-item">
          <a href="{{route('student.myclass.scheduled.index')}}" class="nav-link <?=$segment == "scheduled" ? "" : "active" ?>" role="tab">
          Scheduled
          </a>
        </li>
        </li>
        <li class="nav-item">
          <a href="{{route('student.myclass.completed.index')}}" class="nav-link <?=$segment == "scheduled" ? "active" : "" ?>" role="tab">
          Completed
          </a>
        </li>

        <li class="nav-item"></li>
        <li class="nav-item"></li>
        <li class="nav-item"></li>
        <li class="nav-item"></li>
        <li class="nav-item"></li>
        <li class="nav-item"></li>
        <li class="nav-item"></li>
        <li class="nav-item"></li>
        <li class="nav-item"></li>
        <li class="nav-item"></li>
      </ul>
    </div>
  </div>
  <!-- Tab -->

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
          <div class="row justify-content-center1">
            <!-- Sort -->
            {{--<div class="col-md-4 mb-4">
              <label for="sort_by" class="form-label">Sort</label>
              <select id="sort_by" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By">
                <option value="id_desc">Sort By : Relevance</option>
                <option value="date_asc">Date (Old to Recent)</option>
                <option value="date_desc">Date (Recent to Old)</option>
              </select>
            </div>

            <!-- Program -->
             <div class="col-md-4 mb-4">
              <div class="form-group">
                <label for="university_program_id" class="form-label">Program</label>
                <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-action="{{route('student.course.getsemesterbyprogram')}}">
                  <option value="">Select Program</option>
                  @foreach ($programs as $program)
                    <option value="{{ $program->university_program_id }}">{{ $program->name }} ({{ $program->code }})</option>
                  @endforeach
                </select>
              </div>
            </div> 

            <div class="col-md-4 mb-4">
              <div class="form-group">
                <label for="program_id" class="form-label">Semester</label>
                <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-action="{{route('student.course.getcoursebysemester')}}">
                  <option value="">Select Semester</option>
                </select>
              </div>
            </div>--}}

            <!-- Course -->
            <div class="col-md-4 mb-4">
              <div class="form-group">
                <label for="course_id" class="form-label">Course</label>
               <select id="course_id" name="course_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Course')}}" data-next-id="teacher" data-next-url="{{route('ajax.getTeacherByCourseId')}}" data-next-value="teacher">
                  <option value="">{{__('adminstaticword.Course')}}</option>
                  @foreach($courses as $key=>$value)
                  <option value="{{$value->id}}">{{$value->title}} ({{$value->course_code}})</option>
                  @endforeach
                </select>
              </div>
            </div>

            <!-- Teacher -->
            <div class="col-md-4 mb-4">
              <label for="teacher" class="form-label">Teacher</label>
              <select id="teacher" name="teacher" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Teacher')}}">
              </select>
            </div>

            <!-- Start date -->
            <div class="col-md-4 mb-4 form-group">
              <label for="start_on" class="form-label">Start date </label>
              <div class="input-group datepicker datepicker-disable-past" id="datepickerEnd">
                <input type="text" id="start_on" name="start_on" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y H:i:s', strtotime($row->start_on)) : ''}}" autocomplete="off" data-input>
                <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
              </div>
            </div>

            <!-- End date -->
            <div class="col-md-4 mb-4 form-group">
              <label for="end_at" class="form-label">End date </label>
              <div class="input-group datepicker datepicker-disable-past" id="datepickerEnd">
                <input type="text" id="end_at" name="end_at" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y H:i:s', strtotime($row->end_at)) : ''}}" autocomplete="off" data-input>
                <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
              </div>
            </div>

            <!-- Status -->
            {{-- <div class="col-md-4 mb-4">
              <label for="status" class="form-label">Status </label>
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="Status">
                <option value="">All</option>
                <option value="">Started</option>
                <option value="">About to start</option>
                <option value="">Upcoming</option>
              </select>
            </div> --}}

            <!-- Class Type -->
            <div class="col-md-4 mb-4">
              <label for="type" class="form-label">Class Type </label>
              <select id="type" name="type" class="form-select select2" data-allow-clear="true" data-placeholder="Type">
                <option value="both">Both</option>
                <option value="on">Online</option>
                <option value="off">Offline</option>
              </select>
            </div>

          </div>

          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="" data-page="{{__('adminstaticword.exam')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>class name</th>
          <th>status</th>
          <th>class type</th>
          <th>Semester</th>
          <th>schedule</th>
          <th>Time</th>
          <th>Actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/student/upcoming.js")}}'></script>
<script>
    var getMeetingDetails = "{{ route('student.myclass.getMeetingDetails') }}";
    var zoomPage = "{{ route('student.myclass.showMeeting') }}";
    var clearZoomSession = "{{ route('teacher.myclass.zoom.session') }}";
</script>
@endsection