<!DOCTYPE html>

@php
$language = Session::get('changed_language'); //or 'english' //set the system language
$rtl = array('ar','he','ur', 'arc', 'az', 'dv', 'ku', 'fa'); //make a list of rtl languages
$met = App\Setting::first();

$client_info = App\ClientModel::getPerInfo();


@endphp

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" @if (in_array($language,$rtl)) dir="rtl" @endif data-theme="1" data-assets-path='{{asset(theme)}}' data-template="vertical-menu-template-no-customizer">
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
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/plyr/plyr.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/jstree/jstree.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/dropzone/dropzone.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/tagify/tagify.css")}}' />

    <!-- Page CSS -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/css/pages/cards-advance.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/css/demo.css?v=".time())}}'>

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
     /* !function(f,b,e,v,n,t,s)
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

    <style type="text/css">
      .roll-nav
      {
        margin: 10px 24px 0px 0;
        float: left;
      }
      .roll-nav-dropdown {
        margin: 0 100px 0 0;
        position: absolute !important;
      }
      .menu-inner-shadow {
    position: relative;
}
    </style>
    <style type="text/css">
      .app-brand-logo.demo img {
  width: 55px;
  height: auto;
}
.pr-g-list .card-datatable.table-responsive {
    min-height: 751px;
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
    .bulk-errors-show li{
          list-style: none;
          margin-right: 29px;
    }
    ul.bulk-errors-show {
    margin-top: 14px;
}
.truncate {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100px; /* Adjust based on needs */
        }
        .truncate-faq {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 96%; /* Adjust based on needs */
        }

        @media (max-width: 768px) {
            .truncate-faq {
                max-width: 75px; /* Adjust width for tablets */
            }
        }

        @media (max-width: 480px) {
            .truncate-faq {
                max-width: 50px; /* Adjust width for mobile devices */
            }
        }
.table-container {
            width: 100%; /* Container takes full width of viewport */
            overflow-x: auto; /* Horizontal scroll if needed */
        }

        .table-view {
            width: 100% !important;
            table-layout: fixed; /* Ensure fixed layout for table */
        }
        .table-td-faq
        {
          padding-top: 1px !important;
          padding-bottom: 1px !important;
          padding-left: 3px !important;
          padding-right: 3px !important;
        }
    </style>
    @yield('stylesheets')
  </head>
  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo mt-4 mb-4">
            <a href="{{ route('admin.index') }}" class="app-brand-link">
              <span class="app-brand-logo demo">
                <img title="{{ $project_title }}" src="@if($client_info->logomark) {{ url('lms_media/client_logo/'.$client_info->logomark) }} @else {{ url('images/logo/'.$gsetting->logo) }} @endif" alt="{{ $project_title }}"/>
              </span>
              <span class="app-brand-img demo menu-text fw-bold logo-img-container"><img title="{{ $project_title }}" src="@if($client_info->logo_2) {{ url('lms_media/client_logo/'.$client_info->logo_2) }} @else {{ url('images/logo/'.$gsetting->logo) }} @endif" alt="{{ $project_title }}" /></span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
              <i class="ti menu-toggle-icon d-none d-xl-block ti-sm align-middle"></i>
              <i class="ti ti-x d-block d-xl-none ti-sm align-middle"></i>
            </a>
          </div>

          <!-- <div class="menu-inner-shadow"></div> -->

          <!-- Left side column. contains the logo and sidebar -->
          @include(view_admin.'.layouts.sidebar')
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
                  <a class="nav-item nav-link search-toggler d-flex align-items-center px-0" href="javascript:void(0);">
                    <i class="ti ti-search ti-md me-2"></i>
                    <span class="d-none d-md-inline-block text-muted">Search ...</span>
                  </a>
                </div>
              </div>
              <!-- /Search -->

              <div class="ms-auto">
                @php
                $roll = getUserRolll();
                @endphp
                @if($roll)
                <ul class="navbar-nav flex-row align-items-center roll-nav">
                    <a class="btn  btn-outline-primary waves-effect" href="javascript:void(0);" data-bs-toggle="dropdown">
                      Select Account & Role
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end roll-nav-dropdown">
                    @php
                    $cou = 0;
                    @endphp               
                        @foreach($roll as $roll_val)
                        @php
                        $cou++;
                        @endphp                     
                          <li>
                            <a class="dropdown-item" href="{{route('role.updateUserLastlogin',$roll_val->academic_structure_user_role_id)}}">
                              <span class="align-middle">
                                {{ $roll_val->ac_name}} - {{ $roll_val->role_name}}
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
                </ul>
                @endif               
                <ul class="navbar-nav flex-row align-items-center">
                  <!-- Notification -->
                  {{-- 
                  <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
                    <a
                      class="nav-link dropdown-toggle hide-arrow"
                      href="javascript:void(0);"
                      data-bs-toggle="dropdown"
                      data-bs-auto-close="outside"
                      aria-expanded="false">
                      <i class="ti ti-bell ti-md"></i>
                      <span class="badge bg-danger rounded-pill badge-notifications">5</span>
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
                            title="Mark all as read"
                            ><span class="badge bg-label-primary fs-6">8 New</span></a>
                        </div>
                      </li>
                      <li class="dropdown-notifications-list scrollable-container">
                        <ul class="list-group list-group-flush">
                          <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                  <img src="../../assets/img/avatars/1.png" alt class="h-auto rounded-circle" />
                                </div>
                              </div>
                              <div class="flex-grow-1">
                                <h6 class="mb-1">Congratulation Lettie 🎉</h6>
                                <p class="mb-0">Won the monthly best seller gold badge</p>
                                <small class="text-muted">1h ago</small>
                              </div>
                              <div class="flex-shrink-0 dropdown-notifications-actions">
                                <a href="javascript:void(0)" class="dropdown-notifications-read"
                                  ><span class="badge badge-dot"></span
                                ></a>
                                <a href="javascript:void(0)" class="dropdown-notifications-archive"
                                  ><span class="ti ti-x"></span
                                ></a>
                              </div>
                            </div>
                          </li>
                          <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                  <span class="avatar-initial rounded-circle bg-label-danger">CF</span>
                                </div>
                              </div>
                              <div class="flex-grow-1">
                                <h6 class="mb-1">Charles Franklin</h6>
                                <p class="mb-0">Accepted your connection</p>
                                <small class="text-muted">12hr ago</small>
                              </div>
                              <div class="flex-shrink-0 dropdown-notifications-actions">
                                <a href="javascript:void(0)" class="dropdown-notifications-read"
                                  ><span class="badge badge-dot"></span
                                ></a>
                                <a href="javascript:void(0)" class="dropdown-notifications-archive"
                                  ><span class="ti ti-x"></span
                                ></a>
                              </div>
                            </div>
                          </li>
                          <li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                            <div class="d-flex">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                  <img src='{{asset(theme."assets/img/avatars/2.png")}}' alt="User Profile" class="h-auto rounded-circle" />
                                </div>
                              </div>
                              <div class="flex-grow-1">
                                <h6 class="mb-1">New Message ✉️</h6>
                                <p class="mb-0">You have new message from Natalie</p>
                                <small class="text-muted">1h ago</small>
                              </div>
                              <div class="flex-shrink-0 dropdown-notifications-actions">
                                <a href="javascript:void(0)" class="dropdown-notifications-read"
                                  ><span class="badge badge-dot"></span
                                ></a>
                                <a href="javascript:void(0)" class="dropdown-notifications-archive"
                                  ><span class="ti ti-x"></span
                                ></a>
                              </div>
                            </div>
                          </li>
                          <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                  <span class="avatar-initial rounded-circle bg-label-success"
                                    ><i class="ti ti-shopping-cart"></i
                                  ></span>
                                </div>
                              </div>
                              <div class="flex-grow-1">
                                <h6 class="mb-1">Whoo! You have new order 🛒</h6>
                                <p class="mb-0">ACME Inc. made new order $1,154</p>
                                <small class="text-muted">1 day ago</small>
                              </div>
                              <div class="flex-shrink-0 dropdown-notifications-actions">
                                <a href="javascript:void(0)" class="dropdown-notifications-read"
                                  ><span class="badge badge-dot"></span
                                ></a>
                                <a href="javascript:void(0)" class="dropdown-notifications-archive"
                                  ><span class="ti ti-x"></span
                                ></a>
                              </div>
                            </div>
                          </li>
                          <li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                            <div class="d-flex">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                  <img src="../../assets/img/avatars/9.png" alt class="h-auto rounded-circle" />
                                </div>
                              </div>
                              <div class="flex-grow-1">
                                <h6 class="mb-1">Application has been approved 🚀</h6>
                                <p class="mb-0">Your ABC project application has been approved.</p>
                                <small class="text-muted">2 days ago</small>
                              </div>
                              <div class="flex-shrink-0 dropdown-notifications-actions">
                                <a href="javascript:void(0)" class="dropdown-notifications-read"
                                  ><span class="badge badge-dot"></span
                                ></a>
                                <a href="javascript:void(0)" class="dropdown-notifications-archive"
                                  ><span class="ti ti-x"></span
                                ></a>
                              </div>
                            </div>
                          </li>
                          <li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                            <div class="d-flex">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                  <span class="avatar-initial rounded-circle bg-label-success"
                                    ><i class="ti ti-chart-pie"></i
                                  ></span>
                                </div>
                              </div>
                              <div class="flex-grow-1">
                                <h6 class="mb-1">Monthly report is generated</h6>
                                <p class="mb-0">July monthly financial report is generated</p>
                                <small class="text-muted">3 days ago</small>
                              </div>
                              <div class="flex-shrink-0 dropdown-notifications-actions">
                                <a href="javascript:void(0)" class="dropdown-notifications-read"
                                  ><span class="badge badge-dot"></span
                                ></a>
                                <a href="javascript:void(0)" class="dropdown-notifications-archive"
                                  ><span class="ti ti-x"></span
                                ></a>
                              </div>
                            </div>
                          </li>
                          <li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                            <div class="d-flex">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                  <img src="../../assets/img/avatars/5.png" alt class="h-auto rounded-circle" />
                                </div>
                              </div>
                              <div class="flex-grow-1">
                                <h6 class="mb-1">Send connection request</h6>
                                <p class="mb-0">Peter sent you connection request</p>
                                <small class="text-muted">4 days ago</small>
                              </div>
                              <div class="flex-shrink-0 dropdown-notifications-actions">
                                <a href="javascript:void(0)" class="dropdown-notifications-read"
                                  ><span class="badge badge-dot"></span
                                ></a>
                                <a href="javascript:void(0)" class="dropdown-notifications-archive"
                                  ><span class="ti ti-x"></span
                                ></a>
                              </div>
                            </div>
                          </li>
                          <li class="list-group-item list-group-item-action dropdown-notifications-item">
                            <div class="d-flex">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                  <img src="../../assets/img/avatars/6.png" alt class="h-auto rounded-circle" />
                                </div>
                              </div>
                              <div class="flex-grow-1">
                                <h6 class="mb-1">New message from Jane</h6>
                                <p class="mb-0">Your have new message from Jane</p>
                                <small class="text-muted">5 days ago</small>
                              </div>
                              <div class="flex-shrink-0 dropdown-notifications-actions">
                                <a href="javascript:void(0)" class="dropdown-notifications-read"
                                  ><span class="badge badge-dot"></span
                                ></a>
                                <a href="javascript:void(0)" class="dropdown-notifications-archive"
                                  ><span class="ti ti-x"></span
                                ></a>
                              </div>
                            </div>
                          </li>
                          <li class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                            <div class="d-flex">
                              <div class="flex-shrink-0 me-3">
                                <div class="avatar">
                                  <span class="avatar-initial rounded-circle bg-label-warning"
                                    ><i class="ti ti-alert-triangle"></i
                                  ></span>
                                </div>
                              </div>
                              <div class="flex-grow-1">
                                <h6 class="mb-1">CPU is running high</h6>
                                <p class="mb-0">CPU Utilization Percent is currently at 88.63%,</p>
                                <small class="text-muted">5 days ago</small>
                              </div>
                              <div class="flex-shrink-0 dropdown-notifications-actions">
                                <a href="javascript:void(0)" class="dropdown-notifications-read"
                                  ><span class="badge badge-dot"></span
                                ></a>
                                <a href="javascript:void(0)" class="dropdown-notifications-archive"
                                  ><span class="ti ti-x"></span
                                ></a>
                              </div>
                            </div>
                          </li>
                        </ul>
                      </li>
                      <li class="dropdown-menu-footer border-top">
                      <button
                        class=" btn btn-primary dropdown-item d-flex justify-content-center text-white p-2 h-px-40 mb-1 align-items-center"
                        onclick="javascript:void(0);">
                        View all notifications
                      </button>
                      </li>
                    </ul>
                  </li>
                  --}}
                  <!--/ Notification -->

                  <!-- User -->
                  <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                      <div class="avatar avatar-online">
                        @if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && file_exists(AWS_PATH.'/profile_img/'.Auth::user()['user_img']))
                        <img src='{{AWS_PATH_SHOW}}/profile_img/{{Auth::User()["user_img"]}}' alt class="rounded-circle" />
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
                                @if(Auth::User()['user_img'] != null && Auth::User()['user_img'] !='' && file_exists(AWS_PATH.'/profile_img/'.Auth::user()['user_img']))
                                <img src='{{AWS_PATH_SHOW}}/profile_img/{{Auth::User()["user_img"]}}' alt class="rounded-circle" />
                                @else
                                <img src='{{ Avatar::create(Auth::User()["short_name"])->toBase64() }}' alt class="rounded-circle" />
                                @endif
                              </div>
                            </div>
                            <div class="flex-grow-1">
                              <span class="fw-medium d-block">{{Auth::User()['full_name']}}</span>
                              <small class="text-muted">{{session('current_role')}}</small>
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
                          <i class="ti ti-logout me-2 ti-sm"></i>
                          <span class="align-middle">Log Out</span>
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST">
                          @csrf
                        </form>
                      </li>
                    </ul>
                  </li>
                  <li>
                   {{-- <a class="dropdown-item" href="{{route('chat')}}"> !--}}
                    <a class="dropdown-item" href="{{route('chat')}}">
                      <i class="menu-icon tf-icons ti ti-messages"></i>
                    </a>
                  <li>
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
                    <a href="@yield('parent_url')">@yield('parent_title')</a>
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
                <div class="modal-dialog modal-lg">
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
                  <div class="d-none d-lg-inline-block app-brand-img footer">
                    <a href="https://arivoo.in/" target="__blank">
                      <img title="{{ $project_title }}" src="{{ url('images/logo/'.$gsetting->footer_logo) }}" alt="{{ $project_title }}" />
                    </a>
                  </div>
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
    <script src='{{asset(theme."assets/vendor/libs/block-ui/block-ui.js")}}'></script>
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
    <script src='{{asset(theme."assets/vendor/libs/bs-stepper/bs-stepper.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/bundle/popular.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/plyr/plyr.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/jstree/jstree.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/dropzone/dropzone.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/tagify/tagify.js")}}'></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script> 
    <script> var matheditor_enable = '{{$met->matheditor_enable}}'; </script>
    <!-- Main JS -->
    <script>
      var APP_URL = {!! json_encode(url('/')) !!};
      var APP_ROUTES = {
        'accountLevel': '{{ route("academic_structure.level.index","id") }}',
      };
    </script>
    <script src='{{asset(theme."assets/js/main.js?v=".time())}}'></script>
    @yield('scripts')
  </body>
</html>
