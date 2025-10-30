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
            { data: 'level_of_study', name: 'level_of_study' },
            { data: 'semester_count', name: 'semester_count' },
            { data: 'no_of_courses', name: 'no_of_courses' },
            { data: 'completion', name: 'completion' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
          ],
        
          order: [],
          select: {
            style: 'multi',
            selector: 'td:first-child .dt-checkboxes'
          },
          pageLength: 100
        };
        // loadDT(dt_ajax_table, config);
      }
    
      $(document).on('click', '#search', function (e) {
        $('#dataTableCard').show();
  
        config.data = {
          term_id: $('#term_id').val(),
          department_id: $('#department_id').val(),
          university_program_id: $('#university_program_id').val(),
          datatable: true
        };
  
        loadDT(dt_ajax_table, config);
      });

      $(document).ready(function () {
        function toggleSearchButton() {
          const termSelected = $('#term_id').val() !== '';
          const departmentSelected = $('#department_id').val() !== '';
      
          if (termSelected && departmentSelected) {
            $('#search').prop('disabled', false);
          } else {
            $('#search').prop('disabled', true);
          }
        }
      
        toggleSearchButton();
      
        $('#term_id, #department_id').on('change', function () {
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

  if ($('#term_id').val()) {
    $('#term_id').change();
  }
  
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

});