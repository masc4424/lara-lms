@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Setup</a>
</li>
@endsection
@section('title', __('adminstaticword.Venue'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.css")}}' />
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
      <h5 class="card-header">{{__('adminstaticword.Venue')}} {{__('adminstaticword.Settings')}}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        @if(permissionCheck(['venue_create','All Permission']))
        <a href="{{route('venue.add_venue')}}" class="btn btn-primary">
          <i class="ti ti-plus me-1"></i>{{ __('adminstaticword.Add') }} {{ __('adminstaticword.Venue') }}
        </a>
        @endif
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.Center') }}</th>
          <th>{{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Type') }}</th>        
          <th>{{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Room') }} {{ __('adminstaticword.Code') }}</th>
          <th>{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Capacity') }}</th>
          <th>{{ __('adminstaticword.Actual') }} {{ __('adminstaticword.Capacity') }}</th>
          <th>{{ __('adminstaticword.Default') }} {{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.Default') }} {{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Venue') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "Venue",
  ajaxUrl = "{{route('venue.index')}}";
  ajaxChangeDefaultStatusUrl = "{{route('venue.change_default_status')}}";
  ajaxExamVenueUrl = "{{route('venue.change_exam_venue')}}"
</script>
<script src='{{asset(theme."assets/page/venue.js?v=".RELEASE_VERSION)}}'></script>
@endsection