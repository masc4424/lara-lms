@extends(theme_admin.'/layouts.master')
@section('title', 'Semester Attendance')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Semester Attendance</h5>
      @if($route_export != null)
        <button type="button" 
            class="btn btn-label-primary waves-effect form-export" 
            data-action="{{ $route_export }}"
            data-title="Export {{ $title }} as XLS file">
          <i class="ti ti-file-export me-1"></i> Export {{ $title }}
        </button>    
      @endif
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
          <div class="row justify-content-center1">

            <div class="col-md-4 mb-4">
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Terms') }}" data-next-id="university_program_id" data-next-url="{{route('ajax.getUniversityProgramByTerm')}}">
                <option value="">{{ __('adminstaticword.Term') }}</option>
                @foreach($terms as $term)
                <option value="{{$term->term_id}}">{{$term->term_name}}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4 mb-3">
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Programs')}}" data-next-id="program_id" data-next-url="{{ route('ajax.getTermCategoryByProgram') }}">
                <option value="">{{__('adminstaticword.Program')}}</option>
              </select>
            </div> 

            <div class="col-md-4 mb-3">
              <select id="program_id" name="program_id" class="form-select select2"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Semesters')}}">
                <option value="">{{__('adminstaticword.Semesters')}}</option>
              </select>
            </div>

          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="{{route('reports.semester_attendance')}}" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="submit" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">{{ __('adminstaticword.Search') }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="card mt-3">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('reports.semester_attendance')}}" data-page="Semester Attendance Report">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>STUDENT NAME</th>
          <th>COURSES</th>
          <th>CLASSES ATTENDED</th>
          
          <th>ATTENDANCE %</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var semesterAttendanceCourseUrl = "{{ route('reports.semester_attendance_course', ['user_id' => ':user_id', 'term_id' => ':term_id']) }}";
</script>
<script src='{{asset(theme."assets/page/semester_attendance.js?v=".time())}}'></script>
@endsection