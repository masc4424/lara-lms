'use strict';

$(function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');
  
  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        // {data: 'examination_schedule_id', width: '5%'},
        {data: 'schedule_title', name: 'schedule_title', width: '15%'},
        {data: 'schedule_on', name: 'schedule_on', width: '15%'},
        {data: 'publish_date', name: 'publish_date', width: '15%'},
        {data: 'term_name', name: 'term_name', width: '10%'},
        {data: 'degree', name: 'degree', width: '10%'},
        {data: 'is_active', name: 'is_active', width: '10%'},
        {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        // {
        //   targets: 0,
        //   searchable: false,
        //   orderable: false,
        //   render: function (data, type, full, meta) {
        //     return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
        //   },
        //   checkboxes: {
        //     selectRow: true,
        //     selectAllRender: '<input type="checkbox" class="form-check-input">'
        //   }
        // },
        {
          targets: 5,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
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
          targets: 6, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {
    config.data = {
      name: $('#name').val(),
      status : $('#status').val(),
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

  loadSelect2();
  loadPophover();
  loadDatePicker();
  
  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      return true;
    }
  });
  $('#validation-form').validate({
    rules: {
      examination_name_id: {
        required: true,
      },
      schedule_title: {
        required: true,
      },
      start_date: {
        required: true,
      },
      end_date: {
        required: true,
      },
      term_id: {
        required: true,
      },
      /*program_id: {
        required: true,
      },*/
    },
    messages: {
      examination_name_id: {
        required: "Please choose examination name",
      },
      schedule_title: {
        required: "Please enter schedule title",
      },
      start_date: {
        required: "Please choose a start date",
      },
      end_date: {
        required: "Please choose a end date",
      },
      term_id: {
        required: "Select a term",
      },
      program_id: {
        required: "Select a program",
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
  
  $(document).on('submit', '.form-delete', function(event) {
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
});

$('input[name="is_modified_schedule"]').on("change",function(){
  "n"==$(this).val()?$('#modified_schedule_id').val("").change().attr("disabled",!0).attr("required",!1):$('#modified_schedule_id').attr("disabled",!1).attr("required",!0)
});

function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

$(document).on("click", ".delete-course", function () {
  event.preventDefault();
  
  var row = $(this).closest(".accordion-item");
  var schedule_id = $(this).data("schedule-id");
  var course_id = $(this).data("course-id");
  var csrfToken = getCsrfToken(); // Get CSRF token dynamically
  var action = "/exam-schedule/" + schedule_id + "/course/" + course_id;

  console.log("Schedule ID:", schedule_id);
  console.log("Course ID:", course_id);
  console.log("CSRF Token:", csrfToken); // Debugging

  Swal.fire({
      title: 'Are you sure? Deleting this course will remove it from multiple programs!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Force Delete',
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
              type: 'DELETE',
              headers: {
                  "X-CSRF-TOKEN": csrfToken
              },
              success: function(response) {
                  if (response.success) {
                      Swal.fire({
                          title: response.success,
                          text: response.success_details,
                          icon: 'success',
                          customClass: {
                              confirmButton: 'btn btn-primary'
                          },
                          buttonsStyling: false
                      }).then(() => {
                          row.remove(); // Remove deleted course from UI
                      });
                  } else {
                      toastr.error(response.message);
                  }
              },
              error: function() {
                  toastr.error("Something went wrong! Please try again.");
              }
          });
      }
  });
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
        
          var scheduleId = $('.form-open').data('schedule-id');
          $('.modal[data-id="commonModal"] form').append('<input type="hidden" name="schedule_id" value="' + scheduleId + '">');
          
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