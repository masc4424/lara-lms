@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Setup</a>
</li>
@endsection
@section('title', __('adminstaticword.Semester'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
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
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Semester')}}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        @if(permissionCheck(['semester_create','All Permission']))
          <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" 
            data-bs-toggle="popover"
            data-bs-placement="bottom"
            data-bs-content="Click here to add {{ __('adminstaticword.Semester') }} in this organization"
            data-action="{{route('courseprogram.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Semester') }}">
            <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Semester") }}
          </a>
        @endif
        @if(permissionCheck(['bulkimport','All Permission']))
          <a href="{{route('bulkimport.index')}}" class="btn btn-label-primary waves-effect waves-light"><i class="ti ti-upload me-1"></i> Bulk Upload</a>
        @endif
      </div>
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
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-6 mb-4">
              <input type="text" name="name" id="name" value="" placeholder="Name" class="form-control" maxlength="30">
            </div>
            <div class="col-md-6 mb-4">
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="All Statuses">
                <option value="">Status</option>
                <option value="y">Active</option>
                <option value="n">Inactive</option>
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
  <div class="card-datatable table-responsive" data-ajax-url="{{route('courseprogram.index')}}" data-page="{{__('adminstaticword.Semester')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Semester') }} {{ __('adminstaticword.Title') }}</th>
          <th>{{ __('adminstaticword.Semester') }} {{__('Type')}}</th>
          <th>{{ __('adminstaticword.Promote') }} {{ __('adminstaticword.From') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/program.js?v=".RELEASE_VERSION)}}'></script>
@endsection