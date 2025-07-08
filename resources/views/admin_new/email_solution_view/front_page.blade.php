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
    <title>Student Login Check | {{ $project_title }}</title>
    <meta name="description" content="{{ $met->meta_data_desc }}">
    <meta name="keywords" content="{{ $met->meta_data_keyword }}">

    <!-- Favicon -->
    <link rel="icon" type="image/icon" href="{{ asset('images/logo/'.$gsetting->favicon) }}"> <!-- favicon-icon -->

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

    <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.css")}}' />

    <style type="text/css">
      .font-sans
      {
        font-family: sans-serif;
      }
    </style>
    @if($exam_screen_nameSetting->exam_screen_name != 'vels_exam')
    <style type="text/css">
      .font-sans
      {
        font-family: sans-serif;
      }
      .left-bg-img {
        background: #3a2185 url('{{ asset("images/logo/" . $gsetting->bg_banner) }}');
        background-size: 100%;
        background-repeat: no-repeat;
        background-position: bottom;
      }


    </style>
    @endif
  </head>

  <body>
    <!-- Content -->

    <!-- <div class="container-xxl"> -->
      <div class="authentication-wrapper authentication-cover authentication-bg">
        <div class="authentication-inner row">
          <!-- /Left Text -->
          <div class="d-none d-lg-flex col-lg-6 p-0 left-bg-img">
            <div class="auth-cover-bg d-flex justify-content-center login-text-title">
              <!-- <img src="/images/logo/Typo_animation Login_Screen.png"> -->


                <div class="myslider mt-5">
                  <div class="item a">
                    <img src="{{ url('/images/logo/Learn.png') }}">
                  </div>
                  <div class="item b">
                    <img src="{{ url('/images/logo/Elevate.png') }}">
                  </div>
                  <div class="item c">                    
                    <img src="{{ url('/images/logo/Succeed.png') }}">
                  </div>
                </div>



            </div>
          </div>
        <!-- /Left Text -->
          <!-- Login -->
          <div class="d-flex col-12 col-lg-6 p-4 pb-sm-2 p-sm-5 align-self-center">
            <div class="w-px-500 mx-auto">

               <!-- /Login card -->
              <div class="card">
                <div class="card-body">
                  <!-- Logo -->
                  <div class="justify-content-center mb-4 text-center">
                    <a href="{{ route('admin.index') }}" class="gap-2">
                      <img title="{{ $project_title }}" src="{{ url('images/logo/'.$gsetting->logo) }}" alt="{{ $project_title }}"/>
                      <p class="text-lms fw-bold ms-1 mt-2">{{ $project_title }}</p>
                    </a>
                  </div>
                  <!-- /Logo -->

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


                  <form id="formAuthentication" class="mb-3" action="{{ route('emailsolutionview.user_check',$newexam_id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                      <label for="email" class="form-label">{{ __('frontstaticword.Email') }}</label>
                      <input
                        type="text"
                        class="form-control"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        value="{{old('email')}}"
                       
                        autofocus />
                    </div>
                    <div class="mb-3 form-password-toggle">
                        <label class="form-label" for="password">{{ __('adminstaticword.DOB') }}</label>
                      <div class="input-group input-group-merge datepicker-disable-future">
                        <input type="text" id="dob" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.DOB') }} (DD/MM/YYYY)" name="dob" autocomplete="off" value="{{old('dob')}}" data-input/>
                        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                      </div>
                    </div>
                    
                    <div class="mb-4 mt-4">
                      <button class="btn btn-primary d-grid w-100 font-sans" type="submit">{{__('adminstaticword.Submit')}}</button>
                    </div>
                  </form>



              </div>
              </div>
              <!-- /Login card -->

              <div class="d-flex mt-5 justify-content-center log-app-icon">
                <a target="_blank" href="https://play.google.com/store/apps/details?id=com.app.arivoolms&pli=1"><img src="{{ url('/images/logo/download-google-play.png') }}" alt="auth-login-cover" /></a>
                <a target="_blank" href="https://apps.apple.com/sa/app/arivoo-lms/id6478858129"><img src="{{ url('/images/logo/app-download-ios.png') }}" alt="auth-login-cover"/></a>
              </div>

              <div class="d-flex mt-5">
                <div class="col-4 a-lms-logo">
                  <img src="{{ url('/images/logo/Frame_15.png') }}" />
                </div>
                <div class="col-1 border-righti-left"></div>
                <div class="col-7">
                  <small>By logging in, you agree to arivoo's <a href="{{route('terms_of_use')}}" class="text-light text-decoration-underline">
                            Terms of Use
                        </a> &
                        <a href="{{route('privacy')}}" class="text-light text-decoration-underline">
                            Privacy Policy
                        </a></small>
                </div>
              </div>


            </div>
          </div>
          <!-- /Register -->
        </div>
      </div>
    <!-- </div> -->

    <!-- / Content -->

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

    <script>
    window.onload = function() {
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    }
</script>

    <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.js")}}'></script>  

    <script src='{{asset(theme."assets/vendor/libs/select2/select2.js")}}'></script>

    
<script type="text/javascript">
  loadDatePicker();
</script>


  </body>
</html>
