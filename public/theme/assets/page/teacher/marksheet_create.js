'use strict';
loadSelect2();

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  
  if ($(dt_ajax_table).length > 0) {
    const generateButton = $('.generate_now');
    
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    
    var table;

    var config = {
      ajax: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        { data: 'full_name', name: 'full_name', width: '5%' },
        { data: 'semester', name: 'semester', width: '5%' },
        { data: 'status', name: 'status', width: '5%' },
        { data: 'action', name: 'action', width: '5%', orderable: false, searchable: false}
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };

    table = loadDT(dt_ajax_table, config);

    $(document).on('click', '#search', function() {
      table.ajax.reload();
    });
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
    accordion: new bootstrap.Collapse(document.getElementById('accordionTwo'), { toggle: false })
  };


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
