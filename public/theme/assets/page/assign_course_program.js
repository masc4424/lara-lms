'use strict';
$(function () {  
   loadSelect2();    
   
   $(".all_check").on('change', function () {
      $("input:checkbox").prop('checked', $(this).prop("checked"));
   });

   $("input:checkbox").on('change', function () {
      updateAllCheckState();
   });

   $(".form-select").on('change', function () {
      var row = $(this).closest('.list-group-item');
      var checkbox = row.find('.form-check-input.checkbox');
      
      if ($(this).val() !== '') {
         checkbox.prop('checked', true);
      } else {
         checkbox.prop('checked', false);
      }
      updateAllCheckState();
   });

   // Handle unselect event for select2 dropdowns
   $(".form-select").on('select2:unselect', function () {
      var row = $(this).closest('.list-group-item');
      var checkbox = row.find('.form-check-input.checkbox');
      checkbox.prop('checked', false);
      updateAllCheckState();
   });
});

function validateDropdownsBeforeSubmit(event) {
   // Prevent default form submission
   event.preventDefault();

   // Get all checkboxes
   var checkboxes = document.querySelectorAll('.form-check-input.checkbox');

   // Flag to track validation status
   var isValidCheckbox = false;

   // Flag to track validation status for dropdowns
   var isValidDropdown = true;

   // String to store error messages
   var errorMessage = "";

   // Counter for numbering error messages
   var errorCounter = 1;

   // Iterate through each checkbox
   checkboxes.forEach(function (checkbox) {
      // Find the parent row of the checkbox
      var row = checkbox.closest('.list-group-item');
      var courseTitle = checkbox.getAttribute('data-coursetitle');

      // Find the dropdown within the row
      var dropdown = row.querySelector('.form-select');

      // Check if the checkbox is checked
      if (checkbox.checked) {
         isValidCheckbox = true; // At least one checkbox is checked

         // Validate the dropdown value
         if (dropdown.value === '') {
            isValidDropdown = false; // Mark dropdown validation as failed
            errorMessage += '<li class="text-start h6">' + errorCounter + ". Please select a semester for the course " + courseTitle + "</li>";
            errorCounter++;
         }
      }
   });

   // Check if at least one checkbox is checked
   if (!isValidCheckbox) {
      Swal.fire({
         title: 'Warning',
         html: 'Please select at least one course.',
         icon: 'warning',
         allowOutsideClick: false,
         customClass: {
            confirmButton: 'btn btn-primary'
         },
         buttonsStyling: false
      }).then(function (result) {
         if (result.value) {
            $("#submitbutton").prop("disabled", false);
         }
      })
      return;
   }

   // If dropdown validation failed, stop form submission
   if (!isValidDropdown) {
      Swal.fire({
         title: 'Warning',
         html: '<ul class="list-unstyled">' + errorMessage + '</ul>',
         icon: 'warning',
         allowOutsideClick: false,
         customClass: {
            confirmButton: 'btn btn-primary'
         },
         buttonsStyling: false
      }).then(function (result) {
         if (result.value) {
            $("#submitbutton").prop("disabled", false);
         }
      })
      return;
   }

   // Allow form submission
   event.target.submit();
}

function updateAllCheckState() {
   var e = document.getElementById('all_check');
   e.indeterminate = false;
   var parent = document.getElementById('courseCheck');
   var checkboxList = parent.querySelectorAll('[type="checkbox"]');
   var checkboxCheckedList = parent.querySelectorAll('[type="checkbox"]:checked');

   if (checkboxCheckedList.length == 0) {
      e.checked = false;
   } else if (checkboxCheckedList.length < checkboxList.length) {
      e.indeterminate = true;
   } else {
      e.checked = true;
   }
}
