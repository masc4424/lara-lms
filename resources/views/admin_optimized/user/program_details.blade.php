@extends(theme_admin.'/layouts.master')
@section('parent_url', $parent_url)
@section('parent_title', $parent_title)
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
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
<style type="text/css">
.text-truncate
{
  vertical-align: top;
}
.remov_buttom_line {
    border-bottom: 1px;
}
.readonly-prog {
    background-color: #f6f6f6;
}
.readonly-prog:focus, .readonly-prog:focus {
    background-color: #f6f6f6 !important;
}
</style>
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
            <a class="nav-link" 
              href="{{$route_profile}}" 
              aria-selected="true">
              <i class="tf-icons ti ti-users ti-xs me-1"></i>
              {{ __('adminstaticword.Account') }}
            </a>
          </li>
          @endif
          @if ($is_student)
            @if(permissionCheck(['student_profile_program_details_tab','All Permission']))
            <li class="nav-item me-2" role="presentation">
              <a class="nav-link active" 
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
    <div class="row">
      <div class="col-12">
          <div class="card mt-3">
            <div class="card-body">
              <div class="col-12">
                <h6 class="mt-2 mb-4">{{ __('adminstaticword.Program') }} {{ __('adminstaticword.Details') }}</h6>
                <hr class="mt-2" />
              </div>
              <div class="row">
                <div class="col-12 mb-4">
                    <table class="table datatables-ajax card-datatable" data-ajax-url="{{ $route_list }}" data-page="{{ $title }}">
                        <thead>
                            <tr>
                              <th></th>
                              <th class="text-truncate">{{ __('adminstaticword.Program') }} {{ __('adminstaticword.Name') }}</th>
                              <th class="text-truncate">{{ __('adminstaticword.Semester') }}</th>
                              <th class="text-truncate">Student Enrolled Date</th>
                            </tr>
                        </thead>
                    </table>
                </div>
              </div>
            </div>
          </div>
      </div>
    </div>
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
    isStudent = "{{ $is_student }}",
    requiredRole = "{{ $required_role }}";
</script>
<script src='{{asset(theme."assets/page/user_program_details.js?v=".RELEASE_VERSION)}}'></script>
@endsection