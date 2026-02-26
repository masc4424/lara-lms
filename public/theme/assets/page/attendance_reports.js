'use strict';
loadSelect2();
loadDatePicker();

window.onload = (function () {
  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';
  
  var config1 = {
    url: ajaxUrl,
    columns: [
      {data: 'course_name', name: 'course_name'},
      {data: 'section', name: 'section'},
      {data: 'group', name: 'group'},
      {data: 'start_time', name: 'start_time'},
      {data: 'teacher', name: 'teacher'},
      {data: 'student_attendance', name: 'student_attendance'},
      {data: 'action', name: 'action', orderable: false, searchable: false},
    ],
    columnDefs: [],
  };

  var config2 = {
    url: ajaxUrl2,
    columns: [
      {data: 'course_name', name: 'course_name'},
      {data: 'section', name: 'section'},
      {data: 'group', name: 'group'},
      {data: 'start_time', name: 'start_time'},
      {data: 'teacher', name: 'teacher'},
      {data: 'location', name: 'location'},
      {data: 'student_attendance', name: 'student_attendance'},
      {data: 'action', name: 'action', orderable: false, searchable: false},
    ],
  };

  // Initialize the correct table based on is_new value
  // Default to 'on' (online) if not 'off'
  if (is_new == 'off') {
    loadDT(dt_ajax_table2, config2);
  } else {
    // Default to online tab
    loadDT(dt_ajax_table1, config1);
  }

  // Handle tab switching
  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table");
    
    // Destroy existing DataTables before creating new ones
    if ($.fn.DataTable.isDataTable(dt_ajax_table1)) {
      $(dt_ajax_table1).DataTable().destroy();
    }
    if ($.fn.DataTable.isDataTable(dt_ajax_table2)) {
      $(dt_ajax_table2).DataTable().destroy();
    }

    // Load the appropriate table
    if (table == 2) {
      loadDT(dt_ajax_table2, config2);
    } else {
      loadDT(dt_ajax_table1, config1);
    }
  });

  $(document).on('click', '#search', function() {
    var searchData = {
      term_id: $('#term_id').val(),
      program_id: $('#program_id').val(),
      course_id: $('#course_id').val(),
      date: $('#date').val(),
      datatable: true
    };

    // Check which tab is active
    var activeTab = $('.nav-link.active').attr('aria-controls');
    
    // Destroy and reload the appropriate table
    if (activeTab === 'nav-off-attendance') {
      if ($.fn.DataTable.isDataTable(dt_ajax_table2)) {
        $(dt_ajax_table2).DataTable().destroy();
      }
      config2.data = searchData;
      loadDT(dt_ajax_table2, config2);
    } else {
      if ($.fn.DataTable.isDataTable(dt_ajax_table1)) {
        $(dt_ajax_table1).DataTable().destroy();
      }
      config1.data = searchData;
      loadDT(dt_ajax_table1, config1);
    }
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

    var activeTab = $('.nav-tabs .nav-link.active').data('table'); // 1 = Online, 2 = Offline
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