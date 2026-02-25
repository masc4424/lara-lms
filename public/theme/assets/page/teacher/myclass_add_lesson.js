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
        $('.side_modal[data-id="common_sideModal"] .side_modal_body').html('');
      },
      success: function(data) {
        if (data.success && data.message && !data.html) {
          toastr.success(data.message);

          if (data.redirect) {
            setTimeout(function() {
              window.location.href = data.redirect;
            }, 800);
          }
        } else if (data.html) {
          $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
        } else if (data.error) {
          toastr.error(data.error);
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

          if (response.redirect) {
            setTimeout(function() {
              window.location.href = response.redirect;
            }, 800);
          }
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