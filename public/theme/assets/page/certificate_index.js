'use strict';

loadSelect2();

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length > 0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      ajax: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        {data: 'program_student_id', width: '5%'},
        {data: 'full_name', name: 'full_name', width: '25%'},
        {data: 'credit', name: 'credit', width: '10%'},
        {data: 'cgpa', name: 'cgpa', width: '10%'},
        {data: 'score', name: 'score', width: '10%'},
        {data: 'action', name: 'action', width: '10%'},
      ],
      columnDefs: [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="ind_student_certification_id[]" data-tab="#navs-justified-profile" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
          }
        },
      ],
      order: [],
    };
    loadDT(dt_ajax_table, config);
  }
});

$(document).on('click', '.form-open', function() {
  var title = $(this).data('title'),
      ajaxFormUrl = $(this).data('action'),
      selectedIds = $('input[name="ind_student_certification_id[]"]:checked');

  if (selectedIds.length === 0) {
    toastr.error("Please select at least one student.");
    return false;
  }

  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"get",
    url: ajaxFormUrl,
    dataType : "json",
    beforeSend:function(){ 
      $('.modal[data-id="commonModal"] .modal-title').html(title);
      $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
      $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
      $('.modal[data-id="commonModal"]').modal('show');
    },
    success:function(data){
      if(data.error) {
        toastr.error(data.error);
        $('.modal[data-id="commonModal"]').modal('hide');
      } else {
        $('.modal[data-id="commonModal"] form').attr('action',data.action)
        // $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
        $('.modal[data-id="commonModal"] .modal-body').html(data.html);
        $('.modal[data-id="commonModal"] .modal-footer').html(`
            <button type="button" class="btn btn-label-primary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Generate for qualified students</button>
        `);
        $('.modal[data-id="commonModal"]').modal('show');   
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });   
})

$(document).on('submit', '.modal[data-id="commonModal"] form', function(e) {
  e.preventDefault();
  var form = $(this);
  var url = form.attr('action');
  var selectedIds = [];
  
  $('input[name="ind_student_certification_id[]"]:checked').each(function() {
    selectedIds.push($(this).val());
  });

  var certificateHeaderId = $('select[name="template"]').val();

  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type: "POST",
    url: url,
    data: {
      students: selectedIds,
      certificate_header_id: certificateHeaderId
    },
    dataType: "json",
    success: function(response) {
      if(response.success) {
        toastr.success(response.success);
        $('.modal[data-id="commonModal"]').modal('hide');
        window.location.href = response.redirect_url;
      }
    },
    error: function(xhr, textStatus, errorThrown) {
      // Check if there's a JSON response with an error message
      if (xhr.responseJSON && xhr.responseJSON.error) {
        toastr.error(xhr.responseJSON.error);
      } else {
        // Fallback to generic error
        toastr.error("Something went wrong! Please try again");
      }
    }
  });
});

$(document).on('click', '.side_modal_open', function() {
  //var title = $(this).data('title'),
  var ajaxFormUrl = $(this).data('action');
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"get",
    url: ajaxFormUrl,
    dataType : "json",
    beforeSend:function(){         
      $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
    },
    success:function(data){
      if(data.error) {
        toastr.error(data.error);
        $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
      } else {
        $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
        $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });   
})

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

  // Form fields configuration
  const formFields = {
    // term: { id: 'term_id', required: true },
    centre: { id: 'centre_id', required: true },
    department: { id: 'academic_struct_id', required: true },
    universityProgram: { id: 'structId', required: true },
    // program: { id: 'program_id', required: true }
  };

  // Initialize form elements with jQuery Select2
  const formElements = Object.fromEntries(
    Object.entries(formFields).map(([key, config]) => [key, $(`#${config.id}`)])
  );

  // Utility functions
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
      // const termId = formElements.term.val();
      const universityProgramId = formElements.universityProgram.val();
      // const programIds = formElements.program.val();

      // data.append('term_id', termId);
      data.append('structId', universityProgramId);
      // (Array.isArray(programIds) ? programIds : [programIds])
      //   .forEach(id => data.append('program_id[]', id));

      return data;
    },

    updateAccordionHeader: () => {
      const parts = [
        // utils.getSelectedText(formElements.term),
        utils.getSelectedText(formElements.universityProgram),
        // formElements.program.find('option:selected')
        //   .map(function() { return $(this).text(); })
        //   .get()
        //   .join(' &bull; ')
      ];

      elements.accordionHeaderText.innerHTML = `${parts.join(' &bull; ')}`;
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
        toastr.warning('Please fill in all required fields');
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

$(document).on('change', '#structId', function() {
  const centerId = $('#centre_id').val();
  const academicstructId = $('#academic_struct_id').val();
  const structId = $('#structId').val();
  const templateUrl = $(this).data('template-url');

  if (centerId && academicstructId && structId) {
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url: templateUrl,
      data: {
        centre_id: centerId,
        academic_struct_id: academicstructId,
        structId: structId
      },
      success: function(response) {
        const templateSelect = $('select[name="template"]');
        
        if (response.certificate_header_id) {
          templateSelect.val(response.certificate_header_id).trigger('change');
          templateSelect.prop('disabled', true);
        } else {
          // Enable the dropdown if no existing template
          templateSelect.prop('disabled', false);
        }
      },
      error: function(xhr, status, error) {
        console.error('Error fetching certificate template:', error);
        toastr.error('Error checking existing certificates');
      }
    });
  }
});