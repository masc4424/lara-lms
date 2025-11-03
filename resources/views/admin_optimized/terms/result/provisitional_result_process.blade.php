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
          <span class="bs-stepper-subtitle">View Student & Finalize the Process</span>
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
          <span class="bs-stepper-title">Final Result Process</span>
          <span class="bs-stepper-subtitle">Run the Process</span>
        </span>
      </button>
    </div>
  </div>
  <div class="bs-stepper-content">
    <table class="dt-row-grouping table">
      <thead>
        <tr>
          <th><input type="checkbox" class="form-check-input"></th>
          <th>Semester</th>
          <th>Total Process Students</th>
          <th>{{ __('adminstaticword.Action') }}</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @foreach($provisional_list as $key => $provisional_row)
        <tr>
          <td>
            {{$provisional_row->university_program_id}}_{{$provisional_row->program_id}}
          </td>
          <td>{{$provisional_row->semester_name}}</td>
          <td>{{$provisional_row->total_students}}</td>
          <td>
            <div class="d-flex float-end gap-2">
              <a href="#" class="btn btn-label-success btn-sm waves-effect waves-light form-view" data-title="Student Lists" data-action="{{route('terms.result.provisitional_student_list',[$provisional_row->university_program_id,$provisional_row->program_id])}}"><i class="ti ti-eye ti-sm"></i> View Students</a>
              <form class="form-prov" id="form_provisional_list_{{$key}}" action="{{route('terms.result_process.provisitional_result_process',$provisional_row->term_id)}}" method="post">
              {{csrf_field()}}
              <input type="hidden" name="term_id" value="{{$provisional_row->term_id}}"/>
              <input type="hidden" name="university_program_id" value="{{$provisional_row->university_program_id}}"/>
              <input type="hidden" name="program_id" value="{{$provisional_row->program_id}}"/>
              <button type="submit" class="btn btn-label-primary btn-sm waves-effect waves-light"><i class="ti ti-arrow-right  ti-sm"></i> Finalize the Process</button>
              </form>
            </div>
          </td>
          <td><b>{{$provisional_row->program_name}}</b></td>
        </tr>
        @endforeach
      </tbody>
    </table>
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