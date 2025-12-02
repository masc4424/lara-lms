@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('terms_details.index')}}">{{__('adminstaticword.Terms')}} {{ __("adminstaticword.details") }}</a>
</li>
<li class="breadcrumb-item">
  <a href="#">{{$term_details->term_name}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Program') . ' ' . __('adminstaticword.list'))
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

@php
$active_cls = "";
$collapsed = "collapsed";
$aria_expanded = "false";
@endphp
@if(isset($university_program_id) && $university_program_id != '' || isset($department_id) && $department_id != '')
@php
$active_cls = "active";
$collapsed = "";
$aria_expanded = "true";
@endphp
@endif


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Program')}}  {{ __("adminstaticword.list") }}</h5>      
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item {{$active_cls}}" 
    >
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button {{$collapsed}}"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="{{$aria_expanded}}"
          aria-controls="accordionTwo">
          {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
        </button>
      </h2>
      <form method="get">
        
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-3 mb-2">
              <select id="department_id" name="department_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Department" style="width:100%" data-next-url="{{route('ajax.getUniversityProgramByDepartment')}}" data-next-id="university_program_id">
                <option value="">Select Department</option>
                @if(isset($departments) && !empty($departments))
                @foreach($departments as $department)
                <option value="{{$department->academic_struct_id}}">{{$department->name}}</option>                
                @endforeach
                @endif
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Program" style="width:100%">
                <option value="">Select Program</option>
        {{--        @if(isset($programs) && !empty($programs))
                @foreach($programs as $program)
                <option value="{{$program->university_program_id}}" @if(isset($university_program_id) && $university_program_id != '' && $university_program_id == $program->university_program_id) selected @endif >{{$program->name}}</option>
                @endforeach
                @endif  !--}}
              </select>
            </div>
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="{{route('terms_details.terms_wise_program_details', $term_id)}}" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="submit" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">{{ __('adminstaticword.Search') }}</button>
          </div>
        </div>
      </div>
      </form>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>{{ __('adminstaticword.program') }} {{ __('adminstaticword.name') }}</th>
          <th>No. of registered students</th>
          <th>{{ __('adminstaticword.Department') }}</th>
          <th>{{ __('adminstaticword.Course') }}</th>          
        </tr>
      </thead>
      <tbody>
        @foreach($programs_list as $key => $value)
        <tr>
          <td>{{$value->name}} ({{$value->code}})</td>
          <td>
            <a href="{{ route('terms_details.student_view_by_program', [$value->university_program_id, $value->term_id]) }}">
              {{ $value->number_student }}
            </a>
          </td>
          <td style="width: 284.422px;">{{$value->department}}</td>
          <td>
            <div class="dropdown">            
              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
              <ul class="dropdown-menu">
                <!-- First Option -->
                <li>
                  <a href="{{ route('terms_details.course_view_by_program',[$value->university_program_id,$value->term_id]) }}" class="dropdown-item">
                    Program Course
                  </a>
                  <div class="dropdown-divider"></div>
                </li>
                <!-- Second Option -->
                <li>
                  <a href="{{ route('terms_details.student_view_by_program',[$value->university_program_id,$value->term_id]) }}" class="dropdown-item">
                    Student Course
                  </a>
                </li>
              </ul>
            </div>
          </td>
        </tr>
       @endforeach 
      </tbody>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var title = "{{ __('adminstaticword.Program') . ' ' . __('adminstaticword.list') }}";
  var columns = [0,1];

@if(isset($university_program_id) && $university_program_id != '' || isset($department_id) && $department_id != '')
//  $('.accordion-button').trigger('click');
@endif
  
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".RELEASE_VERSION)}}'></script>
@endsection