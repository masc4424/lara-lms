'use strict';
var exam_type = 'e';
var dt_ajax_table = '.datatables-ajax-'+exam_type;
//Datatable
window.onload = (function () {
  var page = $('.card-datatable[data-exam-type="'+exam_type+'"]').data('page');
  if (dt_ajax_table.length>0) {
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
        {data: 'examination_id', width: '5%'},
        {data: 'name', name: 'name', width: '15%'},
        {data: 'set_name', name: 'set_name', width: '15%'},
        {data: 'duration', name: 'duration', width: '10%'},
      
      //  {data: 'schedule_exam', name: 'schedule_exam', width: '18%'},
        // {data: 'assign_teacher', name: 'assign_teacher', width: '15%'},
     
        // {data: 'is_scheduled_selective_exam_paper', name: 'is_scheduled_selective_exam_paper', width: '10%'},
        // {data: 'approver_status', name: 'approver_status', width: '10%'},

        // {data: 'off_line_paper_truck', name: 'off_line_paper_truck', width: '10%'},
        {data: 'generate_paper', name: 'generate_paper', width: '10%'},

        {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [

        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.examination_id+'">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        {
          targets: 3,
          render: function (data, type, full, meta) {
            var $data = full['duration'];
            if (typeof $data === 'undefined' || $data == null) {
              return '- -';
            }
            return (
              parseInt($data)+ ' Mins'
            );
          }
        },

        {
          targets: 4,
          render: function (data, type, full, meta) {
            var $status_number = full['is_examination_paper_generate'];
            var $status = {
              'on': { title: 'YES', class: ' bg-label-success' },
              'off': { title: 'NO', class: ' bg-label-warning' },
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
        //     var $status_number = full['is_scheduled_selective_exam_paper'];
        //     var $status = {
        //       'y': { title: 'YES', class: ' bg-label-success' },
        //       'n': { title: 'NO', class: ' bg-label-warning' },
        //     };
        //     if (typeof $status[$status_number] === 'undefined') {
        //       return data;
        //     }
        //     return (
        //       '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
        //     );
        //   }
        // },
        // {
        //   targets: 6,
        //   render: function (data, type, full, meta) {
        //     var $status_number = full['approver_status'];
        //     var $status = {
        //       'i': { title: 'Pending', class: ' bg-label-primary' },
        //       'y': { title: 'Approved', class: ' bg-label-success' },
        //       'n': { title: 'Rejected', class: ' bg-label-danger' },
        //     };
        //     if (typeof $status[$status_number] === 'undefined') {
        //       return data;
        //     }
        //     return (
        //       '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
        //     );
        //   }
        // },

        // {
        //   targets: 7,
        //   render: function (data, type, full, meta) {
        //     var $status_number = full['off_line_examination_paper_status'];
        //     var $status = {
        //       'i': { title: 'Incomplete', class: ' bg-label-danger' },
        //       'c': { title: 'Paper Review complete', class: ' bg-label-success' },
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
        style: 'multi'
      }
    };
    loadDT(dt_ajax_table, config);
    loadSelect2();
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

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

   // Change Status
  $(document).on('click', '.change-generate-paper-status', function() {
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

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      var formData = new FormData(form);
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: formData,
        type: 'POST',
        contentType: false,
        processData: false,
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

   $(document).on('click', '.form-open-pdf', function() {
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
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })
  
});