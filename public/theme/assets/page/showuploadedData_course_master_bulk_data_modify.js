'use strict';
window.onload = (function () {
    var dt_ajax_table = '.datatables-ajax';
  
    if (dt_ajax_table.length>0) {
      var config = {
        url: ajaxUrl,
        columns: [  
          {data: 'bulk_import_details_id', width: '4%'},        
          {data: 'c1', name: 'c1', width: '13%'},
          {data: 'c2',  name: 'c2', width: '13%'},

          {data: 'c3',  name: 'c3', width: '13%'},
          {data: 'c4',  name: 'c4', width: '13%'},
          {data: 'c5',  name: 'c5', width: '13%'},

          {data: 'errors',  name: 'errors', width: '12%', className: "text-center"},
          {data: 'action', name: 'action', width: '11%', orderable: false, searchable: false, className: "text-center"}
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
            

          }
        ],
        order: [],
        select: {
          style: 'multi',
          selector: 'td:first-child .dt-checkboxes'
        },
        "searching": false
      };
      loadDT(dt_ajax_table, config);
      //$.fn.dataTable.ext.errMode = 'throw';
    }
});