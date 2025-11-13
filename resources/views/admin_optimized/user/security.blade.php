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
          @if(isset($course_details))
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
            <a class="nav-link active" 
              href="javascript:void(0);" 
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
        <form id="validation-form-3" class="g-3" method="post" enctype="multipart/form-data">
          {{ csrf_field() }}
          <div class="card mt-3">
            <div class="card-body">
              <div class="col-12">
                <h6 class="mt-2 mb-4">{{ __('adminstaticword.Change') }} {{ __('adminstaticword.Password') }}</h6>
                <hr class="mt-2" />
              </div>
              <div class="row">
                <div class="mb-3 col-md-6 form-password-toggle">
                  <label class="form-label" for="newPassword">{{ __('adminstaticword.NewPassword') }}</label>
                  <div class="form-group">
                    <div class="input-group input-group-merge">
                      <input
                        class="form-control"
                        type="password"
                        id="newPassword"
                        name="new_password"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                      <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                    </div>
                  </div>
                </div>
                <div class="mb-3 col-md-6 form-password-toggle">
                  <label class="form-label" for="confirmPassword">Confirm {{ __('adminstaticword.NewPassword') }}</label>
                  <div class="form-group">
                    <div class="input-group input-group-merge">
                      <input
                        class="form-control"
                        type="password"
                        name="confirm_password"
                        id="confirmPassword"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        oncopy="return false"
                        onpaste="return false"
                        oncut="return false"
                        ondragstart="return false"
                        ondrop="return false" />
                      <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-12 mb-4">
                  <h6>{{ __('adminstaticword.Password') }} {{ __('adminstaticword.Requirements') }}:</h6>
                  <ul class="ps-3 mb-0">
                    <li class="mb-1">Minimum 8 characters long - the more, the better</li>
                    <li class="mb-1">At least one lowercase character</li>
                    <li>At least one number, symbol, or whitespace character</li>
                  </ul>
                </div>
                <div>
                  <button type="submit" class="btn btn-primary me-2">{{ __('adminstaticword.Save') }} {{ __('adminstaticword.Changes') }}</button>
                  <button type="reset" class="btn btn-label-secondary">{{ __('adminstaticword.cancel') }}</button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!--/ User Content -->
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    isStudent = "{{ $is_student }}",
    requiredRole = "{{ $required_role }}";
</script>
<script src='{{asset(theme."assets/page/user.js?v=".RELEASE_VERSION)}}'></script>
@endsection