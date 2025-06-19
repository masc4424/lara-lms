@extends(view_student.'/layouts.master')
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
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{route('user.my_profile')}}" 
              aria-selected="true">
              <i class="tf-icons ti ti-users ti-xs me-1"></i>
              {{ __('adminstaticword.Account') }}
            </a>
          </li>
          @if(isset($row->user_type) && $row->user_type=='s')
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link" 
              href="{{route('user.student_program_details')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-stack-2 ti-xs me-1"></i>
              {{ __('adminstaticword.Program') }} {{ __('adminstaticword.Details') }}
            </a>
          </li>
          @endif
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{route('user.my_security')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-lock ti-xs me-1"></i>
              {{ __('adminstaticword.Security') }}
            </a>
          </li>
          @if(isset($row->user_type) && $row->user_type=='s')
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link" 
              href="{{route('user.student_academic_details')}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons me-1"></i>
              {{ __('adminstaticword.Basic') }} {{ __('adminstaticword.Information') }}
            </a>
          </li>
          @endif
          <li class="nav-item" role="presentation">
            <a class="nav-link active" 
              href="javascript:void(0);" 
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
          <div class="card mt-3">
            <div class="card-body">
              <div class="d-flex justify-content-between">
                <h6 class="mt-2 mb-4">{{ __('adminstaticword.Chooseanaccount') }}</h6>
                @if(Auth::user()->user_type == "c" || Auth::user()->suppot_user_type == "c")
                <div class="form-check">
                  <button name="default-radio-1" class="btn btn-primary switch_account me-1" type="button" value="" id="defaultRadio1" data-role="{{null}}" data-struct_id="{{null}}" data-group_id="{{null}}" >{{ __('adminstaticword.BacktoClient') }}</button>
                </div>
                @endif
              </div>


              
              <div class="row">

                @if(isset($account_role) && !empty($account_role))
                  <?php $i = 0; ?>
                  @foreach($account_role as $key => $account)



                  
                  <ul class="list-group mb-3">

                    <li class="list-group-item p-0">
                      <div class="d-flex">
                        <div class="flex-shrink-0 d-flex align-items-center">
                          
                        </div>
                        <div class="flex-grow-1">
                          <div class="row">
                            <div class="col-md-12">
                              <p class="me-3">
                                <div class="form-check mt-3">


                                  
                                  <a href="javascript:void(0)" class="text-body">{{$account[$i]['account_name']}}({{$account[$i]['type_name']}})</a>

                                
                                </div>
                              </p>
                              
                              <div class="text-muted mb-2 d-flex flex-wrap">
                                <span class="me-4"></span>
                                <span class="me-3">{{ __('adminstaticword.My') }} {{ __('adminstaticword.Role') }}</span><br>
                                <?php $j = 0; $checked = ""; ?>
                                @foreach($account as $role)
                                  @if(($role['unique_role_name'] == Auth::user()->last_login_role) && $role['academic_struct_id'] == Auth::user()->last_login_auth_struct) 
                                    @php
                                      $checked = "checked";
                                    @endphp

                                  @else
                                    @php
                                      $checked = "";
                                    @endphp
                                  @endif

                                  <div class="form-check custom-option custom-option-basic me-2 mb-2 {{$checked}}">
                                    <label class="form-check-label custom-option-content" for="switchAccount{{$j}}" style="padding: 0.2em;padding-left: 2.77em;padding-right: 1em;">
                                      <input name="customRadioTemp" class="form-check-input switch_account" type="radio" value="" id="switchAccount{{$j}}" data-role="{{$role['role_id']}}" data-struct_id="{{$account[$i]['academic_struct_id']}}" data-group_id="{{$account[$i]['academic_group_id']}}" {{$checked}}>
                                      <span class="custom-option-header">
                                        <span class="h6 mb-0">{{$role['role_name']}}</span>
                                      </span>
                                    </label>
                                  </div>
                                  
                                <!-- <input name="default-radio-1" class="form-check-input switch_account me-1" type="radio" value="" id="defaultRadio1" data-role="{{$role['role_id']}}" data-struct_id="{{$account[$i]['academic_struct_id']}}" data-group_id="{{$account[$i]['academic_group_id']}}" {{$checked}} >

                                <span class="badge bg-label-warning me-2">{{$role['role_name']}}</span> -->
                                <?php $j++; ?>
                                @endforeach


                              </div>
                              <div class="read-only-ratings mb-3" data-rateyo-read-only="true"></div>
                            
                              
                            </div>
                            <!-- <div class="col-md-4">
                              <div class="text-md-end">
                                <button type="button" class="btn btn-sm btn-label-success mt-md-3">
                                  Staff
                                </button>
                              </div>
                            </div> -->
                          </div>
                        </div>
                      </div>
                    </li>

                  </ul>
                  


                  @endforeach
                @endif

              </div>

            </div>
          </div>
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
    ajaxUrlAccountRole  = "{{ $ajaxUrlAccountRole  }}",
    switch_account_url  = "{{ isset($switch_account_url) && $switch_account_url != '' ? $switch_account_url : '';  }}",
    requiredRole = "{{ $required_role }}";
</script>
<script src='{{asset(theme."assets/page/my-profile.js?v=".time())}}'></script>
@endsection