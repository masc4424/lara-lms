@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.Users") }}</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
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
      <h5 class="card-header">{{ $title }} </h5>



      <div><a href="{{route('student.procedurePasswordChange')}}" class="btn btn-primary waves-effect waves-light">Update Password</a>
        {{--<a class="nav-link float-end mt-2" href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-placement="bottom" aria-label="If a student date of birth is missing, will need to reset their password manually through the Student Password Change menu." data-bs-original-title="If a student date of birth is missing, will need to reset their password manually through the Student Password Change menu.">
                      <i class="ti ti-help ti-md"></i>
                    </a>!--}}</div> 
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table display nowrap">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Role') }}</th>
          @if(($is_staff) || ($is_teacher))
          <th>{{ __('adminstaticword.Account') }}</th>
          @else
          <th>{{ __('adminstaticword.Program') }}</th>
          @endif
          <th>{{ __('adminstaticword.Email') }}</th>
          <th>{{ __('adminstaticword.DOB') }}</th>
          <th>{{ __('adminstaticword.Mobile') }}</th>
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
  var page = "{{ $title }}",
      ajaxUrl = "{{ $route_list }}",
      ajaxUrlAccountRole = "{{ $route_list }}",
      ajaxUpdateStatusUrl = "{{ $route_change_status }}",
      isStudent = "{{ $is_student }}",
      requiredRole = "{{ $required_role }}";
      isActionVisible = "{{ $action_column }}";   
  </script>
  <script src='{{asset(theme."assets/page/bulk_reset_password_student.js")}}'></script>
@endsection