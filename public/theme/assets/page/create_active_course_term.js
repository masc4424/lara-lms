'use strict';

//Datatable
$(function () {



  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){

      return true;
    }
  });



// Function to handle the check/uncheck of the main checkbox
$('.content-checkbox').on('change', function() {
    var isChecked = $(this).is(':checked');
    var accordionBody = $(this).closest('.accordion-item').find('.accordion-body');

    // Check or uncheck all checkboxes within the accordion body
    accordionBody.find('input[type="checkbox"]:not(:disabled)').prop('checked', isChecked);
});

// Function to handle the change of checkboxes within the accordion body
$('.accordion-body input[type="checkbox"]').on('change', function() {
    var accordionBody = $(this).closest('.accordion-body');
    var allChecked = true;
    
    // Check if all checkboxes within the accordion body are checked
    accordionBody.find('input[type="checkbox"]').each(function() {
        if (!$(this).is(':checked')) {
            allChecked = false;
            return false; // Exit the each loop
        }
    });

    // Set the state of the main checkbox
    accordionBody.closest('.accordion-item').find('.content-checkbox').prop('checked', allChecked);
});




  



});

loadSelect2();