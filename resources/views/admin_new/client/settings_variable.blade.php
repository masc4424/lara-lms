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
                                  data-bs-target="#accordionTwo4"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo4">
                                  System Configuration                                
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
                                        <div class="row">
                                          <label for="ckeditor_image_upload_as_base64">Text Editor Configuration</label>
                                          <div class="list-group">
                                            <label class="list-group-item">
                                              <input class="form-check-input me-1" type="checkbox" name="ckeditor_image_upload_as_base64" value="1" @if(isset($settings->ckeditor_image_upload_as_base64) && ($settings->ckeditor_image_upload_as_base64 =='y')) checked @endif>
                                              {{__('adminstaticword.ckeditor_image_upload_as_base64')}}
                                            </label>
                                          </div>
                                        </div>
                                        <div class="row">
                                          <div class="col-6 col-md-6">
                                            <label class="form-label mb-1" for="course_default_image">Course default image:</label><br>
                                            <div class="d-flex align-items-start align-items-sm-center gap-4">
                                              @if(!empty($settings->course_default_image) && App\Helpers\ImageHelper::file_exists_check('course_default_image/'.$settings->course_default_image))
                                                <img src="{{App\Helpers\ImageHelper::file_get_path('course_default_image/'.$settings->course_default_image)}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedCourseAvatar">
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
                                                      'height' => '300px',
                                                      'width' => '300px',
                                                      'input_class' => 'account-file-input',
                                                      'reset_class' => 'account-image-reset'
                                                  ];
                                              @endphp
            
                                              {!! App\Helpers\ImageHelper::UploadForm($options) !!}
                                            </div>
                                            
                                          </div>
                                          <div class="col-6 col-md-6">
                                            <label class="form-label mb-1" for="user_profile_default_image">User profile default image:</label><br>
                                            <div class="d-flex align-items-start align-items-sm-center gap-4">
                                              @if(!empty($settings->user_profile_default_image) && App\Helpers\ImageHelper::file_exists_check('user_profile_default_image/'.$settings->user_profile_default_image))
                                                <img src="{{App\Helpers\ImageHelper::file_get_path('user_profile_default_image/'.$settings->user_profile_default_image)}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedUserProfileAvatar">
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
                                                      'height' => '300px',
                                                      'width' => '300px',
                                                      'input_class' => 'account-file-input',
                                                      'reset_class' => 'account-image-reset'
                                                  ];
                                              @endphp
            
                                              {!! App\Helpers\ImageHelper::UploadForm($options) !!}
            
                                            </div>
                                          </div>
                                        </div>
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="calendar_display_type">Calendar Display Type</label>
                                            <div class="list-group">
                                              <select id="calendar_display_type" name="calendar_display_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select Calendar Display Type" >
                                                <option value="">Select Calendar Display Type</option>
                                                <option value="m" {{(isset($settings->calendar_display_type) && ($settings->calendar_display_type=='m')) ? 'selected="selected"' : ''}}> Month</option>
                                                <option value="w" {{(isset($settings->calendar_display_type) && ($settings->calendar_display_type=='w')) ? 'selected="selected"' : ''}}> Week</option>
                                                <option value="d" {{(isset($settings->calendar_display_type) && ($settings->calendar_display_type=='d')) ? 'selected="selected"' : ''}}> Day</option>
                                                <option value="l" {{(isset($settings->calendar_display_type) && ($settings->calendar_display_type=='l')) ? 'selected="selected"' : ''}}> List</option>
                                              </select>
                                            </div>
                                          </div>
                                          <div class="col-md-6">
                                            <label for="organization_code">Organization Code</label>
                                            <div class="list-group">
                                              <input name="organization_code" type="text" class="form-control" value="{{ old('organization_code', $settings->organization_code ?? '') }}" placeholder="{{ __('adminstaticword.Enter') }} Organization Code"/>
                                            </div>
                                          </div>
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
                                  User Activity {{__('adminstaticword.Configuration')}}                                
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
                                  Exam                             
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
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="exam_screen_name">Exam Screen Type</label>
                                            <div class="list-group">
                                              <select id="exam_screen_name" name="exam_screen_name" class="form-select select2" data-allow-clear="true" data-placeholder="Select Exam Screen Name" >
                                                <option value="">Select Exam Screen Name</option>
                                                <option value="soe" {{(isset($settings->exam_screen_name) && ($settings->exam_screen_name=='soe')) ? 'selected="selected"' : ''}}> Simple Online Exam</option>
                                                <option value="soa" {{(isset($settings->exam_screen_name) && ($settings->exam_screen_name=='soa')) ? 'selected="selected"' : ''}}> Simple Online Assessment</option>
                                                <option value="zoom_livestream_exam" {{(isset($settings->exam_screen_name) && ($settings->exam_screen_name=='zoom_livestream_exam')) ? 'selected="selected"' : ''}}> Zoom Livestream Exam</option>
                                              </select>
                                            </div>
                                          </div>
                                          <div class="col-md-6">
                                            <label for="examination_max_time">Exam Maximum Time</label>
                                            <div class="list-group">
                                              <input name="examination_max_time" type="number" class="form-control" value="{{ old('examination_max_time', $settings->examination_max_time ?? '') }}" placeholder="{{ __('adminstaticword.Enter') }} Exam Maximum Time" min="0"/>
                                            </div>
                                          </div>
                                        </div>    
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="minimise_exam_implementation">Exam Implementation </label>
                                            <div class="list-group">
                                              <label class="list-group-item">
                                                <input class="form-check-input me-1" type="checkbox" name="minimise_exam_implementation" value="1" @if(isset($settings->minimise_exam_implementation) && ($settings->minimise_exam_implementation =='y')) checked @endif>
                                                Minimise Exam Implementation
                                              </label>
                                            </div>
                                          </div>
                                          <div class="col-md-6">
                                            <label for="pre_exam_automation">Exam Implementation </label>
                                            <div class="list-group">
                                              <label class="list-group-item">
                                                <input class="form-check-input me-1" type="checkbox" name="pre_exam_automation" value="1" @if(isset($settings->pre_exam_automation) && ($settings->pre_exam_automation =='y')) checked @endif>
                                                Pre Exam Automation
                                              </label>
                                            </div>
                                          </div>
                                          <div class="col-md-6 mt-3">
                                            <label for="exam_paper_format">{{ __('adminstaticword.Exam') }}  {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Formate') }}</label>
                                            <div class="list-group">
                                              <select id="exam_paper_format" name="exam_paper_format" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Exam') }}  {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Formate') }}" >
                                                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Exam') }}  {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Formate') }}</option>
                                                <option value="ff" {{(isset($settings->exam_paper_format) && ($settings->exam_paper_format=='ff')) ? 'selected="selected"' : ''}}> {{ __('adminstaticword.Create') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.by') }} {{ __('adminstaticword.Fixed') }} {{ __('adminstaticword.Formate') }}</option>
                                                <option value="mf" {{(isset($settings->exam_paper_format) && ($settings->exam_paper_format=='mf')) ? 'selected="selected"' : ''}}> {{ __('adminstaticword.Create') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.by') }} {{ __('adminstaticword.Manually') }} {{ __('adminstaticword.Formate') }}</option>
                                              </select>
                                            </div>
                                          </div>
                                          <div class="col-md-6 mt-3">
                                            <label for="exam_enrolment_student_method">{{ __('adminstaticword.Examination_ENROLMENT') }}  {{ __('adminstaticword.Student') }} {{ __('adminstaticword.Method') }}</label>
                                            <div class="list-group">
                                              <select id="exam_enrolment_student_method" name="exam_enrolment_student_method" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Examination_ENROLMENT') }}  {{ __('adminstaticword.Student') }} {{ __('adminstaticword.Method') }}" >
                                                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Examination_ENROLMENT') }}  {{ __('adminstaticword.Student') }} {{ __('adminstaticword.Method') }}</option>
                                                <option value="dabs" {{(isset($settings->exam_enrolment_student_method) && ($settings->exam_enrolment_student_method=='dabs')) ? 'selected="selected"' : ''}}> {{ __('adminstaticword.Direct') }} {{ __('adminstaticword.Apply') }} {{ __('adminstaticword.by') }} {{ __('adminstaticword.Student') }}</option>
                                                <option value="paba" {{(isset($settings->exam_enrolment_student_method) && ($settings->exam_enrolment_student_method=='paba')) ? 'selected="selected"' : ''}}> {{ __('adminstaticword.Pre') }} {{ __('adminstaticword.Approved') }} {{ __('adminstaticword.by') }} {{ __('adminstaticword.Admin') }}</option>
                                              </select>
                                            </div>
                                          </div>
                                          <div class="col-md-6 mt-3">
                                              <div class="list-group">
                                                <label class="list-group-item">
                                                <input class="form-check-input me-1" type="checkbox" name="is_exam_schedule_date_remove" value="1" @if(isset($settings->is_exam_schedule_date_remove) && ($settings->is_exam_schedule_date_remove =='y')) checked @endif>
                                                  Is Exam Schedule Removed
                                                </label>
                                              </div>
                                          </div>
                                          <div class="col-md-6 mt-3">
                                            <div class="list-group">
                                              <label class="list-group-item">
                                                <input class="form-check-input me-1" type="checkbox" name="due_date_enable_for_quiz" value="1" @if(isset($settings->due_date_enable_for_quiz) && ($settings->due_date_enable_for_quiz =='y')) checked @endif>
                                                Enable Due Date for Quiz
                                              </label>
                                            </div>
                                          </div>
                                          <div class="col-md-6 mt-3">
                                            <div class="list-group">
                                              <label class="list-group-item">
                                                <input class="form-check-input me-1" type="checkbox" name="due_date_enable_for_assignment" value="1" @if(isset($settings->due_date_enable_for_assignment) && ($settings->due_date_enable_for_assignment =='y')) checked @endif>
                                                Enable Due Date for Assignment
                                              </label>
                                            </div>
                                          </div>
                                          <div class="col-md-6 mt-3">
                                            <div class="list-group">
                                              <label class="list-group-item">
                                                <input class="form-check-input me-1" type="checkbox" name="is_required_exam_manual_submit" value="1" @if(isset($settings->is_required_exam_manual_submit) && ($settings->is_required_exam_manual_submit =='y')) checked @endif>
                                                Require Manual Exam Submission
                                              </label>
                                            </div>
                                          </div>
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
                                  data-bs-target="#accordionTwo15"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo15">
                                  End Term Result Process                             
                                </button>
                              </h2>
                              <div
                                id="accordionTwo15"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="over_all_result_process_method">Overall Result Process Method</label>
                                            <div class="list-group">
                                              <select id="over_all_result_process_method" name="over_all_result_process_method" class="form-select select2" data-allow-clear="true" data-placeholder="Select Overall Result Process Method" >
                                                <option value="">Select Overall Result Process Method</option>
                                                <option value="d" {{(isset($settings->over_all_result_process_method) && ($settings->over_all_result_process_method=='d')) ? 'selected="selected"' : ''}}> Default</option>
                                                <option value="rcc" {{(isset($settings->over_all_result_process_method) && ($settings->over_all_result_process_method=='rcc')) ? 'selected="selected"' : ''}}> RCC</option>
                                              </select>
                                            </div>
                                          </div>

                                          <div class="col-md-6">
                                            <label for="admit_card_number_generate_methode">Admit Card Generate Method</label>
                                            <div class="list-group">
                                              <select id="admit_card_number_generate_methode" name="admit_card_number_generate_methode" class="form-select select2" data-allow-clear="true" data-placeholder="Select Admit Card Generate Method" >
                                                <option value="">Select Admit Card Generate Method</option>
                                                <option value="d" {{(isset($settings->admit_card_number_generate_methode) && ($settings->admit_card_number_generate_methode=='d')) ? 'selected="selected"' : ''}}> Default</option>
                                                <option value="rcc" {{(isset($settings->admit_card_number_generate_methode) && ($settings->admit_card_number_generate_methode=='rcc')) ? 'selected="selected"' : ''}}> RCC</option>
                                              </select>
                                            </div>
                                          </div>
                                        </div>    
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>

                          {{-- <div class="accordion mt-2 mb-2" id="accordionExample">
                            <div class="card accordion-item">
                              <h2 class="accordion-header" id="headingTwo">
                                <button
                                  type="button"
                                  class="accordion-button collapsed"
                                  data-bs-toggle="collapse"
                                  data-bs-target="#accordionTwo15"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo15">
                                  Exam Maximum Time                             
                                </button>
                              </h2>
                              <div
                                id="accordionTwo15"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="list-group">
                                          <input name="examination_max_time" type="number" class="form-control" value="{{ old('examination_max_time', $settings->examination_max_time ?? '') }}" placeholder="{{ __('adminstaticword.Enter') }} Exam Maximum Time"/>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div> --}}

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
                                            {{__('adminstaticword.Enable')}} Program Tagging Course Section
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
                                  Course                           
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
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="has_course_mentor">Course Has Mentor</label>
                                            <div class="list-group">
                                              <label class="list-group-item"> 
                                                <input class="form-check-input me-1" type="checkbox" name="has_course_mentor" value="1" @if(isset($settings->has_course_mentor) && ($settings->has_course_mentor =='y')) checked @endif>
                                                {{__('adminstaticword.Enable')}} Mentor in Course
                                              </label>
                                            </div>
                                          </div>
                                          <div class="col-md-6">
                                            <label for="has_course_mentor">{{__('adminstaticword.LessonPlan')}} {{__('adminstaticword.Configuration')}} </label>
                                            <div class="list-group">
                                              <label class="list-group-item">
                                                <input class="form-check-input me-1" type="checkbox" name="lesson_plan_assesment_quiz_assign_student_manually" value="1" @if(isset($settings->lesson_plan_assesment_quiz_assign_student_manually) && ($settings->lesson_plan_assesment_quiz_assign_student_manually =='y')) checked @endif>
                                                {{__('adminstaticword.Enable')}} {{__('adminstaticword.LessonplanManually')}}
                                              </label>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="student_assign_course_section">Student Assigned in Course With Section</label>
                                            <select id="student_assign_course_section" name="student_assign_course_section" class="form-select select2" data-allow-clear="true" data-placeholder="Select Student Assign Course Section" >
                                              <option value="">Select Student Assign Course Section</option>
                                              <option value="student_onboarding_section" {{(isset($settings->student_assign_course_section) && ($settings->student_assign_course_section=='student_onboarding_section')) ? 'selected="selected"' : ''}}> Default With Student Onboarding Section</option>
                                              <option value="program_name_section" {{(isset($settings->student_assign_course_section) && ($settings->student_assign_course_section=='program_name_section')) ? 'selected="selected"' : ''}}> With Program Name Section</option>
                                              <option value="manual" {{(isset($settings->student_assign_course_section) && ($settings->student_assign_course_section=='manual')) ? 'selected="selected"' : ''}}> Manual</option>
                                            </select>
                                          </div>
                                          <div class="col-md-6">
                                            <label for="section_create_method">Section Create Method</label>
                                            <select id="section_create_method" name="section_create_method" class="form-select select2" data-allow-clear="true" data-placeholder="Select Section Create Method" >
                                              <option value="">Select Section Create Method</option>
                                              <option value="by_program_name" {{(isset($settings->section_create_method) && ($settings->section_create_method=='by_program_name')) ? 'selected="selected"' : ''}}> Program Name Specific Section Creation</option>
                                              <option value="by_account_name" {{(isset($settings->section_create_method) && ($settings->section_create_method=='by_account_name')) ? 'selected="selected"' : ''}}> By Account Name</option>
                                              <option value="by_program_with_section" {{(isset($settings->section_create_method) && ($settings->section_create_method=='by_program_with_section')) ? 'selected="selected"' : ''}}>Program Wise Section Tagging</option>
                                              <option value="custom" {{(isset($settings->section_create_method) && ($settings->section_create_method=='custom')) ? 'selected="selected"' : ''}}> Custom</option>
                                            </select>
                                          </div>
                                        </div>
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="is_section_order">Section Type</label>
                                            <select id="is_section_order" name="is_section_order" class="form-select select2" data-allow-clear="true" data-placeholder="Select Section Type" >
                                              <option value="">Select Section Type</option>
                                              <option value="section_without_order" {{(isset($settings->is_section_order) && ($settings->is_section_order=='section_without_order')) ? 'selected="selected"' : ''}}> Section Without Order</option>
                                              <option value="section_with_order" {{(isset($settings->is_section_order) && ($settings->is_section_order=='section_with_order')) ? 'selected="selected"' : ''}}> Section With Order</option>
                                            </select>
                                          </div>
                                          <div class="col-md-6">
                                            <label for="is_blooms_required">Is Bloom's Required</label>
                                            <div class="list-group">
                                              <label class="list-group-item"> 
                                                <input class="form-check-input me-1" type="checkbox" name="is_blooms_required" value="1" @if(isset($settings->is_blooms_required) && ($settings->is_blooms_required =='y')) checked @endif>
                                                Yes
                                              </label>
                                            </div>
                                          </div>
                                        </div> 
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="is_copy_prev_yr_course_structure">Copy Previous Years' Course Structure</label>
                                            <div class="list-group">
                                              <label class="list-group-item"> 
                                                <input class="form-check-input me-1" type="checkbox" name="is_copy_prev_yr_course_structure" value="1" @if(isset($settings->is_copy_prev_yr_course_structure) && ($settings->is_copy_prev_yr_course_structure =='y')) checked @endif>
                                                Enable
                                              </label>
                                            </div>
                                          </div>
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
                                  data-bs-target="#accordionTwo19"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo19">
                                  Marking Scheme                           
                                </button>
                              </h2>
                              <div
                                id="accordionTwo19"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="is_marking_scheme_publish_by_teacher">Marking Scheme Publish By Teacher</label>
                                            <div class="list-group">
                                              <label class="list-group-item"> 
                                                <input class="form-check-input me-1" type="checkbox" name="is_marking_scheme_publish_by_teacher" value="1" @if(isset($settings->is_marking_scheme_publish_by_teacher) && ($settings->is_marking_scheme_publish_by_teacher =='y')) checked @endif>
                                                Enable Marking Scheme Publish By Teacher
                                              </label>
                                            </div>
                                          </div>
                                          <div class="col-md-6">
                                            <label for="marking_scheme_value">{{ __('adminstaticword.MarkingScheme') }} {{ __('adminstaticword.Value') }}</label>
                                            <select id="marking_scheme_value" name="marking_scheme_value" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.MarkingScheme') }} {{ __('adminstaticword.Value') }}" >
                                              <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.MarkingScheme') }} {{ __('adminstaticword.Value') }}</option>
                                              <option value="with_flat_value" {{(isset($settings->marking_scheme_value) && ($settings->marking_scheme_value=='with_flat_value')) ? 'selected="selected"' : ''}}> With Flat Value</option>
                                              <option value="with_percentage_value" {{(isset($settings->marking_scheme_value) && ($settings->marking_scheme_value=='with_percentage_value')) ? 'selected="selected"' : ''}}> With Percentage Value</option>
                                            </select>
                                          </div>
                                        </div>
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="is_custom_marks_schedule_exam">Custom Marks for Schedule Exam</label>
                                            <div class="list-group">
                                              <label class="list-group-item"> 
                                                <input class="form-check-input me-1" type="checkbox" name="is_custom_marks_schedule_exam" value="1" @if(isset($settings->is_custom_marks_schedule_exam) && ($settings->is_custom_marks_schedule_exam =='y')) checked @endif>
                                                Enable Custom Marks for Schedule Exam
                                              </label>
                                            </div>
                                          </div>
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
                                  data-bs-target="#accordionTwo20"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo20">
                                  Grading Scheme                           
                                </button>
                              </h2>
                              <div
                                id="accordionTwo20"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="course_certificate_publish_for">Grading Scheme {{ __('adminstaticword.Value') }}</label>
                                            <select id="course_certificate_publish_for" name="course_certificate_publish_for" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} Grading Scheme {{ __('adminstaticword.Value') }}" >
                                              <option value="">{{ __('adminstaticword.Select') }} Grading Scheme {{ __('adminstaticword.Value') }}</option>
                                              <option value="op" {{(isset($settings->course_certificate_publish_for) && ($settings->course_certificate_publish_for=='op')) ? 'selected="selected"' : ''}}> Only Pass</option>
                                              <option value="a" {{(isset($settings->course_certificate_publish_for) && ($settings->course_certificate_publish_for=='a')) ? 'selected="selected"' : ''}}> All</option>
                                            </select>
                                          </div>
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
                                  data-bs-target="#accordionTwo14routine"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo14routine">
                                    Routine                    
                                </button>
                              </h2>
                              <div
                                id="accordionTwo14routine"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="row">

                                          <div class="col-md-6">
                                            <label for="">{{__('adminstaticword.BackLogRoutine')}}</label>
                                            <div class="list-group">
                                              <label class="list-group-item">
                                                <input class="form-check-input me-1" type="checkbox" name="back_log_routine_enabled" value="1" @if(isset($settings->back_log_routine_enabled) && ($settings->back_log_routine_enabled =='y')) checked @endif>
                                                {{__('adminstaticword.BackLogRoutine')}} {{__('adminstaticword.create')}}
                                              </label>                                              
                                            </div>
                                          </div>

                                          <div class="col-md-6">
                                            <label for="examination_max_time">Attendance Grace period for teacher</label>
                                            <div class="list-group">
                                              <input name="attendance_grace_period_for_teacher" type="number" class="form-control" value="{{ old('attendance_grace_period_for_teacher', $settings->attendance_grace_period_for_teacher ?? '') }}" placeholder="{{ __('adminstaticword.Enter') }} Attendance Grace period" min="0"              
                                              onkeydown="return event.key !== '-'"
                                              />
                                            </div>
                                          </div>

                                        </div>
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="routine_start_time" class="form-label">Routine Start Time </label>
                                            <div class="d-flex">
                                              <input type="text" id="routine_start_time" name="routine_start_time" class="form-control timepicker" placeholder="HH:MM" value="{{ old('routine_start_time', $settings->routine_start_time ?? '') }}">
                                              <button type="button" class="btn btn-danger btn-sm d-flex" id="clearstartTime">Clear</button>
                                            </div>
                                          </div>

                                          <div class="col-md-6">
                                            <label for="routine_end_time" class="form-label">Routine End Time </label>
                                            <div class="d-flex">
                                              <input type="text" id="routine_end_time" name="routine_end_time" class="form-control timepicker" placeholder="HH:MM" value="{{ old('routine_end_time', $settings->routine_end_time ?? '') }}">
                                              <button type="button" class="btn btn-danger btn-sm d-flex" id="clearendTime">Clear</button>
                                            </div>
                                          </div>
                                        </div>

                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="max_no_of_routine_notification">Maximum No of Routine Notifications at a Time</label>
                                            <div class="list-group">
                                              <input name="max_no_of_routine_notification" type="number" class="form-control" value="{{ old('max_no_of_routine_notification', $settings->max_no_of_routine_notification ?? '') }}" placeholder="{{ __('adminstaticword.Enter') }} Maximum No of Routine Notifications to be sent at a Time"/>
                                            </div>
                                          </div>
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
                                  data-bs-target="#accordionTwo16"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo16">
                                  Survey                             
                                </button>
                              </h2>
                              <div
                                id="accordionTwo16"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="demo-inline-spacing mt-1">
                                      <div class="demo-inline-spacing mt-1">
                                        <div class="list-group">
                                          <label class="list-group-item">
                                          <input class="form-check-input me-1" type="checkbox" name="enable_survey_feedback" value="1" @if(isset($settings->enable_survey_feedback) && ($settings->enable_survey_feedback =='y')) checked @endif>
                                            {{__('adminstaticword.Enable')}} Survey Feedback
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
                                    Third Party Configuration                    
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
                                        <div class="row">

                                          <div class="col-md-6">
                                            <label for="single_user_onboarding_mail">Mail Sent Configuration</label>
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

                                          <div class="col-md-6">
                                            <label for="user_img_sync_with_ai">AI Synchronization</label>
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
                                        <div class="row">

                                          <div class="col-md-6">
                                            <label for="enable_s3_configuration">S3 Configuration</label>
                                            <div class="list-group">
                                              <label class="list-group-item">
                                                <input class="form-check-input me-1" type="checkbox" name="enable_s3_configuration" value="1" @if(isset($settings->enable_s3_configuration) && ($settings->enable_s3_configuration =='y')) checked @endif>
                                                Enable S3 Configuration for Filesystem
                                              </label>
                                            </div>
                                          </div>

                                          <div class="col-md-6">
                                            <label for="enable_gps_for_attendance">{{__('adminstaticword.Enable')}} {{__('adminstaticword.GPSforattendance')}}</label>
                                            <div class="list-group">
                                              <label class="list-group-item">
                                                <input class="form-check-input me-1" type="checkbox" name="enable_gps_for_attendance" value="1" @if(isset($settings->enable_gps_for_attendance) && ($settings->enable_gps_for_attendance =='y')) checked @endif>
                                                {{__('adminstaticword.Enable')}} {{__('adminstaticword.GPSforattendance')}}
                                              </label>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="sync_central_domain_enable">{{__('adminstaticword.SyncCentraldomain')}}</label>
                                            <div class="list-group">
                                              <label class="list-group-item">
                                                <input class="form-check-input me-1" type="checkbox" name="sync_central_domain_enable" value="1" @if(isset($settings->sync_central_domain_enable) && ($settings->sync_central_domain_enable =='y')) checked @endif>
                                                {{__('adminstaticword.Enable')}} {{__('adminstaticword.SyncCentraldomain')}}
                                              </label>
                                            </div>
                                          </div>

                                          <div class="col-md-6">
                                            <label for="at_a_time_no_of_whatsapp_msg">Maximum Whatsapp Alerts at a Time</label>
                                            <div class="list-group">
                                              <input name="at_a_time_no_of_whatsapp_msg" type="number" class="form-control" value="{{ old('at_a_time_no_of_whatsapp_msg', $settings->at_a_time_no_of_whatsapp_msg ?? '') }}" placeholder="{{ __('adminstaticword.Enter') }} Maximum No of Whatsapp Alerts to be sent at a Time"/>
                                            </div>
                                          </div>
                                          
                                        </div>
                                        <div class="row">
                                          <div class="col-md-6">
                                            <label for="remainder_notification_max_user">Maximum No of Reminder Emails at a Time</label>
                                            <div class="list-group">
                                              <input name="remainder_notification_max_user" type="number" class="form-control" value="{{ old('remainder_notification_max_user', $settings->remainder_notification_max_user ?? '') }}" placeholder="{{ __('adminstaticword.Enter') }} Maximum No of Reminder Emails to be sent at a Time"/>
                                            </div>
                                          </div>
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
                                  data-bs-target="#accordionTwo18"
                                  aria-expanded="true"
                                  aria-controls="accordionTwo18">
                                  Student                             
                                </button>
                              </h2>
                              <div
                                id="accordionTwo18"
                                class="accordion-collapse collapse"
                                aria-labelledby="headingTwo"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                  <div class="row justify-content-center1">
                                    <div class="col-md-6">
                                      <label for="password_format">Default Password Format</label>
                                      <div class="list-group">
                                        <select id="password_format" name="password_format" class="form-select select2" data-allow-clear="true" data-placeholder="Select Password Format" >
                                          <option value="">Select Password Format</option>
                                          <option value="NULL" {{(isset($settings->password_format) && ($settings->password_format=='NULL')) ? 'selected="selected"' : ''}}>Test@123</option>
                                          <option value="dob" {{(isset($settings->password_format) && ($settings->password_format=='dob')) ? 'selected="selected"' : ''}}> By Date of Birth</option>
                                          <option value="id" {{(isset($settings->password_format) && ($settings->password_format=='id')) ? 'selected="selected"' : ''}}> By Identification Number</option>
                                        </select>
                                      </div>
                                    </div>
                                    <div class="col-md-6">
                                      <label for="student_academic_structure_method">Academic Structure Method</label>
                                      <div class="list-group">
                                        <select id="student_academic_structure_method" name="student_academic_structure_method" class="form-select select2" data-allow-clear="true" data-placeholder="Select Academic Structure Method">
                                          <option value="">Select Academic Structure Method</option>
                                          <option value="up" {{(isset($settings->student_academic_structure_method) && ($settings->student_academic_structure_method=='up')) ? 'selected="selected"' : ''}}> University Program Academic Structure</option>
                                          <option value="sos" {{(isset($settings->student_academic_structure_method) && ($settings->student_academic_structure_method=='sos')) ? 'selected="selected"' : ''}}> Student Onboarding Academic Structure</option>
                                        </select>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="accordion mt-2 mb-2" id="accordionLayoutExample">
                              <div class="card accordion-item">
                                <h2 class="accordion-header" id="headingLayout">
                                  <button
                                    type="button"
                                    class="accordion-button collapsed"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#accordionTwo19"
                                    aria-expanded="false"
                                    aria-controls="accordionTwo19">
                                    Layout
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo19"
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingLayout"
                                  data-bs-parent="#accordionLayoutExample">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                      <div class="col-md-4">
                                        <label for="admin_layout">Admin Layout</label>
                                        <div class="list-group">
                                          <select id="admin_layout" name="admin_layout" class="form-select select2" data-allow-clear="true" data-placeholder="Select Admin Layout">
                                            <option value="">Select Admin Layout</option>
                                            <option value="vertical" {{(isset($settings->admin_layout) && ($settings->admin_layout=='vertical')) ? 'selected="selected"' : ''}}>Vertical</option>
                                            <option value="horizontal" {{(isset($settings->admin_layout) && ($settings->admin_layout=='horizontal')) ? 'selected="selected"' : ''}}>Horizontal</option>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-md-4">
                                        <label for="teacher_layout">Teacher Layout</label>
                                        <div class="list-group">
                                          <select id="teacher_layout" name="teacher_layout" class="form-select select2" data-allow-clear="true" data-placeholder="Select Teacher Layout">
                                            <option value="">Select Teacher Layout</option>
                                            <option value="vertical" {{(isset($settings->teacher_layout) && ($settings->teacher_layout=='vertical')) ? 'selected="selected"' : ''}}>Vertical</option>
                                            <option value="horizontal" {{(isset($settings->teacher_layout) && ($settings->teacher_layout=='horizontal')) ? 'selected="selected"' : ''}}>Horizontal</option>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-md-4">
                                        <label for="student_layout">Student Layout</label>
                                        <div class="list-group">
                                          <select id="student_layout" name="student_layout" class="form-select select2" data-allow-clear="true" data-placeholder="Select Student Layout">
                                            <option value="">Select Student Layout</option>
                                            <option value="vertical" {{(isset($settings->student_layout) && ($settings->student_layout=='vertical')) ? 'selected="selected"' : ''}}>Vertical</option>
                                            <option value="horizontal" {{(isset($settings->student_layout) && ($settings->student_layout=='horizontal')) ? 'selected="selected"' : ''}}>Horizontal</option>
                                          </select>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>

                          <div class="accordion mt-2 mb-2" id="accordionLayoutExample">
                              <div class="card accordion-item">
                                <h2 class="accordion-header" id="headingLayout">
                                  <button
                                    type="button"
                                    class="accordion-button collapsed"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#accordionTwo20"
                                    aria-expanded="false"
                                    aria-controls="accordionTwo20">
                                    Course Card Layout
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo20
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingLayout"
                                  data-bs-parent="#accordionLayoutExample">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                    
                                      <div class="col-md-6">
                                        <label for="student_course_card_layout">Student Course Card Layout</label>
                                        <div class="list-group">
                                          <select id="student_course_card_layout" name="student_course_card_layout" class="form-select select2" data-allow-clear="true" data-placeholder="Select Student Course Card Layout">
                                            <option value="">Select Student Course Card Layout</option>
                                            <option value="list" {{(isset($settings->student_course_card_layout) && ($settings->student_course_card_layout=='list')) ? 'selected="selected"' : ''}}>List View</option>
                                            <option value="grid-3" {{(isset($settings->student_course_card_layout) && ($settings->student_course_card_layout=='grid-3')) ? 'selected="selected"' : ''}}>Grid View — 3 Cards per row</option>
                                            <option value="grid-4" {{(isset($settings->student_course_card_layout) && ($settings->student_course_card_layout=='grid-4')) ? 'selected="selected"' : ''}}>Grid View — 4 Cards per row</option>
                                            <option value="grid-5" {{(isset($settings->student_course_card_layout) && ($settings->student_course_card_layout=='grid-5')) ? 'selected="selected"' : ''}}>Grid View — 5 Cards per row</option>
                                            <option value="grid-6" {{(isset($settings->student_course_card_layout) && ($settings->student_course_card_layout=='grid-6')) ? 'selected="selected"' : ''}}>Grid View — 6 Cards per row</option>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-md-6 mt-2">
                                        <label class="form-label">Show Course Image</label>
                                        <div class="form-check">
                                          <input type="checkbox"
                                                class="form-check-input"
                                                name="student_course_show_image"
                                                value="y"
                                                {{ isset($settings->student_course_show_image) && $settings->student_course_show_image == 'y' ? 'checked' : '' }}>
                                          <label class="form-check-label">
                                            Enable Course Image Display
                                          </label>
                                        </div>
                                      </div>
                                      <div class="col-md-6 mt-2">
                                        <label class="form-label">Enable Course Search & Filter</label>
                                        <div class="form-check">
                                          <input type="checkbox"
                                                class="form-check-input"
                                                name="student_course_filter_enable"
                                                value="y"
                                                {{ isset($settings->student_course_filter_enable) && $settings->student_course_filter_enable == 'y' ? 'checked' : '' }}>
                                          <label class="form-check-label">
                                            Enable Search & Filter
                                          </label>
                                        </div>
                                      </div>
                                      <div class="row mt-3">
                                        <div class="col-md-4">
                                          <label class="form-label">Display Border</label>
                                          <div class="form-check mt-2">
                                            <input
                                              class="form-check-input"
                                              type="checkbox"
                                              name="student_course_display_border"
                                              value="y"
                                              id="student_course_display_border"
                                              {{ (isset($settings->student_course_display_border) && $settings->student_course_display_border == 'y') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="student_course_display_border">
                                              Enable Card Border
                                            </label>
                                          </div>
                                        </div>
                                        <div class="col-md-4">
                                          <label for="student_course_border_color_logic">Border Color Logic</label>
                                          <select
                                            id="student_course_border_color_logic"
                                            name="student_course_border_color_logic"
                                            class="form-select select2"
                                            data-allow-clear="true"
                                            data-placeholder="Select Border Color Logic">
                                            <option value="">Select Border Color Logic</option>
                                            <option value="due_date" {{ (isset($settings->student_course_border_color_logic) && $settings->student_course_border_color_logic == 'due_date') ? 'selected' : '' }}>
                                              Due Date
                                            </option>
                                            <option value="progress" {{ (isset($settings->student_course_border_color_logic) && $settings->student_course_border_color_logic == 'progress') ? 'selected' : '' }}>
                                              Progress
                                            </option>
                                          </select>
                                        </div>
                                        <div class="col-md-4">
                                          <label for="student_course_arrangement_logic">Card Arrangement</label>
                                          <select
                                            id="student_course_arrangement_logic"
                                            name="student_course_arrangement_logic"
                                            class="form-select select2"
                                            data-allow-clear="true"
                                            data-placeholder="Select Card Arrangement">
                                            <option value="">Select Card Arrangement</option>
                                            <option value="display_order" {{ (isset($settings->student_course_arrangement_logic) && $settings->student_course_arrangement_logic == 'display_order') ? 'selected' : '' }}>
                                              Card Order
                                            </option>
                                            <option value="due_date" {{ (isset($settings->student_course_arrangement_logic) && $settings->student_course_arrangement_logic == 'due_date') ? 'selected' : '' }}>
                                              Due Date
                                            </option>
                                            <option value="no_order" 
                                              {{ (isset($settings->student_course_arrangement_logic) && $settings->student_course_arrangement_logic == 'no_order') ? 'selected' : '' }}>
                                              No Order
                                            </option>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="row mt-3">
                                        <div class="col-md-6">
                                          <label class="form-label">Enable Button Color</label>
                                          <div class="form-check mt-2">
                                            <input
                                              class="form-check-input"
                                              type="checkbox"
                                              name="student_course_button_color_enable"
                                              value="y"
                                              id="student_course_button_color_enable"
                                              {{ (isset($settings->student_course_button_color_enable) && $settings->student_course_button_color_enable == 'y') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="student_course_button_color_enable">
                                              Enable Start / Resume Button Color
                                            </label>
                                          </div>
                                        </div>
                                        <div class="col-md-6">
                                          <label for="student_course_button_color_logic">Button Color Logic</label>
                                          <select
                                            id="student_course_button_color_logic"
                                            name="student_course_button_color_logic"
                                            class="form-select select2">
                                            <option value="no_color" {{ (isset($settings->student_course_button_color_logic) && $settings->student_course_button_color_logic == 'no_color') ? 'selected' : '' }}>
                                              No Color
                                            </option>
                                            <option value="due_date" {{ (isset($settings->student_course_button_color_logic) && $settings->student_course_button_color_logic == 'due_date') ? 'selected' : '' }}>
                                              Due Date
                                            </option>
                                            <option value="progress" {{ (isset($settings->student_course_button_color_logic) && $settings->student_course_button_color_logic == 'progress') ? 'selected' : '' }}>
                                              Progress
                                            </option>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="row mt-4">
                                        <div class="col-md-12">
                                          <h5 class="mb-3">Course Reactivation</h5>
                                        </div>

                                        <div class="col-md-6">
                                          <label for="student_card_display_upto_month" class="form-label">
                                            Student Card Display Upto Month
                                          </label>

                                          <input
                                            type="number"
                                            min="1"
                                            max="120"
                                            class="form-control"
                                            id="student_card_display_upto_month"
                                            name="student_card_display_upto_month"
                                            placeholder="Enter month count"
                                            value="{{ old('student_card_display_upto_month', $settings->student_card_display_upto_month ?? '') }}">

                                          @error('student_card_display_upto_month')
                                            <span class="text-danger">{{ $message }}</span>
                                          @enderror
                                        </div>
                                      </div>
                                    </div>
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
<script src='{{asset("admin/js/media/cropper.js")}}'></script>
<script src='{{asset(theme."assets/page/client.js?v=".time())}}'></script>
<script>
$('.reset').click(function(e){
      var url = $(this).data('url');
      window.location.href = url;
    });
</script>
@endsection