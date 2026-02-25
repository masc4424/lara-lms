'use strict';

var exam_configuration_container = $("#exam_configuration");
$(function () {
  loadSelect2();
	loadDateTimePicker();
	loadDateTimePickerDisablePreviousDay();
	initCkeditor('instruction',285);
	getConfigurationData();
	loadDatePicker();
	validateExamForm();
});

function getConfigurationData() {
	$.ajax({
		url: route_exam_config,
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
		},
		error: function (err) {
		}
	});
}

function initConfigurationJS() 
	{
		/*Select2 JS*/
		loadSelect2();

		/*Grace Time*/
		$('input[name="have_grace_time"]').on('change', function(e) {
			var have_grace_time = $("input[name='have_grace_time']:checked").val();
			"on"==have_grace_time?$("#grace_time").attr("disabled",!1):$("#grace_time").attr("disabled",!0)
		});

		/*duration*/
		$('input[name="is_fixed_end_time"]').on('change', function(e) {
			var is_fixed_end_time = $("input[name='is_fixed_end_time']:checked").val();
			"off"==is_fixed_end_time?$("#duration").attr("disabled",!1):$("#duration").attr("disabled",!0)
		});

		/*Same Marks*/
		$('.have-same-marks').find('input[type="radio"]').on("change",function(){
			"off"==$(this).val()?$(this).parents(".same-marks-container").find(".question-marks").val("").attr("disabled",!0):$(this).parents(".same-marks-container").find(".question-marks").attr("disabled",!1)
		});

		/*Negative Marks*/
		$('.have-negative-marks').find('input[type="radio"]').on("change",function(){
			"off"==$(this).val()?$(this).parents(".negative-marks-container").find(".negative-marks").val("").attr("disabled",!0):$(this).parents(".negative-marks-container").find(".negative-marks").attr("disabled",!1)
		});

		/*Partial Marks*/
			$('.have-partial-marks').find('input[type="radio"]').on("change",function(){
			"off"==$(this).val()?$(this).parents(".partial-marks-container").find(".partial-marks").val("").attr("disabled",!0):$(this).parents(".partial-marks-container").find(".partial-marks").attr("disabled",!1)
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
		location.href = url;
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

// NEW: Add custom validation method for marks calculation (without auto-popup)
$.validator.addMethod("marksCalculation", function(value, element) {
	var haveSameMarks = $('input[name="have_same_marks[0]"]:checked').val();
	
	// Only validate if "Same Marks for all Questions" is set to "Yes"
	if (haveSameMarks === 'on') {
		var totalQuestions = parseInt($('input[name="total_number_question[0]"]').val()) || 0;
		var questionMarks = parseInt($('input[name="question_marks[0]"]').val()) || 0;
		var totalMarks = parseInt($('input[name="total_marks"]').val()) || 0;
		
		// Check if the calculation matches
		var calculatedMarks = questionMarks * totalQuestions;
		return calculatedMarks === totalMarks;
	}
	
	return true; // If "No" is selected, skip this validation
}, "The calculation doesn't match: (Marks per question × Total questions) must equal Total marks");

$('#exam_configuration_form').validate({
	rules: {
		total_number_question:{
			required: true
		},
		pass_marks:{
			required: true
		},
		total_marks:{
			required: true,
			marksCalculation: true // Add custom validation
		},
		name: {
			required: true
		},
		publish_date: {
			required: true
		},
		end_date: {
			required: true
		},
		'question_marks[0]': {
			required: function() {
				return $('input[name="have_same_marks[0]"]:checked').val() === 'on';
			}
		}
	},
	messages: {
		total_number_question:{
			required: "Please Enter total Questions"
		},
		pass_marks:{
			required: "Please Enter Pass Marks"
		},
		total_marks:{
			required: "Please Enter Total Marks"
		},
		name:{
			required: "Please give Title"
		},
		publish_date: {
			required: "Please Enter Start Date",
		},
		end_date: {
			required : "Please Enter End Date"
		},
		'question_marks[0]': {
			required: "Please enter marks per question"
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

// NEW: Real-time validation trigger when values change
$('input[name="total_marks"], input[name="question_marks[0]"], input[name="total_number_question[0]"]').on('blur', function() {
	var haveSameMarks = $('input[name="have_same_marks[0]"]:checked').val();
	if (haveSameMarks === 'on') {
		// Silently validate without showing popup
		$('input[name="total_marks"]').valid();
	}
});

// NEW: Show SweetAlert only when "Proceed to add questions" button is clicked
$(document).on('click', 'button[data-bs-target="#pricingModal"]', function(e) {
	var haveSameMarks = $('input[name="have_same_marks[0]"]:checked').val();
	
	// Only check if "Same Marks for all Questions" is "Yes"
	if (haveSameMarks === 'on') {
		var totalQuestions = parseInt($('input[name="total_number_question[0]"]').val()) || 0;
		var questionMarks = parseInt($('input[name="question_marks[0]"]').val()) || 0;
		var totalMarks = parseInt($('input[name="total_marks"]').val()) || 0;
		
		if (totalQuestions > 0 && questionMarks > 0 && totalMarks > 0) {
			var calculatedMarks = questionMarks * totalQuestions;
			
			if (calculatedMarks !== totalMarks) {
				// Prevent the modal from opening
				e.preventDefault();
				e.stopPropagation();
				
				// Show SweetAlert with calculation error
				Swal.fire({
					icon: 'error',
					title: 'Calculation Error!',
					html: `<div class="text-start small">
						<p class="mb-2 fw-bold">The marks calculation doesn't match:</p>
						<p class="mb-1">Marks per Question: <strong>${questionMarks}</strong></p>
						<p class="mb-1">Total Questions: <strong>${totalQuestions}</strong></p>
						<p class="mb-1">Calculated Total: <strong>${calculatedMarks}</strong></p>
						<p class="mb-1">Expected Total Marks: <strong>${totalMarks}</strong></p>
						<hr class="my-2">
						<p class="text-danger mb-2 fw-bold">${questionMarks} × ${totalQuestions} = ${calculatedMarks}</p>
						<p class="mb-1">But Total Marks is set to <strong>${totalMarks}</strong></p>
						<p class="text-info mt-3 small">Please correct the values before proceeding.</p>
					</div>`,
					confirmButtonText: 'OK, I will fix it'
				});
				
				return false;
			}
		}
	}
});

// NEW: Trigger validation when radio button changes
$('input[name="have_same_marks[0]"]').on('change', function() {
	if ($(this).val() === 'on') {
		// Enable the field
		$(this).parents(".same-marks-container").find(".question-marks").attr("disabled", false);
	} else {
		// Disable the field and clear value
		$(this).parents(".same-marks-container").find(".question-marks").val("").attr("disabled", true);
		
		// Clear any existing error
		$('input[name="total_marks"]').removeClass('is-invalid');
		$('input[name="total_marks"]').closest('.form-group').find('.invalid-feedback').remove();
	}
});