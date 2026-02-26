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
<body class="bg-white">

<div class="container">
	<div id="exportContent">
    






    {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $examination_info->instruction) !!}
    <div class="row">
      <div class="col-md-12">
        <div class="question-wrapper">
          @foreach($section_details as $key=>$examination_question_groups_val)
            <h5 class="question-number text-center">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $examination_question_groups_val->group_name) !!}</h5>
            @if(isset($sl_no[$key]))
              @foreach($sl_no[$key] as $key1=>$question_new_val)
                <!-- Question Serial Text -->
                @if($question_new_val['question_sl_txt'])
                  <div class="d-flex justify-content-between">
                    <div>
                      <h6 class="fw-bold">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question_new_val['question_sl_txt']) !!}</h6>
                    </div>
                    <div class="d-flex">
                      <div class="w-px-75 text-center">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question_new_val['marks_division']) !!}</div>
                      <div class="ms-4 me-3">
                        <a href="javascript:void(0);" class="@if($button_disabled == 'n') form-open @else btn-label-light @endif {{$button_disabled_class}}" data-id="3" data-action="{{route('myexams.questionPaperTemplateSlEdit',$question_new_val['off_line_question_sl_id'])}}" data-title="{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Label') }}">
                          <i class="fa fa-pen" aria-hidden="true" ></i>
                        </a>
                      </div>
                      <div class="ms-2 w-px-30">
                        @if(permissionCheck(['Under Development']))
                          @if($button_disabled == 'n')
                          <a href="{{ route('exam_setup.removeExamQuestionSl',$question_new_val['off_line_question_sl_id']) }}" class="text-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
                          @else
                          <a href="javascript:void(0);" class="btn-label-light text-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
                          @endif
                        @endif
                      </div>
                    </div>
                  </div>
                @else
                  <div class="d-flex justify-content-between">
                    <div>
                      <h6 class="fw-bold">.........</h6>
                    </div>
                    <div class="d-flex">
                      <div class="w-px-75 text-center"></div>
                      <div class="ms-4 me-3">
                        <a href="javascript:void(0);" class="@if($button_disabled == 'n') form-open @else btn-label-light @endif {{$button_disabled_class}}" data-id="3" data-action="{{route('myexams.questionPaperTemplateSlEdit',$question_new_val['off_line_question_sl_id'])}}" data-title="{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Label') }}"                       
                        >
                          <i class="fa fa-pen" aria-hidden="true" ></i>
                        </a>
                      </div>
                      <div class="ms-2 w-px-30">
                        @if(permissionCheck(['Under Development']))
                          @if($button_disabled == 'n')
                          <a href="{{ route('exam_setup.removeExamQuestionSl',$question_new_val['off_line_question_sl_id']) }}" class="text-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
                          @else
                          <a href="javascript:void(0);" class="btn-label-light text-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
                          @endif
                        @endif
                      </div>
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
                        <h6 class="fw-bold">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['lebel_txt']) !!}</h6>
                      </div>
                      <div class="d-flex">
                        <div class="w-px-75 text-center">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['lql_marks_division']) !!}</div>
                        <div class="ms-4 me-3">
                          <a href="javascript:void(0);" class="@if($button_disabled == 'n') form-open @else btn-label-light @endif {{$button_disabled_class}}" data-id="3" data-action="{{route('myexams.questionPaperTemplateLabelEdit',$off_line_question_lebel_id_val['off_line_question_lebel_id'])}}" data-title="{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Label') }}">
                            <i class="fa fa-pen" aria-hidden="true" ></i>
                          </a>
                        </div>
                        <div class="ms-2 w-px-30">
                          @if(permissionCheck(['Under Development']))
                            @if($button_disabled == 'n')
                            <a href="{{ route('exam_setup.removeExamQuestionLebel',$off_line_question_lebel_id_val['off_line_question_lebel_id']) }}" class="text-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
                            @else
                            <a href="javascript:void(0);" class="btn-label-light text-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
                            @endif
                          @endif
                        </div>
                      </div>
                    </div>
                  @else
                    <div class="d-flex justify-content-between">
                      <div>
                        <h6 class="fw-bold">.........</h6>
                      </div>
                      <div class="d-flex">
                        <div class="w-px-75 text-center"></div>
                        <div class="ms-4 me-3">
                          <a href="javascript:void(0);" class="@if($button_disabled == 'n') form-open @else btn-label-light @endif {{$button_disabled_class}}" data-id="3" data-action="{{route('myexams.questionPaperTemplateLabelEdit',$off_line_question_lebel_id_val['off_line_question_lebel_id'])}}" data-title="{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Label') }}">
                            <i class="fa fa-pen" aria-hidden="true" ></i>
                          </a>
                        </div>
                        <div class="ms-2 w-px-30">
                          @if(permissionCheck(['Under Development']))
                            @if($button_disabled == 'n')
                            <a href="{{ route('exam_setup.removeExamQuestionLebel',$off_line_question_lebel_id_val['off_line_question_lebel_id']) }}" class="text-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
                            @else
                            <a href="javascript:void(0);" class="btn-label-light text-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
                            @endif
                          @endif
                        </div>
                      </div>
                    </div>
                  @endif

                  @if(!$off_line_question_lebel_id_val['contain'])
                    <div class="d-flex">
                      <div>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $off_line_question_lebel_id_val['contain']) !!}</div>
                      <div class="d-flex ms-6 me-3">
                        <div class="w-px-75 text-center"></div>
                        <div class="ms-4 me-3"></div>
                        <div class="ms-2 w-px-30"></div>
                      </div>
                    </div>
                  @endif

                  @foreach($question_details[$key][$key1][$key2] as $key3=>$question)
                    <div class="question-container mb-2">
                      @include('front.question_paper_template.questions_off_line_pre_view_avik', [$question])
                    </div>
                  @endforeach

                  <div class="mt-3">
                    @if($button_disabled == 'n')
                    <a href="{{route('schedule_exam_setup.assignQuestionSelectionOffline',[$examination_info->examination_id,$examination_question_groups_val->examination_configuration_details_id,$question_new_val['off_line_question_sl_id'],$off_line_question_lebel_id_val['off_line_question_lebel_id']])}}" class="fw-bold">
                      <i class="fa fa-plus me-2"></i> Add New Question Here 
                    </a>
                    @else
                      <a href="javascript:void(0);" class="btn-label-light fw-bold">
                      <i class="fa fa-plus me-2"></i> Add New Question Here 
                      </a>
                    @endif
                  </div>
                  <hr/>

                @endforeach
              @endforeach
            @endif
          @endforeach
        </div>
      </div>
    </div>
	</div>
	<div class="d-flex justify-content-between mb-1">
    <div>
    <a href="{{route('exam_setup.assignQuestionSelection',$examination_info->examination_id)}}" class="btn btn-primary {{$button_disabled_class}} "><i class="fa fa-add me-2"></i> Add Other Group/New Label of Question </a>
		@if($next_action_role)
			@if($loginrole->dependent_role_id != null)
				@if($loginrole->id != $examination_info->approver_id)
				<a href="{{route('exam_setup.change_offline_paper_status',[$examination_info->examination_id,'i','y'])}}" class="btn btn-primary {{$button_disabled_class}} "><i class="fa fa-file" aria-hidden="true"></i>Send to {{$next_action_role->detail}} </a>
				<a href="{{route('exam_setup.change_offline_paper_status',[$examination_info->examination_id,'i','n'])}}" class="btn btn-primary {{$button_disabled_class}} "><i class="fa fa-file" aria-hidden="true"></i> Re-allocate to {{$next_action_role->detail}} </a>
				@endif
			@else
				@if($loginrole->id != $examination_info->approver_id)
					<a href="{{route('exam_setup.change_offline_paper_status',[$examination_info->examination_id,'i','y'])}}" class="btn btn-primary {{$button_disabled_class}} "><i class="fa fa-file" aria-hidden="true"></i> Send to {{$next_action_role->detail}} </a>
				@endif
			@endif
		@else
			<a href="{{route('exam_setup.change_offline_paper_status',[$examination_info->examination_id,'c','y','fp'])}}" class="btn btn-primary {{$button_disabled_class}} "><i class="fa fa-file me-2" aria-hidden="true"></i> Paper Reviewed & Approved </a>
			<a href="{{route('exam_setup.change_offline_paper_status',[$examination_info->examination_id,'i','n'])}}" class="btn btn-primary {{$button_disabled_class}} "><i class="ti ti-location text-white me-2" aria-hidden="true"></i> Re-allocate </a>

      <a href="{{route('schedule_exam_setup.generate_paper',[$examination_info->examination_id])}}" class="btn btn-primary {{$button_disabled_class}} ">{{ __('adminstaticword.generate').' '.__('adminstaticword.paper') }}</a>
		@endif



    





    

		{{-- @if($examination_info->off_line_examination_paper_status == 'i')
		<a href="{{route('exam_setup.change_offline_paper_status',[$examination_info->examination_id,'c'])}}" class="btn btn-primary"><i class="fa fa-file" aria-hidden="true"></i> Paper Complete & Send to Admin</a>
		@else
			<a href="{{route('exam_setup.change_offline_paper_status',[$examination_info->examination_id,'i'])}}" class="btn btn-primary"><i class="fa fa-file" aria-hidden="true"></i> Re-arllocate to teacher </a>
		@endif	--}}
    </div>
		<div class="d-flex justify-content-between">	
			<a href="{{route('myexams.questionPaperTemplate',[$examination_info->examination_id,'off'])}}" class="btn btn-danger"><i class="fa fa-file-pdf me-2" aria-hidden="true"></i> Preview In PDF</a>
			<a href="{{route('myexams.questionPaperTemplate',[$examination_info->examination_id,'doc'])}}" class="btn btn-info ms-1" ><i class="fa fa-file-word me-2" aria-hidden="true"></i> Preview in DOC</a>
		</div>
	</div>
</div>

<div class="modal fade" id="backDropModal" data-id="commonModal" data-bs-backdrop="static" tabindex="-1" style="display: none;" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<form class="modal-content" id="validation-form" method="post" action="" enctype="multipart/form-data">
			{{ csrf_field() }}
			<div class="modal-header justify-content-center">
				<h5 class="modal-title text-center" id="backDropModalTitle">New Chapter</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col mb-3">
						<div class="form-group">
							<label for="title" class="form-label">Title <span class="text-danger">*</span></label>
							<input type="text" id="title" name="title" class="form-control" placeholder="Enter the title" value="">
						</div>
					</div>
				</div>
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

<script src='{{asset(theme."assets/vendor/libs/jquery/jquery.js")}}'></script>
<script src='{{asset(theme."assets/vendor/js/bootstrap.js")}}'></script>
<!-- Vendors JS -->
<script src='{{asset(theme."assets/vendor/libs/select2/select2.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/jquery-validation/jquery.validate.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/jquery-validation/additional-methods.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/ckeditor/ckeditor.js")}}'></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-MML-AM_CHTML"></script>
<script> var matheditor_enable = '{{$met->matheditor_enable}}'; </script>
<script src='{{asset(theme."assets/js/main.js")}'></script>
<script type="text/javascript">

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      for(var instanceName in CKEDITOR.instances) {
      CKEDITOR.instances[ instanceName ].updateElement();
      }
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
          $('.modal[data-id="commonModal"]').modal('hide');
          if(response.errors) {
            Swal.fire({
              title: 'Warning',
              html:  ajaxError(response.errors),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {

            location.reload();
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
  });
  $('#validation-form').validate({
    rules: {
      title: {
        required: true,
      }
      
    },
    messages: {
      title: {
        required: "Please enter a title for the course",
      },
      course_code: {
        required: "Please enter course code",
      },
      academic_group_id: {
        required: "Select atleast one group",
      },
      academic_struct_id: {
        required: "Select atleast one level",
      },
      course_template_header_id: {
        required: "Choose one template",
      }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

  // Get Form
  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
     //   $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
          initCkeditor('editor1');
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  // validation
  $(function () {
  $.validator.setDefaults({
    submitHandler: function () {
      return true
    }
  });
  $('#validation-form').validate({
    rules: {
      name: {
        required: true,
      },
    },
    messages: {
      name: {
        required: "Please enter program title",
      },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });
  });
</script>
</body>
</html>