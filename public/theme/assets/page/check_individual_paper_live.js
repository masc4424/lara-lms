'use strict';

window.onload = (function () {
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
        rowCallback: function (row, data, index) {
            if(data.is_excalate === "y") {
                $(row).addClass('table-danger');
            }
        },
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
$(document).on('click', '.escalate-toggle:disabled, .change_photo_verification_status:disabled, .change_live_streaming_status:disabled', function(e) {
    e.preventDefault();
    e.stopPropagation();
    return false;
});

$(document).on('change', '.escalate-toggle:disabled, .change_photo_verification_status:disabled, .change_live_streaming_status:disabled', function(e) {
    e.preventDefault();
    e.stopPropagation();
    return false;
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

    // Add this to your existing JavaScript file

    $(document).on('click', '.send-exam-link-btn', function(e) {
        e.preventDefault();
        
        const button = $(this);
        const assignExamStudentId = button.data('assign-exam-student-id');
        const examinationId = button.data('examination-id');
        const ajaxUrl = button.data('action');
        
        // Disable button to prevent multiple clicks
        button.prop('disabled', true);
        const originalText = button.html();
        button.html('<span class="spinner-border spinner-border-sm me-1"></span>Sending...');
        
        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "POST",
            url: ajaxUrl,
            dataType: "json",
            data: {
                assign_exam_student_id: assignExamStudentId,
                examination_id: examinationId
            },
            success: function(response) {
                if (response.error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.error
                    });
                } else {
                    const countText = response.count > 1 
                        ? ` (Generated ${response.count} times)` 
                        : '';
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        html: `
                            <p>${response.success}</p>
                            ${response.link ? `
                                <div class="mt-3">
                                    <label class="form-label fw-bold">Generated Link:</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" value="${response.link}" id="generatedLink" readonly>
                                        <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard()">
                                            <i class="ti ti-copy"></i>
                                        </button>
                                    </div>
                                </div>
                            ` : ''}
                        `,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Reload DataTable to show updated data
                        if ($(dt_ajax_table).length > 0) {
                            $(dt_ajax_table).DataTable().ajax.reload(null, false);
                        }
                    });
                }
            },
            error: function(xhr, status, error) {
                let errorMessage = 'Something went wrong! Please try again';
                
                if (xhr.responseJSON && xhr.responseJSON.error) {
                    errorMessage = xhr.responseJSON.error;
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: errorMessage
                });
            },
            complete: function() {
                // Re-enable button
                button.prop('disabled', false);
                button.html(originalText);
            }
        });
    });

    // Helper function to copy link to clipboard
    function copyToClipboard() {
        const linkInput = document.getElementById('generatedLink');
        linkInput.select();
        document.execCommand('copy');
        
        toastr.success('Link copied to clipboard!');
    }

    // Add this to your JavaScript file
    $(document).on('submit', '.reset-upload-form', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const actionUrl = form.attr('action');
        const studentName = form.find('input[name="student_name"]').val();
        
        Swal.fire({
            title: 'Are you sure?',
            html: `Do you want to reset the answer sheet upload for <strong>${studentName}</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, reset it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Processing...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                $.ajax({
                    url: actionUrl,
                    type: 'POST',
                    data: form.serialize(),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Reset!',
                                text: response.message,
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#3085d6'
                            }).then(() => {
                                // Reload datatable after clicking OK
                                $('.dataTable').DataTable().ajax.reload(null, false);
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: response.message || 'Something went wrong.',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#3085d6'
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Failed to reset upload.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: errorMessage,
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#3085d6'
                        });
                    }
                });
            }
        });
    });
});