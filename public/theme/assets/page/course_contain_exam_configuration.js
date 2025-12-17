'use strict';

var exam_configuration_container = $("#exam_configuration");
$(function () {
  loadSelect2();
	loadDateTimePicker();
	loadDateTimePickerDisablePreviousDay();
	initCkeditor('instruction',285);
	getConfigurationData();
	loadDatePicker();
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
			// when call is sucessfull
		},
		error: function (err) {
		// check the err for error details
		}
	}); // ajax call closing
}

$.validator.addMethod("marksCalculation", function(value, element) {
	var haveSameMarks = $('input[name="have_same_marks[0]"]:checked').val();
	
	if (haveSameMarks === 'on') {
		var totalQuestions = parseInt($('input[name="total_number_question[0]"]').val()) || 0;
		var questionMarks = parseInt($('input[name="question_marks[0]"]').val()) || 0;
		var totalMarks = parseInt($('input[name="total_marks"]').val()) || 0;
		
		var calculatedMarks = questionMarks * totalQuestions;
		return calculatedMarks === totalMarks;
	}
	
	return true;
}, "The calculation doesn't match: (Marks per question × Total questions) must equal Total marks");

$('#exam_configuration_form').validate({
	rules: {
		total_marks: {
			required: true,
			marksCalculation: true
		},
		'duration[0]': {
			required: true,
			number: true,
			min: 1
		},
		'total_number_question[{{$i}}]': {
			required: true,
		},
		'pass_marks[{{$i}}]': {
			required: true,
		},
		'max_attempt_question[{{$i}}]': {
			required: true,
		},
	},
	
	messages: {
		total_marks: {
			required: "Please enter Full Marks",
		},
		'duration[0]': {
			required: "Please enter the duration",
			number: "Please enter a valid number",
			min: "Duration must be at least 1"
		},
		'total_number_question[{{$i}}]': {
			required: "Please enter the total number of questions",
		},
		'pass_marks[{{$i}}]': {
			required: "Please enter the pass marks",
		},
		'max_attempt_question[{{$i}}]': {
			required: "Please enter the maximum number of attemptable questions",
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
			if (is_fixed_end_time == "off") {
				$("#duration").attr("disabled", false).attr("required", true);
			} else {
				$("#duration").attr("disabled", true).removeAttr("required");
			}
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