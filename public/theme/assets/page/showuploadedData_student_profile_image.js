'use strict';
$(function () {
    var dt_ajax_table = '.datatables-ajax';
  
    if (dt_ajax_table.length>0) {
      var config = {
        url: ajaxUrl,
        columns: [  
          {data: 'bulk_import_details_id', width: '5%'},        
          {data: 'c1', name: 'c1', width: '20%'},
          {data: 'c2',  name: 'c2', width: '20%'},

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

    $(document).on('click', '.form-open', function () {
      var title = $(this).data('title'),
          ajaxFormUrl = $(this).data('action');
      $.ajax({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "GET",
          url: ajaxFormUrl,
          dataType: "json",
          beforeSend: function () {
              $('.modal[data-id="commonModal"] .modal-title').html(title);
              $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true);
              $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
              $('.modal[data-id="commonModal"]').modal('show');
          },
          success: function (data) {
              if (data.error) {
                  toastr.error(data.error);
                  $('.modal[data-id="commonModal"]').modal('hide');
              } else {
                  $('.modal[data-id="commonModal"] form').attr('action', data.action);
                  $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
                  $('.modal[data-id="commonModal"] .modal-body').html(data.html);
                  $('.modal[data-id="commonModal"]').modal('show');
                  loadModalSelect2();
                  loadDatePicker();
              }
          },
          error: function () {
              toastr.error("Something went wrong! Please try again");
          }
      });
    });
});