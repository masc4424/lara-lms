'use strict';
window.onload = (function () {  

  var dt_ajax_table = '.datatables-ajax';
  
  if ($(dt_ajax_table).length>0) {
   var ajaxUrl = $('.card-datatable').data('ajax-url'),
        page    = $('.card-datatable').data('page'),
        emptyTitle = $('.card-datatable').data('empty-title');

        var createUrl = $('.card-datatable').data('url');

        var emptyTableHtml  = '<div class="card-body">';
        emptyTableHtml += (emptyTitle) ? '<h5 class="card-title">'+emptyTitle+'</h5>' : '';
        emptyTableHtml += `<a href="${createUrl}" class="btn btn-primary">Add a New Course</a>`;
        emptyTableHtml += '</div>';

    var config = {
      url: ajaxUrl,
      language: {
         emptyTable: emptyTableHtml,
         searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      searching: false,
      columns: [
        {data: 'mst_courses_id', name: 'mst_courses_id', width: '5%', searchable: false, orderable: false},
        {data: 'course_name', name: 'course_name', width: '20%'},
        {data: 'type', name: 'type', width: '20%'},
        {data: 'course_type_name', name: 'course_type_name', width: '20%'},
        {data: 'semester', name: 'semester', width: '10%'},
      ],
      columnDefs: [
        {
          targets: 0,
          render: function (data, type, full, meta) {
            // return '<input type="checkbox" class="dt-checkboxes form-check-input checkbox" name="mst_courses_id[]" value="'+full.mst_courses_id+'">';
            return '<input type="checkbox" class="dt-checkboxes form-check-input checkbox" ' + 'name="mst_courses_id[]" ' + 'value="'+full.mst_courses_id+'" ' + 'data-coursetitle="'+full.course_name+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input all_check">'
          }
        },
        {
            targets: 2,
            render: function (data, type, row) {
               if (data === 'y') {
                  return 'Elective';
               } else if (data === 'n') {
                  return 'Core';
               } else {
                  return '-';
               }
            }
         },

        {
         targets: 4,
         render: function (data, type, row) {
            return data ? data : '-';
         }
         },
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
    $(document).on('click', '#search', function() {
      config.data = {
        course_name: $('#course_name').val(),
        code : $('#code').val(),
        datatable:true
      };
      loadDT(dt_ajax_table, config);
    });
  } 
  
   $(document).on('change', '.all_check', function () {
      var isChecked = $(this).prop('checked');
      $('.form-check-input.checkbox').prop('checked', isChecked).trigger('change');
   });

  $("input:checkbox").on('change', function () {
    // updateAllCheckState();
  });

  $(document).on('change', '.form-select', function () {
    var row = $(this).closest('tr');
    var checkbox = row.find('.form-check-input.checkbox');
    if ($(this).val() != '') {
        checkbox.prop('checked', true);
    } else {
        checkbox.prop('checked', false);
    }
  });

  // Handle unselect event for select2 dropdowns
  $(".form-select").on('select2:unselect', function () {
    var row = $(this).closest('tr');
    var checkbox = row.find('.form-check-input.checkbox');
    checkbox.prop('checked', false);
    // updateAllCheckState();
  });

   $('#submitbutton').prop('disabled', true);

   function toggleAssignButton() {
   var anyChecked = $('.form-check-input.checkbox:checked').length > 0;
   $('#submitbutton').prop('disabled', !anyChecked);
   }

   $(document).on('change', '.form-check-input.checkbox', function () {
   toggleAssignButton();
   });

   $(document).on('change', '.form-select', function () {
   toggleAssignButton();
   });

   $(document).on('change', '.all_check', function () {
   var isChecked = $(this).prop('checked');
   $('.form-check-input.checkbox').prop('checked', isChecked).trigger('change');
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
      var row = checkbox.closest('tr');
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
