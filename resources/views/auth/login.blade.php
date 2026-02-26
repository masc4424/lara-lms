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
    <title>Login | {{ $project_title }}</title>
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

    <style type="text/css">
      .font-sans
      {
        font-family: sans-serif;
      }
      .left-bg-img {
        /*background: #3a2185 url('{{ asset("images/logo/" . $gsetting->bg_banner) }}')*/;
        background: #ffffff;
        background-size: 100%;
        background-repeat: no-repeat;
        background-position: bottom;
      }


    </style>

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


                <!-- <div class="myslider mt-5">
                  <div class="item a">
                    <img src="{{ url('/images/logo/Learn.png') }}">
                  </div>
                  <div class="item b">
                    <img src="{{ url('/images/logo/Elevate.png') }}">
                  </div>
                  <div class="item c">                    
                    <img src="{{ url('/images/logo/Succeed.png') }}">
                  </div>
                </div> -->
                <img src="{{ url('/images/logo/opening_Keycloak.gif') }}" alt="Welcome" style="max-width:100%; max-height:100%; object-fit:contain;" />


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
                      <img title="{{ $project_title }}" class="{{$gsetting->logo_class}}" src="{{ url('images/logo/'.$gsetting->logo) }}" alt="{{ $project_title }}"/>
                      <p class="text-lms fw-bold ms-1 mt-2">{{ $project_title }}</p>
                    </a>
                  </div>
                  <!-- /Logo -->
    							@if($errors->has('email'))
                  <div class="alert alert-danger align-items-center text-center" role="alert">
    								{{$errors->first('email')}}
    							</div>
    							@endif

                  @if (session('status'))
                  <div class="alert alert-success align-items-center text-center" role="alert">
                    {{ session('status') }}
                  </div>
                  @endif

                  @if(Session::has('error'))
                     @if(Session::has('errorDetail'))
                    <div class="alert alert-danger align-items-center text-center" role="alert">
                      {{Session::get('errorDetail')}}
                    </div>
                    @php Session::forget('errorDetail'); @endphp
                    @endif
                    @php Session::forget('error'); @endphp
                  @endif

                  <form id="formAuthentication" class="mb-3" action="{{ route('login') }}" method="POST">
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
                        <label class="form-label" for="password">{{ __('frontstaticword.Password') }}</label>
                      <div class="input-group input-group-merge">
                        <input
                          type="password"
                          id="password"
                          class="form-control"
                          name="password"
                          placeholder="Enter your password"
                         
                          aria-describedby="password" />
                        <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                      </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember-me" />
                                <label class="form-check-label" for="remember-me"> Remember Me </label>
                            </div>
                                
                            <a class="forgot-pass" href="{{ route('password.request') }}">
                                <small>Forgot Password ?</small>
                            </a>
                        </div>  
                    </div>
                    <!-- Webcam Image Hidden Field -->
                    <input type="hidden" name="webcam_image" id="webcam_image">
                    <div class="mt-4">
                      <button class="btn btn-primary d-grid w-100 font-sans" type="submit">{{__('adminstaticword.Login')}}</button>
                    </div>
                  </form>

                  <video id="video" width="320" height="240" autoplay style="display:none;"></video>
                  <canvas id="canvas" width="320" height="240" style="display:none;"></canvas>

                  @if(isset($met) && $met->microsoft_login == 1 && $met->google_login_enable == 1)
                  <div class="fs mb-2 text-center">or sign in with</div>
                  <div class="d-flex gap-3 justify-content-between">
                    <div class="mb-2 mt-2 w-50">
                      <a href="{{route('microsoftSignin')}}" class="btn btn-outline-dark w-100  waves-effect font-sans">
                        <img src="https://learn.microsoft.com/en-us/entra/identity-platform/media/howto-add-branding-in-apps/ms-symbollockup_mssymbol_19.png" class="me-2">Microsoft 
                      </a>
                    </div>                   
                    <div class="mb-2 mt-2 w-50">
                      <a href="{{route('googleSignin')}}" class="btn btn-outline-dark w-100  waves-effect font-sans">
                        <img src="{{ url('/images/google/g5.png') }}" class="me-2" style="width: 21px;">Google 
                      </a>
                    </div> 
                  </div>

                  @elseif(isset($met) && $met->microsoft_login == 1)
                  <div class="fs text-center">or sign in with</div>
                    <div class="mb-2 mt-3">
                      <a href="{{route('microsoftSignin')}}" class="btn btn-outline-dark w-100  waves-effect font-sans">
                        <img src="https://learn.microsoft.com/en-us/entra/identity-platform/media/howto-add-branding-in-apps/ms-symbollockup_mssymbol_19.png" class="me-2">Microsoft 
                      </a>
                    </div>
                  @elseif(isset($met) && $met->google_login_enable == 1)
                  <div class="fs text-center">or sign in with</div>   
                    <div class="mt-3 mb-2">
                      <a href="{{route('googleSignin')}}" class="btn btn-outline-dark w-100  waves-effect font-sans">
                        <img src="{{ url('/images/google/g5.png') }}" class="me-2" style="width: 21px;">Google 
                      </a>
                    </div> 
                  @endif



                  <!-- <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column mb-3">
                    <div class="text-light">
                        {{ $gsetting->cpy_txt }}
                    </div>
                    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
                        <a href="javascript:void(0);" class="text-light text-decoration-underline">
                            Terms of Service
                        </a> 
                        <a href="javascript:void(0);" class="text-light text-decoration-underline">
                            Privacy Policy
                        </a> 
                    </div>
                  </div> -->


                </div>
              </div>
              <!-- /Login card -->

              <!-- <div class="d-flex mt-5 justify-content-center log-app-icon">
                <a target="_blank" href="https://play.google.com/store/apps/details?id=com.app.arivoolms&pli=1"><img src="{{ url('/images/logo/download-google-play.png') }}" alt="auth-login-cover" /></a>
                <a target="_blank" href="https://apps.apple.com/sa/app/arivoo-lms/id6478858129"><img src="{{ url('/images/logo/app-download-ios.png') }}" alt="auth-login-cover"/></a>
              </div> -->

              <!-- <div class="d-flex mt-5">
                  
                    <div class="col-4 a-lms-logo">
                      @php
                        $footerLogoPath = public_path('images/logo/' . $gsetting->footer_logo);
                      @endphp

                      @if(file_exists($footerLogoPath) && !empty($gsetting->footer_logo))
                        <img src="{{ url('images/logo/'.$gsetting->footer_logo) }}" />
                      @endif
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
              </div> -->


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
    <script src='{{asset(theme."assets/js/main-auth.js")}}'></script>

    <!-- Page JS -->
    <script src='{{asset(theme."assets/js/pages-auth.js?v=".time())}}'></script>

    <script>
    window.onload = function() {
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    }
    </script>
  </body>
</html>
