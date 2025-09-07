'use strict';
window.onload = (function () {
    var dt_ajax_table = '.datatables-ajax';
  
    if (dt_ajax_table.length>0) {
      var config = {
        url: ajaxUrl,
        columns: [  
          {data: 'bulk_import_details_id', width: '5%'},        
          {data: 'c1', name: 'c1', width: '30%'},
          {data: 'c2',  name: 'c2', width: '30%'},
          {data: 'c3',  name: 'c3', width: '30%'},
          {data: 'c4',  name: 'c4', width: '30%'},
          {data: 'c5',  name: 'c5', width: '30%'},
          {data: 'c6',  name: 'c6', width: '30%'},
          {data: 'c10',  name: 'c10', width: '10%'},


          {data: 'errors', name:'errors' , width: '10%', orderable: false, visible:false, searchable: false, className: "text-center"},
        
          {data: 'action', name: 'action', width: '15%', orderable: false, visible:false, searchable: false, className: "text-center"}
        ],
        columnDefs: [
          {
            targets: 1, // Index of the c10 column
            render: function (data, type, full, meta) {
                // Decode HTML entities
                return $('<div/>').html(data).text();
            }
          },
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
            

          }
        ],
        order: [],
        // select: {
        //   style: 'multi'
        // },
        "searching": false
      };
      loadDT(dt_ajax_table, config);
      //$.fn.dataTable.ext.errMode = 'throw';
    }
});