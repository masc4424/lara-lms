'use strict';
window.onload = (function () {
    var dt_ajax_table = '.datatables-ajax';
  
    if (dt_ajax_table.length>0) {
      var config = {
        url: ajaxUrl,
        columns: [  
          {data: 'bulk_import_header_id', width: '5%'},        
          {data: 'file_name', name: 'file_name', width: '20%'},
          {data: 'total_counter', name: 'total_counter', width: '20%'},
          {data: 'created_by',  name: 'created_by', width: '20%'},
          {data: 'created_at', name: 'created_at', width: '20%'},
          {data: 'status', name: 'status', width: '20%'},
          {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
        ],
        columnDefs: [
          {
            targets: 0,
            searchable: false,
            orderable: false,
            visible:false,
            render: function (data, type, full, meta) {
              return '<input type="checkbox" class="dt-checkboxes form-check-input" name="bulk_import_header_id[]" value="'+full.id+'">';
            },
            checkboxes: {
              selectRow: true,
              selectAllRender: '<input type="checkbox" class="form-check-input">'
            },
            

          },
         
          {
            targets: 5,
            render: function (data, type, full, meta) {
              var $status_number = full['status'];
              //console.log($status_number)
              var $status = {
                '1': { title: 'Pending', class: ' bg-label-danger' },
                '2': { title: 'Partially', class: ' badge bg-label-warning me-1' },
                '3': { title: 'Uploaded', class: ' bg-label-success' },
              };
              if (typeof $status[$status_number] === 'undefined') {
                return data;
              }
              return (
                '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
              );
            }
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