'use strict';
loadSelect2();

$(function () {
  var dt_ajax_table = '.datatables-ajax';
  
  if ($(dt_ajax_table).length > 0) {
    const generateButton = $('.generate_now');
    // const printAllButton = $('.print');
    
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    
    var table;
    
    function updateButtonStates() {
      const totalCheckboxes = $('.datatables-ajax .dt-checkboxes').length;
      const checkedBoxes = $('.datatables-ajax .dt-checkboxes:checked').length;
      const theadCheckbox = $('thead .form-check-input');
      const status = $('#status').val();

      // Update generate button state
      if (checkedBoxes > 0 && status === 'not_generated') {
        generateButton.removeClass('btn-secondary disabled').addClass('btn-success');
      } else {
        generateButton.removeClass('btn-success').addClass('btn-secondary disabled');
      }

      // Update print all button state
      // if (checkedBoxes > 0 && status === 'generated') {
      //   printAllButton.removeClass('btn-label-secondary disabled d-none').addClass('btn-label-primary');
      // } else {
      //   printAllButton.removeClass('btn-label-primary').addClass('btn-label-secondary disabled d-none');
      // }

      // Update header checkbox based on selections
      if (checkedBoxes === totalCheckboxes && totalCheckboxes > 0) {
        theadCheckbox.prop('checked', true);
      } else {
        theadCheckbox.prop('checked', false);
      }
    }

    var config = {
      ajax: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        { data: 'program_student_id', width: '5%' },
        { data: 'full_name', name: 'full_name', width: '5%' },
        { data: 'semester', name: 'semester', width: '5%' },
        { data: 'status', name: 'status', width: '5%' },
        { data: 'action', name: 'action', width: '5%', orderable: false, searchable: false}
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            var isChecked = !full.marksheet_ind_student_id ? 'checked' : '';
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" data-tab="#navs-justified-profile" value="' + data + '" ' + isChecked + '>';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
          }
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };

    table = loadDT(dt_ajax_table, config);

    $(document).ajaxComplete(function(event, xhr, settings) {
      if (settings.url.includes(ajaxUrl)) {
        setTimeout(function() {
          updateButtonStates();
        }, 500);
      }
    });

    $(document).on('change', 'thead .form-check-input', function() {
      var isChecked = $(this).prop('checked');
      $('.datatables-ajax .dt-checkboxes').prop('checked', isChecked);
      updateButtonStates();
    });

    $(document).on('change', '.dt-checkboxes', function() {
      updateButtonStates();
    });

    $(document).on('click', '#search', function() {
      table.ajax.reload();
    });

    updateButtonStates();
  }
});

if($('#university_program_id').val()) {
  $('#university_program_id').change()
} else if($('#term_id').val()) {
  $('#term_id').change()
}

$("form").on("submit", function (e) {
  $("#get_students").prop("disabled", false);
});

document.addEventListener('DOMContentLoaded', function() {
  const elements = {
    getStudentsBtn: document.getElementById('get_students'),
    accordionBody: document.getElementById('accordionTwo'),
    accordionHeaderText: document.getElementById('accordionHeaderText'),
    listDiv: document.querySelector('.list.mt-0'),
    resetBtn: document.querySelector('.btn.btn-label-primary.waves-effect'),
    // printBtn: document.querySelector('.btn.print'),
    generateBtn: document.querySelector('.generate_now'),
    statusSelect: document.getElementById('status'),
    accordion: new bootstrap.Collapse(document.getElementById('accordionTwo'), { toggle: false })
  };

  // elements.printBtn.classList.add('d-none');

  const formFields = {
    term_id: { id: 'term_id', required: true },
    university_program_id: { id: 'university_program_id', required: true },
    program_id: {id: 'program_id', required: true },
    status: {id: 'status', required: true }
  };

  const formElements = Object.fromEntries(
    Object.entries(formFields).map(([key, config]) => [key, $(`#${config.id}`)])
  );

  const utils = {
    validateForm: () => {
      return Object.entries(formFields)
        .filter(([_, config]) => config.required)
        .every(([key]) => {
          const value = formElements[key].val();
          return Array.isArray(value) ? value.length > 0 : Boolean(value);
        });
    },

    getSelectedText: (element) => {
      return element.find('option:selected').text();
    },

    getFormData: () => {
      const data = new FormData();
      const termId = formElements.term_id.val();
      const universityprogramId = formElements.university_program_id.val();
      const programId = formElements.program_id.val();
      const statusId = formElements.status.val();

      data.append('term_id', termId);
      data.append('university_program_id', universityprogramId);
      data.append('program_id', programId);
      data.append('status', statusId);

      return data;
    },

    updateAccordionHeader: () => {
      const parts = [
        utils.getSelectedText(formElements.term_id),
        utils.getSelectedText(formElements.university_program_id),
        utils.getSelectedText(formElements.program_id),
      ];

      elements.accordionHeaderText.innerHTML = `${parts.join(' &bull; ')} `;
    },

    updateTable: (formData) => {
      const table = $('.datatables-ajax').DataTable();
      const baseUrl = $('.card-datatable').data('ajax-url');
      const queryParams = new URLSearchParams(formData).toString();
      table.ajax.url(`${baseUrl}?${queryParams}`).load();
    }
  };

  const handlers = {
    onFormChange: () => {
      if (!utils.validateForm()) {
        elements.listDiv.classList.add('d-none');
        // elements.printBtn.classList.add('d-none');
      }
    },

    onReset: (e) => {
      e.preventDefault();
      elements.listDiv.classList.add('d-none');
      // elements.printBtn.classList.add('d-none');
      Object.values(formElements).forEach(element => element.val(null).trigger('change'));
    },

    onGetStudents: (e) => {
      e.preventDefault();

      if (!utils.validateForm()) {
        toastr.error('Please fill in all required fields');
        return;
      }

      utils.updateAccordionHeader();
      elements.accordion.hide();
      utils.updateTable(utils.getFormData());
      elements.listDiv.classList.remove('d-none');
      
      // Show/hide buttons based on the selected status
      let status = $('#status').val();
      
      if (status === 'generated') {
        elements.generateBtn.addClass('disabled btn-secondary').removeClass('btn-success').hide();
        // Don't show the print button yet - it will be shown when checkboxes are selected
      } else {
        elements.generateBtn.removeClass('disabled').addClass('btn-secondary').show();
        // elements.printBtn.addClass('d-none');
      }
    },

    onAccordionClick: () => {
      elements.accordion[elements.accordionBody.classList.contains('show') ? 'hide' : 'show']();
    }
  };

  Object.values(formElements).forEach(element => {
    ['select2:clear', 'select2:unselect', 'change'].forEach(event => {
      element.on(event, handlers.onFormChange);
    });
  });

  elements.resetBtn.addEventListener('click', handlers.onReset);
  elements.getStudentsBtn.addEventListener('click', handlers.onGetStudents);
  document.querySelector('.accordion-button').addEventListener('click', handlers.onAccordionClick);
 
  // Update print all button URL when clicked
  // $(document).on('click', '.print', function(e) {
  //   e.preventDefault();
    
  //   if ($(this).hasClass('disabled')) {
  //     return;
  //   }
    
  //   var students = $('input[name="user_id[]"]:checked').map(function() {
  //     return $(this).val();
  //   }).get();
    
  //   if (students.length === 0) {
  //     toastr.error('Please select at least one student');
  //     return;
  //   }
    
  //   // Generate the URL with the student IDs
  //   const printUrl = '/print-all-marksheets?' + students.map(id => 'ids[]=' + id).join('&');
  //   window.open(printUrl, '_blank');
  // });
});

$(document).on('click', '.generate_now', function(event) {
  event.preventDefault();
  
  var title = $(this).data('title');
  var action = $(this).data('action');

  if ($('input[name="user_id[]"]:checked').length == 0) {
      toastr.error("Please select at least one " + title);
      return false;
  }

  var students = $('input[name="user_id[]"]:checked').map(function() {
      return $(this).val();
  }).get();

  $.ajax({
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: action,
      data: { students: students },
      type: 'POST',
      success: function(response) {
        console.log(response);
          if (response.error) {
              toastr.error(response.error);
          } else {
              // toastr.success(response.success);
              window.location.href = response.redirect_url;
          }
      },
      error: function() {
        toastr.error("Something went wrong! Please try again");
      }
  });
});

// Add change event listener to the status dropdown
$('#status').on('change', function() {
  if ($(this).val() === 'generated') {
    $('.generate_now').addClass('disabled btn-secondary').removeClass('btn-success').hide();
  } else {
    $('.generate_now').removeClass('disabled').addClass('btn-secondary').show();
    // $('.print').addClass('disabled d-none').removeClass('btn-label-primary');
  }
  
  // If table is already loaded, refresh button states
  if (!$('.list').hasClass('d-none')) {
    $('.datatables-ajax').DataTable().ajax.reload();
  }
});