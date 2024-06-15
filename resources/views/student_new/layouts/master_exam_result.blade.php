<!DOCTYPE html>

@php
$language = Session::get('changed_language'); //or 'english' //set the system language
$rtl = array('ar','he','ur', 'arc', 'az', 'dv', 'ku', 'fa'); //make a list of rtl languages
$met = App\Setting::first();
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

    <!-- Page CSS -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/css/pages/cards-advance.css")}}' />

    <link rel="stylesheet" href='{{asset(theme."assets/css/demo.css")}}' />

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
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-navbar-full layout-horizontal layout-without-menu">
      <div class="layout-container">
       

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">

              @if(View::hasSection('title'))
              <nav aria-label="breadcrumb" class="dashboard-hide">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item">
                    <a href="{{route('admin.index')}}">{{ __('adminstaticword.Home') }}</a>
                  </li>
                  @if(View::hasSection('parent_title'))
                  <li class="breadcrumb-item">
                    <a href="@yield('parent_url')">@yield('parent_title')</a>
                  </li>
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
                      <button type="button" class="btn btn-label-secondary waves-effect" data-bs-dismiss="modal">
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

      <div id="hidden-print-div"></div>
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

    <script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script> 
    <script> var matheditor_enable = '{{$met->matheditor_enable}}'; </script>
    <!-- Main JS -->
    <script> var searchJson = 'search-student.json'; </script>
    <script src='{{asset(theme."assets/js/main.js?v=".time())}}'></script>
    <script type="text/javascript">
      var APP_URL = {!! json_encode(url('/')) !!};
    </script>
    @yield('scripts')
  </body>
</html>
