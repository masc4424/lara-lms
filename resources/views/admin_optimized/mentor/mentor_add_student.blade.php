@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.Mentors") }}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.Students") }}</a>
</li>
@endsection
@section('title', __('adminstaticword.Add') . ' ' . __('adminstaticword.Student'))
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
      <div class="d-flex mb-2">
        @if(permissionCheck(['mentor_student_list','All Permission']))
          <a href="{{route('mentors.students',$mentor_id)}}" class="mt-1 me-1"><i class="fas fa-arrow-left"></i></a>
        @endif
        <h4 class="card-header">{{__('adminstaticword.Add')}} {{__('adminstaticword.Students')}}</h4>
      </div>
    </div>
  </div>
</div>

<form id="assignMentorForm" method="POST" action="{{ route('mentors.assign_student', $mentor_id) }}">
  @csrf
  <div class="card">
    <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{ route('mentors.student_add', $mentor_id) }}"  data-page="{{__('adminstaticword.Student')}}">
      <table class="datatables-ajax table">
        <thead>
          <tr>
            <th></th>
            <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Email') }}</th>
            <th>{{ __('adminstaticword.mobile') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
  <div class="d-flex justify-content-end gap-2 mb-4 mt-4 mx-2">
    <button type="reset" class="btn btn-label-secondary waves-effect waves-light">
      {{ __("adminstaticword.cancel") }}
    </button>
    {{-- <button type="submit" class="btn btn-primary waves-effect waves-light">
      {{ __("adminstaticword.assign_student") }}
    </button> --}}
    <button type="submit" class="btn btn-primary waves-effect waves-light">
      {{ __("adminstaticword.assign_student") }}
    </button>
  </div>
</form>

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
<script src='{{asset(theme."assets/page/mentor_add_student.js?v=".RELEASE_VERSION)}}'></script>
@endsection