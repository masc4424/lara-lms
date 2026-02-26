@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.Course'))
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

<!-- ========================= -->


<div class="row g-2 mb-2">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Course</h5>   
    </div>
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
          
          <form class="row g-2" method="get" action="#" enctype="multipart/form-data">
            {{-- <div class="col-md-2 mb-3">
              <div class="form-group">
                <input type="search" class="form-control" placeholder="{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}" name="course_code" id="course_code" aria-controls="DataTables_Table_0" maxlength="30">
              </div>
            </div>
            <div class="col-md-2 mb-3">
              <div class="form-group">
                <input type="search" class="form-control" placeholder="{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}" name="course_name" id="course_name" aria-controls="DataTables_Table_0" maxlength="30">
              </div>
            </div> --}}
          {{-- <div class="col-md-4 mb-3">
            <div class="form-group">
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-action="{{ route('student.course.getsemesterbyprogram') }}">
                <option value="">Select Program</option>
                @foreach ($programs as $program)
                  <option value="{{ $program->university_program_id }}" 
                    {{ count($programs) === 1 ? 'selected' : '' }}>
                    {{ $program->name }} ({{ $program->code }})
                  </option>
                @endforeach
              </select>
            </div>
          </div>
            <div class="col-md-4 mb-3">
              <div class="form-group">
                <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-action="{{route('student.course.getcoursebysemester')}}">
                  <option value="">Select {{ __('adminstaticword.Semester') }}</option>
                  
                </select>
              </div>
            </div> --}}
            <div class="col-md-4 mb-3">
                <div class="form-group">
                  <label class="form-label">Course Status</label>
                  <select id="course_status_filter" name="course_status_filter" class="form-select select2">
                    <option value="in_progress">In Progress</option>
                    <option value="all">All Courses</option>
                    <option value="completed">Completed</option>
                  </select>
                </div>
              </div>
            
            <div class="justify-content-center mt-3 text-center">
             
              <a href="" class="btn btn-label-primary waves-effect">
                  Reset
              </a>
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

<!-- ====================== -->

@php
 // echo "<pre>";
 //   print_r($programs);
 //echo "</pre>";
@endphp


<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
         {{-- <th>{{ __('adminstaticword.Term') }}</th>  !--}}
          <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}</th>
          {{-- <th>{{ __('adminstaticword.Program') }}</th>
          <th>{{ __('adminstaticword.Semester') }}</th>
          <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }}</th>
          <!-- <th>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}</th> -->
          <th>{{ __('adminstaticword.Instructors') }}</th> --}}
        
          <th>{{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.Certificate') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Course')}}",
    ajaxUrl = "{{route('student.course.index')}}",
    ajaxUpdateStatusUrl = "{{route('course.change_status')}}";


$(document).ready(function() {
  // Check if a program is auto-selected and trigger change event
  var programSelect = $('#university_program_id');
  if (programSelect.val() && programSelect.val() !== '') {
    // Small delay to ensure DOM is fully loaded
    setTimeout(function() {
      programSelect.trigger('change');
    }, 100);
  }
});

</script>
<script src='{{asset(theme."assets/page/student/course.js?v=".time())}}'></script>
@endsection