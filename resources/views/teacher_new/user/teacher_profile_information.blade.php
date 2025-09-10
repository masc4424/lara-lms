@extends(view_teacher.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')
<link rel="stylesheet" href='{{asset(theme."assets/css/teacher_profile.css")}}'>
<style type="text/css">
    nav.dashboard-hide {
    display: none;
    }    
  </style>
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
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif



<!-- Header -->
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="user-profile-header-banner">
        <img src="{{ asset('images/teacher_profile_banner/profile-banner.png') }}" alt="Banner image" class="rounded-top" />
      </div>
      <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
        <div class="flex-shrink-0 mt-n4 mx-sm-0 mx-auto">
          @if(!empty($row->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$row->user_img))
            <img src="{{AWS_PATH_SHOW}}/profile_img/{{$row->user_img}}" alt="user-avatar" class="d-block w-px-150 h-px-150 rounded ms-0 ms-sm-4 user-profile-img border border-4 border-white" id="uploadedAvatar">
          @else
            {!! default_user_profile_image($row->short_name,'d-block w-px-150 h-px-150 rounded ms-0 ms-sm-4 user-profile-img border border-4 border-white','uploadedAvatar') !!}
          @endif
        </div>
        <div class="flex-grow-1 mt-sm-3">
          <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
            <div class="user-profile-info">
              <h4>{{$row->full_name}}</h4>
              <ul class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                <li class="list-inline-item d-flex gap-1">
                  <i class="ti ti-color-swatch"></i> {{ $roles }}
                </li>
                <li class="list-inline-item d-flex gap-1"><i class="ti ti-map-pin"></i> {{$row->city_name ? $row->city_name : ''}} {{ $row->city_name && $row->state_name ? ', ' : '' }} {{$row->state_name ? $row->state_name : ''}}</li>
                <li class="list-inline-item d-flex gap-1">
                  <i class="ti ti-calendar"></i> Joined {{date('F Y',strtotime($row->created_at))}}

                </li>
              </ul>
            </div>                         
            <a href="{{route('user.edit_profile')}}" class="btn btn-primary me-3 waves-effect waves-light"><i class="ti ti-edit me-1"></i> {{ __('adminstaticword.Edit') }}</a>
          </div>

          <div class="mx-4 mt-2">
            <small>
           {{$row->detail}}
            </small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
              <!--/ Header -->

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
          <li class="nav-item" role="presentation">
            <a class="nav-link active" href="javascript:void(0);" aria-selected="true">
              <i class="tf-icons ti ti-briefcase ti-xs me-1"></i>
                Overview
            </a>
          </li>
           <li class="nav-item" role="presentation">
            <a class="nav-link" href="{{route('user.my_profile')}}" aria-selected="true" tabindex="-1">
              <i class="tf-icons ti ti-lock ti-xs me-1"></i>
                {{ __('adminstaticword.Account') }}
            </a>
          </li>
          <li class="nav-item" role="presentation">
            <a class="nav-link" href="{{route('user.my_security')}}" aria-selected="true" tabindex="-1">
              <i class="tf-icons ti ti-lock ti-xs me-1"></i>
                {{ __('adminstaticword.Security') }}
            </a>
          </li>
         
          <li class="nav-item" role="presentation">
            <a class="nav-link" href="{{route('user.switchRoleAccount')}}" aria-selected="true" tabindex="-1">
              <i class="tf-icons ti-xs me-1 ti ti-exchange"></i>
                {{ __('adminstaticword.account_switch') }}
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-header">
        <h5 class="card-title mb-1">
          <i class="menu-icon tf-icons ti ti-chart-bar"></i>
          Course handeling
        </h5>
      </div>
      <div class="card-datatable mx-4">
        <div class="row">
          @if($course_handeling)
            @foreach($course_handeling as $course_handeling_value)
            <div class="col-sm-6 col-xl-6 mb-2">
              <div class="card">
                <div class="card-header d-flex">
                  <h6 class="card-title mb-1">{{ $course_handeling_value->title ?? '' }}</h6>
               {{--   <a class="text-black btn-icon item-edit form-open-professional-experience ms-auto mt-n2" data-action="{{route('user.edit_teacher_course_handeling')}}" data-title="Edit Course handeling" href="javascript:void(0);"><i class="ti ti-edit"></i></a> !--}}
                </div>
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between">
                    {{$course_handeling_value->section ?? ''}} &bull; {{$course_handeling_value->program ?? ''}}   {{-- &bull; {{$profile_data->semester ?? ''}} <br /> {{$profile_data->session ?? ''}}  !--}}
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          @endif

        </div>
      </div>
    </div>

    <div class="row mb-3">
      <div class="accordion mt-3" id="accordionWithIcon">
        <div class="card accordion-item active">
          <h2 class="accordion-header d-flex align-items-center  justify-content-between">
            
            <div class="ms-3 mt-3">
              <h6 class="mb-0"><i class="menu-icon tf-icons ti ti-chart-bar"></i>Professional Experience</h6>
            </div>
            <div class="ms-auto">
              @if($professional_experience_data_exist == 'y')
              <a data-reason="edit" class="text-black btn-icon item-edit form-open-professional-experience mx-xxl-n5" data-action="{{route('user.edit_teacher_professional_experience')}}"
                           data-title="{{ $professional_experience_data_exist == 'y' ? 'Edit' : 'Add' }} Professional Experience" 
                           href="javascript:void(0);"><i class="ti ti-edit"></i></a>
              @endif
            </div>

          </h2>

          <div id="accordionWithIcon-1" class="accordion-collapse collapse show">
            <div class="accordion-body">

              @if($professional_experience_data_exist == 'y')
              <div class="card-body pb-0">
                <ul class="timeline ms-1 mb-0">
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-primary"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">{{$profile_data->employer_name ?? ''}}</h6>                          
                        </div>
                        <p class="mb-2">{{$profile_data->designation ?? ''}} &bull; {{$profile_data->professional_experience_type ?? ''}}</p>
                        <p class="mb-2">{{ !empty($profile_data->professional_experience_from) ? date('F Y', strtotime($profile_data->professional_experience_from)) : '' }} - {{ !empty($profile_data->professional_experience_to) ? date('F Y', strtotime($profile_data->professional_experience_to)) : '' }}</p>
                        <p class="mb-2">{{$profile_data->location ?? ''}}</p>
                      </div>
                  </li>
                </ul>
              </div>
              @else
              <div class="card-body pb-0 text-center">
                <p class="text-center text-muted">No Course are added yet</p>

                <a data-reason="add" class="btn btn-primary waves-effect waves-light item-edit form-open-professional-experience mx-xxl-n5" data-action="{{route('user.edit_teacher_professional_experience')}}"
                           data-title="{{ $professional_experience_data_exist == 'y' ? 'Edit' : 'Add' }} Professional Experience" 
                           href="javascript:void(0);"><i class="ti ti-plus me-1"></i> Experience</a>
                </a>
              </div>
              @endif

            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center justify-content-between">


            <div class="ms-3 mt-3">
              <h6 class="mb-0"><i class="menu-icon tf-icons ti ti-chart-bar"></i>Academic Qualifications</h6>
            </div>
            <div class="ms-auto">

              @if($academic_qualifications_data_exist == 'y')
              <a data-reason="edit" class="text-black btn-icon item-edit form-open-professional-experience mx-xxl-n5" data-action="{{route('user.edit_teacher_academic_qualifications')}}" data-title="{{ $professional_experience_data_exist == 'y' ? 'Edit' : 'Add' }} Academic Qualifications" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
              @endif

            </div>



          </h2>
          <div id="accordionWithIcon-2" class="accordion-collapse collapse show">
            <div class="accordion-body">

              @if($academic_qualifications_data_exist == 'y')
              <div class="card-body pb-0 pl-1">
                <ul class="timeline ms-3 mb-0 without-line">
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-primary"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">{{$profile_data->university_name ?? ''}}</h6>
                          
                        </div>
                        <p class="mb-2">{{$profile_data->degree ?? ''}} &bull; {{$profile_data->specialisation ?? ''}}</p>
                        <p class="mb-2">{{$profile_data->academic_qualification_year ?? ''}}</p>
                        <p class="mb-2">{{$profile_data->class ?? ''}}</p>
                      </div>
                  </li>
                </ul>
              </div>
              @else
              <div class="card-body pb-0 text-center">
                <p class="text-center text-muted">No Academic Qualification are added yet</p>

                <a data-reason="add" class="btn btn-primary waves-effect waves-light item-edit form-open-professional-experience mx-xxl-n5" data-action="{{route('user.edit_teacher_academic_qualifications')}}"
                           data-title="{{ $academic_qualifications_data_exist == 'y' ? 'Edit' : 'Add' }} Academic Qualifications" 
                           href="javascript:void(0);"><i class="ti ti-plus me-1"></i> Qualifications</a>
                </a>
              </div>
              @endif

            </div>
          </div>
        </div>



        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center justify-content-between">
           
            <div class="ms-3 mt-3">
              <h6 class="mb-0"><i class="menu-icon tf-icons ti ti-chart-bar"></i>PHD Detials</h6>
            </div>
            <div class="ms-auto">

              @if($phd_detials_data_exist == 'y')
   
                 <a data-reason="edit" class="text-black btn-icon item-edit form-open-professional-experience mx-xxl-n5" data-action="{{route('user.edit_teacher_phd_detials')}}" data-title="Edit PHD Detials" href="javascript:void(0);"><i class="ti ti-edit"></i></a>

              @endif

            </div>

          </h2>
          <div id="accordionWithIcon-3" class="accordion-collapse collapse show">
            <div class="accordion-body">

              @if($phd_detials_data_exist == 'y')
              <div class="card-body pb-0 pl-1">
                <ul class="timeline ms-3 mb-0 without-line">
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-primary"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">{{$profile_data->php_details_university_name ?? ''}}</h6>
                          
                        </div>
                        <p class="mb-2">{{$profile_data->php_details_specialisation ?? ''}} &bull; {{$profile_data->title_of_thesis ?? ''}}</p>
                        <p class="mb-2">{{$profile_data->php_details_duration ?? ''}}</p>
                      </div>
                  </li>
                </ul>
              </div>
              @else
              <div class="card-body pb-0 text-center">
                <p class="text-center text-muted">No PDH are added yet</p>

                <a data-reason="add" class="btn btn-primary waves-effect waves-light item-edit form-open-professional-experience mx-xxl-n5" data-action="{{route('user.edit_teacher_phd_detials')}}"
                           data-title="{{ $phd_detials_data_exist == 'y' ? 'Edit' : 'Add' }} PHD Detials" 
                           href="javascript:void(0);"><i class="ti ti-plus me-1"></i> PHD Detials</a>
                </a>
              </div>
              @endif

            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center justify-content-between">

            <div class="ms-3 mt-3">
              <h6 class="mb-0"><i class="menu-icon tf-icons ti ti-chart-bar"></i>Post doc</h6>
            </div>
            <div class="ms-auto">

              @if($postdoc_detials_data_exist == 'y')


              <a data-reason="edit" class="text-black btn-icon item-edit form-open-professional-experience mx-xxl-n5" data-action="{{route('user.edit_teacher_postdoc_detials')}}" data-title="Edit Post doc" href="javascript:void(0);"><i class="ti ti-edit"></i></a>


              @endif

            </div>



          </h2>
          <div id="accordionWithIcon-4" class="accordion-collapse collapse show">
            <div class="accordion-body">

              @if($postdoc_detials_data_exist == 'y')
              <div class="card-body pb-0 pl-1">
                <ul class="timeline ms-3 mb-0 without-line">
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-primary"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">{{$profile_data->postdoc_university_name ?? ''}}</h6>
                          
                        </div>
                        <p class="mb-2">{{$profile_data->postdoc_research_focus_advisor ?? ''}} &bull; {{$profile_data->postdoc_position ?? ''}} </p>
                        <p class="mb-2">{{$profile_data->postdoc_duration ?? ''}}</p>
                      </div>
                  </li>
                </ul>
              </div>
              @else
              <div class="card-body pb-0 text-center">
                <p class="text-center text-muted">No Post Doc are added yet</p>

                <a data-reason="add" class="btn btn-primary waves-effect waves-light form-open-professional-experience mx-xxl-n5" data-action="{{route('user.edit_teacher_postdoc_detials')}}" data-title="{{ $postdoc_detials_data_exist == 'y' ? 'Edit' : 'Add' }} Post doc" href="javascript:void(0);"><i class="ti ti-plus me-1"></i> Post doc</a>

                </a>
              </div>
              @endif

            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center justify-content-between">            
            <div class="ms-3 mt-3">
              <h6 class="mb-0"><i class="menu-icon tf-icons ti ti-chart-bar"></i>Publications</h6>
            </div>
            <div class="ms-auto">
              @if($publications_detials_data_exist == 'y')
              <a data-reason="edit" class="text-black btn-icon item-edit form-open-professional-experience mx-xxl-n5" data-action="{{route('user.edit_teacher_publications_detials')}}" data-title="Edit Publications" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
              @endif
            </div>
          </h2>
          <div id="accordionWithIcon-5" class="accordion-collapse collapse show">
            <div class="accordion-body">
              @if($publications_detials_data_exist == 'y')
              <div class="card-body pb-0 pl-1">
                <ul class="timeline ms-3 mb-0 without-line">
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-primary"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">{{$profile_data->publications_type ?? ''}}</h6>
                          
                        </div>
                        <p class="mb-2">{{$profile_data->publications_title ?? ''}} &bull; {{$profile_data->publications_author ?? ''}} &bull; {{$profile_data->publications_name ?? ''}} </p>
                        <p class="mb-2">{{ !empty($profile_data->publications_from) 
    ? date('Y', strtotime($profile_data->publications_from)) 
    : '' }}
 - {{ !empty($profile_data->publications_to) 
    ? date('Y', strtotime($profile_data->publications_to)) 
    : '' }}</p>
                      </div>
                  </li>                  
                </ul>
              </div>
              @else
              <div class="card-body pb-0 text-center">
                <p class="text-center text-muted">No Publications are added yet</p>

                 <a data-reason="add" class="btn btn-primary waves-effect waves-light form-open-professional-experience mx-xxl-n5" data-action="{{route('user.edit_teacher_publications_detials')}}" data-title="Add Publications" href="javascript:void(0);"><i class="ti ti-plus"></i> Publications</a>

                </a>
              </div>
              @endif
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center justify-content-between">
            
            <div class="ms-3 mt-3">
              <h6 class="mb-0"><i class="menu-icon tf-icons ti ti-chart-bar"></i>Awards and Recognitions</h6>
            </div>
            <div class="ms-auto">
              @if($awards_and_recognitions_data_exist == 'y')
              <a  data-reason="edit" class="text-black btn-icon item-edit form-open-professional-experience ms-auto mt-n2" data-action="{{route('user.edit_teacher_awards_and_recognitions_detials')}}" data-title="Edit Awards and Recognitions" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
              @endif
            </div>


          </h2>
          <div id="accordionWithIcon-6" class="accordion-collapse collapse show">
            <div class="accordion-body">

              @if($awards_and_recognitions_data_exist == 'y')
              <div class="card-body pb-0 gap-2 ms-lg-n4">
                <div class="row">
                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">{{$profile_data->awards_and_recognitions_award_type ?? ''}}</h6>
                        
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          {{$profile_data->awards_and_recognitions_award_name ?? ''}} <br /> {{!empty($profile_data->awards_and_recognitions_year)? date('Y',strtotime($profile_data->awards_and_recognitions_year))  : '' }}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              @else
              <div class="card-body pb-0 text-center">
                <p class="text-center text-muted">No Awards are added yet</p>

                 <a data-reason="add" class="btn btn-primary waves-effect waves-light form-open-professional-experience ms-auto mt-n2" data-action="{{route('user.edit_teacher_awards_and_recognitions_detials')}}" data-title="Add Awards and Recognitions" href="javascript:void(0);"><i class="ti ti-plus"></i> Awards</a>

                </a>
              </div>
              @endif


            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center justify-content-between">

            <div class="ms-3 mt-3">
              <h6 class="mb-0"><i class="menu-icon tf-icons ti ti-chart-bar"></i>Administrative Responsibility</h6>
            </div>
            <div class="ms-auto">
              @if($administrative_responsibility_data_exist == 'y')
              <a data-reason="edit" class="text-black btn-icon item-edit form-open-professional-experience ms-auto mt-n2" data-action="{{route('user.edit_teacher_administrative_responsibility_detials')}}" data-title="Edit Administrative Responsibility" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
              @endif
            </div>

          </h2>
          <div id="accordionWithIcon-7" class="accordion-collapse collapse show">
            <div class="accordion-body">

              @if($administrative_responsibility_data_exist == 'y')
              <div class="card-body pb-0 gap-2 ms-lg-n4">

                <div class="row">
                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">{{$profile_data->administrative_responsibility_designation ?? ''}} </h6>

                        
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          {{$profile_data->administrative_responsibility_department ?? ''}} &bull;  {{$profile_data->administrative_responsibility_postion ?? ''}} <br /> 

                          {{ !empty($profile_data->administrative_responsibility_from) 
    ? date('Y', strtotime($profile_data->administrative_responsibility_from)) 
    : '' }} - {{ !empty($profile_data->administrative_responsibility_to) 
    ? date('Y', strtotime($profile_data->administrative_responsibility_to)) 
    : '' }} 
                        </div>
                      </div>
                    </div>
                  </div>

                </div>

              </div>
              @else
              <div class="card-body pb-0 text-center">
                <p class="text-center text-muted">No Responsiblity are added yet</p>

                 <a data-reason="add" class="btn btn-primary waves-effect waves-light form-open-professional-experience ms-auto mt-n2" data-reason="add" data-action="{{route('user.edit_teacher_administrative_responsibility_detials')}}" data-title="Add Administrative Responsibility" href="javascript:void(0);"><i class="ti ti-plus"></i> Responsibility</a>
              </div>
              @endif




            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center justify-content-between">


            <div class="ms-3 mt-3">
              <h6 class="mb-0"><i class="menu-icon tf-icons ti ti-chart-bar"></i>Skills & Certification</h6>
            </div>
            <div class="ms-auto">
              @if($skills_and_certification_data_exist == 'y')
              <a data-reason="edit" class="text-black btn-icon item-edit form-open-professional-experience ms-auto mt-n2" data-action="{{route('user.edit_teacher_skills_and_certification_detials')}}" data-title="Edit Skills & Certification" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
              @endif
            </div>

          </h2>
          <div id="accordionWithIcon-8" class="accordion-collapse collapse show">
            <div class="accordion-body">


              @if($skills_and_certification_data_exist == 'y')
              <div class="card-body pb-0 gap-2 ms-lg-n4">

                <div class="row">
                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">{{$profile_data->skills_and_certification_name ?? ''}}</h6>

                        
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          {{$profile_data->skills_and_certification_platform ?? ''}} &bull;  {{$profile_data->skills_and_certification_sponsored_by ?? ''}}  <br /> 


                          {{ !empty($profile_data->skills_and_certification_from) 
    ? date('F Y', strtotime($profile_data->skills_and_certification_from)) 
    : '' }}
-{{ !empty($profile_data->skills_and_certification_to) 
    ? date('F Y', strtotime($profile_data->skills_and_certification_to)) 
    : '' }}



                        </div>
                      </div>
                    </div>
                  </div>

                </div>

              </div>
              @else
              <div class="card-body pb-0 text-center">
                <p class="text-center text-muted">No Skill & Cerifications are added yet</p>

                 <a class="btn btn-primary waves-effect waves-light form-open-professional-experience ms-auto mt-n2" data-reason="add" data-action="{{route('user.edit_teacher_skills_and_certification_detials')}}" data-title="Add Skills & Certification" href="javascript:void(0);"><i class="ti ti-plus"></i> Skills</a>

              </div>
              @endif



            </div>
          </div>
        </div>
      </div>
    </div>


  </div>
  <!--/ User Content -->
</div>
@endsection
@section('scripts')
<script>

</script>
<script src='{{asset(theme."assets/page/teacher/my_teacher_profile.js")}}'></script>
@endsection