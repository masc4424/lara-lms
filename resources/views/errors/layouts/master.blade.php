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

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&ampdisplay=swap" rel="stylesheet" />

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

    @yield('stylesheets')
  </head>
  <body>
    <!-- Layout wrapper -->
    
          <!-- Navbar -->
          

          <!-- / Navbar -->

          <!-- Content wrapper -->
          
             
              <!-- Main content -->
              @yield('body')
              <!-- Main content end-->
              
                  
              
            <!-- / Content -->

            <!-- Footer -->
            
    <!-- / Layout wrapper -->
    @yield('scripts')
  </body>
</html>
