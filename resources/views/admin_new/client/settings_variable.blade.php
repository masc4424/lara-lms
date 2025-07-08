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
@section('stylesheets')
  <link rel="stylesheet" href='{{asset("admin/css/media/cropper.css")}}' />

@endsection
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
                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo1"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo1">
                                  Default Image
                                </button>
                              </h2>
                              <div
                                id="accordionTwo1"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <fieldset>
                                      <div class="row mb-3 g-3">
                                        <div class="col-6 col-md-6">
                                          <label class="form-label mb-1" for="course_default_image">Course default image:</label><br>
                                          <div class="d-flex align-items-start align-items-sm-center gap-4">
                                            @if(!empty($settings->course_default_image) && App\Helpers\ImageHelper::file_exists_check('course_default_image/'.$settings->course_default_image))
                                              <img src="{{AWS_PATH_SHOW}}/course_default_image/{{$settings->course_default_image}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedCourseAvatar">
                                            @else
                                            <img src="{{ Avatar::create('C')->toBase64() }}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedCourseAvatar">
                                            @endif
                                            @php
                                                $options = [
                                                    'button_text' => 'Add Image',
                                                    'help_text' => 'Allowed JPG, GIF or PNG. Max size of 800K',
                                                    'input_id' => 'courseUpload',
                                                    'input_name' => 'course_default_image',
                                                    'accept_types' => 'image/png, image/jpeg',
                                                    'reset_text' => 'Reset',
                                                    'height' => '200px',
                                                    'width' => '300px',
                                                    'input_class' => 'account-file-input',
                                                    'reset_class' => 'account-image-reset'
                                                ];
                                            @endphp
          
                                            {!! App\Helpers\ImageHelper::UploadForm($options) !!}
                                          </div>
                                          {{-- @if(isset($settings->course_default_image) && ($settings->course_default_image !='') && App\Helpers\ImageHelper::file_exists_check('course_default_image/'.$settings->course_default_image))
                                            <img src="{{AWS_PATH_SHOW}}/course_default_image/{{$settings->course_default_image}}" style="max-height:100px;" alt="logo" class="mb-2"><br>
                                          @endif
                                          <input value="{{ old('course_default_image')}}"  name="course_default_image" type="file" class="form-control" placeholder="" /> --}}
                                        </div>
                                        <div class="col-6 col-md-6">
                                          <label class="form-label mb-1" for="user_profile_default_image">User profile default image:</label><br>
                                          <div class="d-flex align-items-start align-items-sm-center gap-4">
                                            @if(!empty($settings->user_profile_default_image) && App\Helpers\ImageHelper::file_exists_check('user_profile_default_image/'.$settings->user_profile_default_image))
                                              <img src="{{AWS_PATH_SHOW}}/user_profile_default_image/{{$settings->user_profile_default_image}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedUserProfileAvatar">
                                            @else
                                            <img src="{{ Avatar::create('U')->toBase64() }}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedUserProfileAvatar">
                                            @endif
                                            @php
                                                $options = [
                                                    'button_text' => 'Add Photo',
                                                    'help_text' => 'Allowed JPG, GIF or PNG. Max size of 800K',
                                                    'input_id' => 'userUpload',
                                                    'input_name' => 'user_profile_default_image',
                                                    'accept_types' => 'image/png, image/jpeg',
                                                    'reset_text' => 'Reset',
                                                    'height' => '200px',
                                                    'width' => '300px',
                                                    'input_class' => 'account-file-input',
                                                    'reset_class' => 'account-image-reset'
                                                ];
                                            @endphp
          
                                            {!! App\Helpers\ImageHelper::UploadForm($options) !!}
          
                                          </div>
                                          {{-- @if(isset($settings->user_profile_default_image) && ($settings->user_profile_default_image !='') && App\Helpers\ImageHelper::file_exists_check('user_profile_default_image/'.$settings->user_profile_default_image))
                                            <img src="{{AWS_PATH_SHOW}}/user_profile_default_image/{{$settings->user_profile_default_image}}" style="max-height:100px;" alt="logo" class="mb-2"><br>
                                          @endif
                                          <input value=""  name="user_profile_default_image" type="file" class="form-control" placeholder="" /> --}}
                                        </div>
                                      </div>
                                    </fieldset> 
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          {{-- <div class="col-12">
                            <h6>Default Image</h6>
                            <hr class="mt-0">
                          </div>  
                          <div class="row g-4 mb-3">                 
                            <fieldset>
                              <div class="row mb-3 g-3">

                            {{--<div class="col-6 col-md-6">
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
                          </div> --}}
                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo2"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo2">
                                  Mail Sent Configuration
                                </button>
                              </h2>
                              <div
                                id="accordionTwo2"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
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
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo3"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo3">
                                  AI Synchronization
                                </button>
                              </h2>
                              <div
                                id="accordionTwo3"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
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
                                          <label class="list-group-item">
                                            <input class="form-check-input me-1" type="checkbox" name="ai_image_proctoring" value="1" @if(isset($settings->ai_image_proctoring) && ($settings->ai_image_proctoring =='y')) checked @endif>
                                            AI Image Proctoring
                                          </label>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo4"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo4">
                                  Text Editor Configuration                                
                                </button>
                              </h2>
                              <div
                                id="accordionTwo4"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="list-group">
                                          <label class="list-group-item">
                                            <input class="form-check-input me-1" type="checkbox" name="ckeditor_image_upload_as_base64" value="1" @if(isset($settings->ckeditor_image_upload_as_base64) && ($settings->ckeditor_image_upload_as_base64 =='y')) checked @endif>
                                            {{__('adminstaticword.ckeditor_image_upload_as_base64')}}
                                          </label>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo5"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo5">
                                  S3 Configuration                                
                                </button>
                              </h2>
                              <div
                                id="accordionTwo5"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="list-group">
                                          <label class="list-group-item">
                                            <input class="form-check-input me-1" type="checkbox" name="enable_s3_configuration" value="1" @if(isset($settings->enable_s3_configuration) && ($settings->enable_s3_configuration =='y')) checked @endif>
                                            Enable S3 Configuration for Filesystem
                                          </label>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo6"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo6">
                                  {{__('adminstaticword.ActivityLog')}} {{__('adminstaticword.Configuration')}}                                
                                </button>
                              </h2>
                              <div
                                id="accordionTwo6"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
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
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo7"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo7">
                                  {{__('adminstaticword.LessonPlan')}} {{__('adminstaticword.Configuration')}}                               
                                </button>
                              </h2>
                              <div
                                id="accordionTwo7"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="list-group">
                                          <label class="list-group-item">
                                            <input class="form-check-input me-1" type="checkbox" name="lesson_plan_assesment_quiz_assign_student_manually" value="1" @if(isset($settings->lesson_plan_assesment_quiz_assign_student_manually) && ($settings->lesson_plan_assesment_quiz_assign_student_manually =='y')) checked @endif>
                                            {{__('adminstaticword.Enable')}} {{__('adminstaticword.LessonplanManually')}}
                                          </label>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo8"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo8">
                                  {{__('adminstaticword.GPS')}} {{__('adminstaticword.Configuration')}}                               
                                </button>
                              </h2>
                              <div
                                id="accordionTwo8"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="list-group">
                                          <label class="list-group-item">
                                            <input class="form-check-input me-1" type="checkbox" name="enable_gps_for_attendance" value="1" @if(isset($settings->enable_gps_for_attendance) && ($settings->enable_gps_for_attendance =='y')) checked @endif>
                                            {{__('adminstaticword.Enable')}} {{__('adminstaticword.GPSforattendance')}}
                                          </label>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo9"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo9">
                                  {{__('adminstaticword.slot')}} {{__('adminstaticword.Specific')}} {{__('adminstaticword.schedule')}}                             
                                </button>
                              </h2>
                              <div
                                id="accordionTwo9"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="list-group">
                                          <label class="list-group-item">
                                          <input class="form-check-input me-1" type="checkbox" name="is_slot_specific_schedule" value="1" @if(isset($settings->is_slot_specific_schedule) && ($settings->is_slot_specific_schedule =='y')) checked @endif>
                                                              {{__('adminstaticword.Enable')}} {{__('adminstaticword.slot')}} {{__('adminstaticword.Specific')}} {{__('adminstaticword.schedule')}}
                                          </label>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo10"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo10">
                                  Exam Screen Type                             
                                </button>
                              </h2>
                              <div
                                id="accordionTwo10"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="list-group">
                                          <select id="exam_screen_name" name="exam_screen_name" class="form-select select2" data-allow-clear="true" data-placeholder="Select Exam Screen Name" >
                                            <option value="">Select Exam Screen Name</option>
                                            <option value="soe" {{(isset($settings->exam_screen_name) && ($settings->exam_screen_name=='soe')) ? 'selected="selected"' : ''}}> Simple Online Exam</option>
                                            <option value="soa" {{(isset($settings->exam_screen_name) && ($settings->exam_screen_name=='soa')) ? 'selected="selected"' : ''}}> Simple Online Assessment</option>
                                            <option value="zoom_livestream_exam" {{(isset($settings->exam_screen_name) && ($settings->exam_screen_name=='zoom_livestream_exam')) ? 'selected="selected"' : ''}}> Zoom Livestream Exam</option>
                                          </select>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo11"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo11">
                                  Section Create Method                             
                                </button>
                              </h2>
                              <div
                                id="accordionTwo11"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="list-group">
                                          <select id="section_create_method" name="section_create_method" class="form-select select2" data-allow-clear="true" data-placeholder="Select Section Create Method" >
                                            <option value="">Select Section Create Method</option>
                                            <option value="by_program_name" {{(isset($settings->section_create_method) && ($settings->section_create_method=='by_program_name')) ? 'selected="selected"' : ''}}> By Program Name</option>
                                            <option value="by_account_name" {{(isset($settings->section_create_method) && ($settings->section_create_method=='by_account_name')) ? 'selected="selected"' : ''}}> By Account Name</option>
                                            <option value="custom" {{(isset($settings->section_create_method) && ($settings->section_create_method=='custom')) ? 'selected="selected"' : ''}}> Custom</option>
                                          </select>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo12"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo12">
                                  Program Tagging                            
                                </button>
                              </h2>
                              <div
                                id="accordionTwo12"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="list-group">
                                          <label class="list-group-item">
                                            <input class="form-check-input me-1" type="checkbox" name="is_program_tagging" value="1" @if(isset($settings->is_program_tagging) && ($settings->is_program_tagging =='y')) checked @endif>
                                            {{__('adminstaticword.Enable')}} Program Tagging
                                          </label>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo13"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo13">
                                  Course Has Mentor                           
                                </button>
                              </h2>
                              <div
                                id="accordionTwo13"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="list-group">
                                          <label class="list-group-item">
                                            <input class="form-check-input me-1" type="checkbox" name="has_course_mentor" value="1" @if(isset($settings->has_course_mentor) && ($settings->has_course_mentor =='y')) checked @endif>
                                            {{__('adminstaticword.Enable')}} Mentor in Course
                                          </label>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo14"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo14">
                                  {{__('adminstaticword.SyncCentraldomain')}}                          
                                </button>
                              </h2>
                              <div
                                id="accordionTwo14"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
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
                            </div>
                          </div>

                          {{-- <div class="row g-4 mb-3">   --}}
                            {{-- <div class="col-md-6 col-xs-12">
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
                            </div> --}}
                            {{-- <div class="col-md-6 col-xs-12">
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
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="ai_image_proctoring" value="1" @if(isset($settings->ai_image_proctoring) && ($settings->ai_image_proctoring =='y')) checked @endif>
                                    AI Image Proctoring
                                  </label>
                                </div>
                              </div>
                            </div> --}}
                            {{-- <div class="col-md-6 col-xs-12">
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
                            </div> --}}
                            {{-- <div class="col-md-6 col-xs-12">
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
                            </div> --}}

                            {{-- <div class="col-md-6 col-xs-12">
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
                            </div> --}}

                            {{-- <div class="col-md-6 col-xs-12">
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
                            </div> --}}
                            {{-- <div class="col-md-6 col-xs-12">
                              <h6>{{__('adminstaticword.GPS')}} {{__('adminstaticword.Configuration')}}</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="enable_gps_for_attendance" value="1" @if(isset($settings->enable_gps_for_attendance) && ($settings->enable_gps_for_attendance =='y')) checked @endif>
                                    {{__('adminstaticword.Enable')}} {{__('adminstaticword.GPSforattendance')}}
                                  </label>
                                </div>
                              </div>
                            </div> --}}
                            {{-- <div class="col-md-6 col-xs-12">
                              <h6>{{__('adminstaticword.slot')}} {{__('adminstaticword.Specific')}} {{__('adminstaticword.schedule')}}</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                <label class="list-group-item">
                                <input class="form-check-input me-1" type="checkbox" name="is_slot_specific_schedule" value="1" @if(isset($settings->is_slot_specific_schedule) && ($settings->is_slot_specific_schedule =='y')) checked @endif>
                                                    {{__('adminstaticword.Enable')}} {{__('adminstaticword.slot')}} {{__('adminstaticword.Specific')}} {{__('adminstaticword.schedule')}}
                                </label>
                                </div>
                              </div>
                            </div> --}}
                            {{-- <div class="col-md-6 col-xs-12">
                              <h6>Exam Screen Type</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <select id="exam_screen_name" name="exam_screen_name" class="form-select select2" data-allow-clear="true" data-placeholder="Select Exam Screen Name" >
                                    <option value="">Select Exam Screen Name</option>
                                    <option value="soe" {{(isset($settings->exam_screen_name) && ($settings->exam_screen_name=='soe')) ? 'selected="selected"' : ''}}> Simple Online Exam</option>
                                    <option value="soa" {{(isset($settings->exam_screen_name) && ($settings->exam_screen_name=='soa')) ? 'selected="selected"' : ''}}> Simple Online Assessment</option>
                                    <option value="zoom_livestream_exam" {{(isset($settings->exam_screen_name) && ($settings->exam_screen_name=='zoom_livestream_exam')) ? 'selected="selected"' : ''}}> Zoom Livestream Exam</option>
                                  </select>
                                </div>
                              </div>
                            </div> --}}
                
                            {{-- <div class="col-md-6 col-xs-12">
                              <h6>Section Create Method</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <select id="section_create_method" name="section_create_method" class="form-select select2" data-allow-clear="true" data-placeholder="Select Section Create Method" >
                                    <option value="">Select Section Create Method</option>
                                    <option value="by_program_name" {{(isset($settings->section_create_method) && ($settings->section_create_method=='by_program_name')) ? 'selected="selected"' : ''}}> By Program Name</option>
                                    <option value="by_account_name" {{(isset($settings->section_create_method) && ($settings->section_create_method=='by_account_name')) ? 'selected="selected"' : ''}}> By Account Name</option>
                                    <option value="custom" {{(isset($settings->section_create_method) && ($settings->section_create_method=='custom')) ? 'selected="selected"' : ''}}> Custom</option>
                                  </select>
                                </div>
                              </div>
                            </div> --}}
                
                            {{-- <div class="col-md-6 col-xs-12">
                              <h6>Program Tagging</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="is_program_tagging" value="1" @if(isset($settings->is_program_tagging) && ($settings->is_program_tagging =='y')) checked @endif>
                                    {{__('adminstaticword.Enable')}} Program Tagging
                                  </label>
                                </div>
                              </div>
                            </div> --}}
                
                            {{-- <div class="col-md-6 col-xs-12">
                              <h6>Course Has Mentor</h6>
                              <hr class="mt-0">
                              <div class="demo-inline-spacing mt-1">
                                <div class="list-group">
                                  <label class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" name="has_course_mentor" value="1" @if(isset($settings->has_course_mentor) && ($settings->has_course_mentor =='y')) checked @endif>
                                    {{__('adminstaticword.Enable')}} Mentor in Course
                                  </label>
                                </div>
                              </div>
                            </div> --}}
                            {{-- <div class="col-md-6 col-xs-12">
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
                            </div> --}}
                          {{-- </div> --}}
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
<script src='{{asset("admin/js/media/cropper.js")}}'></script>
<script src='{{asset(theme."assets/page/client.js?v=".time())}}'></script>
<script>
$('.reset').click(function(e){
      var url = $(this).data('url');
      window.location.href = url;
    });
</script>
@endsection