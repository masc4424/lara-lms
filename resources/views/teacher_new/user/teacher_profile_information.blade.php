@extends(view_teacher.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')
<style type="text/css">
    nav.dashboard-hide {
    display: none;
    }
    .user-profile-header-banner img {
    width: 100%;
    object-fit: cover;
    height: 250px;
}
html:not([dir=rtl]) .without-line .timeline-item {
    border-left: none;
}
.accordion-button::after {
    content: "-";
    font-size: 1.45rem;
    font-weight: bold;
    color: #333;
    margin-left: auto;
    padding-left: 0.05rem;
    position: relative;
    top: -11px;
    transition: transform 0.2s ease-in-out;
    background-image: none !important;
}

.accordion-button:not(.collapsed)::after {
    content: "+";
    font-size: 1.25rem;
    font-weight: bold;
    color: #333;
    margin-left: auto;
    padding-left: 0.25rem;
    position: relative;
    top: -5px;
    transition: transform 0.2s ease-in-out;
    background-image: none !important;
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
                <li class="list-inline-item d-flex gap-1"><i class="ti ti-map-pin"></i> Vatican City</li>
                <li class="list-inline-item d-flex gap-1">
                  <i class="ti ti-calendar"></i> Joined April 2021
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
            <a class="nav-link" href="javascript:void(0);" aria-selected="true">
              <i class="tf-icons ti ti-users ti-xs me-1"></i>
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
          <div class="col-sm-6 col-xl-6">
            <div class="card">
              <div class="card-header">
                <h6 class="card-title mb-1">Machine Learning </h6>
              </div>
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                  M.Tech &bull; CSE502 &bull; 5th Semester <br /> 2023-2024
                </div>
              </div>
            </div>
          </div>

          <div class="col-sm-6 col-xl-6">
            <div class="card">
              <div class="card-header">
                <h6 class="card-title mb-1">Data Structure</h6>
              </div>
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                  M.Tech &bull; CSE502 &bull; 3th Semester <br /> 2024-2025
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row mb-3">
      <div class="accordion mt-3" id="accordionWithIcon">
        <div class="card accordion-item active">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-1" aria-expanded="true">
              <i class="menu-icon tf-icons ti ti-chart-bar"></i>
              Professional Experience 
            </button>
          </h2>

          <div id="accordionWithIcon-1" class="accordion-collapse collapse show">
            <div class="accordion-body">
              <div class="card-body pb-0">
                <ul class="timeline ms-1 mb-0">
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-primary"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">Employer Name</h6>
                          <a class="text-black btn-icon item-edit form-open mx-xxl-n5" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Professional Experience" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                        </div>
                        <p class="mb-2">Associate Professor &bull; Teaching - 3 yrs 2mos</p>
                        <p class="mb-2">Jul 2022 - Apr 2023</p>
                        <p class="mb-2">Bangalore Urban, Karnataka, India  </p>
                      </div>
                  </li>
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-success"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">Employer Name</h6>
                          <a class="text-black btn-icon item-edit form-open mx-xxl-n5" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Professional Experience" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                        </div>
                        <p class="mb-2">Associate Professor &bull; Teaching - 3 yrs 2mos</p>
                        <p class="mb-2">Jul 2022 - Apr 2023</p>
                        <p class="mb-2">Bangalore Urban, Karnataka, India  </p>
                      </div>
                  </li>
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-info"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">Employer Name</h6>
                          <a class="text-black btn-icon item-edit form-open mx-xxl-n5" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Professional Experience" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                        </div>
                        <p class="mb-2">Associate Professor &bull; Teaching - 3 yrs 2mos</p>
                        <p class="mb-2">Jul 2022 - Apr 2023</p>
                        <p class="mb-2">Bangalore Urban, Karnataka, India  </p>
                      </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-2" aria-expanded="true">
              <i class="menu-icon tf-icons ti ti-chart-bar"></i>
                Academic Qualifications:
            </button>
          </h2>
          <div id="accordionWithIcon-2" class="accordion-collapse collapse show">
            <div class="accordion-body">
              <div class="card-body pb-0 pl-1">
                <ul class="timeline ms-1 mb-0 without-line">
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-primary"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">DEF University</h6>
                          <a class="text-black btn-icon item-edit form-open mx-xxl-n5" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Academic Qualifications" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                        </div>
                        <p class="mb-2">PhD &bull; Machine Learning</p>
                        <p class="mb-2">2011</p>
                        <p class="mb-2">Awarded</p>
                      </div>
                  </li>
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-success"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">ABC University</h6>
                          <a class="text-black btn-icon item-edit form-open mx-xxl-n5" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Academic Qualifications" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                        </div>
                        <p class="mb-2">M.Tech &bull; Artificial Intellignece </p>
                        <p class="mb-2">2011</p>
                        <p class="mb-2">First</p>
                      </div>
                  </li>
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-info"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">XYZ University</h6>
                          <a class="text-black btn-icon item-edit form-open mx-xxl-n5" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Academic Qualifications" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                        </div>
                        <p class="mb-2">B.Tech &bull; Computer Engineering</p>
                        <p class="mb-2">2009</p>
                        <p class="mb-2">Distinction</p>
                      </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-3" aria-expanded="true">
              <i class="menu-icon tf-icons ti ti-chart-bar"></i>
                PHD Detials
            </button>
          </h2>
          <div id="accordionWithIcon-3" class="accordion-collapse collapse show">
            <div class="accordion-body">
              <div class="card-body pb-0 pl-1">
                <ul class="timeline ms-1 mb-0 without-line">
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-primary"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">XYZ University</h6>
                          <a class="text-black btn-icon item-edit form-open mx-xxl-n5" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit PHD Detials" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                        </div>
                        <p class="mb-2">Engg &bull; Neural Networks in Medical Image Processing</p>
                        <p class="mb-2">2016 Awarded</p>
                      </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-4" aria-expanded="true">
              <i class="menu-icon tf-icons ti ti-chart-bar"></i>
                Post doc 
            </button>
          </h2>
          <div id="accordionWithIcon-4" class="accordion-collapse collapse show">
            <div class="accordion-body">
              <div class="card-body pb-0 pl-1">
                <ul class="timeline ms-1 mb-0 without-line">
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-primary"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">LMN Research Center</h6>
                          <a class="text-black btn-icon item-edit form-open mx-xxl-n5" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Post doc" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                        </div>
                        <p class="mb-2">Research Fellow &bull; Deep Learning in Oncology </p>
                        <p class="mb-2">2017-2019</p>
                      </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-5" aria-expanded="true">
              <i class="menu-icon tf-icons ti ti-chart-bar"></i>
                Publications
            </button>
          </h2>
          <div id="accordionWithIcon-5" class="accordion-collapse collapse show">
            <div class="accordion-body">
              <div class="card-body pb-0 pl-1">
                <ul class="timeline ms-1 mb-0 without-line">
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-primary"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">Journal - Int. J. of AI Research</h6>
                          <a class="text-black btn-icon item-edit form-open mx-xxl-n5" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Publications" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                        </div>
                        <p class="mb-2">AI for Cardiac Diagnostics &bull; Sharma A, Rao B &bull; Scoupus </p>
                        <p class="mb-2">2022- 2023</p>
                      </div>
                  </li>
                  <li class="timeline-item timeline-item-transparent">
                    <span class="timeline-point timeline-point-primary"></span>
                      <div class="timeline-event">
                        <div class="timeline-header mb-2">
                          <h6 class="mb-0">Conference - IEEE NLP Conf.</h6>
                          <a class="text-black btn-icon item-edit form-open mx-xxl-n5" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Professional Experience" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                        </div>
                        <p class="mb-2">Sharma A &bull; Int. J. of AI Research &bull; Scoupus </p>
                        <p class="mb-2">2022- 2023</p>
                      </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-6" aria-expanded="true">
              <i class="menu-icon tf-icons ti ti-chart-bar"></i>
                Awards and Recognitions
            </button>
          </h2>
          <div id="accordionWithIcon-6" class="accordion-collapse collapse show">
            <div class="accordion-body">
              <div class="card-body pb-0 gap-2">

                <div class="row">
                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">Teaching Awards</h6>
                        <a class="text-black btn-icon item-edit form-open ms-auto mt-n2" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Awards and Recognitions" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          Innovative Teaching Awards <br /> 2022
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">Grants</h6>

                        <a class="text-black btn-icon item-edit form-open ms-auto mt-n2" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Awards and Recognitions" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          DST Early Career Research Grant – ₹15<br /> 2022
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">Data Structure</h6>

                        <a class="text-black btn-icon item-edit form-open ms-auto mt-n2" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Data Structure" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          M.Tech &bull; CSE502 &bull; 3th Semester <br /> 2024-2025
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">Session Chair</h6>

                        <a class="text-black btn-icon item-edit form-open ms-auto mt-n2" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Session Chair" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          Chair, ICML Track <br /> 2023
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">Resource Person (External) </h6>

                        <a class="text-black btn-icon item-edit form-open ms-auto mt-n2" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit Resource Person (External)" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          AI Workshop, NIT Calicut <br /> 2023
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-7" aria-expanded="true">
              <i class="menu-icon tf-icons ti ti-chart-bar"></i>
                Administrative Responsibility
            </button>
          </h2>
          <div id="accordionWithIcon-7" class="accordion-collapse collapse show">
            <div class="accordion-body">
              <div class="card-body pb-0 gap-2">

                <div class="row">
                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">HOD </h6>

                        <a class="text-black btn-icon item-edit form-open ms-auto mt-n2" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit HOD" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          Academic Coouncil &bull;  Chairperson <br /> 2022-Present 
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">PG Program Mentor</h6>

                        <a class="text-black btn-icon item-edit form-open ms-auto mt-n2" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit PG Program Mentor" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          Departmental Commitee &bull; Mentor<br /> 2021-2023
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>

        <div class="accordion-item card">
          <h2 class="accordion-header d-flex align-items-center">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionWithIcon-8" aria-expanded="true">
              <i class="menu-icon tf-icons ti ti-chart-bar"></i>
                Skills & Certification
            </button>
          </h2>
          <div id="accordionWithIcon-8" class="accordion-collapse collapse show">
            <div class="accordion-body">
              <div class="card-body pb-0 gap-2">

                <div class="row">
                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">AI for Everyone </h6>

                        <a class="text-black btn-icon item-edit form-open ms-auto mt-n2" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit AI for Everyone" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          Coursera &bull;  Deep Learning in Oncology  <br /> Jan 2023 - Feb 2023
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-sm-6 col-xl-6 mb-3">
                    <div class="card">
                      <div class="card-header d-flex">
                        <h6 class="card-title mb-1">FDP on Deep Learning </h6>

                        <a class="text-black btn-icon item-edit form-open ms-auto mt-n2" data-action="{{route('user.edit_teacher_profile')}}" data-title="Edit FDP on Deep Learning" href="javascript:void(0);"><i class="ti ti-edit"></i></a>
                      </div>
                      <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between">
                          IIT Madras &bull; Deep Learning in Oncology <br /> Jun 2022 -  Jul 2022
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
    </div>


  </div>
  <!--/ User Content -->
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/profile_course_new.js?v=".time())}}'></script>
@endsection