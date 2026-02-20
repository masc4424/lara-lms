<!DOCTYPE html>

@php
$language = Session::get('changed_language'); //or 'english' //set the system language
$rtl = array('ar','he','ur', 'arc', 'az', 'dv', 'ku', 'fa'); //make a list of rtl languages
$met = App\Setting::first();

$client_info = App\ClientModel::getPerInfo();
$customLinkList = App\CustomLinkModel::where('is_student','y')->where('is_active','y')->get();
$lastRoleName = getUserRolll(Auth::user()->last_login_role);
$clientSettings = App\ClientSettingsValueModel::where('client_id', $client_info->client_id)->first();
$studentLayout = $clientSettings->student_layout ?? 'vertical';
use Carbon\Carbon;
@endphp

<html lang="en" class="light-style @if($studentLayout === 'horizontal') layout-navbar-full layout-horizontal layout-without-menu @else layout-navbar-fixed @if(View::hasSection('hasCollapsedMenu')) @yield('hasCollapsedMenu') @endif layout-menu-fixed @endif" @if (in_array($language,$rtl)) dir="rtl" @endif data-theme="1" data-assets-path='{{asset(theme)}}' data-template="@if($studentLayout === 'horizontal') horizontal-menu-template-no-customizer @else vertical-menu-template-no-customizer @endif">  <head>
    <meta name="csrf-token" content="{{csrf_token()}}">
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
      <title>@if(View::hasSection('title')) @yield('title') @elseif(View::hasSection('d_title')) @yield('d_title') @endif | {{ $project_title }}</title>
    <meta name="description" content="{{ $met->meta_data_desc }}">
    <meta name="keywords" content="{{ $met->meta_data_keyword }}">

    <!-- Favicon -->
    <link rel="icon" type="image/icon" href="@if($client_info->fav_icon) {{ url('lms_media/client_logo/'.$client_info->fav_icon) }} @else {{ url('images/logo/'.$gsetting->favicon) }} @endif"> <!-- favicon-icon -->

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap" rel="stylesheet" />

    <!-- Icons -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/fonts/fontawesome.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/fonts/tabler-icons.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/fonts/flag-icons.css")}}' />

    <!-- Core CSS -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/css/rtl/core.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/css/rtl/theme-default.css")}}' />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/node-waves/node-waves.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/typeahead-js/typeahead.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/fullcalendar/fullcalendar.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/animate-css/animate.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/apex-charts/apex-charts.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/swiper/swiper.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/spinkit/spinkit.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/jstree/jstree.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/plyr/plyr.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/tagify/tagify.css")}}' />



    <!-- Page CSS -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/css/pages/cards-advance.css")}}' />

    <link rel="stylesheet" href='{{asset(theme."assets/css/demo.css?v=".RELEASE_VERSION)}}'>

    <!-- Helpers -->
    <script src='{{asset(theme."assets/vendor/js/helpers.js")}}'></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src='{{asset(theme."assets/js/config.js")}}'></script>
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $met->google_ana }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', '{{ $met->google_ana }}');
    </script>
    <!-- Facebook Pixel Code -->
    <script>
      /*!function(f,b,e,v,n,t,s)
      {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
      n.callMethod.apply(n,arguments):n.queue.push(arguments)};
      if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
      n.queue=[];t=b.createElement(e);t.async=!0;
      t.src=v;s=b.getElementsByTagName(e)[0];
      s.parentNode.insertBefore(t,s)}(window, document,'script',
      'https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '{{ $met->fb_pixel }}');
      fbq('track', 'PageView');*/
    </script>

    <script>(function(e,t,n){var r=e.querySelectorAll("html")[0];r.className=r.className.replace(/(^|\s)no-js(\s|$)/,"$1js$2")})(document,window,0);</script>
    <noscript>
      <img style="display:none" src="https://www.facebook.com/tr?id={{ $met->fb_pixel }}&ev=PageView&noscript=1"/>
    </noscript>
    @yield('stylesheets')
    <style type="text/css">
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
      .app-brand-logo.demo img {
        width: 55px;
        height: auto;
      }

      .logo-img-container {
        width: 180px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
      }

      .logo-img-container img {
        max-width: 100%;
        max-height: 100%;
      }
      @media (max-width: 400px) {
            .header-master-search {
                  width: 200px !important; 
              }
          }
          .header-master-search {
              width: 300px; 
          }
    </style>
    @if($studentLayout === 'horizontal')
      <style>
        .layout-menu-horizontal-wrapper .menu-inner {
          flex-direction: row !important;
          flex-wrap: nowrap;
          margin: 0;
          padding: 0;
        }
        .layout-menu-horizontal-wrapper .menu-inner > .menu-item {
          position: relative;
        }
        /* Hide submenus by default */
        .layout-menu-horizontal-wrapper .menu-sub {
          display: none;
          position: absolute;
          top: 100%;
          left: 0;
          z-index: 9999;
          min-width: 220px;
          background: #fff;
          box-shadow: 0 4px 24px 0 rgba(34,41,47,.12);
          border-radius: 6px;
          flex-direction: column;
          padding: 4px 0;
        }
        /* Show submenu when parent li has open class */
        .layout-menu-horizontal-wrapper .menu-item.open > .menu-sub {
          display: flex !important;
          flex-direction: column !important;
        }
        /* Active parent item */
        .layout-menu-horizontal-wrapper .menu-inner > .menu-item.active > .menu-link {
          background-color: #7367f0 !important;
          color: #fff !important;
          border-radius: 6px;
        }
        .layout-menu-horizontal-wrapper .menu-inner > .menu-item.active > .menu-link i,
        .layout-menu-horizontal-wrapper .menu-inner > .menu-item.active > .menu-link div {
          color: #fff !important;
        }
        /* Active sub item */
        .layout-menu-horizontal-wrapper .menu-sub .menu-item.active > .menu-link {
          color: #7367f0 !important;
          background-color: rgba(115,103,240,.08) !important;
        }
        /* Hover */
        .layout-menu-horizontal-wrapper .menu-inner > .menu-item:hover > .menu-link {
          background-color: rgba(115,103,240,.08);
          border-radius: 6px;
        }
      </style>
    @endif
  </head>

  <body>
   <div id="arivooLoader">
      <div class="sk-swing sk-primary w-px-50 h-px-50">
        <div class="sk-swing-dot"></div>
        <div class="sk-swing-dot"></div>
      </div>
    </div>
    @if($studentLayout === 'horizontal')
      @include(view_student.'.layouts.master_horizontal')
    @else
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar" id="arivooContent" style="opacity:0.9">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo mt-4 mb-4">
            <a href="{{ route('admin.index') }}" class="app-brand-link">
              {{-- <span class="app-brand-logo demo">
                <img title="{{ $project_title }}" src="@if($client_info->logomark) {{ url('lms_media/client_logo/'.$client_info->logomark) }} @else {{ url('images/logo/'.$gsetting->logo) }} @endif" alt="{{ $project_title }}"/>
              </span>
              <span class="app-brand-img demo menu-text fw-bold logo-img-container"><img title="{{ $project_title }}" src="@if($client_info->logo_2) {{ url('lms_media/client_logo/'.$client_info->logo_2) }} @else {{ url('images/logo/'.$gsetting->logo) }} @endif" alt="{{ $project_title }}" /></span> --}}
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

          <div class="menu-inner-shadow"></div>

          <!-- Left side column. contains the logo and sidebar -->
          @include(view_student.'.layouts.sidebar', ['customLinkList' => $customLinkList])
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
              <div class="navbar-nav align-items-center">
                <div class="nav-item navbar-search-wrapper mb-0">
                  <a class="nav-item nav-link search-toggler d-flex align-items-center px-0 header-master-search" href="javascript:void(0);">
                    <i class="ti ti-search ti-md me-2"></i>
                    <span class="d-none d-md-inline-block text-muted">{{ __('adminstaticword.search') }}</span>
                  </a>
                </div>
              </div>
              <!-- /Search -->
              <ul class="navbar-nav flex-row align-items-center ms-auto">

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

                <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Notification -->
                  @php 

                  $notifications = notificationTray();

                  @endphp
                  <li class="nav-item ">
                    <a class="nav-link" href="{{route('student.faq.list')}}" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Help">
                      <i class="ti ti-help ti-md"></i>
                    </a>
                  </li>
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
                          <h5 class="text-body mb-0 me-auto">Notifications</h5>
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
                              <a href="{{route('student.notification.inbox_view', $notification->notification_message_id)}}" class="text-body" >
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
                      <a href="{{route('student.notification.inbox')}}"
                        class=" btn btn-primary dropdown-item d-flex justify-content-center text-white p-2 h-px-40 mb-1 align-items-center">
                        View all notifications
                      </a>
                      </li>
                    </ul>
                  </li>
                <!--/ Notification -->

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  {{-- <!-- <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                      @if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && @file_get_contents(AWS_PATH_SHOW.'/profile_img/'.Auth::user()['user_img']))
                      <img src='{{AWS_PATH_SHOW}}/profile_img/{{Auth::User()["user_img"]}}' alt class="h-auto rounded-circle" />
                      @else
                      <img src='{{ Avatar::create(Auth::User()["short_name"])->toBase64() }}' alt class="rounded-circle" />!

                      {!! default_user_profile_image(Auth::User()["short_name"],'rounded-circle') !!}

                      @endif
                    </div>
                  </a> --> --}}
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
                            {{-- <!-- <div class="avatar avatar-online">
                              @if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && @file_get_contents(AWS_PATH_SHOW.'/profile_img/'.Auth::user()['user_img']))
                              <img src='{{AWS_PATH_SHOW}}/profile_img/{{Auth::User()["user_img"]}}' alt class="h-auto rounded-circle" />
                              @else
                             <img src='{{ Avatar::create(Auth::User()["short_name"])->toBase64() }}' alt class="rounded-circle" /> !

                              {!! default_user_profile_image(Auth::User()["short_name"],'rounded-circle') !!}

                              @endif
                            </div> --> --}}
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
                            <small class="text-muted">{{ __('adminstaticword.Student') }}</small>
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
                        <span class="align-middle">{{ __('adminstaticword.MyProfile') }}</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="{{route('user.my_security')}}">
                        <i class="ti ti-lock me-2 ti-sm"></i>
                        <span class="align-middle">{{ __('adminstaticword.Security') }}</span>
                      </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{route('student.faq.list')}}">
                          <i class="ti ti-help me-2"></i>
                          <span class="align-middle">{{ __('adminstaticword.SupportFAQ') }}</span>
                        </a>
                      </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ti ti-logout-2 me-2 ti-sm"></i>
                        <span class="align-middle">{{ __('adminstaticword.LogOut') }}</span>
                      </a>
                      <form id="logout-form" action="{{ route('logout') }}" method="POST">
                        @csrf
                      </form>
                    </li>
                  </ul>
                </li>
                @if(permissionCheck(['chat_function','All Permission']))
                  <li>
                    <a target="__blank" class="dropdown-item" href="{{route('chat')}}">
                    {{--    <a class="dropdown-item" href="#"> !--}}
                      <i class="menu-icon tf-icons ti ti-messages"></i>
                    </a>
                  <li>
                @endif
                <!--/ User -->
              </ul>
            </div>

            <!-- Search Small Screens -->
            <div class="navbar-search-wrapper search-input-wrapper d-none">
              <input
                type="text"
                class="form-control search-input container-xxl border-0"
                placeholder="{{ __('adminstaticword.search') }}"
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


              <!-- Side Modal -->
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
                  @if(!empty($gsetting->is_footer_logo_inside) && $gsetting->is_footer_logo_inside == 'y')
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

      <!-- hidden print div for print animated Graphics chart -->
      <div id="hidden-print-div"></div>


    </div>
    @endif
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

    <script src='{{asset(theme."assets/vendor/libs/jquery/jquery.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/popper/popper.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/js/bootstrap.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/node-waves/node-waves.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/hammer/hammer.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/i18n/i18n.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/typeahead-js/typeahead.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/js/menu.js")}}'></script>

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src='{{asset(theme."assets/vendor/libs/apex-charts/apexcharts.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/chartjs/chartjs.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/swiper/swiper.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/moment/moment.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/select2/select2.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/fullcalendar/fullcalendar.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/jquery-validation/jquery.validate.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/jquery-validation/additional-methods.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/plyr/plyr.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/jstree/jstree.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/dropzone/dropzone.min.js")}}'></script> 
    <script src='{{asset(theme."assets/vendor/libs/tagify/tagify.js")}}'></script>


    <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script> 
    <script> var matheditor_enable = '{{$met->matheditor_enable}}'; </script>
    <!-- Main JS -->
    <script>var APP_URL = {!! json_encode(url('/')) !!};</script>
    <script src='{{asset(theme."assets/js/main.js?v=".time())}}'></script>
    <script src='{{asset(theme."assets/js/custom.js?v=".RELEASE_VERSION)}}'></script>
    @if($studentLayout === 'horizontal')
      <script>
      // Wait for ALL scripts including menu.js to finish
      window.addEventListener('load', function () {

        var menuToggles = document.querySelectorAll('.layout-menu-horizontal-wrapper .menu-link.menu-toggle');
        
        menuToggles.forEach(function(toggle) {
          // Clone the element to remove ALL existing event listeners (including menu.js ones)
          var newToggle = toggle.cloneNode(true);
          toggle.parentNode.replaceChild(newToggle, toggle);
          
          // Now add our fresh click handler
          newToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            
            var parentLi = this.closest('li.menu-item');
            if (!parentLi) return;
            
            var isOpen = parentLi.classList.contains('open');
            
            // Close all open dropdowns
            document.querySelectorAll('.layout-menu-horizontal-wrapper li.menu-item.open').forEach(function(el) {
              el.classList.remove('open');
            });
            
            // Open this one if it was closed
            if (!isOpen) {
              parentLi.classList.add('open');
            }
          });
        });

        // Close when clicking outside
        document.addEventListener('click', function(e) {
          if (!e.target.closest('.layout-menu-horizontal-wrapper')) {
            document.querySelectorAll('.layout-menu-horizontal-wrapper li.menu-item.open').forEach(function(el) {
              el.classList.remove('open');
            });
          }
        });

      });
      </script>
    @endif
    @yield('scripts')
  </body>
</html>
