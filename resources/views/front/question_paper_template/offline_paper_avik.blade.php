<!DOCTYPE html>
@php
$language = Session::get('changed_language'); //or 'english' //set the system language
$rtl = array('ar','he','ur', 'arc', 'az', 'dv', 'ku', 'fa'); //make a list of rtl languages
$met = App\Setting::first();
@endphp

<html lang="en" class="light-style layout-navbar-fixed layout-menu-fixed" @if (in_array($language,$rtl)) dir="rtl" @endif data-theme="1" data-assets-path='{{asset(theme)}}' data-template="vertical-menu-template-no-customizer">
<head>
<meta name="csrf-token" content="{{csrf_token()}}">
<title>Question Paper Preview | {{ $project_title ?? '' }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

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

<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/animate-css/animate.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.css")}}' />

<!-- Page CSS -->
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.css")}}' /> 	
<link rel="stylesheet" href='{{asset(theme."assets/vendor/css/pages/cards-advance.css")}}' />
<link rel="stylesheet" href='{{asset(theme."assets/css/demo.css?v=".time())}}'>
<link rel="stylesheet" href='{{asset(theme."assets/css/question_paper.css?v=".time())}}'>



<!-- Helpers -->
<script src='{{asset(theme."assets/vendor/js/helpers.js")}}'></script>
</head>
<body class="bg-white text-black">

<div class="container">
	<div id="exportContent">
    {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $examination_info->instruction) !!}
    <div class="row">
      <div class="col-md-12">
        <div class="question-wrapper">
          @foreach($section_details as $key=>$examination_question_groups_val)
            <h5 class="question-number text-center">{!! $examination_question_groups_val->group_name !!}</h5>
            @if(isset($sl_no[$key]))
              @foreach($sl_no[$key] as $key1=>$question_new_val)
                <!-- Question Serial Text -->
                @if($question_new_val['question_sl_txt'])
                  <div class="d-flex justify-content-between">
                    <div>
                      <h5 class="fw-bold mb-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question_new_val['question_sl_txt']) !!}</h5>
                    </div>
                    <div class="d-flex">
                      <h5 class="w-px-75 text-center">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question_new_val['marks_division']) !!}</h5>
                    </div>
                  </div>
                @endif
                @foreach($off_line_question_lebel_id[$key][$key1] as $key2=>$off_line_question_lebel_id_val)

                  @if($off_line_question_lebel_id_val['add_on_opt'])
                    <b><center><p>{{$off_line_question_lebel_id_val['add_on_opt']}}</p></center></b>
                  @endif

                  @if($off_line_question_lebel_id_val['lebel_txt'])
                    <div class="d-flex justify-content-between">
                      <div>
                        <h5 class="fw-bold mb-2">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['lebel_txt']) !!}</h5>
                      </div>
                      <div class="d-flex">
                        <h5 class="w-px-75 text-center">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['lql_marks_division']) !!}</h5>
                      </div>
                    </div>
                  @endif

                  @if(!$off_line_question_lebel_id_val['contain'])
                    <div class="d-flex">
                      <div class="text-black">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['contain']) !!}</div>
                      <div class="d-flex ms-6 me-3">
                        <div class="w-px-75 text-center"></div>
                      </div>
                    </div>
                  @endif

                  @foreach($question_details[$key][$key1][$key2] as $key3=>$question)
                    <div class="question-container mb-4">
                      @include('front.question_paper_template.questions_offline_paper_avik', [$question])
                    </div>
                  @endforeach

                @endforeach
              @endforeach
            @endif
          @endforeach
        </div>
      </div>
    </div>
    <div style="text-align:center; margin-top:10px; color:#000000">-------------------------</div>
	</div>
  <div class="text-center">
    <button class="btn btn-primary mt-3 waves-effect waves-light" id="print_button">
      Print Question
    </button>
  </div>
</div>

<script src='{{asset(theme."assets/vendor/libs/jquery/jquery.js")}}'></script>
<script src='{{asset(theme."assets/vendor/js/bootstrap.js")}}'></script>
<!-- Vendors JS -->
<script src='{{asset(theme."assets/vendor/libs/select2/select2.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/jquery-validation/jquery.validate.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/jquery-validation/additional-methods.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>
<script> var matheditor_enable = '{{$met->matheditor_enable}}'; </script>
<script src='{{asset(theme."assets/js/main.js")}}'></script>
<script type="text/javascript">
  $("#print_button").click(function(){
    $("#print_button").hide();
    window.print();
    window.location.reload(true);
  });
</script>
</body>
</html>