'use strict';

$(function () {
  $(document).on('click', '.side_modal_open', function() {
    var ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url: ajaxFormUrl,
      dataType: "json",
      beforeSend: function() {
        $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
      },
      success: function(data) {
        if (data.error) {
          toastr.error(data.error);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
        } else {
          $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
        }
      },
      error: function() {
        toastr.error("Something went wrong while loading data!");
      }
    });
  });

  $(document).on('submit', '#applyRoutineForm', function(e) {
    e.preventDefault();

    $.ajax({
      url: $(this).attr('action'),
      type: 'POST',
      data: $(this).serialize(),
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      success: function(response) {
        if (response.success) {
          toastr.success(response.message || 'Lesson plan units added successfully!');
          $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
        } else {
          toastr.error(response.message || 'Something went wrong while saving.');
        }
      },
      error: function(xhr) {
        toastr.error('Error saving data.');
      }
    });
  });
});
