/**
 * DataTables Basic
 */

'use strict';

let fv, offCanvasEl;

// datatable (jquery)
$(function () {
  var dt_basic_table = $('.datatables-basic'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      order: [[1, 'desc']],
      scrollX: true,
      dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      language: {
        searchPlaceholder: "Search "+title.toLowerCase().replace('today&#039;s', "today's") +" here",
      },
      searching: false,
      buttons: [
        {
          extend: 'collection',
          className: 'btn btn-label-primary dropdown-toggle',
          text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
          buttons: [
            {
              extend: 'csv',
              text: '<i class="ti ti-file-text me-1" ></i>Csv',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    
                    // First try to find export-text class (hidden span)
                    var $temp = $('<div>').html(inner);
                    var exportText = $temp.find('.export-text').text().trim();
                    if (exportText) {
                      return exportText;
                    }
                    
                    // Then try data-export-value attribute
                    var exportValue = $temp.find('[data-export-value]').attr('data-export-value');
                    if (exportValue) {
                      return exportValue;
                    }
                    
                    // Try to get badge text
                    var badgeText = $temp.find('.badge').text().trim();
                    if (badgeText) {
                      return badgeText;
                    }
                    
                    // Handle user-name class (your existing logic)
                    if ($temp.find('.user-name').length > 0) {
                      return $temp.find('.emp_name').text().trim();
                    }
                    
                    // Fallback: return plain text
                    return $temp.text().trim();
                  }
                }
              }
            },
            {
              extend: 'excel',
              text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('user-name')) {
                        //result = result + item.lastChild.firstChild.textContent;
                        result = result + item.querySelector('.emp_name').textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            },
            {
              extend: 'pdf',
              text: '<i class="ti ti-file-description me-1"></i>Pdf',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('user-name')) {
                        //result = result + item.lastChild.firstChild.textContent;
                        result = result + item.querySelector('.emp_name').textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              },
              customize: function (doc) {
                // Defensive checks
                if (!doc || !doc.content || !doc.content[1] || !doc.content[1].table) {
                  console.error('PDF export structure is unexpected');
                  return;
                }
            
                // Page setup
                doc.pageOrientation = 'landscape';
                doc.pageSize = 'A4';
                doc.defaultStyle.fontSize = 9;
                
                // Header styles
                doc.styles.tableHeader.fontSize = 10;
                doc.styles.tableHeader.alignment = 'center';
            
                // Ensure table has widths array
                var columnCount = doc.content[1].table.body[0].length;
                doc.content[1].table.widths = Array(columnCount).fill('*');
            
                // Center-align content
                doc.content[1].table.body.forEach(function (row) {
                  row.forEach(function (cell) {
                    cell.alignment = 'center';
                  });
                });
            
                // Centering the entire table
                doc.content[1].margin = [0, 20, 0, 20];
                doc.content[1].alignment = 'center';
            
                // Add light horizontal lines
                doc.content[1].layout = 'lightHorizontalLines';
            
                // Debug logging
                console.log('PDF Export Customization Applied');
              }
            },
          ]
        },
      ],
    });
    $('div.head-label').html('<h5 class="card-title mb-0">'+title+'</h5>');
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

  function resetButtonState(button, isEscalated) {
    button.prop('disabled', false);
    if (isEscalated === 'y') {
        button.html('De Escalate');
    } else {
        button.html('Escalate');
    }
  }


  $(document).on('change', '.change_photo_verification_status', function(e) {
    const checkbox = $(this);
    const id = checkbox.data('id');
    const ajaxUpdateStatusUrl = checkbox.data('action');
    
    const newStatus = checkbox.is(':checked') ? 'y' : 'n';
    const statusText = newStatus === 'y' ? 'enable' : 'disable';
    
    Swal.fire({
        title: 'Update Photo Verification Status',
        text: `Are you sure you want to ${statusText} photo verification for this student?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Update',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            checkbox.prop('disabled', true);
            
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "post",
                url: ajaxUpdateStatusUrl,
                dataType: "json",
                data: { 
                    id: id, 
                    status: newStatus 
                },
                success: function(response) {
                    if (response.error) {
                        Swal.fire('Error!', response.error, 'error');
                        // Revert checkbox state
                        checkbox.prop('checked', !checkbox.is(':checked'));
                    } else {
                        Swal.fire('Success!', response.success, 'success')
                            .then(() => {
                                $(dt_ajax_table).DataTable().ajax.reload(null, false);
                            });
                    }
                },
                error: function() {
                    Swal.fire('Error!', 'Something went wrong! Please try again', 'error');
                    // Revert checkbox state
                    checkbox.prop('checked', !checkbox.is(':checked'));
                },
                complete: function() {
                    checkbox.prop('disabled', false);
                }
            });
        } else {
            // User cancelled - revert checkbox state
            checkbox.prop('checked', !checkbox.is(':checked'));
        }
    });
});

  $(document).on('change', '.change_live_streaming_status', function(e) {
      const checkbox = $(this);
      const id = checkbox.data('id');
      const ajaxUpdateStatusUrl = checkbox.data('action');
      const newStatus = checkbox.is(':checked') ? 'y' : 'n';
      const statusText = newStatus === 'y' ? 'enable' : 'disable';
      
      Swal.fire({
          title: 'Update Live Streaming Status',
          text: `Are you sure you want to ${statusText} live streaming for this student?`,
          icon: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes, Update',
          cancelButtonText: 'Cancel'
      }).then((result) => {
          if (result.isConfirmed) {
              checkbox.prop('disabled', true);
              
              $.ajax({
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  },
                  type: "post",
                  url: ajaxUpdateStatusUrl,
                  dataType: "json",
                  data: { 
                      id: id, 
                      status: newStatus 
                  },
                  success: function(response) {
                      if (response.error) {
                          Swal.fire('Error!', response.error, 'error');
                          checkbox.prop('checked', !checkbox.is(':checked'));
                      } else {
                          Swal.fire('Success!', response.success, 'success')
                              .then(() => {
                                  $(dt_ajax_table).DataTable().ajax.reload(null, false);
                              });
                      }
                  },
                  error: function() {
                      Swal.fire('Error!', 'Something went wrong! Please try again', 'error');
                      checkbox.prop('checked', !checkbox.is(':checked'));
                  },
                  complete: function() {
                      checkbox.prop('disabled', false);
                  }
              });
          } else {
              checkbox.prop('checked', !checkbox.is(':checked'));
          }
      });
  });

  // Escalate Toggle
  $(document).on('change', '.escalate-toggle', function(e) {
    const checkbox = $(this);
    const studentId = checkbox.data('student-id');
    const studentName = checkbox.data('student-name');
    const newStatus = checkbox.is(':checked') ? 'y' : 'n';
    
    let title, text;
    if (newStatus === 'y') {
        title = 'Escalate Student';
        text = `Escalating ${studentName} from runtime exam. Are you sure?`;
    } else {
        title = 'De-escalate Student';
        text = `Are you sure you want to de-escalate ${studentName} from runtime exam?`;
    }
    
    Swal.fire({
        title: title,
        text: text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            checkbox.prop('disabled', true);
            
            $.ajax({
                url: updateEscalationUrl,
                method: 'POST',
                data: {
                    assign_exam_student_id: studentId,
                    is_excalate: newStatus,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire('Success!', response.message, 'success')
                            .then(() => {
                                $(dt_ajax_table).DataTable().ajax.reload(null, false);
                            });
                    } else {
                        Swal.fire('Error!', response.message || 'Something went wrong!', 'error');
                        checkbox.prop('checked', !checkbox.is(':checked'));
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error!', 'Failed to update escalation status. Please try again.', 'error');
                    checkbox.prop('checked', !checkbox.is(':checked'));
                },
                complete: function() {
                    checkbox.prop('disabled', false);
                }
            });
        } else {
            checkbox.prop('checked', !checkbox.is(':checked'));
        }
    });
  });

  // Side Modal //
  $(document).on('click', '.side_modal_open', function() {
    //var title = $(this).data('title'),
    var ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){         
        $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
        } else {
          $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })
});