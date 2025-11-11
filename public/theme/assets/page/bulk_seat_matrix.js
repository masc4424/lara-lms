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
          // {data: 'c7',  name: 'c7', width: '20%'},
          // {data: 'c8',  name: 'c8', width: '20%'},
          // {data: 'c9',  name: 'c9', width: '20%'},
          // {data: 'c10',  name: 'c10', width: '20%'},
          // {data: 'c11',  name: 'c11', width: '20%'},
          // {data: 'c12',  name: 'c12', width: '20%'},
          // {data: 'c13',  name: 'c13', width: '20%'},
          // {data: 'c14',  name: 'c14', width: '20%'},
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