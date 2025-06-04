'use strict';

$(function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search student here",
      },
      columns: [
        {data: 'name', name: 'u.fname', width: '20%'},
        {data: 'is_active', width: '10%'},
        // {data: 'marks', width: '10%'},
        // {data: 'live_streaming', width: '10%', orderable: false, searchable: false},
        // {data: 'photo_verification', width: '10%', orderable: false, searchable: false}, 
        {data: 'apply_answersheet_upload', name: 'apply_answersheet_upload', width: '10%'},
        {data: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          targets: 2,
          render: function (data, type, full, meta) {
            return (data) ? data : '-'
          }
        },
        { 
          targets: [2, 3], 
          orderable:  false,
        }
      ],
      order: [],
      pageLength: 20
    };
    loadDT(dt_ajax_table, config);
    loadSelect2();
  } 

  loadSelect2();

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  $(document).on('change', '.search-data', function() {
    config.data = {
      sort_by : $('#sort_by').val(),
      section : $('#section').val(),
      status : $('#status').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });
  
//   $(document).on('click', '.escalate-btn', function(e) {
//     e.preventDefault();
    
//     const button = $(this);
//     const studentId = button.data('student-id');
//     const studentName = button.data('student-name');
//     const isEscalated = button.data('is-escalated') || 'n';
    
//     let title, text, confirmButtonText;
    
//     if (isEscalated === 'y') {
//         title = 'De-escalate Student';
//         text = `Are you sure you want to de-escalate ${studentName} from runtime exam?`;
//         confirmButtonText = 'Yes';
//     } else {
//         title = 'Escalate Student';
//         text = `Escalating ${studentName} from runtime exam. Are you sure?`;
//         confirmButtonText = 'Yes';
//     }

//     Swal.fire({
//         title: title,
//         text: text,
//         icon: 'warning',
//         showCancelButton: true,
//         confirmButtonColor: '#3085d6',
//         cancelButtonColor: '#d33',
//         confirmButtonText: confirmButtonText,
//         cancelButtonText: 'No'
//     }).then((result) => {
//         if (result.isConfirmed) {
//             button.prop('disabled', true);
//             button.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');
            
//             $.ajax({
//                 url: updateEscalationUrl, 
//                 method: 'POST',
//                 data: {
//                     assign_exam_student_id: studentId,
//                     is_excalate: isEscalated === 'y' ? 'n' : 'y',
//                     _token: $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: function(response) {
//                     if (response.success) {
//                         Swal.fire(
//                             'Success!',
//                             response.message,
//                             'success'
//                         ).then(() => {
//                             $(dt_ajax_table).DataTable().ajax.reload(null, false);
//                         });
//                     } else {
//                         Swal.fire(
//                             'Error!',
//                             response.message || 'Something went wrong!',
//                             'error'
//                         );
//                         // Reset button state
//                         resetButtonState(button, isEscalated);
//                     }
//                 },
//                 error: function(xhr, status, error) {
//                     Swal.fire(
//                         'Error!',
//                         'Failed to update escalation status. Please try again.',
//                         'error'
//                     );
//                     resetButtonState(button, isEscalated);
//                 }
//             });
//         }
//     });
// });

function resetButtonState(button, isEscalated) {
    button.prop('disabled', false);
    if (isEscalated === 'y') {
        button.html('De Escalate');
    } else {
        button.html('Escalate');
    }
}

// $(document).on('click', '.change_photo_verification_status', function(e) {
//   e.preventDefault();
  
//   const button = $(this);
//   const id = button.data('id');
//   const status = button.data('inverse-status');
//   const ajaxUpdateStatusUrl = button.data('action');
  
//   if (!id || !status) {
//       Swal.fire(
//           'Error!',
//           'Missing required data for status update',
//           'error'
//       );
//       return;
//   }
  
//   const statusText = status === 'y' ? 'enable' : 'disable';
  
//   Swal.fire({
//       title: 'Update Photo Verification Status',
//       text: `Are you sure you want to ${statusText} photo verification for this student?`,
//       icon: 'warning',
//       showCancelButton: true,
//       confirmButtonColor: '#3085d6',
//       cancelButtonColor: '#d33',
//       confirmButtonText: 'Yes, Update',
//       cancelButtonText: 'Cancel'
//   }).then((result) => {
//       if (result.isConfirmed) {
//           button.prop('disabled', true);
//           const originalHtml = button.html();
//           button.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...');
          
//           $.ajax({
//               headers: {
//                   'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//               },
//               type: "post",
//               url: ajaxUpdateStatusUrl,
//               dataType: "json",
//               data: {id: id, status: status},
//               success: function(response) {
//                   if (response.error) {
//                       Swal.fire(
//                           'Error!',
//                           response.error,
//                           'error'
//                       );
//                   } else {
//                       Swal.fire(
//                           'Success!',
//                           response.success,
//                           'success'
//                       ).then(() => {
//                           // Reload the DataTable to reflect updated status
//                           $(dt_ajax_table).DataTable().ajax.reload(null, false);
//                       });
//                   }
//               },
//               error: function(XMLHttpRequest, textStatus, errorThrown) {
//                   Swal.fire(
//                       'Error!',
//                       'Something went wrong! Please try again',
//                       'error'
//                   );
//               },
//               complete: function() {
//                   button.prop('disabled', false);
//                   button.html(originalHtml);
//               }
//           });
//       }
//   });
// });


$(document).on('change', '.change_photo_verification_status', function(e) {
    const checkbox = $(this);
    const id = checkbox.data('id');
    const ajaxUpdateStatusUrl = checkbox.data('action');
    
    // Fix: When checked = required ('y'), when unchecked = not required ('n')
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

    $(document).on('click', '.change-reupload-answersheet-approve-status', function() {
        var id = $(this).data('id'),
            status = $(this).data('inverse-status'),
            ajaxUpdateStatusUrl = $(this).data('action');
        if(id && status)
        {
        $.ajax({
            headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type:"post",
            url: ajaxUpdateStatusUrl,
            dataType : "json",
            data: {id:id,status:status},
            success:function(response){
            if(response.error) {
                toastr.error(response.error);
            } else { 
                toastr.success(response.success);
                loadDT(dt_ajax_table, config);
            }
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
            }
        });
        }   
    })
});