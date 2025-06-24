@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Edit').' '.__('adminstaticword.Client'))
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

@php

use Carbon\Carbon;

$name = old('name') ? old('name') : $client_per_info->name;
$code = old('code') ? old('code') : ($client_per_info ? $client_per_info->code : null);

$active_from = old('active_from') ? old('active_from') : ($client_per_info ? Carbon::createFromFormat('Y-m-d H:i:s',$client_per_info->active_from)->format('d-m-Y H:i')  : null);

$active_to = old('active_to') ? old('active_to') : ($client_per_info ? Carbon::createFromFormat('Y-m-d H:i:s',$client_per_info->active_to)->format('d-m-Y H:i')  : null);

$is_active = old('is_active') ? old('is_active') : ($client_per_info ? $client_per_info->is_active : null);

$details = old('details') ? old('details') : ($client_per_info ? $client_per_info->details : null);
//$primary_color = old('primary_color') ? old('primary_color') : ($client_per_info ? $client_per_info->primary_color : null);
//$secondary_color = old('secondary_color') ? old('secondary_color') : ($client_per_info ? $client_per_info->secondary_color : null);


@endphp

<div class="row">
  <div class="nav-align-left mb-4">
    
    @include('admin_new.client.sidebar')
    
    <div class="bg-transparent shadow-none py-0 col-md-9"> 

      <div class="accordion mt-3" id="accordionWithIcon">
        <div class="card accordion-item active">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-1" aria-expanded="true">
              Basic Information
            </button>
          </h2>
          <div id="accordionWithIcon-1" class="accordion-collapse collapse show">
            <div class="accordion-body">
              <div class="row g-4">   
                <!-- Store Details Tab -->
                <form id="msform" action="{{ route('client.settings_variable',$client_per_info->client_id) }}" method="POST" enctype="multipart/form-data">
                  {{ csrf_field() }}
                    <div class="row">
                      <div class="nav-align-left mb-4">
                        <div class="bg-transparent shadow-none py-0 col-md-12"> 
                          <div class="row">
                            <div class="col-md d-flex align-items-center">
                              <div class="d-flex flex-column">
                                <span class="fw-medium">Default Image</span>
                                <small class="text-muted">Image for Course and User Profile</small>
                              </div>
                            </div>
                            <div class="col-md">
                              <div class="d-flex align-items-start align-items-sm-center gap-4">
                                <img src="{{ Avatar::create('A')->toBase64() }}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
                                <div class="button-wrapper">
                                  <label for="upload" class="btn btn-primary me-2 mb-3 waves-effect waves-light" tabindex="0">
                                    <span class="d-none d-sm-block">Add Image</span>
                                    <i class="ti ti-upload d-block d-sm-none"></i>
                                    <input type="file" id="upload" name="user_img" class="account-file-input" hidden="" accept="image/png, image/jpeg">
                                  </label>
                                  <button type="button" class="btn btn-label-secondary account-image-reset mb-3 waves-effect">
                                    <i class="ti ti-refresh-dot d-block d-sm-none"></i>
                                    <span class="d-none d-sm-block">Reset</span>
                                  </button>
                                  <div class="text-muted">Allowed JPG, GIF or PNG. Max size of 800K</div>
                                </div>
                              </div>
                              <label class="form-label mb-1" for="logomark">Course default image:</label><br>
                              @if(isset($settings->course_default_image) && ($settings->course_default_image !='') && App\Helpers\ImageHelper::file_exists_check('course_default_image/'.$settings->course_default_image))
                                <img src="{{AWS_PATH_SHOW}}/course_default_image/{{$settings->course_default_image}}" style="max-height:100px;" alt="logo" class="mb-2"><br>
                              @endif
                              <input value="{{ old('course_default_image')}}"  name="course_default_image" type="file" class="form-control" placeholder="" />

                              <hr class="my-2">

                              <label class="form-label mb-1" for="user_profile_default_image">User profile default image:</label><br>
                              @if(isset($settings->user_profile_default_image) && ($settings->user_profile_default_image !='') && App\Helpers\ImageHelper::file_exists_check('user_profile_default_image/'.$settings->user_profile_default_image))
                                <img src="{{AWS_PATH_SHOW}}/user_profile_default_image/{{$settings->user_profile_default_image}}" style="max-height:100px;" alt="logo" class="mb-2"><br>
                              @endif
                              <input value=""  name="user_profile_default_image" type="file" class="form-control" placeholder="" />
                            </div>
                          </div>
                          <hr class="my-2">



                          <div class="card1 mb-2">            
                            <div class="card-body1">
                              <div class="col-12">
                                <h6>Default Image</h6>
                                <hr class="mt-0">
                              </div>  
                              <div class="row g-4 mb-3">                 
                                <fieldset>
                                  <div class="row mb-3 g-3">
                                    <div class="col-6 col-md-6">
                                      <label class="form-label mb-1" for="logomark">Course default image:</label><br>
                                      @if(isset($settings->course_default_image) && ($settings->course_default_image !='') && App\Helpers\ImageHelper::file_exists_check('course_default_image/'.$settings->course_default_image))
                                        <img src="{{AWS_PATH_SHOW}}/course_default_image/{{$settings->course_default_image}}" style="max-height:100px;" alt="logo" class="mb-2"><br>
                                      @endif
                                      <input value="{{ old('course_default_image')}}"  name="course_default_image" type="file" class="form-control" placeholder="" />
                                    </div>
                                    <div class="col-6 col-md-6">
                                      <label class="form-label mb-1" for="user_profile_default_image">User profile default image:</label><br>
                                      @if(isset($settings->user_profile_default_image) && ($settings->user_profile_default_image !='') && App\Helpers\ImageHelper::file_exists_check('user_profile_default_image/'.$settings->user_profile_default_image))
                                        <img src="{{AWS_PATH_SHOW}}/user_profile_default_image/{{$settings->user_profile_default_image}}" style="max-height:100px;" alt="logo" class="mb-2"><br>
                                      @endif
                                      <input value=""  name="user_profile_default_image" type="file" class="form-control" placeholder="" />
                                    </div>
                                  </div>
                                </fieldset>  
                              </div>
                              <div class="row g-4 mb-3">  
                                <div class="col-md-6 col-xs-12">
                                  <h6>Mail Sent Configuration</h6>
                                  <hr class="mt-0">
                                  <div class="demo-inline-spacing mt-1">
                                    <div class="list-group">
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="single_user_onboarding_mail" value="1" @if(isset($settings->single_user_onboarding_mail) && ($settings->single_user_onboarding_mail =='y')) checked @endif>
                                        {{__('adminstaticword.single_user_onboarding_mail')}}
                                      </label>
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="bulk_user_onboarding_mail" value="1" @if(isset($settings->bulk_user_onboarding_mail) && ($settings->bulk_user_onboarding_mail =='y')) checked @endif>
                                        {{__('adminstaticword.bulk_user_onboarding_mail')}}
                                      </label>
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="course_activation_mail" value="1" @if(isset($settings->course_activation_mail) && ($settings->course_activation_mail =='y')) checked @endif>
                                        {{__('adminstaticword.course_activation_mail')}}
                                      </label>
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="notification_mail" value="1" @if(isset($settings->notification_mail) && ($settings->notification_mail =='y')) checked @endif>
                                        {{__('adminstaticword.notification_mail')}}
                                      </label>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                  <h6>AI Synchronization</h6>
                                  <hr class="mt-0">
                                  <div class="demo-inline-spacing mt-1">
                                    <div class="list-group">
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="user_img_sync_with_ai" value="1" @if(isset($settings->user_img_sync_with_ai) && ($settings->user_img_sync_with_ai =='y')) checked @endif>
                                        {{__('adminstaticword.user_img_sync_with_ai')}}
                                      </label>
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="user_attendance_with_ai" value="1" @if(isset($settings->user_attendance_with_ai) && ($settings->user_attendance_with_ai =='y')) checked @endif>
                                        {{__('adminstaticword.user_attendance_with_ai')}}
                                      </label>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                  <h6>Text Editor Configuration</h6>
                                  <hr class="mt-0">
                                  <div class="demo-inline-spacing mt-1">
                                    <div class="list-group">
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="ckeditor_image_upload_as_base64" value="1" @if(isset($settings->ckeditor_image_upload_as_base64) && ($settings->ckeditor_image_upload_as_base64 =='y')) checked @endif>
                                        {{__('adminstaticword.ckeditor_image_upload_as_base64')}}
                                      </label>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-md-6 col-xs-12">
                                  <h6>S3 Configuration</h6>
                                  <hr class="mt-0">
                                  <div class="demo-inline-spacing mt-1">
                                    <div class="list-group">
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="enable_s3_configuration" value="1" @if(isset($settings->enable_s3_configuration) && ($settings->enable_s3_configuration =='y')) checked @endif>
                                        Enable S3 Configuration for Filesystem
                                      </label>
                                    </div>
                                  </div>
                                </div>

                                <div class="col-md-6 col-xs-12">
                                  <h6>{{__('adminstaticword.ActivityLog')}} {{__('adminstaticword.Configuration')}}</h6>
                                  <hr class="mt-0">
                                  <div class="demo-inline-spacing mt-1">
                                    <div class="list-group">
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="activity_log_enable" value="1" @if(isset($settings->activity_log_enable) && ($settings->activity_log_enable =='y')) checked @endif>
                                        {{__('adminstaticword.EnableActivityLog')}}
                                      </label>
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="activity_log_enable_with_third_party_api_enable" value="1" @if(isset($settings->activity_log_enable_with_third_party_api_enable) && ($settings->activity_log_enable_with_third_party_api_enable =='y')) checked @endif>
                                        {{__('adminstaticword.EnableActivityLog')}} {{__('adminstaticword.ThirdPartyApiEnable')}}
                                      </label>
                                    </div>
                                  </div>
                                </div>

                                <div class="col-md-6 col-xs-12">
                                  <h6>{{__('adminstaticword.LessonPlan')}} {{__('adminstaticword.Configuration')}}</h6>
                                  <hr class="mt-0">
                                  <div class="demo-inline-spacing mt-1">
                                    <div class="list-group">
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="lesson_plan_assesment_quiz_assign_student_manually" value="1" @if(isset($settings->lesson_plan_assesment_quiz_assign_student_manually) && ($settings->lesson_plan_assesment_quiz_assign_student_manually =='y')) checked @endif>
                                        {{__('adminstaticword.Enable')}} {{__('adminstaticword.LessonplanManually')}}
                                      </label>
                                    </div>
                                  </div>
                                </div>

                                <div class="col-md-6 col-xs-12">
                                  <h6>{{__('adminstaticword.SyncCentraldomain')}}</h6>
                                  <hr class="mt-0">
                                  <div class="demo-inline-spacing mt-1">
                                    <div class="list-group">
                                      <label class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" name="sync_central_domain_enable" value="1" @if(isset($settings->sync_central_domain_enable) && ($settings->sync_central_domain_enable =='y')) checked @endif>
                                        {{__('adminstaticword.Enable')}} {{__('adminstaticword.SyncCentraldomain')}}
                                      </label>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-12">
                            <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
                              @if(!empty($row)) {{ __('adminstaticword.Save') }} {{ __('adminstaticword.Changes') }} @else {{ __('adminstaticword.Save') }} @endif
                            </button>
                            <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
                          </div>

                        </div>
                      </div>
                    </div>
          

                </form>   
              </div>
            </div>
          </div>
        </div>

        <!-- <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-2" aria-expanded="false">
              <i class="me-2 ti ti-sun ti-xs"></i>
              Header Option 2
            </button>
          </h2>
          <div id="accordionWithIcon-2" class="accordion-collapse collapse">
            <div class="accordion-body">
              Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake
              dragée ice cream halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies.
              Jelly beans candy canes carrot cake. Fruitcake chocolate chupa chups.
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-3" aria-expanded="false">
              <i class="me-2 ti ti-moon ti-xs"></i>
              Header Option 3
            </button>
          </h2>
          <div id="accordionWithIcon-3" class="accordion-collapse collapse">
            <div class="accordion-body">
              Oat cake toffee chocolate bar jujubes. Marshmallow brownie lemon drops cheesecake. Bonbon
              gingerbread marshmallow sweet jelly beans muffin. Sweet roll bear claw candy canes oat cake
              dragée caramels. Ice cream wafer danish cookie caramels muffin.
            </div>
          </div>
        </div> -->
      </div>  









      <div class="card mb-4"> 
      @if ($errors->any())
      <div class="alert alert-danger m-3">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif               
        <div class="card-body">  
          <div class="row g-4">
                    
            <!-- Store Details Tab -->
            <form id="msform" action="{{ route('client.settings_variable',$client_per_info->client_id) }}" method="POST" enctype="multipart/form-data">
              {{ csrf_field() }}

             
          
                <div class="row">
                  <div class="nav-align-left mb-4">
                    <div class="bg-transparent shadow-none py-0 col-md-12"> 
  
                      <div class="card1 mb-2">            
                        <div class="card-body1">
                          <div class="col-12">
                            <h6>Default Image</h6>
                            <hr class="mt-0">
                          </div>  
                          <div class="row g-4 mb-3">                 
                            <fieldset>
                              <div class="row mb-3 g-3">
                                <div class="col-6 col-md-6">
                                  <label class="form-label mb-1" for="logomark">Course default image:</label><br>
                                  @if(isset($settings->course_default_image) && ($settings->course_default_image !='') && App\Helpers\ImageHelper::file_exists_check('course_default_image/'.$settings->course_default_image))
                                    <img src="{{AWS_PATH_SHOW}}/course_default_image/{{$settings->course_default_image}}" style="max-height:100px;" alt="logo" class="mb-2"><br>
                                  @endif
                                  <input value="{{ old('course_default_image')}}"  name="course_default_image" type="file" class="form-control" placeholder="" />
                                </div>
                                <div class="col-6 col-md-6">
                                  <label class="form-label mb-1" for="user_profile_default_image">User profile default image:</label><br>
                                  @if(isset($settings->user_profile_default_image) && ($settings->user_profile_default_image !='') && App\Helpers\ImageHelper::file_exists_check('user_profile_default_image/'.$settings->user_profile_default_image))
                                    <img src="{{AWS_PATH_SHOW}}/user_profile_default_image/{{$settings->user_profile_default_image}}" style="max-height:100px;" alt="logo" class="mb-2"><br>
                                  @endif
                                  <input value=""  name="user_profile_default_image" type="file" class="form-control" placeholder="" />
                                </div>
                              </div>
                            </fieldset>  
                          </div>
                          <div class="row g-4 mb-3">  
                            <div class="col-md-6 col-xs-12">
                              <h6>Mail Sent Configuration</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="single_user_onboarding_mail" value="1" @if(isset($settings->single_user_onboarding_mail) && ($settings->single_user_onboarding_mail =='y')) checked @endif>
                                    {{__('adminstaticword.single_user_onboarding_mail')}}
                                  </label>
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="bulk_user_onboarding_mail" value="1" @if(isset($settings->bulk_user_onboarding_mail) && ($settings->bulk_user_onboarding_mail =='y')) checked @endif>
                                    {{__('adminstaticword.bulk_user_onboarding_mail')}}
                                  </label>
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="course_activation_mail" value="1" @if(isset($settings->course_activation_mail) && ($settings->course_activation_mail =='y')) checked @endif>
                                    {{__('adminstaticword.course_activation_mail')}}
                                  </label>
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="notification_mail" value="1" @if(isset($settings->notification_mail) && ($settings->notification_mail =='y')) checked @endif>
                                    {{__('adminstaticword.notification_mail')}}
                                  </label>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-6 col-xs-12">
                              <h6>AI Synchronization</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="user_img_sync_with_ai" value="1" @if(isset($settings->user_img_sync_with_ai) && ($settings->user_img_sync_with_ai =='y')) checked @endif>
                                    {{__('adminstaticword.user_img_sync_with_ai')}}
                                  </label>
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="user_attendance_with_ai" value="1" @if(isset($settings->user_attendance_with_ai) && ($settings->user_attendance_with_ai =='y')) checked @endif>
                                    {{__('adminstaticword.user_attendance_with_ai')}}
                                  </label>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-6 col-xs-12">
                              <h6>Text Editor Configuration</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="ckeditor_image_upload_as_base64" value="1" @if(isset($settings->ckeditor_image_upload_as_base64) && ($settings->ckeditor_image_upload_as_base64 =='y')) checked @endif>
                                    {{__('adminstaticword.ckeditor_image_upload_as_base64')}}
                                  </label>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-6 col-xs-12">
                              <h6>S3 Configuration</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="enable_s3_configuration" value="1" @if(isset($settings->enable_s3_configuration) && ($settings->enable_s3_configuration =='y')) checked @endif>
                                    Enable S3 Configuration for Filesystem
                                  </label>
                                </div>
                              </div>
                            </div>

                            <div class="col-md-6 col-xs-12">
                              <h6>{{__('adminstaticword.ActivityLog')}} {{__('adminstaticword.Configuration')}}</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="activity_log_enable" value="1" @if(isset($settings->activity_log_enable) && ($settings->activity_log_enable =='y')) checked @endif>
                                    {{__('adminstaticword.EnableActivityLog')}}
                                  </label>
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="activity_log_enable_with_third_party_api_enable" value="1" @if(isset($settings->activity_log_enable_with_third_party_api_enable) && ($settings->activity_log_enable_with_third_party_api_enable =='y')) checked @endif>
                                    {{__('adminstaticword.EnableActivityLog')}} {{__('adminstaticword.ThirdPartyApiEnable')}}
                                  </label>
                                </div>
                              </div>
                            </div>

                            <div class="col-md-6 col-xs-12">
                              <h6>{{__('adminstaticword.LessonPlan')}} {{__('adminstaticword.Configuration')}}</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="lesson_plan_assesment_quiz_assign_student_manually" value="1" @if(isset($settings->lesson_plan_assesment_quiz_assign_student_manually) && ($settings->lesson_plan_assesment_quiz_assign_student_manually =='y')) checked @endif>
                                    {{__('adminstaticword.Enable')}} {{__('adminstaticword.LessonplanManually')}}
                                  </label>
                                </div>
                              </div>
                            </div>

                            <div class="col-md-6 col-xs-12">
                              <h6>{{__('adminstaticword.SyncCentraldomain')}}</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="sync_central_domain_enable" value="1" @if(isset($settings->sync_central_domain_enable) && ($settings->sync_central_domain_enable =='y')) checked @endif>
                                    {{__('adminstaticword.Enable')}} {{__('adminstaticword.SyncCentraldomain')}}
                                  </label>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-12">
                        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
                          @if(!empty($row)) {{ __('adminstaticword.Save') }} {{ __('adminstaticword.Changes') }} @else {{ __('adminstaticword.Save') }} @endif
                        </button>
                        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
                      </div>

                    </div>
                  </div>
                </div>
       

            </form>   
          </div>
        </div>                 
      </div>        
      
      
    </div>

   
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/client.js?v=".time())}}'></script>
<script>
$('.reset').click(function(e){
      var url = $(this).data('url');
      window.location.href = url;
    });
</script>
@endsection