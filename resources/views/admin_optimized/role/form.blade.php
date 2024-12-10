@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.Users") }}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('role.index')}}">{{__('adminstaticword.RolesAndPermissions')}}</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('body')
<style type="text/css">
  .tooltip-inner {
    max-width: 100% !important;
  }
  .tooltip {
      width: 300px !important;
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
  <div class="col-4">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header title">{{__('adminstaticword.Role')}}</h5>
    </div>
  </div>
  <div class="col-8">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{__('adminstaticword.AssignPermission')}}</h5>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-4">
    <form id="validation-form" class="g-3" method="post">
      {{ csrf_field() }}
      <div class="card">
        <div class="card-body">
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="formValidationName">{{ __('adminstaticword.Role') }} {{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
              <input type="text" id="role_name" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Role') }} {{ __('adminstaticword.name') }}" name="role_name" disabled="disabled" maxlength="32" @if(!empty($getPerInfo->role_name)) value="{{$getPerInfo->role_name}}" @endif/>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
              <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="detail" disabled="disabled" maxlength="128">@if(!empty($getPerInfo->detail)) {{$getPerInfo->detail}} @endif</textarea>
            </div>
          </div>
          @php
          $role_specific_user = 1;
          if(!empty($getPerInfo->student_specific))
          {
            if($getPerInfo->student_specific=='y')
            {
              $role_specific_user = 2;
            }
            else if($getPerInfo->is_teacher_spacific=='y')
            {
              $role_specific_user = 3;
            }
          }
          @endphp
          <div class="col-md-12">
            <div class="form-group mb-3">
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="role_specific_user" id="inlineRadio1" value="1" disabled="disabled" @if($role_specific_user==1) checked @endif>
                <label class="form-check-label" for="inlineRadio1">{{ __('adminstaticword.Admin') }} {{ __('adminstaticword.Specific') }}</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="role_specific_user" id="inlineRadio2" value="2" disabled="disabled" @if($role_specific_user==2) checked @endif>
                <label class="form-check-label" for="inlineRadio2">{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Specific') }}</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="role_specific_user" id="inlineRadio3" value="3" disabled="disabled" @if($role_specific_user==3) checked @endif>
                <label class="form-check-label" for="inlineRadio3">{{ __('adminstaticword.Teacher') }} {{ __('adminstaticword.Specific') }}</label>
              </div>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="detail">Dependency Role</label>  
              <select id="dependency_role" name="dependency_role" class="form-select select2" data-allow-clear="true" data-placeholder="Select a group" disabled="disabled">
                <option value="">Select a Role</option>
                @foreach($role_list as $val)
                <option value="{{$val->id}}" {{$getPerInfo->dependent_role_id == $val->id ? 'selected' : ''}}>{{$val->role_name}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="detail">Data Access</label>  
              <select id="show_partial_data" name="show_partial_data" class="form-select select2" data-allow-clear="true" data-placeholder="Select a group" disabled="disabled">
                <option value="y" {{$getPerInfo->show_partial_data == 'y' ? 'selected' : ''}}>Partial</option>
                <option value="n" {{$getPerInfo->show_partial_data == 'n' ? 'selected' : ''}}>Full</option>
              </select>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end edit-mode d-none" data-bs-toggle="modal" data-bs-target="#pricingModal">
          Save Changes
        </button>
        <button class="btn btn-primary mt-3 me-2 waves-effect float-end edit-btn {{(!empty($getPerInfo->system_create) && $getPerInfo->system_create == 'y') ? 'd-none' : ''}}" type="button"  data-page="{{__('adminstaticword.Role')}}">Edit Role</button>
      </div>
    </form>
  </div>
  <div class="col-8">
    <div class="accordion" id="accordionWithIcon">
      @foreach($package_model as $key => $value)
      <div class="card accordion-item {{($key==0) ? 'active' : ''}}">
        <h2 class="accordion-header d-flex align-items-center">
          <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-{{$key}}" aria-expanded="true">
            <i class="ti ti-star ti-xs me-2"></i>
            {{$value->name}}
          </button>
        </h2>
        @php $parent_label = GetPermissionLabeHelperl::paprentLabelRole($value->module_id,$client_role,$getPerInfo->id);
        @endphp
        <div id="accordionWithIcon-{{$key}}" class="accordion-collapse collapse show" style="">
          <div class="accordion-body">
            <div class="table-basic">
              <table class="table table-flush-spacing">
                <tbody>
                  <tr>
                    <td class="text-nowrap fw-medium">
                      <div class="form-check">
                        <input class="form-check-input selectAll" type="checkbox" id="selectAll_{{$key}}" data-id="{{$key}}">
                        <label class="form-check-label" for="selectAll_{{$key}}"> All Access </label>
                        <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Allows a full access" data-bs-original-title="Allows a full access of {{$value->name}}"></i>
                      </div>
                    </td>
                    <td>
                    </td>
                  </tr>
                  @foreach($parent_label as $parent_label_key => $parent_label_value)
                  @php $permission_info = GetPermissionLabeHelperl::childLableRole($parent_label_value->id,$client_role,$getPerInfo->id); @endphp
                  <tr>
                    <td class="text-nowrap fw-medium align-text-top">
                      <div class="form-check form-check-inline mb-3">
                        <input class="form-check-input selectModule" type="checkbox" id="permission_{{$parent_label_value->id}}" value="1">
                        <label class="form-check-label" for="permission_{{$parent_label_value->id}}">{{$parent_label_value->label_name}}</label>
                      </div>
                    </td>
                    <td>
                      <div class="permission-checkbox" id="permission-form-{{$parent_label_value->id}}">
                        @foreach($permission_info as $permission_info_key=>$permission_info_value)
                        <div class="form-check form-check-inline mb-3">
                          <input class="form-check-input selectPermission" type="checkbox" id="permission_{{$permission_info_value->id}}" name="permission[{{$permission_info_value->id}}]" value="{{$permission_info_value->id}}" {{$permission_info_value->permission_id ? 'checked' : ''}}>
                          <label class="form-check-label" for="permission_{{$permission_info_value->id}}"> {{$permission_info_value->label_name}}  
                          </label>
                          @if((isset($permission_info_value->description)) && ($permission_info_value->description != ''))
                                <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="Permission description" data-bs-original-title="{{ $permission_info_value->description }}"></i>
                            @endif
                        </div>
                        @endforeach
                      </div>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var ajaxUpdatePermissionUrl = "{{route('role.update_permission',$getPerInfo->id)}}";
</script>
<script src='{{asset(theme."assets/page/role.js?v=".RELEASE_VERSION)}}'></script>
<style>
  input[disabled], textarea[disabled], select[disabled] {
    cursor: not-allowed;
  }
</style>
@endsection