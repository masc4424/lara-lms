@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('master_setup.index')}}">{{__('adminstaticword.master_setup')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{$master_setup->name}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{$master_setup_details->name}}</a>
</li>
@endsection
@section('title', __('adminstaticword.marks_division'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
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
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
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
      <h5 class="card-header">{{__('adminstaticword.marks_division')}}</h5>
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('result_formate_marks_division.create',$master_setup_details->result_formate_header_id)}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.marks_division') }} ({{$master_setup_details->name}})">
        <i class="ti ti-plus me-1"></i>{{ __('adminstaticword.marks_division') }}
      </a>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('result_formate_marks_division.index')}}" data-page="{{__('adminstaticword.marks_division')}}" data-hid="{{$master_setup_details->result_formate_header_id}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Grade') }}</th>
          <th>{{ __('adminstaticword.Scale') }} {{ __('adminstaticword.From') }}</th>
          <th>{{ __('adminstaticword.Scale') }} {{ __('adminstaticword.To') }}</th>
          <th>{{ __('adminstaticword.Point') }}</th>
          <th>{{ __('adminstaticword.Description') }}</th>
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
<script src='{{asset(theme."assets/page/result_formate_header.js?v=".time())}}'></script>
@endsection