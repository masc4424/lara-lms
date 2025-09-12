'use strict';
loadSelect2();

$(function () {

  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';
  var dt_ajax_table3 = '.datatables-ajax-3';
  
  if ($(dt_ajax_table1).length) {
    var config1 = {
      url: ajaxUrl,
      // language: {
      //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
      // },
      columns: [
        {data: 'student_name', name: 'student_name', width: '30%'},
        {data: 'program', name: 'program', width: '30%'},
        {data: 'semester', name: 'semester', width: '10%'},
        {data: 'action', name: 'action', width: '15%'},
      ],
      columnDefs  : [
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    var config2 = {
      url: ajaxUrl2,
      // language: {
      //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
      // },
      columns: [
        {data: 'student_name', name: 'student_name', width: '30%'},
        {data: 'program', name: 'program', width: '30%'},
        {data: 'semester', name: 'semester', width: '10%'},
        {data: 'action', name: 'action', width: '15%'},
      ],
      columnDefs  : [
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    var config3 = {
      url: ajaxUrl3,
      // language: {
      //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
      // },
      columns: [
        {data: 'student_name', name: 'student_name', width: '30%'},
        {data: 'program', name: 'program', width: '30%'},
        {data: 'semester', name: 'semester', width: '10%'},
        {data: 'action', name: 'action', width: '15%'},
      ],
      columnDefs  : [
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };

    if(is_new == 'all')
    {
      loadDT(dt_ajax_table1, config1);
    }
    else if(is_new == 'yet_to_start')
    {
      loadDT(dt_ajax_table2, config2);
    }
    else
    {
      loadDT(dt_ajax_table3, config3);
    }
  }

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
  var table = $(e.target).data("table")
    if (table == 2) {
      loadDT(dt_ajax_table2, config2);
    } 
    else if (table == 3) {
      loadDT(dt_ajax_table3, config3);
    }
    else {
      loadDT(dt_ajax_table1, config1);
    }
  });

  document.addEventListener("DOMContentLoaded", function () {
    const timestampField = document.getElementById("ts");
    const timestampSpan = document.getElementById("session-timestamp");
    const dateSpan = document.getElementById("session-date");

    document.getElementById("end-session-btn").addEventListener("click", function () {
        if (!timestampField.value) {
            const now = new Date();
            timestampField.value = Math.floor(now.getTime() / 1000);

            timestampSpan.innerText = now.toLocaleTimeString('en-GB');
            dateSpan.innerText = now.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
        }
    });
  });

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
});