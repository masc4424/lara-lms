'use strict';
window.onload = (function () {
    var dt_ajax_table = '.datatables-ajax';
  
    if (dt_ajax_table.length>0) {
      var config = {
        url: ajaxUrl,
        columns: [  
          {data: 'api_import_details_id', width: '5%'},        
          {data: 'c3', name: 'c3', width: '20%'},
          {data: 'c10',  name: 'c10', width: '20%'},
          {data: 'c4',  name: 'c3', width: '15%'},
          {data: 'c6',  name: 'c6', width: '15%'},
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
                var returnData = '--';
                if(data) {
                  returnData = data;
                }
                if(full.c5) {
                  if(full.c5 != data) returnData += ' - '+full.c5
                }
                return returnData;
              }
          },
          {
              targets: 4, // Index of the c1 column
              render: function (data, type, full, meta) {
                var returnData = '--';
                if(data) {
                  returnData = data;
                  if(full.c7) {
                    let startTime = data;
                    let durationMinutes = full.c7;
                    // Parse start time into a Date object
                    let start = new Date("1970-01-01T" + convertTo24Hour(startTime) + ":00");
                    // Add duration
                    let end = new Date(start.getTime() + durationMinutes * 60000);
                    // Format back to 12-hour format
                    let formattedStart = formatAMPM(start);
                    let formattedEnd = formatAMPM(end);
                    returnData+= ' - '+formattedEnd;
                  }
                } 
                return returnData;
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