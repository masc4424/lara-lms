@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
@endsection
@section('title', 'Students')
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
      <h4 class="card-header">Mentor Name: {{$mentor_name}}</h4>
      <div class="d-flex justify-content-md-between gap-2">
        {{-- @if(permissionCheck(['under_development','All Permission'])) --}}
          <a href="{{ route('mentors.student_add', $mentor_id) }}" class="btn btn-outline-primary waves-effect waves-light">
            <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Student") }}
          </a>
        {{-- @endif --}}
        @if(permissionCheck(['under_development','All Permission']))
          <a href="{{ route('bulkimport.index')}}" class="btn btn-primary waves-effect waves-light">
            {{ __("adminstaticword.bulk_upload") }}
          </a>
        @endif
      </div>
    </div>
  </div>
</div>

@if($assign_student == 0)
  <div class="card d-flex align-items-center justify-content-center mb-2">
    <h5 class="text-center mb-2 mt-4">{{ __("adminstaticword.no_student") }}</h5>
    <div class="text-center mb-1 mt-2">      
      <img class="h-px-250" src="{{ asset('images/mentor/no_student.png') }}" alt="no_student">
    </div>
    <a href="{{ route('mentors.student_add', $mentor_id) }}" class="btn btn-primary waves-effect waves-light mb-5">
      <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Students") }}
    </a>
  </div>
@else
  <div class="card">
    <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('mentors.students', $mentor_id)}}" data-page="{{__('adminstaticword.Student')}}">
      <table class="datatables-ajax table">
        <thead>
          <tr>
            <th></th>
            <th>{{ __('adminstaticword.Mentee') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Program') }}</th>
            <th>{{ __('adminstaticword.semester') }}</th>
            <th>{{ __('adminstaticword.Session') }}</th>
            <th class="text-center">{{ __('adminstaticword.Action') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
@endif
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
<script src='{{asset(theme."assets/page/mentor_assign_student.js?v=".RELEASE_VERSION)}}'></script>
@endsection