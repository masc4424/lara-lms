<!DOCTYPE html>
@php
  $language = Session::get('changed_language'); //or 'english' //set the system language
  $rtl = array('ar','he','ur', 'arc', 'az', 'dv', 'ku', 'fa'); //make a list of rtl languages
  $met = App\Setting::first();
  $client_info = App\ClientModel::getPerInfo();
  $customLinkList = App\CustomLinkModel::where('is_admin','y')->where('is_active','y')->get();
  $lastRoleName = getUserRolll(Auth::user()->last_login_role);
  $client_id = Auth::user()->client_id ?? null; // Assuming user has client_id field
  $languages = App\Language::where('client_id', $client_id)->get();
  $clientSettings = App\ClientSettingsValueModel::where('client_id', $client_info->client_id)->first();
  $adminLayout = $clientSettings->admin_layout ?? 'vertical';
  use Carbon\Carbon;
@endphp
<html lang="en" class="light-style @if($adminLayout === 'horizontal') layout-navbar-full layout-horizontal layout-without-menu @else layout-navbar-fixed @if(View::hasSection('hasCollapsedMenu')) @yield('hasCollapsedMenu') @endif layout-menu-fixed @endif" @if (in_array($language,$rtl)) dir="rtl" @endif data-theme="1" data-assets-path='{{asset(theme)}}' data-template="@if($adminLayout === 'horizontal') horizontal-menu-template-no-customizer @else vertical-menu-template-no-customizer @endif">  <head>
  <head>
    <meta name="csrf-token" content="{{csrf_token()}}">
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>@yield('title') | {{ $project_title }}</title>
    <meta name="description" content="{{ $met->meta_data_desc }}">
    <meta name="keywords" content="{{ $met->meta_data_keyword }}">
    <!-- Favicon -->
    <link rel="icon" type="image/icon" href="@if($client_info->fav_icon && file_exists(AWS_PATH.'/client_logo/'.$client_info->fav_icon)) {{url('lms_media/client_logo/'.$client_info->fav_icon)}}?v={{RELEASE_VERSION}} @else {{ url('images/logo/'.$gsetting->favicon) }} @endif"> <!-- favicon-icon -->
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap" rel="stylesheet" />
    <!-- Icons -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/fonts/fontawesome.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/fonts/tabler-icons.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/fonts/flag-icons.min.css")}}' />
    <!-- Core CSS -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/css/rtl/core.min.css")}}' /> 
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/css/rtl/theme-default.min.css")}}' />
    <!-- Vendors CSS -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/node-waves/node-waves.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/typeahead-js/typeahead.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/fullcalendar/fullcalendar.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/animate-css/animate.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/apex-charts/apex-charts.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/swiper/swiper.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/spinkit/spinkit.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/plyr/plyr.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/jstree/jstree.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/tagify/tagify.min.css")}}' />
    <!-- Page CSS -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/css/pages/cards-advance.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/css/demo.css?v=".RELEASE_VERSION)}}'>
    <style>
      #arivooLoader {
        position: fixed;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
      }
    </style>
    @if($adminLayout === 'horizontal')
      <style>
        /* Active top-level item */
        #layout-menu .menu-inner > .menu-item.active > .menu-link {
          background-color: #7367f0 !important;
          color: #fff !important;
          border-radius: 6px;
        }
        #layout-menu .menu-inner > .menu-item.active > .menu-link i,
        #layout-menu .menu-inner > .menu-item.active > .menu-link div,
        #layout-menu .menu-inner > .menu-item.active > .menu-link .menu-icon {
          color: #fff !important;
        }

        /* Active sub item */
        #layout-menu .menu-sub .menu-item.active > .menu-link {
          color: #7367f0 !important;
          background-color: rgba(115,103,240,.08) !important;
          border-radius: 4px;
        }
        #layout-menu .menu-sub .menu-item.active > .menu-link div {
          color: #7367f0 !important;
        }

        /* Open parent */
        #layout-menu .menu-inner > .menu-item.open > .menu-link {
          color: #7367f0 !important;
        }
        #layout-menu .menu-inner > .menu-item.open > .menu-link i,
        #layout-menu .menu-inner > .menu-item.open > .menu-link div {
          color: #7367f0 !important;
        }

        /* Hover */
        #layout-menu .menu-inner > .menu-item:not(.active):hover > .menu-link {
          background-color: rgba(115,103,240,.08) !important;
          border-radius: 6px;
        }

        /* Dropdown background & shadow */
        #layout-menu .menu-sub {
          background-color: #fff !important;
          box-shadow: 0 0.25rem 1rem rgba(161,172,184,0.45) !important;
          border-radius: 0.375rem !important;
          padding: 0.25rem 0 !important;
          min-width: 180px !important;
        }

        /* Dark theme */
        [data-bs-theme="dark"] #layout-menu .menu-sub {
          background-color: #2b2c40 !important;
          box-shadow: 0 0.25rem 1rem rgba(0,0,0,0.45) !important;
        }
      </style>
    @endif
    <!-- Helpers -->
    <script src='{{asset(theme."assets/vendor/js/helpers.min.js")}}'></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src='{{asset(theme."assets/js/config.js")}}'></script>
    @yield('stylesheets')
  </head>
  <body>
    <div id="arivooLoader">
      <div class="sk-swing sk-primary w-px-50 h-px-50">
        <div class="sk-swing-dot"></div>
        <div class="sk-swing-dot"></div>
      </div>
    </div>
    @if($adminLayout === 'horizontal')
      @include(view_admin.'.layouts.master_horizontal')
    @else
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar" id="arivooContent" style="opacity:0.9">
      <div class="layout-container">
        <!-- Menu -->
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo mt-4 mb-4">
            <a href="{{ route('admin.index') }}" class="app-brand-link">
              <span class="app-brand-logo demo" style="margin-left: -9px;">
                <img title="{{ $project_title }}" src="@if($client_info->logomark && file_exists(AWS_PATH.'/client_logo/'.$client_info->logomark)) {{url('lms_media/client_logo/'.$client_info->logomark)}}?v={{RELEASE_VERSION}} @else {{url('images/logo/'.$gsetting->logo)}}?v={{RELEASE_VERSION}} @endif" alt="{{ $project_title }}"/>
              </span>
              <span class="app-brand-img demo menu-text fw-bold logo-img-container"><img title="{{ $project_title }}" src="@if($client_info->logo_2  && file_exists(AWS_PATH.'/client_logo/'.$client_info->logo_2)) {{url('lms_media/client_logo/'.$client_info->logo_2)}}?v={{RELEASE_VERSION}} @else {{url('images/logo/'.$gsetting->logo)}}?v={{RELEASE_VERSION}} @endif" alt="{{ $project_title }}" /></span>
            </a>
            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
              <i class="ti menu-toggle-icon d-none d-xl-block ti-sm align-middle"></i>
              <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
            </a>
          </div>
          <!-- Left side column. contains the logo and sidebar -->
          @include(view_admin.'.layouts.sidebar', ['customLinkList' => $customLinkList])
        </aside>
        <!-- / Menu -->
        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
          <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="ti ti-menu-2 ti-sm"></i>
              </a>
            </div>
            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              @if(permissionCheck(['dashboard_search','All Permission']))
                <div class="navbar-nav align-items-center">
                  <div class="nav-item navbar-search-wrapper mb-0">
                    <a class="nav-item nav-link search-toggler d-flex align-items-center px-0 header-master-search" href="javascript:void(0);">
                      <i class="ti ti-search ti-md me-2"></i>
                      <span class="d-none d-md-inline-block text-muted">Search ...</span>
                    </a>
                  </div>
                </div>
              @endif
              <!-- /Search -->
              <div class="ms-auto">
                @php
                $roll = getUserRolll();
                @endphp
                @if($roll)
                <div class="navbar-nav m-0 flex-row align-items-center roll-nav">
                  <a class="btn text-primary waves-effect" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <p class="fs-tiny mb-1 text-muted">CURRENT ROLE</p>                      
                    {{$lastRoleName }} 
                    <i class="fas fa-chevron-down" style="margin-left: 5px;"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end roll-nav-dropdown">
                    @php
                    $cou = 0;
                    @endphp               
                    @foreach($roll as $roll_val)
                      @php
                      $cou++;
                      $isCurrentRole = $lastRoleName == $roll_val->role_name;
                      $isCurrentAccountStructure = Auth::user()->last_login_auth_struct == $roll_val->academic_struct_id;
                      $isActive = $isCurrentRole && $isCurrentAccountStructure;
                      @endphp                     
                      <li>
                        <a class="dropdown-item {{ $isActive ? 'bg-primary text-white' : '' }}" href="{{route('role.updateUserLastlogin',$roll_val->academic_structure_user_role_id)}}">
                          <span >
                            {{-- {{ \Illuminate\Support\Str::limit($roll_val->ac_name, 30, '...') . ' - ' . \Illuminate\Support\Str::limit($roll_val->role_name, 30, '...') }} --}}
                            @if($isActive)
                              <i class="fas fa-check text-white"></i>
                            @endif
                            <span class="align-middle">
                            {{($roll_val->role_name)}}
                            <br>
                            {{ ($roll_val->ac_name)}}   
                            </span>                        
                          </span>
                        </a>
                      </li>
                      @if(count($roll) > 1)
                        @if($cou < count($roll))
                          <li>
                            <div class="dropdown-divider"></div>
                          </li>
                          @endif
                      @endif
                    @endforeach
                  </ul>
                </div>
                @endif               
                <ul class="navbar-nav flex-row align-items-center">
                  <!-- Language -->
                  {{-- <li class="nav-item dropdown-language dropdown me-2 me-xl-0">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                      <i class="ti ti-language rounded-circle ti-md"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                      @if($languages && $languages->count() > 0)
                        @foreach($languages as $lang)
                          <li>
                            <a class="dropdown-item {{ $language == $lang->local ? 'active' : '' }}" 
                              href="{{ route('switch.lang', $lang->local) }}" 
                              data-language="{{ $lang->local }}"
                              onclick="">
                              <span class="align-middle">{{ $lang->name }}</span>
                            </a>
                          </li>
                        @endforeach
                      @endif
                    </ul>
                  </li> --}}
                  <!--/ Language -->
                  <!-- Notification -->
                  @php 
                  $notifications = notificationTray();
                  @endphp
                  @if(permissionCheck(['dashboard_help','All Permission']))
                  <li class="nav-item ">
                    <a class="nav-link" href="{{route('faq.list')}}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Help">
                      <i class="ti ti-help ti-md"></i>
                    </a>
                  </li>
                  @endif
                  <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
                    <a
                      class="nav-link dropdown-toggle hide-arrow"
                      href="javascript:void(0);"
                      data-bs-toggle="dropdown"
                      data-bs-auto-close="outside"
                      aria-expanded="false">
                      <i class="ti ti-bell ti-md"></i>
                      <span class="badge bg-danger rounded-pill badge-notifications">{{$notifications['total_new_notification']}}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end py-0">
                      <li class="dropdown-menu-header border-bottom">
                        <div class="dropdown-header d-flex align-items-center py-3">
                        <i class="ti ti-notification fs-3"></i>&nbsp;
                          <h5 class="text-body mb-0 me-auto">Notification</h5>
                          <a
                            href="javascript:void(0)"
                            class="dropdown-notifications-all text-body"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top"
                            title="New Notification"
                            ><span class="badge bg-label-primary fs-6">{{$notifications['total_new_notification']}} New</span></a>
                        </div>
                      </li>
                      <li class="dropdown-notifications-list scrollable-container">
                        <ul class="list-group list-group-flush">
                          @if(isset($notifications['new_notification']) && !empty($notifications['new_notification']))
                          @foreach($notifications['new_notification'] as $notification)
                          @php
                          $msg_body = strip_tags($notification->msg_body);
                          $limit = 50;
                          if (strlen($msg_body) > 50) {
                            $msg_body = substr($msg_body, 0, $limit) . '...';
                          }
                          $previousDateTime = $notification->created_at;
                          // Create DateTime objects
                          $currentDateTime = new DateTime();
                          $previousDateTime = new DateTime($previousDateTime);
                          // Calculate the difference
                          $interval = $currentDateTime->diff($previousDateTime);
                          // Convert the difference to hours and minutes
                          $hours = $interval->days * 24 + $interval->h;
                          $minutes = $interval->i;
                          $totalHours = $hours + ($minutes / 60);




                          $created_at = $notification->created_at;
                          $now = Carbon::now();
                          $diffInDays = $created_at->diffInDays($now);
                          $diffInWeeks = floor($diffInDays / 7);
                          $diffInMonths = floor($diffInDays / 30);
                          $diffInYears = floor($diffInDays / 365);
                          @endphp
                          <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                  @if($notification->user_img != null && $notification->user_img !='' && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$notification->user_img))
                                  <img src='{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$notification->user_img)}}' alt class="h-auto rounded-circle" />
                                  @else
                                  <img src='{{ Avatar::create($notification->full_name)->toBase64() }}' alt class="rounded-circle" />
                                  @endif
                                </div>   
                              </div>
                              <a href="{{route('notification.inbox_view', $notification->notification_message_id)}}" class="text-body" >
                              <div class="flex-grow-1">
                                <h6 class="mb-1">{{$notification->msg_title}} 🎉</h6>
                                <p class="mb-0">{!! $msg_body !!}</p>
                                {{--<small class="text-muted">{{$hours}}h {{$minutes}}m ago</small>!--}}
                                @if($diffInDays < 1)
                                    <small class="text-muted">
                                    @if($hours > 0)
                                      {{ $hours }}h
                                    @endif
                                    @if($minutes > 0)
                                    {{$minutes}}m ago
                                    @else
                                    Just now
                                    @endif
                                    </small>
                                @elseif($diffInDays >= 1 && $diffInDays <= 7)
                                    <small class="text-muted">{{ $diffInDays }} day{{ $diffInDays > 1 ? 's' : '' }}</small> <!-- 1-7 Days -->
                                @elseif($diffInWeeks >= 1 && $diffInWeeks <= 4)
                                    <small class="text-muted">{{ $diffInWeeks }} week{{ $diffInWeeks > 1 ? 's' : '' }}</small> <!-- 1-4 Weeks -->
                                @elseif($diffInMonths >= 1 && $diffInMonths <= 12)
                                    <small class="text-muted">{{ $diffInMonths }} month{{ $diffInMonths > 1 ? 's' : '' }}</small> <!-- 1-12 Months -->
                                @else
                                    <small class="text-muted">{{ $diffInYears }} year{{ $diffInYears > 1 ? 's' : '' }}</small> <!-- Year -->
                                @endif
                              </div>
                              </a>  
                            </div>
                          </li>
                          @endforeach
                          @endif
                        </ul>
                      </li>
                      <li class="dropdown-menu-footer border-top">
                      <a href="{{route('notification.inbox')}}"
                        class=" btn btn-primary dropdown-item d-flex justify-content-center text-white p-2 h-px-40 mb-1 align-items-center">
                        View all notifications
                      </a>
                      </li>
                    </ul>
                  </li>
                  <!--/ Notification -->
                  <!-- User -->
                  @if(permissionCheck(['dashboard_user_profile','All Permission']))
                  <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                      <div class="avatar avatar-online">
                        @if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && App\Helpers\ImageHelper::file_exists_check('profile_img/'.Auth::user()['user_img']))
                        <img src='{{App\Helpers\ImageHelper::file_get_path('profile_img/'.Auth::user()['user_img'])}}' alt class="rounded-circle" />
                        @else
                        <img src='{{ Avatar::create(Auth::User()["short_name"])->toBase64() }}' alt class="rounded-circle" />
                        @endif
                      </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                      <li>
                        <a class="dropdown-item" href="{{route('user.my_profile')}}">
                          <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                              <div class="avatar avatar-online">
                                @if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && App\Helpers\ImageHelper::file_exists_check('profile_img/'.Auth::user()['user_img']))
                                <img src='{{App\Helpers\ImageHelper::file_get_path('profile_img/'.Auth::user()['user_img'])}}' alt class="rounded-circle" />
                                @else
                                <img src='{{ Avatar::create(Auth::User()["short_name"])->toBase64() }}' alt class="rounded-circle" />
                                @endif
                              </div>
                            </div>
                            <div class="flex-grow-1">
                              <span class="fw-medium d-block">{{Auth::User()['full_name']}}</span>
                              <small class="text-muted">{{$lastRoleName}}</small>
                            </div>
                          </div>
                        </a>
                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                      </li>
                      <li>
                        <a class="dropdown-item" href="{{route('user.my_profile')}}">
                          <i class="ti ti-user-check me-2 ti-sm"></i>
                          <span class="align-middle">My Profile</span>
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item" href="{{route('user.my_security')}}">
                          <i class="ti ti-lock me-2 ti-sm"></i>
                          <span class="align-middle">Security</span>
                        </a>
                      </li>
                      <li>
                        <a class="dropdown-item" href="{{route('faq.list')}}">
                          <i class="ti ti-help me-2"></i>
                          <span class="align-middle">Support & FAQs</span>
                        </a>
                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                      </li>
                      <li>
                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                          <i class="ti ti-logout-2 me-2 ti-sm"></i>
                          <span class="align-middle">Log Out</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST">
                          @csrf
                        </form>
                      </li>
                    </ul>
                  </li>
                  @endif
                  @if(permissionCheck(['chat_function','All Permission']))
                    <li>
                      <a target="__blank" class="dropdown-item" href="{{route('chat')}}">
                        <i class="menu-icon tf-icons ti ti-messages"></i>
                      </a>
                    <li>
                  @endif
                  <!--/ Term -->
                  @if(permissionCheck(['pi_square_client_dashboard','All Permission']))
                  <li class="nav-item dropdown-calendar dropdown me-2 me-xl-0">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                      <i class="ti ti-calendar rounded-circle ti-md"></i>
                    </a>
                    @php
                      $terms = termTray();
                      $selectedTermId = $selected_term_id ?? request()->get('term_id') ?? ($terms->first()->term_id ?? null);
                    @endphp
                    <ul class="dropdown-menu dropdown-menu-end">
                      @foreach($terms as $term)
                        <li>
                          <a class="dropdown-item term-selector {{ $selectedTermId == $term->term_id ? 'active' : '' }}" 
                            href="javascript:void(0);" 
                            data-term-id="{{ $term->term_id }}">
                            <span class="align-middle">{{ $term->term_name }}</span>
                            @if($selectedTermId == $term->term_id)
                              <i class="ti ti-check ms-2"></i>
                            @endif
                          </a>
                        </li>
                      @endforeach
                    </ul>
                  </li>
                  @endif
                  <!--/ Term -->
                  <!--/ User -->
                </ul>
              </div>
            </div>
            <!-- Search Small Screens -->
            <div class="navbar-search-wrapper search-input-wrapper d-none">
              <input
                type="text"
                class="form-control search-input container-xxl border-0"
                placeholder="Search..."
                aria-label="Search..." />
              <i class="ti ti-x ti-sm search-toggler cursor-pointer"></i>
            </div>
          </nav>
          <!-- / Navbar -->
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              @if(View::hasSection('title'))
              <nav aria-label="breadcrumb" class="dashboard-hide">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                    <a href="{{route('admin.index')}}">Home</a>
                  </li>
                  @if(View::hasSection('parent_title'))
                  <li class="breadcrumb-item">
                    <a href="@yield('parent_url')" class="text-black">@yield('parent_title')</a>
                  </li>
                  @elseif(View::hasSection('breadcrumbs'))
                    @yield('breadcrumbs')
                  @endif
                  <li class="breadcrumb-item active">@yield('title')</li>
                </ol>
              </nav>
              @endif
              <!-- Main content -->
                @yield('body')
              <!-- Main content end-->
              <div class="modal fade" id="backDropModal" data-id="commonModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <form class="modal-content" id="validation-form" method="post" action="" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="modal-header justify-content-center">
                      <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    </div>
                    <div class="modal-footer justify-content-center">
                      <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
                      <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">
                        {{ __('adminstaticword.cancel') }}
                      </button>
                    </div>
                  </form>
                </div>
              </div>
              <div class="modal fade" data-id="importModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <form class="modal-content" id="validation-import-form" method="post" action="" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="modal-header justify-content-center">
                      <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    </div>
                    <div class="modal-footer justify-content-center">
                      <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
                      <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">
                        {{ __('adminstaticword.cancel') }}
                      </button>
                    </div>
                  </form>
                </div>
              </div>
              <div class="modal fade" data-id="exportModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <form class="modal-content" id="export-form" method="post" action="" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="modal-header justify-content-center">
                      <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      
                    </div>
                    <div class="modal-footer justify-content-center">
                      <button type="submit" class="btn btn-primary waves-effect waves-light">Download Now</button>
                      <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">
                        {{ __('adminstaticword.cancel') }}
                      </button>
                    </div>
                  </form>
                </div>
              </div>
              <div class="modal fade" data-id="firstLoginModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header justify-content-center">
                      <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      
                    </div>
                    <div class="modal-footer justify-content-center">
                      <a href="{{route('user.switchRoleAccount')}}" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.okay') }}</a>
                      <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">{{ __('adminstaticword.close') }}</button>
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal fade" data-id="discardModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header justify-content-center">
                      <h5 class="modal-title text-center" id="discardModalTitle"></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      
                    </div>
                    <div class="modal-footer justify-content-center">
                      <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
                      <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">
                        {{ __('adminstaticword.cancel') }}
                      </button>
                      
                    </div>
                  </div>
                </div>
              </div>
              <div class="modal fade" data-id="reqresModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <form class="modal-content">
                    {{ csrf_field() }}
                    <div class="modal-header justify-content-center">
                      <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      
                    </div>
                  </form>
                </div>
              </div>
              <div class="modal fade" data-id="appoveModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                  <form class="modal-content" id="validation-form" method="post" action="" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="modal-header justify-content-center">
                      <h5 class="modal-title text-center" id="backDropModalTitle"></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      
                    </div>
                    <div class="modal-footer justify-content-center">
                      <button type="submit" class="btn btn-primary waves-effect waves-light">{{ __('adminstaticword.Submit') }}</button>
                      <button type="button" class="btn btn-label-primary waves-effect" data-bs-dismiss="modal">
                        {{ __('adminstaticword.cancel') }}
                      </button> 
                    </div>
                  </form>
                </div>
              </div>
              <div class="offcanvas offcanvas-end side_modal w-50" data-id="common_sideModal" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
                <div class="side_modal_body" style="max-height: 100vh; overflow-y: auto;">
                </div>
              </div>
            </div>
            <!-- / Content -->
            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl">
                <div
                  class="footer-container d-flex align-items-center justify-content-between py-2 flex-md-row flex-column">
                  <div>
                    {{$cpy_txt}}
                  </div>
                  @php
                      $footerLogoPath = public_path('images/logo/' . $gsetting->footer_logo_inside_login);
                  @endphp

                  @if(file_exists($footerLogoPath) && !empty($gsetting->footer_logo_inside_login) && $gsetting->is_footer_logo_inside == 'y')
                    <div class="d-none d-lg-inline-block app-brand-img footer">
                      <a href="https://arivoo.in/" target="__blank">
                        <img title="{{ $project_title }}" src="{{ url('images/logo/'.$gsetting->footer_logo_inside_login) }}" alt="{{ $project_title }}" />
                      </a>
                    </div> 
                  @endif
                </div>
              </div>
            </footer>
            <!-- / Footer -->
            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>
      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
      <!-- Drag Target Area To SlideIn Menu On Small Screens -->
      <div class="drag-target"></div>
    </div>
    @endif
    <!-- / Layout wrapper -->
    <!-- Core JS -->
    <script src='{{asset(theme."assets/vendor/libs/jquery/jquery.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/popper/popper.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/js/bootstrap.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/node-waves/node-waves.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/hammer/hammer.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/i18n/i18n.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/typeahead-js/typeahead.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/js/menu.min.js")}}'></script>
    <!-- endbuild -->
    <!-- Vendors JS -->
    <script src='{{asset(theme."assets/vendor/libs/block-ui/block-ui.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/apex-charts/apexcharts.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/chartjs/chartjs.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/swiper/swiper.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/moment/moment.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/fullcalendar/fullcalendar.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/jquery-validation/jquery.validate.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/jquery-validation/additional-methods.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/bundle/popular.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/plyr/plyr.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/jstree/jstree.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/tagify/tagify.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/sortablejs/sortable.min.js")}}'></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-MML-AM_CHTML"></script> 
    <script> var matheditor_enable = '{{$met->matheditor_enable}}'; </script>
    <!-- Main JS -->
    <script>
      var APP_URL = {!! json_encode(url('/')) !!};
      var APP_ROUTES = {
        'accountLevel': '{{ route("academic_structure.level.index","id") }}',
      };
      var maxFileUploadSize = {{MAX_FILE_UPLOAD_SIZE}};
    </script>
    <script>
        window.changedLanguage = "{{ session('changed_language') }}";
    </script>
    <script src='{{asset(theme."assets/js/main.js?v=".RELEASE_VERSION)}}'></script>
    <script src='{{asset(theme."assets/js/custom.js?v=".RELEASE_VERSION)}}'></script>
    @yield('scripts')
  </body>
</html>