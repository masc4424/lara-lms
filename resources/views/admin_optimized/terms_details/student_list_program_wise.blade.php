@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('terms_details.index')}}">{{__('adminstaticword.Terms')}} {{ __("adminstaticword.details") }}</a>
</li>
<li class="breadcrumb-item">
  <a href="#">{{$program_name->name}}</a>
</li>
@endsection
@section('title', __('adminstaticword.student') . ' ' . __('adminstaticword.list') )
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
@endsection
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{$program_name->name}}</h5>      
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="accordion mt-3" id="accordionExample">
    @php $key=0; @endphp
    @foreach($semester_wise_courses as $semester_wise_course)
    <div class="card accordion-item @if($key==0) active @endif">
      <h5 class="accordion-header" id="heading{{$semester_wise_course['semester_id']}}">
        <button type="button" class="accordion-button fw-bold fs-5 @if($key>0) collapsed @endif" data-bs-toggle="collapse" data-bs-target="#semester{{$semester_wise_course['semester_id']}}" aria-expanded="true" aria-controls="semester{{$semester_wise_course['semester_id']}}">
          {{$semester_wise_course['semester_name']}}
        </button>
      </h5>
      <div id="semester{{$semester_wise_course['semester_id']}}" class="accordion-collapse collapse @if($key==0) show @endif" data-bs-parent="#accordionExample">
        <div class="accordion-body px-0">
          <div class="card-datatable table-responsive">
            <table class="datatables-basic table table-bordered table-responsive display nowrap">
              <thead>
                <tr>
                  <th rowspan="2">Student Name</th>
                  <th rowspan="2">Email</th>
                  <th rowspan="2">Compulsory</th>
                  <th rowspan="2">Optional</th>
                  <th rowspan="2">Total</th>
                  <th colspan="{{count($semester_wise_course['courses'])}}" class="text-center">{{$semester_wise_course['semester_name']}} - All Courses</th>
                  <th rowspan="2">Remarks</th>
                </tr>
                <tr>
                  @foreach($semester_wise_course['courses'] as $course)
                  <th>{{$course['course_title']}}</th>
                  @endforeach
                </tr>
              </thead>
              <tbody>
                @if(isset($semester_wise_course['student']))
                @foreach($semester_wise_course['student'] as $student)
                <tr>
                  <td>{{$student['full_name']}}</td>
                  <td>{{$student['email']}}</td>
                  <td>{{$student['get_number_of_core']}}/{{$student['number_of_core_course']}}</td>
                  <td>{{$student['get_number_of_electriv']}}/{{$student['number_of_elective_course']}}</td>
                  <td>{{$student['get_course']}}/{{$student['total_course']}}</td>
                  @foreach($semester_wise_course['courses'] as $course)
                  <td>
                    @if(isset($student_course[$student['program_student_id']][$course['course_id']]))
                    <span class="badge badge-center rounded-pill bg-success"><i class="ti ti-check"></i></span>
                    @else
                    X
                    @endif
                  </td>
                  @endforeach
                  <td>
                    @if ($student['get_number_of_core'] < $student['number_of_core_course'] || $student['get_number_of_core'] > $student['number_of_core_course'])
                      <p>Core subject mismatch</p>
                    @endif
                    @if ($student['get_number_of_electriv'] < $student['number_of_elective_course'] || $student['get_number_of_electriv'] > $student['number_of_elective_course'])
                      <p>Elective subject mismatch</p>
                    @endif
                  </td>
                </tr>
                @endforeach
                @endif
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    @php $key++ @endphp
    @endforeach
  </div>
</div>
<div class="card">
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var title = "<h6>{{__('adminstaticword.student'). ' ' . __('adminstaticword.list') }} </h6>";
  var columns = [0,1,2,3,4,5,6,7];
</script>
<script src='{{asset(theme."assets/page/student_list_program_wise.js?v=".RELEASE_VERSION)}}'></script>
@endsection