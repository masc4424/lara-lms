'use strict';

window.onload = (function () {

  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');

      if ($(dt_ajax_table).length>0) {
        var config = {
          url: ajaxUrl,
          language: {
            searchPlaceholder: "Search "+page.toLowerCase()+" here",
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
        //loadDT(dt_ajax_table, config);
      }
    
      $(document).on('click', '#search', function() {
        $('#dataTableCard').show();

        config.data = {
          term_id: $('#term_id').val(),
          department_id : $('#department_id').val(),
          university_program_id: $('#university_program_id').val(),
          program_id: $('#program_id').val(),
          datatable:true
        };
        loadDT(dt_ajax_table, config);
      });

      $(document).ready(function () {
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
        });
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
      term_id: {
        required: true,
      },
      department_id: {
        required: true,
      },
      university_program_id: {
        required: true,
      },
    },
    messages: {
      term_id: {
        required: "Please select a term",
      },
      department_id: {
        required: "Please select a department",
      },
      university_program_id: {
        required: "Please select a program",
      },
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
  
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

});