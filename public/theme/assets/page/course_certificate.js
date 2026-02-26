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
        {data: 'course_student_id', name: 'course_student_id', width: '1%'},
        {data: 'full_name', name: 'full_name', width: '35%'},
        {data: 'score', name: 'score', width: '10%'},
        {data: 'grade', name: 'grade', width: '10%'},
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
        { 
          targets: 2, 
          orderable:  false,
        }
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
      if (xhr.responseJSON && xhr.responseJSON.error) {
        toastr.error(xhr.responseJSON.error);
      } else {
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

  const formFields = {
    term: { id: 'term_id', required: true },
    course: { id: 'course_id', required: true },
    section: { id: 'section_id', required: true }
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
      const termId = formElements.term.val();
      const courseId = formElements.course.val();
      const sectionId = formElements.section.val();

      data.append('term_id', termId);
      data.append('course_id', courseId);
      data.append('section_id', sectionId);

      return data;
    },

    updateAccordionHeader: () => {
      const parts = [
        utils.getSelectedText(formElements.term),
        utils.getSelectedText(formElements.course),
        utils.getSelectedText(formElements.section),
      ];

      const resultFormatHeaderId = $('#result_formate_header_id').val(); // or however you're storing this ID
      const courseId = formElements.course.val();

      const schemeDetailsUrl = schemeDetailsRoute
        .replace(':result_formate_header_id', resultFormatHeaderId)
        .replace(':course_id', courseId);

      elements.accordionHeaderText.innerHTML = `
        ${parts.join(' &bull; ')} &bull; 
        <a class="btn btn-label-success btn-sm h-100 mt-xxl-n1 waves-effect text-success side_modal_open" 
          aria-controls="offcanvasEnd" 
          data-action="${schemeDetailsUrl}">
          ${schemeName} <i class="ti ti-chevron-right"></i>
        </a>`;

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

if($('#term_id').val()) {
  $('#term_id').change()
} else if($('#course_id').val()) {
  $('#course_id').change()
}

$(document).on('change', '#course_id', function() {
  const courseId = $(this).val();
  const termId = $('#term_id').val();
  const templateUrl = $(this).data('template-url');
  if (courseId && termId) {
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url: templateUrl,
      data: {
        course_id: courseId,
        term_id: termId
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