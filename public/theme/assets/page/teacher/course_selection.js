'use strict';

//Datatable
$(function () {
  loadSelect2();

  $('#validation-form').validate({
    rules: {
      mst_courses_id: {
        required: true,
      }
    },
    messages: {
      mst_courses_id: {
        required: "Please select a course",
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