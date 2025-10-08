@extends(theme_admin.'/layouts.master')
@section('title', __('adminstaticword.Email').' '.__('adminstaticword.Template'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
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

<form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
  @csrf
  <div class="d-flex justify-content-between">
    <div class="col-md-4 col-sm-12">
      <div class="form-group">
        <select id="template_id" name="template_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Template') }}">
          <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Template') }}</option>
          @foreach($email_template as $template)
          <option value="{{ $template->code }}">{{ $template->name }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div>
    <button class="btn btn-primary waves-effect waves-light float-end button-save-email" type="submit">
      @if(!empty($row)) Save Changes @else Save @endif
    </button>
    </div>
  </div>
  <div class="form-group mt-3 mb-3">
    <div id="email_template_form">
      <div class="d-flex justify-content-center align-items-center" style="height: 100px;">
        <span class="text-muted">Please Select Template</span>
      </div>
    </div>
  </div>
</form>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
@endsection
@section('scripts')
  <script type="text/javascript">
    var route_update_form = "{{route('email_template.update')}}";
    var route_edit_form = "{{route('email_template.edit_form')}}";
  </script>
  <script src='{{asset(theme."assets/page/email_template.js")}}'></script>
@endsection