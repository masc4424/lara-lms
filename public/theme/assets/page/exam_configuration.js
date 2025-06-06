'use strict';

var exam_configuration_container = $("#exam_configuration");
$(function () {
  loadSelect2();
	loadDateTimePicker();
	loadDateTimePickerDisablePreviousDay();
	initCkeditor('instruction',285);
	getConfigurationData();
	// validation
  $.validator.setDefaults({
    submitHandler: function(form){
			

      Swal.fire({
			  title: 'Are you sure?',
			  text: "After this step, you won’t be able to change the configuration. Make sure everything looks good before you continue.",
			  icon: 'question',
			  showCancelButton: true,
			  confirmButtonText: 'Yes, proceed',
			  cancelButtonText: 'Cancel',
			  customClass: {
			    confirmButton: 'btn btn-primary',
			    cancelButton: 'btn btn-secondary'
			  },
			  buttonsStyling: false
			}).then(function(result) {
				if(result.isConfirmed)
				{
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
				            Swal.fire({
				              title: response.success,
				              text:  response.success_details,
				              icon: 'success',
				              customClass: {
				                confirmButton: 'btn btn-primary'
				              },
				              buttonsStyling: false
				            }).then(function (result) {
				      				if (result.value) {
				      					window.location.href=response.redirect_url;
				      				}
				      			});
				          }
				        },
				        complete: function() {
				            $(form).find('button[type="submit"]').prop('disabled',false);
				        },
				        error: function(XMLHttpRequest, textStatus, errorThrown) {
				          toastr.error("Something went wrong! Please try again");
				          $(form).find('button[type="submit"]').prop('disabled',false);
				        }
				      });

				}
				else
				{
					$('.float-end').prop('disabled', false);					
				}
			});


    }
  });
  $('#validation-form').validate({
    rules: {
      title: {
        required: true,
      },
      course_code: {
        required: true,
      },
      academic_group_id: {
        required: true,
      },
      academic_struct_id: {
        required: true,
      },
      course_template_header_id: {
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
});

function getConfigurationData() {
	$.ajax({
		url: route_exam_config,
		method: 'POST',
		data: $("#validation-form").serialize(),
		dataType:'json',
		success: function (result) {
			if(result.success == true)
			{
				exam_configuration_container.html(result.html);
				initConfigurationJS();
				offlinehideShow();
			}
			else
			{
				exam_configuration_container.html('');
			}
			// when call is sucessfull
		},
		error: function (err) {
		// check the err for error details
		},
		complete:function(){
			loadTooltip();
		}
	}); // ajax call closing
}

function initConfigurationJS() 
	{
		/*Select2 JS*/
		loadSelect2();
		$(".text-editor").each(function() {
			var editorID = $(this).attr('id');
			initCkeditor(editorID);
		})
		/*Grace Time*/
		$('input[name="have_grace_time"]').on('change', function(e) {
			var have_grace_time = $("input[name='have_grace_time']:checked").val();
			"on"==have_grace_time?$("#grace_time").attr("disabled",!1).attr("required",!0):$("#grace_time").attr("disabled",!0).val("").attr("required",!1)
		});

		/*duration*/
		$('input[name="is_fixed_end_time"]').on('change', function(e) {
			var is_fixed_end_time = $("input[name='is_fixed_end_time']:checked").val();
			"off"==is_fixed_end_time?$("#duration").attr("disabled",!1).attr("required",!0):$("#duration").attr("disabled",!0).val("").attr("required",!1)
		});

		/*endtimealert_duration*/
		$('input[name="is_end_time_alert"]').on('change', function(e) {
			var is_end_time_alert = $("input[name='is_end_time_alert']:checked").val();
			"on"==is_end_time_alert?$("#endtimealert_duration").attr("disabled",!1).attr("required",!0):$("#endtimealert_duration").attr("disabled",!0).val("").attr("required",!1)
		});

		/*Same Marks*/
		$('.have-same-marks').find('input[type="radio"]').on("change",function(){
			"off"==$(this).val()?$(this).parents(".same-marks-container").find(".question-marks").val("").attr("disabled",!0).attr("required",!1):$(this).parents(".same-marks-container").find(".question-marks").attr("disabled",!1).attr("required",!0)
		});

		/*Negative Marks*/
		$('.have-negative-marks').find('input[type="radio"]').on("change",function(){
			"off"==$(this).val()?$(this).parents(".negative-marks-container").find(".negative-marks").val("").attr("disabled",!0).attr("required",!1):$(this).parents(".negative-marks-container").find(".negative-marks").attr("disabled",!1).attr("required",!0)
		});

		$('.have-negative-marks').find('input[type="radio"]').on("change",function(){
			"off"==$(this).val()?$(this).parents(".negative-marks-container").find(".negative-marks").val("").attr("disabled",!0).attr("required",!1):$(this).parents(".negative-marks-container").find(".negative-marks").attr("disabled",!1).attr("required",!0)

		});

		$(".negative-marks").on('keyup', function(e){
			var negative_val = $(this);
			var negative_mark = negative_val.val();
			if(negative_mark < 1 || negative_mark > 100){
				toastr.error("Enter 0-100 as percentage of marks per question.");
				negative_val.val("");
			}
		});

		/*Partial Marks*/
		// 	$('.have-partial-marks').find('input[type="radio"]').on("change",function(){
		// 	"off"==$(this).val()?$(this).parents(".partial-marks-container").find(".partial-marks").val("").attr("disabled",!0).attr("required",!1):$(this).parents(".partial-marks-container").find(".partial-marks").attr("disabled",!1).attr("required",!0)
		// });

		$('.have-partial-marks').find('input[type="radio"]').on("change", function () {
			var isPartialMarks = $(this).val();
			var selectDropdown = $(this).parents(".partial-marks-container").find(".partial-marks");
	
			if (isPartialMarks === "on") {
					selectDropdown.attr("disabled", false).attr("required", true);
			} else {
					selectDropdown.attr("disabled", true).val("").attr("required", false);
			}
		});
	

		$(".total-number-question").on("keyup", function() {
			var total_number_question = $(this).val();
			var index = $(this).attr('data-index');
			$("#max_attempt_question"+index).val(total_number_question);			
		})
	}

$('input[name="exam_config_type"]').on('change', function(e) {
	$('select[name="exam_template_type"]').val('').change();
	$('select[name="template_name"]').val('').change();
	var exam_config_type = $("input[name='exam_config_type']:checked").val();
	if(exam_config_type == 'M') {
		$("#exam_template_type_container").removeClass('d-none');
		$("#exam_schedule_type_container").removeClass('d-none');
		$("#from_template").addClass("d-none");
	} else {
		$("#exam_template_type_container").addClass('d-none');
		$("#exam_schedule_type_container").addClass('d-none');
		$("#from_template").removeClass("d-none");
	}
})

$('input[name="is_graded_exam"]').on('change', function(e) {
	
	var is_graded_exam = $("input[name='is_graded_exam']:checked").val();
	if(is_graded_exam == 'n') {
		$("#integrated_course").addClass("d-none");
		$('select[name="integrated_course_id"]').val('').change();
	} else {
		$("#integrated_course").removeClass("d-none");
	}
})

$('#select_template').on('change',function(){
	var select_template = $('#select_template').val();
	var examination_name_id = $('#examination_name_id').val();
	var is_edit = 0;
	if(select_template)
	{
		var select_template = $('#select_template').val(),
		examination_name_id = $('#examination_name_id').val(),
		url = route_template;
		if(select_template != '')
		url += "&select_template="+select_template;
		if(examination_name_id != '')
		url += "&examination_name_id="+examination_name_id;
		url += "&is_edit="+is_edit;
		//console.log(url);
		location.href = url;
	}
})

// $('select[name="examination_name_id"]').on("change",function(e){
// 	$(this).val()?$("#exam_config_type_container").removeClass("d-none"):($('input[name="exam_config_type"]').prop("checked",!1),
// 	$('input[name="exam_config_type"]').change(),$("#exam_config_type_container").addClass("d-none"))
// });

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


$('#schedule_type').on('change',function(){
	getConfigurationData();
})

$('#result_publish_type').on('change',function(){
	var result_publish_type = $('#result_publish_type').val();
	if(result_publish_type == 'pd')
	{
		$("#publish_time").removeClass('d-none');
		$('#publish_time_val').attr('required',true)
	}
	else
	{
		$("#publish_time").addClass('d-none');
		$('#publish_time_val').val('');
		$('#publish_time_val').attr('required',false);
	}
});

$('select[name="number_of_section"]').on('change', function(e) {
	getConfigurationData();
});

$('#exam_template_type').on('change',function(){
	var examtemplatetype = $(this).val();
	if(examtemplatetype == 'st')
	{
		$('#schedule_type option[value="pt"]').attr("disabled", true);
		$('#schedule_type option[value="nt"]').attr("disabled", true);
		$('#schedule_type').val('npt').change();
	}
	else
	{
		$('#schedule_type option[value="pt"]').attr("disabled", false);
		$('#schedule_type option[value="nt"]').attr("disabled", false);
	}	
});