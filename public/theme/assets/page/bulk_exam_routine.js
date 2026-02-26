'use strict';
window.onload = (function () {
    var dt_ajax_table = '.datatables-ajax';
  
    if (dt_ajax_table.length>0) {
      var config = {
        url: ajaxUrl,
        columns: [  
          {data: 'bulk_import_details_id', width: '5%'},        
          {data: 'c1', name: 'c1', width: '20%'},
          {data: 'c2',  name: 'c2', width: '20%'},
          {data: 'c3',  name: 'c3', width: '20%'},
          {data: 'c4',  name: 'c4', width: '20%'},
          {data: 'c5',  name: 'c5', width: '20%'},
          {data: 'c6',  name: 'c6', width: '20%'},
          {data: 'c7',  name: 'c7', width: '20%'},
          {data: 'errors', name:'errors' , width: '10%', orderable: false, searchable: false, className: "text-center"},
          {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
        ],
        columnDefs: [
          {
            targets: 0,
            searchable: false,
            orderable: false,
            visible:false,
            render: function (data, type, full, meta) {
              if(full.cntstatus == 0)
              {
                return '<input type="checkbox" class="dt-checkboxes form-check-input" name="bulk_import_details_id[]" value="'+full.bulk_import_details_id+'">';
            

              }
              else
              {
                return '';
              }
              },
            checkboxes: {
              selectRow: true,
              selectAllRender: '<input type="checkbox" class="form-check-input">'
            },
          },
          {
              targets: 1, // Index of the c1 column
              render: function (data, type, full, meta) {
                  // If data is blank, display "--"
                  return data ? data : '--';
              }
          },
          {
              targets: 2, // Index of the c1 column
              render: function (data, type, full, meta) {
                  // If data is blank, display "--"
                  return data ? data : '--';
              }
          },
          {
              targets: 3, // Index of the c1 column
              render: function (data, type, full, meta) {
                  // If data is blank, display "--"
                  return data ? data : '--';
              }
          },
          {
              targets: 4, // Index of the c1 column
              render: function (data, type, full, meta) {
                  // If data is blank, display "--"
                  return data ? data : '--';
              }
          },
          {
              targets: 5, // Index of the c1 column
              render: function (data, type, full, meta) {
                  // If data is blank, display "--"
                  return data ? data : '--';
              }
          },
          {
              targets: 6, // Index of the c1 column
              render: function (data, type, full, meta) {
                  // If data is blank, display "--"
                  return data ? data : '--';
              }
          },
          {
              targets: 7, // Index of the c1 column
              render: function (data, type, full, meta) {
                  // If data is blank, display "--"
                  return data ? data : '--';
              }
          }
        ],
        order: [],
        select: {
          style: 'multi'
        },
        "searching": false
      };
      loadDT(dt_ajax_table, config);
      //$.fn.dataTable.ext.errMode = 'throw';
    }
});