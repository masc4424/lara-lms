'use strict';

//Datatable
$(function () {
  loadSelect2();
  loadDatePicker();
  loadTimePicker();
});

$(document).ready(function() {
  $('#panelForm').on('submit', function(e) {
    e.preventDefault();
    let form = $(this);

    $.ajax({
      type: 'POST',
      url: form.attr('action'),
      data: form.serialize(),
      success: function(response) {
        if(response.redirect_url) {
          window.location.href = response.redirect_url;
        } else {
          alert('An error occurred. Please try again.');
        }
      },
      error: function(xhr) {
        if (xhr.responseJSON && xhr.responseJSON.errors) {
          let errors = xhr.responseJSON.errors;
          alert('There were errors in your submission: ' + Object.values(errors).join(', '));
        } else {
          alert('An unexpected error occurred. Please try again later.');
        }
      }
    });
  });
});
