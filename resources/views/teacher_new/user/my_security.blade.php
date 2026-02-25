@extends(view_teacher.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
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
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
    {!! $profile_leftbar !!}
  </div>
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
    <div class="row">
      <div class="col-12">
        <ul class="nav nav-pills" role="tablist">
          @if(permissionCheck(['teacher_overview','All Permission']))
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{route('user.my_teacher_profile')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-briefcase ti-xs me-1"></i>
              Overview
            </a>
          </li>
          @endif
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{route('user.my_profile')}}" 
              aria-selected="true">
              <i class="tf-icons ti ti-users ti-xs me-1"></i>
              {{ __('adminstaticword.Account') }}
            </a>
          </li>
          <li class="nav-item" role="presentation">
            <a class="nav-link active" 
              href="javascript:void(0);" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-lock ti-xs me-1"></i>
              {{ __('adminstaticword.Security') }}
            </a>
          </li>
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{route('user.switchRoleAccount')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti-xs me-1 ti ti-exchange"></i>
              {{ __('adminstaticword.account_switch') }}
            </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <form id="validation-form-3" class="g-3" method="post" enctype="multipart/form-data">
          {{ csrf_field() }}
          <div class="card mt-3">
            <div class="card-body">
              <div class="col-12">
                <h6 class="mt-2 mb-4">Change Password</h6>
                <hr class="mt-2" />
              </div>
              <div class="row">
                <div class="mb-3 col-md-6 form-password-toggle">
                  <label class="form-label" for="currentPassword">Current Password</label>
                  <div class="form-group">
                    <div class="input-group input-group-merge">
                      <input
                        class="form-control"
                        type="password"
                        name="current_password"
                        id="currentPassword"
                        maxlength="64"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                      <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="mb-3 col-md-6 form-password-toggle">
                  <label class="form-label" for="newPassword">New Password</label>
                  <div class="form-group">
                    <div class="input-group input-group-merge">
                      <input
                        class="form-control"
                        type="password"
                        id="newPassword"
                        name="new_password"
                        maxlength="64"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                      <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                    </div>
                  </div>
                </div>

                <div class="mb-3 col-md-6 form-password-toggle">
                  <label class="form-label" for="confirmPassword">Confirm New Password</label>
                  <div class="form-group">
                    <div class="input-group input-group-merge">
                      <input
                        class="form-control"
                        type="password"
                        name="confirm_password"
                        id="confirmPassword"
                        maxlength="64"
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                      <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                    </div>
                  </div>
                </div>
                <div class="col-12 mb-4">
                  <h6>Password Requirements:</h6>
                  <ul class="ps-3 mb-0">
                    <li class="mb-1">Minimum 8 characters long - the more, the better</li>
                    <li class="mb-1">At least one lowercase character</li>
                    <li>At least one number, symbol, or whitespace character</li>
                  </ul>
                </div>
                <div>
                  <button type="submit" class="btn btn-primary me-2">Save changes</button>
                  <button type="reset" class="btn btn-label-secondary">Cancel</button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    isStudent = "{{ $is_student }}",
    requiredRole = "{{ $required_role }}";
</script>
<script src='{{asset(theme."assets/page/user.js?v=".time())}}'></script>
@endsection