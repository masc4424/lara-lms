@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.elective') . ' ' . __('adminstaticword.Selection'))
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h4 class="card-header">{{ __('adminstaticword.elective') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Selection') }}</h4>
    </div>
  </div>
</div>

<div class="accordion mb-3" id="accordionExample1">
  @foreach ($core_program_student as $index => $core_student)
    <div class="card accordion-item">
      <h2 class="accordion-header" id="heading-{{ $index }}">
        <button
          type="button"
          class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }}"
          data-bs-toggle="collapse"
          data-bs-target="#collapse-{{ $index }}"
          aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
          aria-controls="collapse-{{ $index }}">
          {{ $core_student['university_program_name'] ?? '' }} 
          ({{ $core_student['program_name'] ?? '' }})   
          @if(permissionCheck(['under_development','All Permission']))
            <a href="javascript:void(0);" class="form-open" data-action="{{ route('student.semester_subject_application.show') }}" data-title="{{ __('adminstaticword.New') }}">
              <i class="ti ti-info-circle text-muted"></i>
            </a>
          @endif
        </button>
      </h2>
      <div id="collapse-{{ $index }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" aria-labelledby="heading-{{ $index }}" data-bs-parent="#accordionExample1">
        <div class="align-items-md-end d-flex justify-content-md-between mb-3 px-4">
          <h6 class="mb-0">{{ __('adminstaticword.Fundamental') }} {{ __('adminstaticword.Course') }}</h6>
        </div>
        
        <div class="accordion-body">
          <div class="card-datatable table-responsive">
            <table class="datatables-basic border table display nowrap">
              <thead>
                <tr>
                  <th style="width: 5%;"><input type="checkbox" checked disabled></th>
                  <th style="width: 50%;">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}</th>
                  <th style="width: 25%;">{{ __('adminstaticword.semester') }}</th>
                  <th style="width: 20%;">{{ __('adminstaticword.Status') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($core_student['core_courses'] as $course)
                  <tr>
                    <td style="width: 5%;"><input type="checkbox" checked disabled></td>
                    <td style="width: 50%;">
                      {{ $course['course_name'] }}<br>
                      <small class="text-muted">[Course Code: {{ $course['course_code'] }}]</small>
                    </td>
                    <td style="width: 25%;">{{ $core_student['program_name'] }}</td>
                    <td style="width: 20%;">
                      @if (!empty($course['course_student_id']))
                        <span class="badge bg-label-success">Assigned</span>
                      @else
                        <span class="badge bg-label-warning">Not Assigned</span>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div> 

          @if (!empty($core_student['elective_courses']) && count($core_student['elective_courses']) > 0)
            <h6>{{ __('adminstaticword.Elective') }} {{ __('adminstaticword.Course') }}</h6>

            <form action="{{ route('student.semester_subject_application.apply_course') }}" method="POST">
              @csrf
              <input type="hidden" name="university_program_id" value="{{ $core_student['university_program_id'] }}">            
              <div class="card-datatable table-responsive">
                <table class="datatables-basic border table display nowrap">
                  <thead>
                    <tr>
                      <th><input type="checkbox" id="select-all-{{ $index }}" class="select-all-checkbox" data-index="{{ $index }}"></th>
                      <th style="width: 50%;">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Name') }}</th>
                      <th style="width: 25%;">{{ __('adminstaticword.semester') }}</th>
                      <th style="width: 20%;">{{ __('adminstaticword.Status') }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($core_student['elective_courses'] as $course)
                      <tr>
                        <td style="width: 5%;">
                          <input type="checkbox" 
                                name="course_ids[]" 
                                class="course-checkbox-{{ $index }} course-checkbox bg-primary" 
                                value="{{ $course['course_id'] }}" 
                                {{ $course['is_enrolled'] || !empty($course['application_id']) ? 'checked disabled' : '' }}>
                        </td>
                        <td style="width: 50%;">
                          {{ $course['course_name'] }}<br>
                          <small class="text-muted">[Course Code: {{ $course['course_code'] }}]</small>
                        </td>
                        <td style="width: 25%;">{{ $core_student['program_name'] }}</td>
                        <td style="width: 20%;">
                          @if ($course['is_enrolled'])
                            <span class="badge bg-label-success">Assigned</span>
                          @elseif (!empty($course['application_id']))
                            @if($course['status'] == 'r')
                              <span class="badge bg-label-danger">Rejected</span>
                            @elseif($course['status'] == 'a')
                              <span class="badge bg-label-warning">Applied</span>
                            @else
                              <span class="badge bg-label-success">Approved</span>
                            @endif
                          @else
                            <span class="badge bg-label-warning">Not Assigned</span>
                          @endif
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                <span>{{ __('adminstaticword.application_status') }} : 
                  @if($core_student['primary_status'] == 'r')
                    <span class="badge bg-label-danger">{{ __('adminstaticword.Rejected') }}</span>
                  @elseif($core_student['primary_status'] == 'a')
                      <span class="badge bg-label-warning">{{ __('adminstaticword.Applied') }}</span>
                  @else($core_student['primary_status'] == 'ap')
                      <span class="badge bg-label-success">{{ __('adminstaticword.Approved') }}</span>
                  @endif
                </span>
                <button type="submit" class="btn btn-primary">{{ __('adminstaticword.Apply') }}</button>
              </div> 
            </form>
          @endif
        </div>
      </div>
    </div>
  @endforeach
</div>

@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student/semester_subject_application.js?v=".RELEASE_VERSION)}}'></script>
@endsection