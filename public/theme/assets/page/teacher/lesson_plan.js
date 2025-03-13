'use strict';

//Datatable
$(function () {
  loadSelect2();
  initCkeditor('resource',285);
  // Add unit dynamically
  $('#add-unit').on('click', function() {
      $.ajax({
          url: routeUnitBox,
          success: function(response) {
              $('#unit-section').append(response);
          },
          error: function() {
              alert("Error loading unit box.");
          }
      });
  });

  // Remove unit dynamically
  $(document).on('click', '.remove-unit', function() {
      $(this).closest('.unit-item').remove();
  });

});