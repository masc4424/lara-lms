'use strict';

$(function () {
  loadSelect2();
  initCkeditor('resource',285);
   $(".unit-description").each(function () {
    let editorId = $(this).attr("id");
    if (editorId) {
      initCkeditor(editorId, 285);
    }
  });
  // Add unit dynamically
  let unitIndex = $("#unit-section .unit-item").length;

  $("#add-unit").on('click', function() {
    $.get(routeUnitBox, function (data) {
      let newUnit = $(data);
      newUnit.find(".unit-bloom-taxonomy").attr("name", `unit_blooms_taxonomy_level_id[${unitIndex}][]`);
      newUnit.find(".unit-description")
             .attr("id", "description_" + unitIndex);
      $("#unit-section").append(newUnit);
      newUnit.find(".unit-description").each(function () {
        let editorId = $(this).attr("id");
        if (editorId) {
          initCkeditor(editorId, 285);
        }
      });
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
  let isBloomsRequired = "{{ $is_blooms_required }}";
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
      ...(isBloomsRequired === 'y' ? {
      'blooms_taxonomy_level_id[]': { required: true },
      'unit_blooms_taxonomy_level_id[0][]': { required: true }
    } : {})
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
       ...(isBloomsRequired === 'y' ? {
      'blooms_taxonomy_level_id[]': { required: "Please select at least one Blooms taxonomy" },
      'unit_blooms_taxonomy_level_id[0][]': { required: "Please select at least one Unit Blooms taxonomy" }
    } : {})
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

  $(document).on('click', '.form-open-co-desc', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action'),
        mst_courses_id = $('#mst_courses_id').val(),
        lesson_plan_id = $('#lesson_plan_id').val();
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url: ajaxFormUrl,
      data: {
        mst_courses_id: mst_courses_id,
        lesson_plan_id: lesson_plan_id
      },
      dataType: "json",
      beforeSend: function() { 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true).hide();
        $('.modal[data-id="commonModal"] .modal-footer button[type="button"]').prop('disabled', true).hide();
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success: function(data) {
        if (data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action', data.action);
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
          loadDatePicker();
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
        $('.modal[data-id="commonModal"]').modal('hide');
      }
    });   
});
});