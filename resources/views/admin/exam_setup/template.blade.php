@extends('admin/layouts.master')
@section('title', 'Create '.ucfirst($exam_type).' - Admin')
@section('stylesheets')
<link rel="stylesheet" href="{{ url('admin/css/jquery.datetimepicker.css') }}">
@endsection
@section('body')


<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.Examination') }}
        <i class="fa fa-snowflake-o" aria-hidden="true"></i> <small>{{ __('adminstaticword.create') }} {{$exam_type_text}}</small> 
    </h3>

    <ol class="breadcrumb">
      <li><i class="fa fa-home"></i><a href="{{Route('admin.index')}}"> {{ __('adminstaticword.Home') }}</a></li>

      <li><i class="fa fa-reply" aria-hidden="true"></i><a href="{{Route('exam_setup')}}">{{ __('adminstaticword.Back') }} </a></li>

    </ol>
  </section>
  <div class="box-body">
    @if($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif
  </div>    
</div>

<section class="content teacher-dashboard teacher-assessment">
	<!-- Main row -->
	<div class="row">
		<div class="col-sm-12">
			@include('admin.message')
			<div class="box box-solid">
				<div class="box-body">
					<div class="vertical-tabs">
						<ul class="nav nav-tabs mb-2 text-center" role="tablist">
							<li class="nav-item active">
								<a class="nav-link" data-toggle="tab" href="#exam_configuration_tab" role="tab" aria-controls="Exam Configuration">{{ __('adminstaticword.exam_configuration') }}</a>
							</li>
							<li class="nav-item">
								<a class="nav-link"  href="javascript::void(0)"  aria-controls="quiz_list">{{ __('adminstaticword.question_selection') }}</a>
							</li>
						</ul>
						<div class="tab-content">
							<div class="tab-pane active" id="exam_configuration_tab" role="tabpanel">
								<div class="sv-tab-panel">
									<form id="exam_configuration_form" method="post" action="{{Route('exam_setup.create',$exam_type)}}">
										{{csrf_field()}}
										<input type="hidden" id="examination_configuration_id" name="examination_configuration_id" value="{{$per_info->examination_configuration_id}}"> 
										<input type="hidden" name="exam_type" value="{{$exam_type_arr[$exam_type]}}">
										<div class="row">
											<div class="col-sm-4">
												<div class="box box-default">
													<div class="box-body">

														<div class="form-group hide" id="exam_config_type_container">
															<label class="radio-inline">
																<input disabled type="radio" name="exam_config_type" value="M" >{{ __('adminstaticword.manual') }}
															</label>
															<label class="radio-inline">
																<input type="radio" name="exam_config_type" value="FT" checked>{{ __('adminstaticword.from_template') }}
															</label>
														</div>

														<div class="form-group" id="from_template">
															<label>Select Template <span class="redstar">*</span></label>
															<select disabled class="form-control js-example-basic-single"  style="width: 100%;">

																<option value="">Select Template</option>
																@foreach($template_list as $key=>$value)
																<option value="{{$value->id}}" {{$value->id == $per_info->examination_configuration_id ? 'selected' : ''}}>{{$value->name}}</option>
																@endforeach
															</select>
															<input type="hidden" name="template_name" value="{{$per_info->examination_configuration_id}}">
														</div>


														<div class="form-group">
															<label for="exampleInputDetails">{{__('adminstaticword.Title')}} <span class="redstar">*</span> </label>
															<input type="text" name="name" value="" class="form-control" placeholder="{{ __('adminstaticword.exam_title_placeholder')}} {{$exam_type_text}}" required >
														</div>

														<div class="form-group">
															<label>{{ __('adminstaticword.Examination') }} <span class="redstar">*</span> </label>
															<select class="form-control js-example-basic-single" name="examination_name_id" style="width: 100%;">

																<option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Examination') }}</option>
																@foreach($exam_name as $name)
																<option value="{{$name->examination_name_id}}" {{$examination_name_id == $name->examination_name_id  ? 'selected' : ''}}>{{$name->name}}</option>
																@endforeach
															</select>
															
														</div>
														
														


														<div class="form-group" id="exam_schedule_type_container">
															<label>{{ __('adminstaticword.schedule_type') }} <span class="redstar">*</span></label>
															<select class="form-control" name="schedule_type" id="schedule_type" style="width: 100%;" required disabled>
																<option value="npt" {{$per_info->schedule_type == "npt" ? 'selected' : ''}}>{{ __('adminstaticword.timer_doesnot_pause') }}</option>
																<option value="pt" {{$per_info->schedule_type == "pt" ? 'selected' : ''}}>{{ __('adminstaticword.timer_pauses') }}</option>
																<option value="nt" {{$per_info->schedule_type == "nt" ? 'selected' : ''}}>{{ __('adminstaticword.no_timer') }}</option>
															</select>
															<input type="hidden" name="schedule_type" id="schedule_type" value="{{$per_info->schedule_type}}">
														</div>

													
														<div class="form-group " id="exam_template_type_container">
															<label>{{$exam_type_text}} {{ __('adminstaticword.Type') }}	<span class="redstar">*</span></label>
															<select disabled class="form-control js-example-basic-single"  style="width: 100%;" required>
																<option value="">{{ __('adminstaticword.Select') }}  {{$exam_type_text}} {{ __('adminstaticword.Type') }}</option>

																<option value="ns"  {{$per_info->exam_template_type == 'ns' ? 'selected' : ''}}>{{ __('adminstaticword.no_sectional') }}  {{$exam_type_text}}</option>
																<option value="st"  {{$per_info->exam_template_type == 'st' ? 'selected' : ''}}>{{ __('adminstaticword.sectional_timed') }}  {{$exam_type_text}}</option>
																<option value="snt" {{$per_info->exam_template_type == 'snt' ? 'selected' : ''}}>{{ __('adminstaticword.sectional_nontimed') }}  {{$exam_type_text}}</option>
															</select>
															<input type="hidden" name="exam_template_type" value="{{$per_info->exam_template_type}}">
														</div>


														<div class="form-group {{$per_info->exam_template_type == 'ns' ? 'hide' : ''}} id="number_of_section_container">
															<label>Number of Section <span class="redstar">*</span></label>
															<select class="form-control js-example-basic-single" disabled style="width: 100%;">
																@for ($i = 2; $i <= 10; $i++)
																<option value="{{$i}}" {{$number_of_section == $i ? 'selected' : ''}}>{{$i}}</option>
																@endfor
															</select>
															<input type="hidden" name="number_of_section" value="{{$number_of_section}}">
														</div>

														<div class="form-group">
															<div class="about-exam bg-info">
																<h4>About  {{$exam_type_text}}</h4>
																Select a course first
															</div>
														</div>

														<div class="form-group" id="">
															<label>{{ __('Result') }} {{ __('Publish') }} <span class="redstar">*</span></label>
															<select class="form-control" name="result_publish_type" id="result_publish_type" style="width: 100%;" required>
																<option value="i" >{{ __('adminstaticword.Instance') }}</option>
																<option value="ba" >{{ __('adminstaticword.By') }} {{ __('adminstaticword.Admin') }}</option>
																<option value="pd" >{{ __('adminstaticword.Fixed') }} {{ __('adminstaticword.Date') }}</option>
															</select>
														</div>

														<div class="form-group hide" id="publish_time">
															<label for="exampleInputDetails">{{__('adminstaticword.PublishTime')}} <span class="redstar">*</span></label>
															<input type="text"  name="publish_time" id="publish_time_val" class="form-control datetimepicker" placeholder="" >
														</div>

													</div>
												</div>
											</div>
											<div class="col-sm-8">
												<div id="exam_configuration"></div>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
@endsection
@section('scripts')

<script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
<script src="{{ url('admin/js/jquery.datetimepicker.full.js') }}"></script>
<script type="text/javascript">
	/*It will be changes*/

	getConfigurationData();
	



	var exam_configuration_container = $("#exam_configuration");

	$(".nav-tabs a[data-toggle=tab]").on("click", function(e) {
		if ($(this).hasClass("disabled")) {
		e.preventDefault();
		return false;
		}
	});

	$('select[name="examination_name_id"]').on("change",function(e){
		$(this).val()?$("#exam_config_type_container").removeClass("hide"):($('input[name="exam_config_type"]').prop("checked",!1),
		$('input[name="exam_config_type"]').change(),$("#exam_config_type_container").addClass("hide"))
	});


	$('#result_publish_type').on('change',function(){
		var result_publish_type = $('#result_publish_type').val();
		if(result_publish_type == 'pd')
		{
			$("#publish_time").removeClass('hide');
			$('#publish_time_val').attr('required',true)
		}
		else
		{
			$("#publish_time").addClass('hide');
			$('#publish_time_val').val('');
			$('#publish_time_val').attr('required',false)
		}
	});


	$('input[name="exam_config_type"]').on('change', function(e) {
		$('select[name="exam_template_type"]').val('').change();
		$('select[name="template_name"]').val('').change();
		var exam_config_type = $("input[name='exam_config_type']:checked").val();
		if(exam_config_type == 'M') {
			$("#exam_template_type_container").removeClass('hide');
			$("#from_template").addClass("hide");
		} else if(exam_config_type == 'FT') {
			$("#exam_template_type_container").addClass('hide');
			$("#from_template").removeClass("hide");
		} else {
			$("#exam_template_type_container").addClass('hide');
			$("#from_template").addClass("hide");
		}
	})

	$('select[name="exam_template_type"]').on('change', function(e) {
		var exam_template_type = $(this).val();
		if(exam_template_type == 'st' || exam_template_type == 'snt') {
			$("#number_of_section_container").removeClass('hide');
			$('select[name="number_of_section"]').val(2).change();
		} else {
			$("#number_of_section_container").addClass('hide');
			getConfigurationData();
		}
	})

	$('select[name="number_of_section"]').on('change', function(e) {
		getConfigurationData();
	});

	$(".datetimepicker").datetimepicker({
		//orientation: "left",
		//autoclose: true,
		format: 'd-m-Y H:i',
	});

	function getConfigurationData(examination_configuration_id=null) {
		
		var examination_name = $('select[name="examination_name"]').val();
		var template_name = $('select[name="template_name"]').val();
		var exam_template_type = $('select[name="exam_template_type"]').val();
		var number_of_section = $('select[name="number_of_section"]').val();
		$.ajax({
			url: '{!! $exam_config_ajax_url !!}',
			method: 'GET',
			data: $("#exam_configuration_form").serialize(),
			dataType:'json',
			success: function (result) {
				if(result.success == true)
				{
					exam_configuration_container.html(result.html);
					editor();
					initConfigurationJS();
				}
				else
				{
					exam_configuration_container.html('');
				}
				// when call is sucessfull
			},
			error: function (err) {
			// check the err for error details
			}
		}); // ajax call closing
	}

	function initConfigurationJS() 
	{
		/*Select2 JS*/
		$(".js-example-basic-single").select2();

		/*Publish Time*/
		$("#result_publish_type").on("change",function(){
			"pd"==$("#result_publish_type").val()?$("#publish_time").attr("disabled",!1):$("#publish_time").attr("disabled",!0)
		});

		/*Grace Time*/
		$("#have_grace_time").on("change",function(){
			"on"==$("#have_grace_time").val()?$("#grace_time").attr("disabled",!1):$("#grace_time").attr("disabled",!0)
		});

		/*duration*/
		$("#is_fixed_end_time").on("change",function(){
			"off"==$("#is_fixed_end_time").val()?$("#duration").attr("disabled",!1):$("#duration").attr("disabled",!0)
		});

		/*Same Marks*/
		$(".have-same-marks").on("change",function(){
			"off"==$(this).val()?$(this).parents(".same-marks-container").find(".question-marks").val("").attr("disabled",!0):$(this).parents(".same-marks-container").find(".question-marks").attr("disabled",!1)
		});

		/*Negative Marks*/
		$(".have-negative-marks").on("change",function(){
			"off"==$(this).val()?$(this).parents(".negative-marks-container").find(".negative-marks").val("").attr("disabled",!0):$(this).parents(".negative-marks-container").find(".negative-marks").attr("disabled",!1)
		});

		/*Partial Marks*/
		$(".have-partial-marks").on("change",function(){
			"off"==$(this).val()?$(this).parents(".partial-marks-container").find(".partial-marks").val("").attr("disabled",!0):$(this).parents(".partial-marks-container").find(".partial-marks").attr("disabled",!1)
		});
	}

	function editor(){
		CKEDITOR.replaceAll('editor', {
			extraPlugins: 'mathjax',
			mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
			height: 100,
			removeButtons: 'PasteFromWord'
		});
		if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
		document.getElementById('ie8-warning').className = 'tip alert';
		}
	}

</script>

@endsection  
