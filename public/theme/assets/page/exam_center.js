'use strict';
var exam_type = 'e';
var dt_ajax_table = '.datatables-ajax-'+exam_type;
var dt_static_table = '.datatables-static';
//Datatable
window.onload = (function () {
  var page = $('.card-datatable[data-exam-type="'+exam_type+'"]').data('page');
  if ($(dt_ajax_table).length>0) {
    var config = {
      url: $('.card-datatable[data-exam-type="'+exam_type+'"]').data('ajax-url'),
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      data: {
        datatable:true,
        exam_type:exam_type,
      },
      columns: [
        // {data: 'examination_id', width: '5%'},
        {data: 'name', name: 'name', width: '18%'},
        {data: 'assign_student', name: 'assign_student', width: '10%'},
        {data: 'schedule_exam', name: 'schedule_exam', width: '22%'},
        {data: 'assign_teacher', name: 'assign_teacher', width: '10%'},
        // {data: 'is_proctoring_exam', name: 'is_proctoring_exam', width: '10%'},
        {data: 'examination_step_complete', name: 'examination_step_complete', width: '10%'},
        // {data: 'off_line_paper_truck', name: 'off_line_paper_truck', width: '13%'},
        {data: 'action', name: 'action', width: '17%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        // {
        //   targets: 0,
        //   searchable: false,
        //   orderable: false,
        //   render: function (data, type, full, meta) {
        //     return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.examination_id+'">';
        //   },
        //   checkboxes: {
        //     selectRow: true,
        //     selectAllRender: '<input type="checkbox" class="form-check-input">'
        //   }
        // },
        // {
        //   targets: 4,
        //   render: function (data, type, full, meta) {
        //     var $status_number = full['is_proctoring_exam'];
        //     var $status = {
        //       'y': { title: 'YES', class: ' bg-label-success' },
        //       'n': { title: 'No', class: ' bg-label-warning' }
        //     };
        //     if (typeof $status[$status_number] === 'undefined') {
        //       return data;
        //     }
        //     return (
        //       '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
        //     );
        //   }
        // },
        {
          targets: 4,
          render: function (data, type, full, meta) {
            var $status_number = full['examination_step_complete'];
            var $status = {
              'on': { title: 'Generated', class: ' bg-label-success' },
              'off': { title: 'In Progress', class: ' bg-label-warning' },
              'complete': { title: 'Completed', class: ' bg-label-success' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },

        // {
        //   targets: 5,
        //   render: function (data, type, full, meta) {
        //     var $status_number = full['off_line_examination_paper_status'];
        //     var $status = {
        //       'i': { title: 'Incomplete', class: ' bg-label-danger' },
        //       'c': { title: 'Completed By Creater', class: ' bg-label-warning' },
        //       'rp': { title: 'Under print Varification', class: ' bg-label-info' },
        //       'wp': { title: 'Wait for print', class: ' bg-label-info' },
        //       'p': { title: 'print complete', class: ' bg-label-success' },
        //     };
        //     if (typeof $status[$status_number] === 'undefined') {
        //       return data;
        //     }
        //     return (
        //       '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
        //     );
        //   }
        // },

        { 
          targets: 5, 
          orderable:  false
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
    loadSelect2();
  }

  function loadStudentAttendance()
  {
    var config1 = {
      language: {
        searchPlaceholder: "Search Student here",
      },
      scrollY: '260px',
      info: true,
      lengthChange:false,
      paging: false,
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            var isChecked = (full[1] == 'p' ? 'checked' : '');
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="assign_exam_student_id[]" value="'+data+'" '+isChecked+'>';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        {
          targets: 1,
          visible:false
        }
      ],
      order: []
    };
    loadStaticDT(dt_static_table, config1);
  }


  $(document).on('click', '#search', function() {
    config.data = {
 
      exam_name: $('#exam_name').val(),
      sort_by : $('#sort_by').val(),
      status : $('#status').val(),
      exam_type : exam_type,
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    exam_type = $(e.target).data("exam-type");
    dt_ajax_table = '.datatables-ajax-'+exam_type;
    page = $('.card-datatable[data-exam-type="'+exam_type+'"]').data('page');
    config.url = $('.card-datatable[data-exam-type="'+exam_type+'"]').data('ajax-url')
    config.language = {
      searchPlaceholder: "Search "+page.toLowerCase()+" here",
    };
    config.data = {
      datatable:true,
      exam_type:exam_type,
    };
    loadDT(dt_ajax_table, config);
  });

  // Get Form
  $(document).on('click', '.form-open', function() {
    var id = $(this).data('id'),
        title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      data:{id:id},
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
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadDateTimePicker();
          loadStudentAttendance();
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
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

  // Change Status
  $(document).on('click', '.change-is_proctoring_exam', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
    var ajaxFormUrl = $(this).data('action');
    if(id && status)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxFormUrl,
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

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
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
            loadDT(dt_ajax_table, config);
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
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
      start_time: {
        required: true,
      },
      end_at: {
        required: true,
      },
      academic_group_id: {
        required: true,
      },
      academic_struct_id: {
        required: true,
      },
      course_template_header_id: {
        required: true,
      }
    },
    messages: {
      start_time: {
        required: "Please choose start date & time",
      },
      end_at: {
        required: "Please choose end date & time",
      },
      academic_group_id: {
        required: "Select atleast one group",
      },
      academic_struct_id: {
        required: "Select atleast one level",
      },
      course_template_header_id: {
        required: "Choose one template",
      }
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

  $(document).on('click', '.result-reprocess', function(event) {
    event.preventDefault();
    var examTitle = $(this).data('title'),
        examination_id = $(this).data('examination-id'),
            action = $(this).data('action');
    Swal.fire({
      title: 'Are you sure you want to Re Process the result of '+examTitle+' ?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"POST",
          url: action,
          dataType: 'json',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              loadDT(dt_ajax_table, config);
              Swal.fire({
                title: response.success,
                text:  response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }); 
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });    
  });

  $(document).on('submit', '.form-exam-delete', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    Swal.fire({
      title: 'Are you sure you want to delete '+termText+' ?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $.ajax({
          url: action,
          data: data,
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              loadDT(dt_ajax_table, config);
              Swal.fire({
                title: response.success,
                text:  response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }); 
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });    
  });

  $(document).on('click', '.form-open-slot', function() {
    var id = $(this).data('id'),
        title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      data:{id:id},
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
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadDatePicker();
          $('.modal[data-id="commonModal"] select').each(function() {
            $(this).select2({
              dropdownParent: $('.modal[data-id="commonModal"]')
            });
          });
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  $(document).on('click', '.remove-schedule', function(e) {
    e.preventDefault();
    
    let $this = $(this);
    let examId = $this.data('id');
    let examName = $this.data('title');
    let actionUrl = $this.data('action');
    
    Swal.fire({
        title: 'Are you sure you want to remove the schedule for ' + examName + '?',
        text: "Students will no longer be able to see or access this exam.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Remove',
        cancelButtonText: 'Cancel',
        customClass: {
            confirmButton: 'btn btn-danger me-3',
            cancelButton: 'btn btn-label-secondary'
        },
        buttonsStyling: false
    }).then(function (result) {
        if (result.value) {
            $.ajax({
                url: actionUrl,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: examId
                },
                beforeSend: function() {
                    $this.prop('disabled', true);
                },
                success: function(response) {
                    if (response.error) {
                        toastr.error(response.error);
                        $this.prop('disabled', false);
                    } else {
                        // Reload the DataTable
                        loadDT(dt_ajax_table, config);
                        
                        // Show success message
                        Swal.fire({
                            title: 'Removed!',
                            text: response.success || 'Schedule removed successfully',
                            icon: 'success',
                            customClass: {
                                confirmButton: 'btn btn-primary'
                            },
                            buttonsStyling: false
                        });
                    }
                },
                error: function(xhr) {
                    toastr.error('An error occurred while removing the schedule');
                    $this.prop('disabled', false);
                }
            });
        }
    });
  });

});
$(document).ready(function() {
$('#sort_by').select2();
$('#status').select2();
});

$(document).ready(function() {
    $(document).on('change', '#end_date', function() {
        var selectedDate = $(this).val();
        console.log('Date selected:', selectedDate);
        
        if (selectedDate) {
            $.ajax({
                url: slotByDate,
                type: 'GET',
                data: {
                    date: selectedDate,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                beforeSend: function() {
                    console.log('Sending AJAX request...');
                },
                success: function(response) {
                    console.log('Success response:', response);
                    let $slotSelect = $('#exam_slot_id');
                    $slotSelect.empty().append('<option value="">Select Slot</option>');
                    
                    if(response.success && response.slots.length > 0){
                        $.each(response.slots, function(index, slot) {
                            $slotSelect.append('<option value="' + slot.id + '">' + slot.display + '</option>');
                        });
                    } else {
                        $slotSelect.append('<option value="">No slots available</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('AJAX Error:', {xhr: xhr, status: status, error: error});
                    console.log('Response Text:', xhr.responseText);
                }
            });
        }
    });
});