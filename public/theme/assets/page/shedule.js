'use strict';

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');

  if (dt_ajax_table.length > 0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      processing: true, //processing:true changed from processing:false as instructed by Amit da so that loader is displayed while datatable loading

      columns: [
        { data: 'routine_header_id', name: 'routine_header_id', width: '5%', visible: false },
        { data: 'category_name', name: 'category_name', width: '20%' },
        { data: 'term_name', name: 'term_name', width: '10%', visible: false},
        { data: 'p_name', name: 'p_name', width: '10%', visible: false },
        { data: 'c_title', name: 'c_title', width: '20%' },
        { data: 'time', name: 'time', width: '10%', visible: false },
        { data: 'date_from', name: 'date_from', width: '10%', visible: false },
        { data: 'date_to', name: 'date_to', width: '10%', visible: false },
        { data: 'schedule', name: 'schedule', width: '20%' },
        { data: 'teacher', name: 'teacher', width: '15%' },
        { data: 'is_active_time', name: 'is_active_time', width: '10%' },
        { data: 'action', name: 'action', width: '10%' },
      ],
      columnDefs: [
        {
          targets: 10,
          orderable: false,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active_time'];
            var $status = {
              'R': { title: 'Live', class: 'bg-label-danger'},
              'INACT': { title: 'Inactive', class: 'bg-label-secondary' },
              'YTS': { title: 'Upcoming', class: 'bg-label-warning'},
              'CON':{title: 'Conducted', class: 'bg-label-success'},
              'NOTCON':{title: 'Not Conducted', class: 'bg-label-secondary'},
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        {
          targets: 8,
          orderable: false,
          render: function (data, type, full, meta) {
            if (full.start_time && full.end_time) {
              var startDateTime = new Date(full.date_from + ' ' + full.time);
              var endDateTime = new Date(full.date_to + ' ' + full.end_time);
              var startDateString = startDateTime.toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' });
              var startTimeString = startDateTime.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
              var endDateString = endDateTime.toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' });
              var endTimeString = endDateTime.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        
              var startDate = new Date(full.date_from);
              var endDateLabel;
        
              var tomorrow = new Date(startDate);
              tomorrow.setDate(startDate.getDate() + 1);
        
              if (startDateString === endDateString) {
                endDateLabel = 'same day';
              } else if (endDateTime.toDateString() === tomorrow.toDateString()) {
                endDateLabel = 'tomorrow';
              } else {
                endDateLabel = endDateString;
              }
        
              return '<div>' + startDateString + ' at ' + startTimeString + '</div><small class="text-muted">Ends ' + (endDateLabel === 'same day' ? 'on the same day' : (endDateLabel === 'tomorrow' ? 'tomorrow' : 'on ' + endDateLabel)) + ' at ' + endTimeString + '</small>';
            } else {
              return '<a href="javascript:void(0);" class="btn btn-primary btn-sm form-open" data-id="' + full.routine_header_id + '" data-action="' + route('routine.schedule_exam') + '" data-title="Schedule Now">Schedule Now</a>';
            }
          }
        },
        // {
        //   targets: 8, 
        //   render: function (data, type, full, meta) {
        //     var imageExist = `${AWS_PATH}`;
        //     var imageUrl = `${AWS_PATH_SHOW}/profile_img/${full.teacher_image}`;
        //     return `
        //       <div class="d-flex flex-wrap">
        //         <div class="avatar me-3">
        //           <img src="${imageUrl}" alt="" class="rounded-circle" />
        //         </div>
        //         <div>
        //           <h6 class="mb-0">${full.teacher}</h6>
        //           <small>${full.teacher_section}</small>
        //         </div>
        //       </div>`;
        //   }
        // }               
      ],
      order: []
    };
    loadDT(dt_ajax_table, config);
  }

  loadSelect2();


  $(document).on('click', '#search', function() {
    config.data = {
      term_id: $('#term_id').val(),
      program_id: $('#program_id').val(),
      course_id: $('#course_id').val(),
      teacher_id: $('#teacher').val(),
      category_id : $('#category_id').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  // Change Status
  $(document).on('click', '.change-status', function() {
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
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
  });
  $('#validation-form').validate({
    rules: {
      term_name: {
        required: true,
      },
      academic_group_id: {
        required: true,
      },
      academic_struct_id: {
        required: true,
      },
      start_date: {
        required: true,
      },
      end_date: {
        required: true,
      }
    },
    messages: {
      term_name: {
        required: "Please enter a title for the term",
      },
      academic_group_id: {
        required: "Select atleast one group",
      },
      academic_struct_id: {
        required: "Select atleast one level",
      },
      start_date: {
        required: "Choose term start date",
      },
      end_date: {
        required: "Choose term end date",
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

  $('#validation-delete-form').validate({
    rules: {
      start_date: {
        required: true,
      }
    },
    messages: {
      start_date: {
        required: "Choose from date",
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
    },
    submitHandler: function(form){
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
          $('.modal[data-id="deleteScheduleModal"]').modal('hide');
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
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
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
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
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
  })

  // Get Form
  $(document).on('click', '.form-modify-delete', function() {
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
        $('.modal[data-id="deleteScheduleModal"] .modal-title').html(title);
        $('.modal[data-id="deleteScheduleModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="deleteScheduleModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="deleteScheduleModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="deleteScheduleModal"]').modal('hide');
        } else {
          $('.modal[data-id="deleteScheduleModal"] form').attr('action',data.action)
          $('.modal[data-id="deleteScheduleModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="deleteScheduleModal"] .modal-body').html(data.html);
          $('.modal[data-id="deleteScheduleModal"]').modal('show');
          loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  $(document).on('submit', '.form-delete', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    Swal.fire({
      title: 'No attendance has been recorded for this schedule. Deleting it will permanently remove all associated classes.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, Delete Schedule',
      cancelButtonText: 'Cancel',
      customClass: {
        confirmButton: 'btn btn-danger me-3',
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

});