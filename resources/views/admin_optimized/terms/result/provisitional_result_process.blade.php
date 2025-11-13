@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('terms.index')}}"> {{ __('adminstaticword.Terms')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Result') . ' ' . __('adminstaticword.Process'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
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
<div id="wizard-validation" class="bs-stepper mt-2 linear">
  <div class="bs-stepper-header">
    <div class="step" data-target="#account-details-validation">
      <button type="button" class="step-trigger" aria-selected="false" disabled="disabled">
        <span class="bs-stepper-circle">1</span>
        <span class="bs-stepper-label mt-1">
          <span class="bs-stepper-title">Result Process Inputs</span>
          <span class="bs-stepper-subtitle qtype">Choose Term & others Parameters</span>
        </span>
      </button>
    </div>
    <div class="line">
      <i class="ti ti-chevron-right"></i>
    </div>
    <div class="step active" data-target="#personal-info-validation">
      <button type="button" class="step-trigger" aria-selected="true">
        <span class="bs-stepper-circle">2</span>
        <span class="bs-stepper-label">
          <span class="bs-stepper-title">Provisional Result Process</span>
          <span class="bs-stepper-subtitle">Individual and Selective</span>
        </span>
      </button>
    </div>
    <div class="line">
      <i class="ti ti-chevron-right"></i>
    </div>
    <div class="step" data-target="#social-links-validation">
      <button type="button" class="step-trigger" aria-selected="false" disabled="disabled">
        <span class="bs-stepper-circle">3</span>
        <span class="bs-stepper-label">
          <span class="bs-stepper-title">Finalize Result Process</span>
          <span class="bs-stepper-subtitle">Final Process</span>
        </span>
      </button>
    </div>
  </div>
  <div class="bs-stepper-content">
    <form class="form-prov" id="form_provisional_list" action="{{route('terms.result_process.provisitional_result_process',$preprocess_id)}}" method="post">
      {{csrf_field()}}
      <div class="text-center mb-4">
        <button type="submit" id="provisitional_result_process" class="btn btn-primary btn-sm waves-effect waves-light" disabled="disabled"><i class="ti ti-arrow-right  ti-sm"></i> Result Process</button>
      </div>
      <table class="dt-row-grouping table table-bordered">
        <thead>
          <tr>
            <th class="border-1"><input type="checkbox" class="form-check-input"></th>
            <th>Semester</th>
            <th>Total Process Students</th>
            <th class="border-1">{{ __('adminstaticword.Action') }}</th>
            <th class="border-1"></th>
          </tr>
        </thead>
        <tbody>
          @foreach($provisional_list as $key => $provisional_row)
          <tr>
            <td class="border-1">
              {{$provisional_row->university_program_id}}_{{$provisional_row->program_id}}
            </td>
            <td>{{$provisional_row->semester_name}}</td>
            <td>{{$provisional_row->total_students}}</td>
            <td class="border-1">
              <div class="d-flex float-end gap-2">
                <a href="#" class="btn btn-label-primary btn-sm waves-effect waves-light form-view" data-title="Student Lists" data-action="{{route('terms.result.result_process_student_list',[$preprocess_id,$provisional_row->university_program_id,$provisional_row->program_id])}}"><i class="ti ti-arrow-right ti-sm"></i> Individual Process</a>
              </div>
            </td>
            <td class="border-1"><b>{{$provisional_row->program_name}}</b></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </form>
  </div>
</div>

@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/provisitional_result_process.js?v=".RELEASE_VERSION)}}'></script>
@endsection