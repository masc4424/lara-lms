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
      <h5 class="card-header">{{ $title }} {{ __('adminstaticword.list') }}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        @if($route_delete != null)
          <form method="post" class="form-delete-all d-none" action="{{route('user.delete_all')}}" data-title="{{ $title }}">
            {{ csrf_field() }}
            <button type="submit" class="btn btn-label-danger waves-effect waves-light remove-user">
              <i class="ti ti-trash me-1"></i>{{ __("adminstaticword.remove") }} {{ $title }}
            </button>
          </form>
        @endif

                        <button
                          type="button"
                          class="btn btn-label-primary  waves-effect dropdown-toggle"
                          data-bs-toggle="dropdown"
                          aria-expanded="false">
                          <i class="ti ti-copy ti-sm"></i> Bulk Action
                        </button>
                        <ul class="dropdown-menu mt-2">
                          @if($bulk_import)
                          <li>
                            <a class="dropdown-item btn-label-primary pt-2 pb-2" href="{{route('bulkimport.index')}}">
                              <i class="ti ti-upload ti-sm"></i> {{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }}
                            </a>
                          </li>
                          @endif
                          @if(permissionCheck(['view_pending_request','All Permission']))
                          <li>
                            <a class="dropdown-item btn-label-warning pt-2 pb-2" href="{{ route('user.user-pending-request', $user_type) }}">
                              <i class="ti ti-info-circle me-1"></i> View Pending Request
                            </a>
                          </li>
                          @endif
                          @if(permissionCheck(['sync_central_domain_enable','All Permission']))
                            @if(checkMailConfiguration('sync_central_domain_enable') == 'y')
                            <li>
                              <a class="dropdown-item btn-label-warning pt-2 pb-2" href="{{ route('user.user-pending-sync-central', $user_type) }}">
                                <i class="ti ti-refresh me-1"></i> Sync to Central Server
                              </a>
                            </li>
                            @endif
                          @endif
                          @if(permissionCheck(['bulk_reset_password_by_dob','All Permission']))
                            @if((!$is_staff) && (!$is_teacher))
                              <li>
                                <a class="dropdown-item btn-label-primary pt-2 pb-2" href="{{ route('user.bulk_reset_password_student') }}">
                                  <i class="ti ti-info-circle me-1"></i> 
                                  @if($update_password_settings == 'dob')
                                    Update Password by DOB(DDMMYYYY)
                                  @elseif($update_password_settings == 'id')
                                    Change password to SID
                                  @endif
                                </a>
                              </li>
                            @endif
                          @endif
                          @if(permissionCheck(['student_verify','All Permission']))
                            @if((!$is_staff) && (!$is_teacher))
                            <li>
                              <a class="dropdown-item btn-label-warning pt-2 pb-2" href="{{ route('user.bulk_reset_verification_student') }}">
                                <i class="ti ti-shield-check text-warning me-1"></i> Student Verify
                              </a>
                            </li>
                            @endif
                          @endif 
                        </ul>


        @if($route_export != null)
          <button type="button" class="btn btn-label-primary waves-effect form-export" data-title="Export {{ $title }} as xls file" data-action="{{$route_export}}"><i class="ti ti-file-export me-1"></i> Export {{ $title }}</button>
        @endif
{{--        @if($bulk_import)
        <a href="{{route('bulkimport.index')}}" class="btn btn-label-primary waves-effect waves-light"><i class="ti ti-upload me-1"></i> {{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }}</a>
        @endif
        @if(permissionCheck(['view_pending_request','All Permission'])) 
          <a href="{{ route('user.user-pending-request', $user_type) }}" class="btn btn-label-warning waves-effect waves-light"><i class="ti ti-info-circle me-1"></i>View Pending Request</a>
        @endif
!--}}



        @if($route_create != null)
          <a href="{{ $route_create }}" class="btn btn-primary waves-effect waves-light" 
            data-bs-toggle="popover"
            data-bs-placement="bottom"
            data-bs-content='Click here to add {{ $title }} in this organization'
            title='{{ __("adminstaticword.Add") }} {{ $title }}'>
            <i class="ti ti-plus me-1"></i>{{ $title }}
          </a>
        @endif
      </div>
    </div>
  </div>
</div>
<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            @if(($is_staff) || ($is_teacher))
              <div class="col-md-3 mb-4">
                <input type="text" name="identification_number" id="identification_number" value="" placeholder="Employee ID" class="form-control">
              </div>
            @endif
            @if(($is_student))
              <div class="col-md-3 mb-4">
                <input type="text" name="identification_number" id="identification_number" value="" placeholder="{{ __('adminstaticword.Identification_Number') }}" class="form-control">
              </div>
            @endif
            <div class="col-md-3 mb-4">
              <input type="text" name="mobile_no" id="mobile_no" value="" placeholder="{{ __('adminstaticword.Mobile') }}" class="form-control" maxlength="10">
            </div>
            <div class="col-md-3 mb-4">
              <input type="text" name="email" id="email" value="" placeholder="{{ __('adminstaticword.Email') }}" class="form-control">
            </div>
            <div class="col-md-3 mb-4">
              <input type="text" name="full_name" id="full_name" value="" placeholder="Full Name" class="form-control">
            </div>
            @if(($is_student))
            <div class="col-md-3 mb-2">
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}" data-allow-clear="true" data-placeholder="Select Term" style="width:100%">
                <option value="">Select Term</option>
                @foreach($terms as $key=>$value)
                <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
                @foreach($university_programs as $program)
                <option value="{{$program->university_program_id}}">{{$program->name}} ({{$program->code}})</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-2">
              <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}" style="width:100%">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}</option>
              </select>
            </div>
            <div class="col-md-3 mb-3">
              <select id="academic_struct_id" name="academic_struct_id" 
                      class="form-select select2" 
                      data-allow-clear="true" 
                      data-placeholder="Select Academic Structure">
                <option value="">Select Academic Structure</option>
                @foreach($accounts as $account)
                  <option value="{{$account->academic_struct_id}}">{{$account->name}}</option>
                @endforeach
              </select>
            </div>

            @endif
            @if(($is_staff) || ($is_teacher))
            <div class="col-md-3 mb-3">
              <select id="account" name="account" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.All') }} {{ __('adminstaticword.Account') }}" style="width:100%">
                <option value="">{{ __('adminstaticword.All') }} {{ __('adminstaticword.Account') }}</option>
                @foreach($accounts as $account)
                <option value="{{$account->academic_struct_id}}">{{$account->struct_name}}</option>
                @endforeach
              </select>
            </div>
            @endif
            <div class="col-md-3 mb-4">
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Status') }}">
                <option value="">{{ __('adminstaticword.Status') }}</option>
                <option value="1">{{ __('adminstaticword.Active') }}</option>
                <option value="0">{{ __('adminstaticword.Deactive') }}</option>
              </select>
            </div>
            @if((!$is_student))
            <div class="col-md-3 mb-4">
              <select id="role" name="role" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Role') }}">
                <option value="">{{ __('adminstaticword.Role') }}</option>
                @foreach($role as $key=>$value)
                <option value="{{$value->id}}">{{$value->name}}</option>
                @endforeach
              </select>
            </div>
            @endif
            <div class="col-md-3 mb-4">
              <select id="verified" name="verified" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Verification') }}">
                <option value="">{{ __('adminstaticword.Verification') }}</option>
                <option value="0">{{ __('adminstaticword.Pending') }}</option>
                <option value="1">{{ __('adminstaticword.Done') }}</option>
              </select>
            </div>
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">{{ __('adminstaticword.Search') }}</button>
          </div>
        </div>
      </div>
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
          <th>{{ __('adminstaticword.Email') }}</th>
          <th>{{ __('adminstaticword.DOB') }}</th>
          @if(($is_staff) || ($is_teacher))
          <th>{{ __('adminstaticword.Account') }}</th>
          @else
          <th>{{ __('adminstaticword.Program') }}</th>
          {{-- <th>{{ __('adminstaticword.Section') }}</th> --}}
          @endif
          <th>{{ __('adminstaticword.Role') }}</th>
          <th>{{ __('adminstaticword.Mobile') }}</th>
          <th>{{ __('adminstaticword.Verification') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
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
  <script src='{{asset(theme."assets/page/user.js?v=".RELEASE_VERSION)}}'></script>
@endsection