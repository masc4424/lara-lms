@extends(view_admin.'/layouts.master')
@section('parent_url', '#')
@section('parent_title', __('adminstaticword.Examinations'))
@section('title', __('adminstaticword.ExamTemplate'))
@section('body')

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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{__('adminstaticword.edit')}} {{$per_info->configuration_name}}</h5>
    </div>
  </div>
</div>



<form id="exam_configuration_form" method="post" action="">
	{{csrf_field()}}
	<input type="hidden" id="examination_configuration_id" name="examination_configuration_id" value="{{$per_info->examination_configuration_id}}"> 
	<input type="hidden" name="exam_type" value="{{$exam_type_arr[$exam_type]}}">

	<div class="card">
		<div class="card-body">
			<div class="row">

				<div class="col-md-6 col-xl-6">
				  <div class="card shadow-none bg-transparent border border-primary mb-6">
				    <div class="card-body">

				    	<div class="form-group mb-3">

								<label for="defaultFormControlInput" class="form-label">{{__('adminstaticword.Title')}} <span class="text-danger">*</span></label>
								<input type="text" name="name" value="{{$per_info->configuration_name}}" class="form-control" placeholder="{{ __('adminstaticword.exam_title_placeholder')}} {{$exam_type_text}}" required >
							</div>

							<div class="row">
								<div class="col-md-6">
									<div class="form-group mb-3">
										<label for="defaultFormControlInput" class="form-label">{{__('adminstaticword.number_of_set')}} <span class="text-danger">*</span></label>
										<input type="number" name="number_of_set" value="{{$per_info->number_of_set}}" min="0" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.number_of_set')}}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required >
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group mb-3">
										<label for="defaultFormControlInput" class="form-label">{{__('adminstaticword.suffle_set')}} <span class="text-danger">*</span></label>
										<input type="number" name="number_of_suffle_set" value="{{$per_info->number_of_suffle_set}}" min="0" maxlength="150" class="form-control" placeholder="{{ __('adminstaticword.suffle_set')}}" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6)" required >
									</div>
								</div>
							</div>
					


							<div class="row">		
				
									<div class="col-md-6">

										<div class="form-group mb-3">
								
											<label for="defaultFormControlInput" class="form-label">{{ __('adminstaticword.schedule_type') }}</label>
											<input type="hidden" name="schedule_type" value="{{$per_info->schedule_type}}">
											<select class="form-control js-example-basic-single"  style="width: 100%;" disabled>
												<option value="npt" {{$per_info->schedule_type == "npt" ? 'selected' : ''}}>{{ __('adminstaticword.timer_doesnot_pause') }}</option>
												<option value="pt" {{$per_info->schedule_type == "pt" ? 'selected' : ''}}>{{ __('adminstaticword.timer_pauses') }}</option>
												<option value="nt" {{$per_info->schedule_type == "nt" ? 'selected' : ''}}>{{ __('adminstaticword.no_timer') }}</option>
											</select>
										</div>

									</div>

									<div class="col-md-6">

										<div class="form-group mb-3">

											<label for="defaultFormControlInput" class="form-label">{{$exam_type_text}} {{ __('adminstaticword.Type') }}	</label>
											<input type="hidden" name="exam_template_type" value="{{$per_info->exam_template_type}}">

											<select class="form-control js-example-basic-single"  style="width: 100%;" disabled>
												<option value="">{{ __('adminstaticword.Select') }}  {{$exam_type_text}} {{ __('adminstaticword.Type') }}</option>

												<option value="ns"  {{$per_info->exam_template_type == 'ns' ? 'selected' : ''}}>{{ __('adminstaticword.no_sectional') }}  {{$exam_type_text}}</option>
												<option value="st"  {{$per_info->exam_template_type == 'st' ? 'selected' : ''}}>{{ __('adminstaticword.sectional_timed') }}  {{$exam_type_text}}</option>
												<option value="snt" {{$per_info->exam_template_type == 'snt' ? 'selected' : ''}}>{{ __('adminstaticword.sectional_nontimed') }}  {{$exam_type_text}}</option>
											</select>
										</div>
									</div>

									<div class="form-group col-md-6">
										<label for="defaultFormControlInput" class="form-label">{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Formate') }} <span class="text-danger">*</span></label>
										<select id="exam_paper_format" name="exam_paper_format" class="form-control form-select select2" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Formate') }}">
											<option value="ff" {{$per_info->exam_paper_format == 'ff' ? 'selected' : ''}}>{{ __('adminstaticword.Fixed') }} {{ __('adminstaticword.Formate') }}</option>
											<option value="mf" {{$per_info->exam_paper_format == 'mf' ? 'selected' : ''}}>{{ __('adminstaticword.Manually') }} {{ __('adminstaticword.Formate') }}</option>
										</select>
									</div>

									
							
									<div class="col-md-6">

										<div class="form-group mb-3 {{$per_info->exam_template_type == 'st' || $per_info->exam_template_type == 'snt' ? '' : 'd-none'}}" style="" id="number_of_section_container">
			
											<label for="defaultFormControlInput" class="form-label">Number of Section</label>
												<select class="form-control js-example-basic-single" name="number_of_section" style="width: 100%;">
													<option >Select No Section</option>
													@for ($i = 2; $i <= 12; $i++)
													<option value="{{$i}}" {{$number_of_section == $i ? 'selected' : ''}}>{{$i}}</option>
													@endfor
												</select>
										</div>
									</div>
									

						
									
							
								
							</div>
				      
				    </div>
				  </div>
				</div>


				<div class="col-md-6 col-xl-6">
					
					<div class="form-group mb-3">

						<label for="exampleInputDetails">Exam Instructions</label>
						<textarea id="editor20" name="description" rows="2" class="form-control clear_txt editor" placeholder=" "> {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $per_info->description ) !!} </textarea>
					</div>
				</div>

			</div>
		</div>
	</div>



	<div class="card">
		<div class="card-body">

			<div class="row">

				<div id="exam_configuration"></div>


			</div>
		</div>
	</div>


</form>
		
</section>
@endsection
@section('scripts')
<script type="text/javascript">
	initCkeditor('editor20');
	getConfigurationData();
	var exam_configuration_container = $("#exam_configuration");

	$(".nav-tabs a[data-toggle=tab]").on("click", function(e) {
		if ($(this).hasClass("disabled")) {
		e.preventDefault();
		return false;
		}
	});

	$('select[name="course_id"]').on("change",function(e){
		$(this).val()?$("#exam_config_type_container").removeClass("hide"):($('input[name="exam_config_type"]').prop("checked",!1),
		$('input[name="exam_config_type"]').change(),$("#exam_config_type_container").addClass("hide"))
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
			$("#number_of_section_container").removeClass('d-none');
			$('select[name="number_of_section"]').val(2).change();
		} else {
			$("#number_of_section_container").addClass('d-none');
			getConfigurationData();
		}
	})

	$('select[name="number_of_section"]').on('change', function(e) {
		getConfigurationData();
	});

	function getConfigurationData(examination_id=null) {
		
		var course = $('select[name="course"]').val();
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
	$('#exam_configuration_form').validate({
    rules: {
      name: {
        required: true,
      },
      number_of_set: {
        required: true,
      },
      number_of_suffle_set: {
        required: true,
      },
      exam_paper_format: {
        required: true,
      },
      total_number_question: {
        required: true,
      },
      max_attempt_question: {
        required: true,
      }
    },
    messages: {
      name: {
        required: "Please enter a title",
      },
      number_of_set: {
        required: "Please enter number of set",
      },
      number_of_suffle_set: {
        required: "Please enter number of suffle set",
      },
      exam_paper_format: {
        required: "Select a paper format",
      },
      total_number_question: {
        required: "Please enter number of question",
      },
      max_attempt_question: {
        required: "Please enter number of max attempt question",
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

</script>

@endsection  
