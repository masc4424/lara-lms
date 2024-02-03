/**
 * DataTables Basic
 */

'use strict';

let fv, offCanvasEl;
var collapsedGroups = {};

// datatable (jquery)
$(function () {
  var dt_row_grouping_table = $('.dt-row-grouping'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------
  var groupColumn = 2;
  if (dt_row_grouping_table.length) {
    var groupingTable = dt_row_grouping_table.DataTable({
      order: [],
      dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 25,
      rowGroup: {
        // Uses the 'row group' plugin
        dataSrc: 2,
        startRender: function(rows, group) {
          var collapsed = !!collapsedGroups[group];
          rows.nodes().each(function(r) {
            if (collapsed) {
              r.style.display = 'none';
            } else {
              r.style.display = '';
            }
          });
          var button = collapsed ? 'ti-chevron-right' : 'ti-chevron-down';
          // Add category name to the <tr>. NOTE: Hardcoded colspan
          return $('<tr/>')
            .append('<td colspan="8"><button type="button" class="btn rounded-pill btn-icon btn-label-primary waves-effect me-3"><span class="ti '+button+'"></span></button> ' + group + ' (' + rows.count() + ')</td>')
            .attr('data-name', group)
            .toggleClass('collapsed', collapsed);
        }
      },
      lengthMenu: [25, 50, 75, 100],
      searching:false,
      paging:false,
      columnDefs: [
        { visible: false, targets: groupColumn },
      ],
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
        success: function(response) {//alert(response);
          $('.modal[data-id="commonModal"]').modal('hide');
          if(response.errors) {
            Swal.fire({
              title: 'Warning',
              html:  ajaxError(response.errors),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {
            //loadDT(dt_ajax_table, config);
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then(function() {
              window.location = response.redirect;
            });
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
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
    },
    messages: {
        role: {
        required: "Please select role",
        },
        formFile: {
          required: "Please upload file",
          extension:"Please select .xlsx file",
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



  /*$(document).on('change', '#role', function() {
    var role=$(this).val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    $.ajax({
      url: ajaxurl,
      data: {
        role: role
      },
      type: 'get',
      success: function(response) {
       //alert(response)
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  });*/

  $(document).on('change', '#role', function() {
    //var role=$(this).val();
    var role=$(this).find(":selected").text();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    
    $.ajax({
      url: ajaxurl,
      data: {
        role: role,
        slug:'staff'
      },
      type: 'get',
      success: function(response) {
        $("#exporttemplate").removeClass('disablehref');
        $("#exporttemplate").attr('href', response);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  });

  $(document).on('change','#program_id',function(){

    //var role=$(this).val();
    var program_id=$(this).find(":selected").val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    
    $.ajax({
      url: ajaxurl,
      data: {
        program_id: program_id,
        slug:'student'
      },
      type: 'get',
      success: function(response) {
        $("#exporttemplate").removeClass('disablehref');
        $("#exporttemplate").attr('href', response);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });

  });


