'use strict';
loadSelect2();
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'full_name', name: 'full_name', width: '25%'},
        {data: 'semester', name: 'semester', width: '30%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
    };
    
    loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {
    config.data = {
      term_name: $('#term_name').val(),
      datatable: true
    };
    loadDT(dt_ajax_table, config);
  });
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
    accordion: new bootstrap.Collapse(document.getElementById('accordionTwo'), { toggle: false })
  };

  const formFields = {
    term_id: { id: 'term_id', required: true },
    university_program_id: { id: 'university_program_id', required: true },
    program_id: {id: 'program_id', required: true }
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

      data.append('term_id', termId);
      data.append('university_program_id', universityprogramId);
      data.append('program_id', programId);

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
      }
    },

    onReset: (e) => {
      e.preventDefault();
      elements.listDiv.classList.add('d-none');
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
 
});

$(document).on('click', '.generate_now', function(event) {
  event.preventDefault();
  
  var data = new Array();
  var title = $(this).data('title');
  var action = $(this).data('action');

  if ($('input[name="user_id[]"]:checked').length == 0) {
      toastr.error("Please select at least one " + title);
      $('button.remove-user[type="submit"]').prop('disabled', false);
      return false;
  }

  Swal.fire({
      title: 'Are you sure you want to generate the marksheet?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
          confirmButton: 'btn btn-primary me-3',
          cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
  }).then(function (result) {
      if (result.value) {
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
                if (response.error) {
                    toastr.error(response.error);
                } else {
                    Swal.fire({
                        title: response.success,
                        text: response.success_details,
                        icon: 'success',
                        customClass: {
                            confirmButton: 'btn btn-primary'
                        },
                        buttonsStyling: false
                    });
                    $('.datatables-ajax').DataTable().ajax.reload();
                }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                toastr.error("Something went wrong! Please try again");
            }
        });
      } else {
          $('button.remove-user[type="submit"]').prop('disabled', false);
      }
  });
});


