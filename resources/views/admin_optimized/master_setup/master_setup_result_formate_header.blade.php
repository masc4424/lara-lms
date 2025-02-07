@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('master_setup.index')}}">{{__('adminstaticword.master_setup')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{$master_setup->name}}</a>
</li>
@endsection
@section('title', $master_setup_details->name)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/nouislider/nouislider.css")}}' />
  <style>
  .slider-labels {display: flex;justify-content: space-between;margin-top: 10px;}
  .slider-label {text-align: center;font-size: 11px;font-weight: bold;}
  .noUi-primary .noUi-base .noUi-origin .noUi-handle-lower {background: #dc3545 !important;}
</style>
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
      <h5 class="card-header">{{__('adminstaticword.Edit')}} {{$master_setup_details->name}} {{$master_setup->name}}</h5>
    </div>
  </div>
</div>
<form id="slider-form" method="post" action="{{route('result_formate_marks_division.update_scale',[$hid, $id])}}">
  {{ csrf_field() }}
  <div class="card">
    <div class="card-body">
      <!-- Labels for the ranges -->
      <div class="slider-labels">
        @foreach($marks_divisions as $key => $marks_division)
        <div class="slider-label" id="label{{$key+1}}"></div>
        <div class="slider-label-original d-none" id="label{{$key+1}}">{{$marks_division->name}}</div>
        @endforeach
      </div>
      <div class="noUi-primary mt-5 mb-5" id="slider-primary"></div>
      <div class="row">
        @foreach($marks_divisions as $key => $marks_division)
        <div class="col">
          <input type="hidden" name="result_formate_marks[{{$key}}][result_formate_marks_divition_id]" class="form-control" value="{{$marks_division->result_formate_marks_divition_id}}" />
          <input type="hidden" name="result_formate_marks[{{$key}}][marks_from]" id="@if($key>0) input{{$key}} @else input_mf{{$key}} @endif" class="form-control @if($key>0) slider-input @endif" value="{{ rtrim(rtrim($marks_division->marks_from, '0'), '.') }}" />
          <input type="hidden" name="result_formate_marks[{{$key}}][marks_to]" id="input_mt{{$key}}" class="form-control" value="{{ rtrim(rtrim($marks_division->marks_to, '0'), '.') }}" />
        </div>
        @endforeach
      </div>
      <h6 class="mt-3 text-uppercase">Last Updated</h6>
      <div class="card-datatable table-responsive" data-ajax-url="{{route('result_formate_marks_division.index')}}" data-page="{{__('adminstaticword.marks_division')}}" data-mid="{{$hid}}" data-hid="{{$master_setup_details->result_formate_header_id}}">
        <table class="datatables-ajax table table-bordered">
          <thead>
            <tr>
              <th>{{ __('adminstaticword.Grade') }}</th>
              <th>{{ __('adminstaticword.Scale') }}</th>
              <th>{{ __('adminstaticword.Point') }}</th>
              <th>{{ __('adminstaticword.Description') }}</th>
              <th class="text-center">{{ __('adminstaticword.Action') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
  <div class="submit-reset-button mt-2 float-end">
    <a class="btn btn-label-danger" href="{{route('master_setup.index')}}?code={{$master_setup->code}}">Cancel</a>
    <button class="btn btn-primary" type="submit">Save</button>
  </div>
</form>
@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/nouislider/nouislider.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/result_formate_header.js?v=".time())}}'></script>
@endsection