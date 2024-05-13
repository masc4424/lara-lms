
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>@yield('title') | {{ $project_title }}</title>
    <meta name="description" content="{{ $met->meta_data_desc }}">
    <meta name="keywords" content="{{ $met->meta_data_keyword }}">

    <!-- Favicon -->
    <link rel="icon" type="image/icon" href="{{ asset('images/favicon/'.$gsetting->favicon) }}"> <!-- favicon-icon -->

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap"
      rel="stylesheet" />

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
    <!-- Vendor -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/@form-validation/umd/styles/index.min.css")}}' />

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href='{{asset(theme."assets/vendor/css/pages/page-auth.css")}}' />
    <link rel="stylesheet" href='{{asset(theme."assets/css/demo.css?v=".time())}}'>

    <link rel="stylesheet" href='{{asset(theme."assets/css/slick.css")}}' />

    <!-- Helpers -->
    <script src='{{asset(theme."assets/vendor/js/helpers.js")}}'></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src='{{asset(theme."assets/js/config.js")}}'></script>

   @yield('stylesheets') 

  </head>

  <body>
    <!-- Layout wrapper -->

    <div class="container flex-grow-1 container-p-y my-2">
      <div class="content-wrapper">
        <div class="row">
          <div class="col-12">
            <div class="card">
            <div class="card-body">
              @yield('body')
            </div>
            </div>
          </div>
        </div>
      </div>
    </div>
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
    <script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/bundle/popular.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js")}}'></script>
    <script src='{{asset(theme."assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js")}}'></script>


    <script src='{{asset(theme."assets/js/slick.min.js")}}'></script>

    <!-- Main JS -->
    <script src='{{asset(theme."assets/js/main.js")}}'></script>

    <!-- Page JS -->
    <script src='{{asset(theme."assets/js/pages-auth.js?v=".time())}}'></script>

  </body>
</html>
