'use strict';
loadSelect2()
//Datatable
var collapsedGroups = {};
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  var ajaxUrl = $('.card-datatable').data('ajax-url');
  if (dt_ajax_table.length > 0) {
    var config = {
      url: ajaxUrl,
      columns: [
        { data: 'term', name: 'term', width: '15%', class:"text-center" },
        { data: 'program', name: 'program', width: '15%', class:"text-center" },
        { data: 'semester', name: 'semester', width: '15%', class:"text-center" },
        { data: 'title', name: 'title', width: '20%' },
        { data: 'weekly', name: 'weekly', width: '10%' },
        { data: 'monthly', name: 'monthly', width: '10%' },
        { data: 'term_wise', name: 'term_wise', width: '10%' },
      ],
      order: [[0, 'desc']],
      searching: false,
      lengthChange: false,
      info: false,
      paging: false  
    };
    loadClassAllotmentDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {
    config.data = {
      term_id: $('#term_id').val(),
      university_program_id: $('#university_program_id').val(),
      course_id: $('#course_id').val(),
      program_id: $('#program_id').val(),
      teacher_id: $('#teacher_id').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  function loadClassAllotmentDT(table_id, config)
  {
    if ($.fn.DataTable.isDataTable(table_id)) {
      $(table_id).DataTable().destroy();
    }
    if(typeof config.data === "undefined") config.data = {datatable:true};
    if(typeof config.select === "undefined") config.select = [];
    if(typeof config.searching === "undefined") config.searching = false;
    if(typeof config.info === "undefined") config.info = true;
    if(typeof config.paging === "undefined") config.paging = true;
    if(typeof config.lengthChange === "undefined") config.lengthChange = true;
    if(typeof config.ordering === "undefined") config.ordering = true;
    
    dtTable = $(table_id).dataTable({
      ajax: {
        url: config.url,
        cache: true,
        data:config.data,
        headers: {
          "Cache-Control": "max-age=300"
        }
      },
      lengthMenu: [10, 25, 50, 100, 200, 300, 400, 500],
      processing    : true,
      serverSide    : true,
      columns       : config.columns,
      bDestroy      : true,
      searching: false,
      drawCallback: function (settings) {
        mergeRows(2);
        mergeRows(1);
        mergeRows(0);
      }
    });
  }

  function mergeRows(columnIndex) {
    let previousValue = null;
    let rowspan = 1;
    let previousCell = null;

    $('.datatables-ajax tbody tr').each(function () {
        let cell = $(this).find("td").eq(columnIndex);
        let currentValue = cell.text().trim();

        if (previousValue === currentValue) {
            rowspan++;
            cell.remove(); // Remove duplicate cell
            previousCell.attr('rowspan', rowspan);
        } else {
            rowspan = 1;
            previousValue = currentValue;
            previousCell = cell;
        }
    });
  }
});