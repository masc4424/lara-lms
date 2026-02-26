/**
 * DataTables Basic
 */

'use strict';

let fv, offCanvasEl;

window.onload = (function () {
  var dt_basic_table = $('.datatables-basic'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      order: [[1, 'desc']],
      scrollX: true,
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      language: {
        searchPlaceholder: "Search "+title.toLowerCase().replace('today&#039;s', "today's") +" here",
      },
      searching: false,
    });
    $('div.head-label').html('<h5 class="card-title mb-0">'+title+'</h5>');
  }

  loadSelect2();

  // Delete Record
  $('.datatables-basic tbody').on('click', '.delete-record', function () {
    dt_basic.row($(this).parents('tr')).remove().draw();
  });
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