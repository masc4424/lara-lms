//Datatable
window.onload = (function () {
  loadSelect2();
  $('#wizard-validation-form').validate({
    rules: {
      term_id: {
        required: true,
      },
    },
    messages: {
        term_id: {
          required: "Please choose term",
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