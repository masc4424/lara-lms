@extends(theme_admin.'/layouts.master')
@section('title', __('adminstaticword.SemesterGradeCard'))
@section('body')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4">
      <h4 class="card-header">
        <a href="{{route('grading-certificate.marksheet.index')}}">
          <i class="ti ti-arrow-left text-muted"></i>
        </a>
        {{ __('adminstaticword.Student') }} {{ __('adminstaticword.SemesterGradeCard') }}
      </h4>
      <div class="d-flex justify-content-end gap-2">
        {{-- <a href="" class="btn btn-label-primary waves-effect waves-light">Regenerate</a> --}}
        <a href="{{route('student_marksheet_print.bulk_marksheet_print', [$term_id, $university_program_id, $program_id])}}" id="print-all-btn" class="btn btn-primary waves-effect waves-light disabled">Print All</a>
      </div>
    </div>
  </div>
</div>
<div class="mx-4 text-black mb-3">
  <small>{{$term->term_name}}</small> &bull;
  <small>{{$university_program->name}} ({{$university_program->code}})</small> &bull;
  <small>{{$program->name}}</small>
</div>
<div class="row">
  <div class="col-md mb-4 mb-md-2">
    <div class="card">
      <div class="card-datatable table-responsive" data-ajax-url="" data-page="{{__('adminstaticword.Students')}}">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th></th>
              <th>{{ __('adminstaticword.student') }} {{ __('adminstaticword.name') }}</th>
              <th>{{ __('adminstaticword.Semester') }}</th>
              <th>{{ __('adminstaticword.Marksheet') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/student_list_new_marksheet.js?v=".time())}}'></script>
@endsection