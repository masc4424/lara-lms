/**
 * DataTables Basic
 */

'use strict';

let fv, offCanvasEl;
var collapsedGroups = {};

// datatable (jquery)
window.onload = (function () {
  var dt_row_grouping_table = $('.dt-row-grouping'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------
  var groupColumn = 4;
  if (dt_row_grouping_table.length) {
    var groupingTable = dt_row_grouping_table.DataTable({
      order: [],
      dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 25,
      rowGroup: {
        // Uses the 'row group' plugin
        dataSrc: 4,
        startRender: function(rows, group) {
          var collapsed = !!collapsedGroups[group];
          rows.nodes().each(function(r) {
            if (collapsed) {
              r.style.display = 'none';
            } else {
              r.style.display = '';
            }
          });
          // Add category name to the <tr>. NOTE: Hardcoded colspan
          return $('<tr/>')
            .append('<td colspan="8" class="bg-label-primary text-center border-1">Program : ' + group +'</td>')
            .attr('data-name', group);
        }
      },
      lengthMenu: [25, 50, 75, 100],
      searching:false,
      paging:false,
      columnDefs: [
        {
          targets: 0,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_group[]" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        { orderable: false, targets: 3, className: "text-end" },
        { visible: false, targets: groupColumn },
      ],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
      drawCallback: function (settings) {
        // var api = this.api();
        // var rows = api.rows({ page: 'current' }).nodes();
        // var last = null;

        // api
        //   .column(groupColumn, { page: 'current' })
        //   .data()
        //   .each(function (group, i) {
        //     if (last !== group) {
        //       $(rows)
        //         .eq(i)
        //         .before('<tr class="group"><td colspan="8">' + group + '</td></tr>');

        //       last = group;
        //     }
        //   });
      },
      responsive: {
        details: {
          display: $.fn.dataTable.Responsive.display.modal({
            header: function (row) {
              var data = row.data();
              return 'Details of ' + data['full_name'];
            }
          }),
          type: 'column',
          renderer: function (api, rowIdx, columns) {
            var data = $.map(columns, function (col, i) {
              return col.title !== '' // ? Do not show row in modal popup if title is blank (for check box)
                ? '<tr data-dt-row="' +
                    col.rowIndex +
                    '" data-dt-column="' +
                    col.columnIndex +
                    '">' +
                    '<td>' +
                    col.title +
                    ':' +
                    '</td> ' +
                    '<td>' +
                    col.data +
                    '</td>' +
                    '</tr>'
                : '';
            }).join('');

            return data ? $('<table class="table"/><tbody />').append(data) : false;
          }
        }
      }
    });

    // Order by the grouping
    $('.dt-row-grouping tbody').on('click', 'tr.group', function () {
      var currentOrder = groupingTable.order()[0];
      if (currentOrder[0] === groupColumn && currentOrder[1] === 'asc') {
        groupingTable.order([groupColumn, 'desc']).draw();
      } else {
        groupingTable.order([groupColumn, 'asc']).draw();
      }
    });

    $('.dt-row-grouping tbody').on('click', 'tr.dtrg-group', function() {
      var name = $(this).data('name');
      collapsedGroups[name] = !collapsedGroups[name];
      groupingTable.draw(false);
    });
  }

  loadSelect2();

  //this is delete record section
  // Delete Record
  $('.datatables-basic tbody').on('click', '.delete-record', function () {
    dt_basic.row($(this).parents('tr')).remove().draw();
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);
});

  $(document).on('change', '.form-check-input', function(event) {
    $('input[name="user_group[]"]:checked').length>0?$("#provisitional_result_process").removeAttr("disabled"):$("#provisitional_result_process").prop("disabled",true);
  });


  // Get Form
  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          //$('.modal[data-id="commonModal"] form').attr('id','stfFrm');
          $('.modal[data-id="commonModal"] form').attr('action',data.action);
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadModalSelect2();
          loadDatePicker();
          loadTooltip();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  $(document).on('click', '.form-view', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="previewModal"] .modal-title').html(title);
        $('.modal[data-id="previewModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="previewModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="previewModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="previewModal"]').modal('hide');
        } else {
          //$('.modal[data-id="commonModal"] form').attr('id','stfFrm');
          $('.modal[data-id="previewModal"] form').attr('action',data.action);
          $('.modal[data-id="previewModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="previewModal"] .modal-body').html(data.html);
          $('.modal[data-id="previewModal"]').modal('show');
          $(document).on('change', '#all_check', function () {
            var isChecked = $(this).is(':checked');
            $('#courseCheck input[type="checkbox"]').prop('checked', isChecked);
            updateAllCheckState();
          });
          $(".form-users:checkbox").on('change', function () {
            updateAllCheckState();
          });
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  // validation
  $.validator.setDefaults({ 
    submitHandler: function(form){
      //return true;  
      //var data = $(form).serialize();alert(data);
      var formData = new FormData(document.getElementById("validation-form"));
      $.ajax({
        url: $(form).attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        type: 'POST',
        success: function(response) {
          console.log(response);
          $('.modal[data-id="commonModal"]').modal('hide');


          if(response.error) {
            Swal.fire({
              title: 'Warning',
              text:  response.error,
              //html:  ajaxError(response.error),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {
            //loadDT(dt_ajax_table, config);
            var newsuccessdetails = response.success_details  + '<span class="h6">Please review the log and validate the records before saving the data into the system.</span>';
            Swal.fire({
              title: response.success,
              html:  newsuccessdetails,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then(function() {
              if(response.success)
              {
                window.location = response.redirect;
              }
              
            });
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong. Please check the data in your file — some entries may be missing or incorrectly formatted.");
        }
      });
    }
  });
  $('#validation-form').validate({
    rules: {
      role: {
      required: true,
      },
      formFile: {
      required: true,
      extension: 'xlsx'
      },
      academic_group_id: {
      required: true,
      },
      academic_struct_id: {
      required: true,
      }
    },
    messages: {
        role: {
        required: "Please select role",
        },
        formFile: {
          required: "Please upload file",
          extension:"Please upload a .xlsx file format",
        },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

  function updateAllCheckState() {
   var e = document.getElementById('all_check');
   e.indeterminate = false;
   var parent = document.getElementById('courseCheck');
   var checkboxList = parent.querySelectorAll('[type="checkbox"]');
   var checkboxCheckedList = parent.querySelectorAll('[type="checkbox"]:checked');
   if (checkboxCheckedList.length == 0) {
      $("#provisitional_result_ind_process").prop("disabled",true);
      e.checked = false;
   } else if (checkboxCheckedList.length < checkboxList.length) {
      $("#provisitional_result_ind_process").removeAttr("disabled");
      e.indeterminate = true;
   } else {
      $("#provisitional_result_ind_process").removeAttr("disabled");
      e.checked = true;
   }
}








