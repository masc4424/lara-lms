@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<span class="text-black">{{__('adminstaticword.Curriculum')}}</span>
</li>
<li class="breadcrumb-item">
	<a href="{{route('course-mst.index')}}">{{__('adminstaticword.course_master')}}</a>
</li>
<li class="breadcrumb-item">
	<span class="text-black">{{$course->course_name}}</span>
</li>
@endsection
@section('title', __('adminstaticword.CourseOutcomes'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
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
<style type="text/css">
  .truncate_co_details {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 567px;
}
</style>
<div class="chatify-d-flex chatify-justify-content-between chatify-align-items-center mb-2">
  <a href="{{route('course-mst.index')}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
</div>
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.CourseOutcomes')}} (CO)<br /><span class="form-label">{{$course->course_name}} ({{$course->course_code}})</span></h5>
      @if(permissionCheck(['co_create','All Permission']))
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('course.co.active_course_copo_add',$course_id)}}"  data-bs-toggle="modal">
          <i class="ti ti-plus me-1"></i> CO
        </a>
      @endif
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="" data-page="Course Outcomes (CO)">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>co Number</th>
          <th>Details</th>
          <th>{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var ajaxUpdateStatusUrl = "{{route('course.co.change_status_co')}}";
</script>
<script src='{{asset(theme."assets/page/course_outcomes.js")}}'></script>
@endsection