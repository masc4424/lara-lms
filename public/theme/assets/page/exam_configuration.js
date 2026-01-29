'use strict';

var exam_configuration_container = $("#exam_configuration");
$(function () {
  loadSelect2();
	loadDateTimePicker();
	loadDateTimePickerDisablePreviousDay();
	initCkeditor('instruction',285);
	getConfigurationData();
	// Add this function to validate marks calculation
	function validateMarksCalculation() {
		var isValid = true;
		var errorMessages = [];

		// Get total marks value
		var totalMarks = parseFloat($('input[name="total_marks"]').val()) || 0;
		var totalCalculatedMarks = 0;
		var sectionDetails = [];
		var hasAnySameMarksEnabled = false; // Track if any section has same marks enabled

		// Use max-attempt-question for calculation
		$('.max-attempt-question').each(function () {
			var index = $(this).attr('data-index');
			var maxAttempt = parseFloat($(this).val()) || 0;

			// Get total_number_question (display purpose only)
			var totalQuestion = 0;
			if (index !== undefined) {
				totalQuestion = parseFloat($('input[name="total_number_question[' + index + ']"]').val()) || 0;
			}

			// Handle different naming patterns for have_same_marks
			var haveSameMarks;
			if (index !== undefined) {
				haveSameMarks = $('input[name="have_same_marks[' + index + ']"]:checked').val();
			} else {
				var sectionContainer = $(this).closest('.card-body');
				haveSameMarks = sectionContainer.find('input[name^="have_same_marks"]:checked').val();

				var nameAttr = $(this).attr('name');
				if (nameAttr) {
					var match = nameAttr.match(/\[(\d+)\]/);
					if (match) {
						index = match[1];
					}
				}
			}

			if (haveSameMarks === 'on') {
				hasAnySameMarksEnabled = true; // Mark that at least one section has same marks enabled
				
				var marksPerQuestion;
				if (index !== undefined) {
					marksPerQuestion = parseFloat($('input[name="question_marks[' + index + ']"]').val()) || 0;
				} else {
					var sectionContainer = $(this).closest('.card-body');
					marksPerQuestion = parseFloat(sectionContainer.find('input[name^="question_marks"]').val()) || 0;
				}

				var calculatedMarks = maxAttempt * marksPerQuestion;
				totalCalculatedMarks += calculatedMarks;

				var sectionName = index !== undefined ? 'Section ' + (parseInt(index) + 1) : 'Section';
				sectionDetails.push({
					name: sectionName,
					questions: maxAttempt,
					totalQuestion: totalQuestion,
					marksPerQuestion: marksPerQuestion,
					totalMarks: calculatedMarks,
					index: index
				});
			}
		});

		// Extra validation to avoid duplicates
		$('input[name^="max_attempt_question"]').each(function () {
			var nameAttr = $(this).attr('name');
			var match = nameAttr.match(/\[(\d+)\]/);
			if (match) {
				var index = match[1];
				var maxAttempt = parseFloat($(this).val()) || 0;
				var totalQuestion = parseFloat($('input[name="total_number_question[' + index + ']"]').val()) || 0;
				var haveSameMarks = $('input[name="have_same_marks[' + index + ']"]:checked').val();

				if (haveSameMarks === 'on') {
					hasAnySameMarksEnabled = true; // Mark that at least one section has same marks enabled
					
					var marksPerQuestion = parseFloat($('input[name="question_marks[' + index + ']"]').val()) || 0;
					var calculatedMarks = maxAttempt * marksPerQuestion;

					var sectionName = 'Section ' + (parseInt(index) + 1);
					var alreadyProcessed = sectionDetails.some(function (section) {
						return section.name === sectionName;
					});

					if (!alreadyProcessed) {
						totalCalculatedMarks += calculatedMarks;
						sectionDetails.push({
							name: sectionName,
							questions: maxAttempt,
							totalQuestion: totalQuestion,
							marksPerQuestion: marksPerQuestion,
							totalMarks: calculatedMarks,
							index: index
						});
					}
				}
			}
		});

		// Only validate marks calculation if at least one section has "Same Marks" enabled
		if (hasAnySameMarksEnabled && totalCalculatedMarks !== totalMarks) {
			isValid = false;

			var detailsHtml = '<strong>Total calculated marks (' + totalCalculatedMarks + ') must equal exam total marks (' + totalMarks + ')</strong><br><br>';
			detailsHtml += '<strong>Section breakdown:</strong><ul style="text-align: left; margin: 10px 0;">';

			sectionDetails.forEach(function (section) {
				detailsHtml += '<li>' + section.name + ': ' + section.questions + ' questions × ' + section.marksPerQuestion + ' marks = ' + section.totalMarks + ' marks'
					+ ' (Total: ' + section.totalQuestion + ', Max Attempts: ' + section.questions + ')</li>';

				if (section.index !== undefined) {
					$('input[name="question_marks[' + section.index + ']"]').addClass('is-invalid');
				}
			});

			detailsHtml += '</ul>';
			
			if (totalCalculatedMarks > totalMarks) {
				detailsHtml += '<strong>Total: ' + totalCalculatedMarks + ' marks (Exceeds by ' + (totalCalculatedMarks - totalMarks) + ' marks)</strong>';
			} else {
				detailsHtml += '<strong>Total: ' + totalCalculatedMarks + ' marks (Short by ' + (totalMarks - totalCalculatedMarks) + ' marks)</strong>';
			}

			errorMessages.push(detailsHtml);
		} else {
			// Remove invalid class from all question marks fields if validation passes or is skipped
			sectionDetails.forEach(function (section) {
				if (section.index !== undefined) {
					$('input[name="question_marks[' + section.index + ']"]').removeClass('is-invalid');
				}
			});
		}

		if (!isValid) {
			Swal.fire({
				title: 'Marks Calculation Error',
				html: errorMessages.join('<br>'),
				icon: 'error',
				customClass: {
					confirmButton: 'btn btn-primary'
				},
				buttonsStyling: false,
				width: '600px'
			}).then(function () {
				$('button[type="submit"]').prop('disabled', false);
			});
		}

		return isValid;
	}
	// validation
  $.validator.setDefaults({
    submitHandler: function(form){
			// Validate marks calculation before proceeding
			if (!validateMarksCalculation()) {
				return false; // Prevent form submission
			}			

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
      },
			total_marks: {
					required: true,
					min: 1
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
      },
			total_marks: {
					required: "Please enter total marks",
					min: "Total marks must be at least 1"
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
    },
		submitHandler: function(form) {
			// Validate marks calculation before proceeding
			if (!validateMarksCalculation()) {
					return false; // Prevent form submission
			}
			
			// If validation passes, show confirmation dialog
			Swal.fire({
					title: 'Are you sure?',
					text: "After this step, you won't be able to change the configuration. Make sure everything looks good before you continue.",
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
					if(result.isConfirmed) {
							// Proceed with form submission
							for(var instanceName in CKEDITOR.instances) {
									CKEDITOR.instances[instanceName].updateElement();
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
															html: ajaxError(response.errors),
															icon: 'warning',
															customClass: {
																	confirmButton: 'btn btn-primary'
															},
															buttonsStyling: false
													});
											} else {
													Swal.fire({
															title: response.success,
															text: response.success_details,
															icon: 'success',
															customClass: {
																	confirmButton: 'btn btn-primary'
															},
															buttonsStyling: false
													}).then(function (result) {
															if (result.value) {
																	window.location.href = response.redirect_url;
															}
													});
											}
									},
									complete: function() {
											$(form).find('button[type="submit"]').prop('disabled', false);
									},
									error: function(XMLHttpRequest, textStatus, errorThrown) {
											toastr.error("Something went wrong! Please try again");
											$(form).find('button[type="submit"]').prop('disabled', false);
									}
							});
					} else {
							$('.float-end').prop('disabled', false);
					}
			});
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
		// function toggleDuration() {
		// 	var is_fixed_end_time = $("input[name='is_fixed_end_time']:checked").val();

		// 	if (is_fixed_end_time === "on") {
		// 		$("#duration").prop("disabled", false).prop("required", true);
		// 	} else {
		// 		$("#duration").prop("disabled", true).prop("required", false);
		// 	}
		// }

		// toggleDuration();

		// $('input[name="is_fixed_end_time"]').on('change', toggleDuration);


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