<!DOCTYPE html>

@php
$language = Session::get('changed_language'); //or 'english' //set the system language
$rtl = array('ar','he','ur', 'arc', 'az', 'dv', 'ku', 'fa'); //make a list of rtl languages
$met = App\Setting::first();
$client_info = App\ClientModel::getPerInfo();
@endphp

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" @if (in_array($language,$rtl)) dir="rtl" @endif data-theme="theme" data-assets-path='{{asset(theme)}}' data-template="vertical-menu-template-no-customizer">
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
    <link rel="icon" type="image/icon" href="{{ asset('images/favicon/'.$gsetting->favicon) }}"> <!-- favicon-icon -->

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
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/spinkit/spinkit.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/slick/slick.css")}}' />
    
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

    <style type="text/css">
      .app-brand-logo.demo img {
        width: 40px;
        height: auto;
      }
    </style>
    
    @yield('stylesheets')
  </head>
  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar layout-without-menu">
      <div class="layout-container">
        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
          <nav class="align-items-center bg-navbar-theme container-xxl d-flex justify-content-between layout-navbar navbar navbar-detached navbar-expand-xl" id="layout-navbar">
            <div class="app-brand demo">
              @if(View::hasSection('back_route'))
              <a href="{{route('teacher.course.project_submissions',$row->id)}}" class="me-2">
                <span class="ti ti-arrow-left"></span>
              </a>
              @endif
              <a href="{{route('teacher.course.project_submissions',$row->id)}}" class="app-brand-link">
                <span class="app-brand-logo demo">
                  @if($client_info->logo_2)
                  <img title="{{ $project_title }}" src="@if($client_info->logo_2) {{ url('lms_media/client_logo/'.$client_info->logo_2) }} @else {{ url('images/logo/'.$gsetting->logo) }} @endif" alt="{{ $project_title }}"/>
                  @else
                  <img title="{{ $project_title }}" src="@if($client_info->logo_2) {{ url('lms_media/client_logo/'.$client_info->logo_2) }} @else {{ url('images/logo/'.$gsetting->logo) }} @endif" alt="{{ $project_title }}"/>
                  @endif
                </span>
                <span class="app-brand-img demo menu-text fw-bold w-px-200"><img class="w-100" title="{{ $project_title }}" src="@if($client_info->logo_2) {{ url('lms_media/client_logo/'.$client_info->logo_2) }} @else {{ url('images/logo/'.$gsetting->logo) }} @endif" alt="{{ $project_title }}" /></span>
              </a>
            </div>
            <div class="navbar-nav-center d-flex align-items-center">
              <div class="border-end">
                <div class="me-5 ms-2 fw-bold" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="@yield('project_name')">@yield('project_name')</div>
              </div>
              <div>
                <div class="me-2 ms-5 fw-bold" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-original-title="@yield('section_name')">@yield('section_name')</div>
              </div>
            </div>
            <div class="d-flex align-items-center" id="navbar-collapse">
              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <div class="d-flex">
                    <div class="flex-grow-1 align-content-around me-3">
                      <span class="d-block">You are checking for</span>
                    </div>
                    <div class="flex-grow-1 align-content-around">
                      <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd" class="fw-medium d-block btn btn-label-info">@yield('student_name')</a>
                    </div>
                  </div>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
            <div class="offcanvas-header">
              <h5 id="offcanvasEndLabel" class="offcanvas-title">Group Project I</h5>
              <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="me-2 mx-4 my-xxl-n4 mb-2">
              <h6>Section A</h6>
            </div>
            <div class="offcanvas-body mx-0 flex-grow-0">
                <div class="accordion mt-2" id="accordionExample1">
                  <div class="card accordion-item">
                    <h2 class="accordion-header" id="headingTwo1">
                      <button
                        type="button"
                        class="accordion-button collapsed"
                        data-bs-toggle="collapse"
                        data-bs-target="#accordionTwo1"
                        aria-expanded="true"
                        aria-controls="accordionTwo">
                        Group 1
                      </button>
                    </h2>
                    <div
                      id="accordionTwo1"
                      class="accordion-collapse"
                      aria-labelledby="headingTwo1"
                      data-bs-parent="#accordionExample1">
                      <div class="accordion-body">
                        <div class="row justify-content-center1">
                          <div class="card-datatable table-responsive" data-ajax-url="">
                            <table class="datatables-ajax border table display nowrap">
                              <thead>
                                <tr>
                                  <th class="w-60">Student Name</th>
                                  <th>Email</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr>
                                  <td class="d-flex align-items-center">
                                    <img 
                                      src="{{ asset('images/default/user.png') }}" 
                                      alt="Theresa Webb" 
                                      class="rounded-circle me-3" 
                                      style="width: 20px; height: 20px; object-fit: cover;">
                                    <div>
                                      <div>Theresa Webb</div>
                                      <small class="text-muted">KHD7S6</small>
                                    </div>
                                  </td>
                                  <td class="text-primary">theresa.webb@organization.com</td>
                                </tr>
                                <tr>
                                  <td class="d-flex align-items-center">
                                    <img 
                                      src="{{ asset('images/default/user.png') }}" 
                                      alt="Leslie Alexander" 
                                      class="rounded-circle me-3" 
                                      style="width: 20px; height: 20px; object-fit: cover;">
                                    <div>
                                      <div>Leslie Alexander</div>
                                      <small class="text-muted">KHD7S6</small>
                                    </div>
                                  </td>
                                  <td class="text-primary">
                                    leslie.alexander@organization.com
                                  </td>
                                </tr>
                                <tr>
                                  <td class="d-flex align-items-center">
                                    <img 
                                      src="{{ asset('images/default/user.png') }}" 
                                      alt="Eleanor Pena" 
                                      class="rounded-circle me-3" 
                                      style="width: 20px; height: 20px; object-fit: cover;">
                                    <div>
                                      <div>Eleanor Pena</div>
                                      <small class="text-muted">KHD7S6</small>
                                    </div>
                                  </td>
                                  <td class="text-primary">eleanor.pena@organization.com</td>
                                </tr>
                                <tr>
                                  <td class="d-flex align-items-center">
                                    <img 
                                      src="{{ asset('images/default/user.png') }}" 
                                      alt="Marvin McKinney" 
                                      class="rounded-circle me-3" 
                                      style="width: 20px; height: 20px; object-fit: cover;">
                                    <div>
                                      <div>Marvin McKinney</div>
                                      <small class="text-muted">KHD7S6</small>
                                    </div>
                                  </td>
                                  <td class="text-primary">marvin.mckinney@organization.com</td>
                                </tr>
                                <tr>
                                  <td class="d-flex align-items-center">
                                    <img 
                                      src="{{ asset('images/default/user.png') }}" 
                                      alt="Floyd Miles" 
                                      class="rounded-circle me-3" 
                                      style="width: 20px; height: 20px; object-fit: cover;">
                                    <div>
                                      <div>Floyd Miles</div>
                                      <small class="text-muted">KHD7S6</small>
                                    </div>
                                  </td>
                                  <td class="text-primary">
                                    floyd.miled@organization.com
                                  </td>
                                </tr>
                                <tr>
                                  <td class="d-flex align-items-center">
                                    <img 
                                      src="{{ asset('images/default/user.png') }}" 
                                      alt="Kristin Watson" 
                                      class="rounded-circle me-3" 
                                      style="width: 20px; height: 20px; object-fit: cover;">
                                    <div>
                                      <div>Kristin Watson</div>
                                      <small class="text-muted">KHD7S6</small>
                                    </div>
                                  </td>
                                  <td class="text-primary">kristin.watson@organization.com</td>
                                </tr>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
        
                
        
                
            </div>
          </div> 

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              @if(!View::hasSection('title'))
              <nav aria-label="breadcrumb" class="dashboard-hide">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                    <a href="{{route('admin.index')}}">Home</a>
                  </li>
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
                    {{ $cpy_txt }}
                  </div>
                  <div class="d-none d-lg-inline-block">
                    {{ $project_title }} @if(Auth::user()->role != 2) (version {{ env('APP_VERSION') }}) @endif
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
    
    <script src='{{asset(theme."assets/vendor/libs/select2/select2.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/slick/slick.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/jquery-validation/jquery.validate.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/jquery-validation/additional-methods.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/moment/moment.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/block-ui/block-ui.js")}}'></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.2.0/jspdf.umd.min.js"></script>
    <!-- Main JS -->
    <script>var APP_URL = {!! json_encode(url('/')) !!};</script>
    <script src='{{asset(theme."assets/js/main.js?v=".time())}}'></script>
    @yield('scripts')
  </body>
</html>
