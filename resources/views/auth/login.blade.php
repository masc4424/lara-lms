<!doctype html>
<html class="fixed">
    <head>
        <!-- Basic -->
        <meta charset="UTF-8">
        <title></title>
        <meta name="keywords" content="HTML5 Admin Template" />
        <meta name="description" content="Porto Admin - Responsive HTML5 Template">
        <meta name="author" content="okler.net">
        <!-- Mobile Metas -->
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <!-- Web Fonts  -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800|Shadows+Into+Light" rel="stylesheet" type="text/css">
        <!-- Vendor CSS -->
        <link rel="stylesheet" href="{{asset('backend/vendor/bootstrap/css/bootstrap.css')}}" />
        <link rel="stylesheet" href="{{asset('backend/vendor/animate/animate.css')}}">
        <link rel="stylesheet" href="{{asset('backend/vendor/font-awesome/css/all.min.css')}}" />
        <link rel="stylesheet" href="{{asset('backend/vendor/magnific-popup/magnific-popup.css')}}" />
        <link rel="stylesheet" href="{{asset('backend/vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css')}}" />
        <link rel="stylesheet" href="{{asset('backend/vendor/pnotify/pnotify.custom.css')}}" />
        <!-- Theme CSS -->
        <link rel="stylesheet" href="{{asset('backend/css/theme.css')}}" />
        <!-- Skin CSS -->
        <link rel="stylesheet" href="{{asset('backend/css/skins/default.css')}}" />
        <!-- Theme Custom CSS -->
        <link rel="stylesheet" href="{{asset('backend/css/custom.css')}}">
        <!-- Head Libs -->
        <script src="{{asset('backend/vendor/modernizr/modernizr.js')}}"></script>  
    </head>

    <style type="text/css">
        
        .btn{
          color: #58bdd6; 
          outline: none;
          background: transparent;
          border: 1px solid #58bdd6;
          letter-spacing: 0.0625em;
          padding: 8px 10px; 
          text-transform: uppercase;
          font: 13px 'Bitter', sans-serif; 
          line-height: 2;
          position: relative;
          display: inline-block;
          margin-right: 20px;
          margin-bottom: 20px;
          cursor: pointer;
          text-decoration: none; 
          overflow: hidden;
          transition: all .5s;
        }
        .btn:hover{
            color: #fff;
            background-color: #58bdd6;

        }

    </style>

    <body>
        <!-- start: page -->
        <section class="auth_wrapper row mx-0 flex-row-reverse text-center">
            <div class="col-12 col-lg-6 auth_right px-0">
                <div class="auth_right_scroll px-4 px-md-5">
                    <div class="auth_right_content mx-auto">
                        <div class="mb-5 d-flex align-items-center justify-content-between">
                            <h2 class="text-uppercase font-weight-bold m-0 h4 text-primary">Sign In</h2>
                            <a href="" class="logo ml-3">
                               
                                <img src="{{asset('images/site_image/adamastech_logo.png')}}" style="width: 200px;" alt="pingmap" />
                            </a>
                        </div>
                        <form method="POST" class="signup-form" action="{{ route('login') }}">
                        @csrf
                            <div class="form-group mb-3">
                                <label class="d-block text-left">Email Id.</label>
                                <div class="form_field">
                                    <input id="email" type="email" name="email" class="form-control" value="{{old('email')}}" required />
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <label id="slug-error" class="error" for="slug">{{$errors->first('email')}}</label>
                            </div>
                            <div class="form-group mb-3">
                                <label class="d-block text-left">Password</label>
                                <div class="form_field">
                                    <input id="password" type="password" name="password" class="form-control" value="{{old('password')}}" required />

                                    <i class="fa fa-eye" onclick="myFunction()"></i>
                                    
                                </div>
                                <label id="slug-error" class="error" for="slug">{{$errors->first('password')}}</label>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <div class="checkbox-custom checkbox-default">
                                    <input id="RememberMe" name="rememberme" type="checkbox"/>
                                    <label for="RememberMe">Remember Me</label>
                                </div>
                                <a href="" class="float-right">Lost Password?</a>
                            </div>
                            <button type="submit" value="login" name="login" class="btn btn-primary">Sign In</button>
                            <br>
                           
                        </form>
                        <p class="text-center text-medium font-weight-normal mb-0">&copy; 
                             <?php echo date("Y"); ?> Adamas Tech Consulting| All rights reserved

                        </p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-6 py-5 px-0 d-flex align-items-center justify-content-center auth_left">
                <div class="auth_left_scroll d-flex align-items-center justify-content-center px-4 px-md-5">
                    <div class="auth_left_content">

                        
                       
                        <img src="{{asset('images/site_image/pic1.jpg')}}" height="100%" width="100%">
                        <h3 class="font-weight-bold mb-3 text-white text-uppercase">Welcome to <span style="color:#07d964;font-size: small;">Learning Management System</span></h3>
                        <!-- <p class="font-weight-light mb-0 text-white">An ultimate platform to get internship courses & can grow with us.</p> -->

                        <p class="font-weight-light mb-0 text-white">A platform to boost your knowledge into next level with us.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- end: page -->

        <!-- Vendor -->


        <script src="{{asset('backend/vendor/jquery/jquery.js')}}"></script>
        <script src="{{asset('backend/vendor/jquery-browser-mobile/jquery.browser.mobile.js')}}"></script>
        <script src="{{asset('backend/vendor/popper/umd/popper.min.js')}}"></script>
        <script src="{{asset('backend/vendor/bootstrap/js/bootstrap.js')}}"></script>
        <script src="{{asset('backend/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js')}}"></script>
        <script src="{{asset('backend/vendor/common/common.js')}}"></script>
        <script src="{{asset('backend/vendor/nanoscroller/nanoscroller.js')}}"></script>
        <script src="{{asset('backend/vendor/magnific-popup/jquery.magnific-popup.js')}}"></script>
        <script src="{{asset('backend/vendor/jquery-placeholder/jquery.placeholder.js')}}"></script>
        <!-- Theme Base, Components and Settings -->
        <script src="{{asset('backend/js/theme.js')}}"></script>
        <!-- Theme Custom -->
        <script src="{{asset('backend/js/custom.js')}}"></script>
        <!-- Theme Initialization Files -->
        <script src="{{asset('backend/js/theme.init.js')}}"></script>
        <script src="{{asset('backend/vendor/pnotify/pnotify.custom.js')}}"></script>


       
    </body>
</html>