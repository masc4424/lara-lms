'use strict';
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');
      
  if ($(dt_ajax_table).length > 0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        { data: 'name', name: 'name' },
        { data: 'course', name: 'course' },
        { data: 'section_count', name: 'section_count' },
        { data: 'no_of_students', name: 'no_of_students' },
        { data: 'actions', name: 'actions', orderable: false, searchable: false },
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
      pageLength: 100
    };
  }
  
  function getUrlParameter(name) {
    var url = new URL(window.location.href);
    return url.searchParams.get(name) || '';
  }
  
  $(document).on('click', '#search', function() {
    $('#dataTableCard').show();
    config.data = {
      term_id: $('#term_id').val(),
      department_id: $('#department_id').val(),
      university_program_id: $('#university_program_id').val(),
      program_id: $('#program_id').val(),
      datatable: true
    };
    loadDT(dt_ajax_table, config);

    $('.form-export').removeClass('disabled');
  });
  
  $(document).ready(function () {
    // Toggle search button based on required fields
    function toggleSearchButton() {
      const termSelected = $('#term_id').val() !== '';
      const departmentSelected = $('#department_id').val() !== '';
      const universityProgramSelected = $('#university_program_id').val() !== '';
  
      if (termSelected && departmentSelected && universityProgramSelected) {
        $('#search').prop('disabled', false);
      } else {
        $('#search').prop('disabled', true);
      }
    }
  
    toggleSearchButton();
  
    $('#term_id, #department_id, #university_program_id').on('change', function () {
      toggleSearchButton();

      $('.form-export').addClass('disabled');
    });
    
    // Get URL parameters
    var urlTermId = getUrlParameter('term_id');
    var urlDepartmentId = getUrlParameter('department_id');
    var urlUniversityProgramId = getUrlParameter('university_program_id');
    var urlProgramId = getUrlParameter('program_id');
    
    // If URL parameters exist, trigger the cascade and auto-search
    if (urlTermId && urlDepartmentId && urlUniversityProgramId) {
      var autoSearchTriggered = false;
      
      // Listen for when university_program dropdown gets populated
      var universityProgramObserver = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
          if (mutation.addedNodes.length > 0) {
            // Check if options were added
            var options = $('#university_program_id option');
            if (options.length > 1 && !autoSearchTriggered) { // More than just the placeholder
              // Set the value
              $('#university_program_id').val(urlUniversityProgramId).trigger('change');
              
              // Disconnect observer
              universityProgramObserver.disconnect();
              
              // Handle program_id if exists
              if (urlProgramId) {
                var programObserver = new MutationObserver(function(mutations) {
                  mutations.forEach(function(mutation) {
                    if (mutation.addedNodes.length > 0) {
                      var programOptions = $('#program_id option');
                      if (programOptions.length > 1) {
                        $('#program_id').val(urlProgramId).trigger('change');
                        programObserver.disconnect();
                      }
                    }
                  });
                });
                
                programObserver.observe(document.getElementById('program_id'), {
                  childList: true,
                  subtree: true
                });
              }
              
              // Trigger search after values are set
              setTimeout(function() {
                if (!autoSearchTriggered) {
                  autoSearchTriggered = true;
                  $('#search').trigger('click');
                }
              }, 500);
            }
          }
        });
      });
      
      // Start observing the university_program dropdown
      universityProgramObserver.observe(document.getElementById('university_program_id'), {
        childList: true,
        subtree: true
      });
      
      // Trigger the cascade
      setTimeout(function() {
        $('#term_id').trigger('change');
        setTimeout(function() {
          $('#department_id').trigger('change');
        }, 200);
      }, 300);
    }
  });
  
  if (typeof term_id !== 'undefined' && term_id !== '') {
    $('#term_id').change();
  }
  
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);
  
  loadSelect2();
  
  $('#validation-form').validate({
    rules: {
      term_id: { required: true },
      department_id: { required: true },
      university_program_id: { required: true },
    },
    messages: {
      term_id: { required: "Please select a term" },
      department_id: { required: "Please select a department" },
      university_program_id: { required: "Please select a program" },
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
  
  if ($('#term_id').val()) {
    $('#term_id').change();
  }

  $(document).on('click', '.form-export', function(e) {
    e.preventDefault(); 

    var formUrl = $(this).data('action');

    var $form = $('<form>', {
        action: formUrl,
        method: 'GET',
        style: 'display:none'
    });

    $('#accordionTwo').find('.form-select, .form-control').each(function() {
      var name = $(this).attr('id');
      var value = $(this).val();
      $form.append($('<input>', { type: 'hidden', name: name, value: value }));
    });

    $('body').append($form);
    $form.submit();
    $form.remove();
  });
  
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });
});