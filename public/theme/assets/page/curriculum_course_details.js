'use strict';
loadSelect2();
loadDatePicker();

window.onload = (function () {
  var dt_ajax_table1 = '.datatables-ajax-1';  // Gradebook table
  var dt_ajax_table2 = '.datatables-ajax-2';  // Attendance table
  
  var config1 = {
    url: ajaxUrl,  // This should be gradebook URL
    columns: [
      {data: 'full_name', name: 'full_name'},
      {data: 'total_marks', name: 'total_marks'},
      {data: 'grade', name: 'grade'},
    ],
    columnDefs: [],
  };
  
  // Config for ATTENDANCE (table 2)
  var config2 = {
    url: ajaxUrl2,  // This should be attendance URL
    columns: [
      {data: 'full_name', name: 'full_name'},
      {data: 'class_attended', name: 'class_attended'},
      {data: 'assessment', name: 'assessment'},
      {data: 'attendance', name: 'attendance'},
      {data: 'course_completion', name: 'course_completion'},
    ],
  };
  
  if (is_new == 'gradebook') {
    loadDT(dt_ajax_table1, config1);  
  } else {
    loadDT(dt_ajax_table2, config2);  
  }

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table");  // 1 = gradebook, 2 = attendance
    
    if ($.fn.DataTable.isDataTable(dt_ajax_table1)) {
      $(dt_ajax_table1).DataTable().destroy();
    }
    if ($.fn.DataTable.isDataTable(dt_ajax_table2)) {
      $(dt_ajax_table2).DataTable().destroy();
    }
    
    if (table == 1) {
      loadDT(dt_ajax_table1, config1);  // Gradebook
    } else if (table == 2) {
      loadDT(dt_ajax_table2, config2);  // Attendance
    }
  });
  
  $(document).on('click', '#search', function () {
    $('#dataTableCard').show();
  
    const searchData = {
      term_id: $('#term_id').val(),
      department_id: $('#department_id').val(),
      university_program_id: $('#university_program_id').val(),
      datatable: true
    };
  
    config.data = searchData;
    loadDT(dt_ajax_table2, config2);
  
    var activeTab = $('.nav-link.active').attr('aria-controls');
  
    if (activeTab === 'nav-attendance-attendance') {
      if ($.fn.DataTable.isDataTable(dt_ajax_table2)) {
        $(dt_ajax_table2).DataTable().destroy();
      }
      config2.data = searchData;
      loadDT(dt_ajax_table2, config2);
    } else if (activeTab === 'nav-gradebook-attendance') {
      if ($.fn.DataTable.isDataTable(dt_ajax_table1)) {
        $(dt_ajax_table1).DataTable().destroy();
      }
      config1.data = searchData;
      loadDT(dt_ajax_table1, config1);
    }
  });

  $(document).ready(function () {
    function toggleSearchButton() {
      const termSelected = $('#term_id').val() !== '';
      const courseSelected = $('#course_id').val() !== '';
      const sectionSelected = $('#section_id').val() !== '';
  
      if (termSelected && courseSelected && sectionSelected) {
        $('#search').prop('disabled', false);
      } else {
        $('#search').prop('disabled', true);
      }
    }
  
    toggleSearchButton();
  
    $('#term_id, #course_id, #section_id').on('change', function () {
      toggleSearchButton();
    });
  });
  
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
    var activeTab = $('.nav-tabs .nav-link.active').data('table');
    $form.append($('<input>', { type: 'hidden', name: 'attendance_type', value: activeTab }));
    $('body').append($form);
    $form.submit();
    $form.remove();
  });
  
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
});