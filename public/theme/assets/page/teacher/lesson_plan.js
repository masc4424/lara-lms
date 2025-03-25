'use strict';

$(function () {
  loadSelect2();
  initCkeditor('resource',285);
  // Add unit dynamically
  let unitIndex = $("#unit-section .unit-item").length;

  $("#add-unit").on('click', function() {
    $.get(routeUnitBox, function (data) {
      let newUnit = $(data);
      newUnit.find(".unit-bloom-taxonomy").attr("name", `unit_blooms_taxonomy_level_id[${unitIndex}][]`);
      $("#unit-section").append(newUnit);
      unitIndex++;
      $(".select2").select2();
    });
  });

  // Remove unit dynamically
  $(document).on('click', '.remove-unit', function() {
    $(this).closest('.unit-item').remove();
  });

  let actionType = '';

  $('button[type="submit"]').on('click', function() {
    actionType = $(this).val();
  });

  $('#validation-form').on('submit', function(e) {
    $('<input>').attr({
      type: 'hidden',
      name: 'action_type',
      value: actionType
    }).appendTo($(this));
  });

  $('#validation-form').validate({
    rules: {
      module_title: {
        required: true,
      },
      learning_outcome: {
        required: true,
      },
      'unit_title[]': {
        required: true,
      },
      'unit_learning_outcome[]': {
        required: true,
      },
    },
    messages: {
      module_title: {
        required: "Please enter module title",
      },
      learning_outcome: {
          required: "Please enter learning outcome",
      },
      'unit_title[]': {
        required: "Please enter unit title",
      },
      'unit_learning_outcome[]': {
        required: "Please enter unit learning outcome",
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