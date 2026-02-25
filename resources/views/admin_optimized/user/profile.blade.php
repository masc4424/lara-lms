@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.Users") }}</a>
</li>
<li class="breadcrumb-item">
  <a href={{$route_list}}>{{$parent_title}}</a>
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
@endsection
@section('body')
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
  <!-- User-detail Sidebar -->
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
    {!! $profile_leftbar !!}
  </div>
  <!--/ User Sidebar -->
  <!-- User Content -->
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
    <div class="row">
      <div class="col-12">
        <ul class="nav nav-pills" role="tablist">
          @if(permissionCheck(['user_profile_account_tab','All Permission']))
          <li class="nav-item" role="presentation">
            <a class="nav-link active" 
              href="javascript:void(0);" 
              aria-selected="true">
              <i class="tf-icons ti ti-users ti-xs me-1"></i>
              {{ __('adminstaticword.Account') }}
            </a>
          </li>
          @endif
          @if ($is_student)
            @if(permissionCheck(['student_profile_program_details_tab','All Permission']))
            <li class="nav-item me-2" role="presentation">
              <a class="nav-link" 
                href="{{$program_details}}" 
                aria-selected="true" 
                tabindex="-1">
                <i class="tf-icons ti ti-school ti-xs me-1"></i>
                {{ __('adminstaticword.Program') }} {{ __('adminstaticword.Detail') }}
              </a>
            </li>
            @endif
          @endif
          @if($course_details)
            @if(permissionCheck(['student_profile_course_details_tab','All Permission']))
            <li class="nav-item me-2" role="presentation">
              <a class="nav-link" 
                href="{{$course_details}}" 
                aria-selected="true" 
                tabindex="-1">
                <i class="tf-icons ti ti-book ti-xs me-1"></i>
                {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Detail') }}
              </a>
            </li>
            @endif
          @endif
          @if(permissionCheck(['user_profile_security_tab','All Permission']))
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{$route_security}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-lock ti-xs me-1"></i>
              {{ __('adminstaticword.Security') }}
            </a>
          </li>
          @endif
          @if($is_student)
            @if(permissionCheck(['student_profile_basic_information_tab','All Permission']))
              <li class="nav-item" role="presentation">
                <a class="nav-link" 
                  href="{{$route_basic_information}}" 
                  aria-selected="true" 
                  tabindex="-1">
                  {{ __('adminstaticword.Basic') }} {{ __('adminstaticword.Information') }}
                </a>
              </li>
            @endif
          @endif
        </ul>
      </div>
      @if($is_student)
      <div class="col-12">
        @if(permissionCheck(['change_academic_info','All Permission']))
              <a class="btn btn-label-primary mt-3" 
                href="{{$route_change_academic_info}}"
                aria-selected="true" 
                tabindex="-1">
                <i class="tf-icons ti ti-certificate ti-xs me-1"></i>
                Change Academic Info.
              </a>
        @endif
      </div>
      @endif
    </div>
    @if($is_teacher)
    <div class="card mt-3">
      <div class="card-body">
          <div class="row">
            <div class="col-12">
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                <h5 class="card-header">{{ __("adminstaticword.RolesAndAccount") }}</h5>
                @if(permissionCheck(['add_user_account','All Permission']))
                <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{$account_role_url}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Account') }}">
                  <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Account") }}
                </a>
                @endif
              </div>
            </div>
          </div>
          <div class="card-datatable table-responsive">
            <table class="datatables-ajax-a table">
              <thead>
                <tr>
                  <th>{{ __('adminstaticword.Account') }}</th>
                  <th>{{ __('adminstaticword.Role') }}</th>
                  @if (!$is_student)
                    <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                  @endif
                </tr>
              </thead>
            </table>
          </div>
      </div>
    </div>
    @endif
    @if(permissionCheck(['deactivate_user_account','All Permission']))
    <div class="card mt-3">
      <h5 class="card-header">Deactivate {{ __("adminstaticword.Account") }}</h5>
      <div class="card-body">
        <form id="validation-form-2" class="g-3" action="{{$route_delete}}" method="post">
          {{ csrf_field() }}
          <div class="form-group mb-4">
            <input class="form-check-input" type="checkbox" name="accountActivation" id="accountActivation">
            <label class="form-check-label" for="accountActivation">I confirm this account to be deactivated</label>
            <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
          </div>
          <button type="submit" class="btn btn-danger deactivate-account waves-effect waves-light">Deactivate {{ __("adminstaticword.Account") }}</button>
          <input type="hidden">
        </form>
      </div>
    </div>
    @endif
  </div>
  <!--/ User Content -->
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    ajaxUrlAccountRole = "{{ $ajaxUrlAccountRole }}",
    isStudent = "{{ $is_student }}",
    requiredRole = "{{ $required_role }}";
</script>
<script src='{{asset(theme."assets/page/my-profile.js?v=".RELEASE_VERSION)}}'></script>
@endsection