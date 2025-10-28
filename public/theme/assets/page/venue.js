'use strict';

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';

  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'venue_id', name: 'venue_id', width: '5%'},
        {data: 'center', name: 'center', width: '20%'},
        {data: 'venue_type_name', name: 'venue_type_name', width: '20%'},
        {data: 'name', name: 'name', width: '20%'},
        {data: 'code', name: 'code', width: '20%'},
        {data: 'total_capacity', name: 'total_capacity', width: '20%'},
        {data: 'actual_capacity', name: 'actual_capacity', width: '20%'},
        {data: 'default_status', name: 'default_status', width: '10%'},
        {data: 'is_exam_venue', name: 'is_exam_venue', width: '10%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          visible:false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        {
          targets: 8,
          render: function (data, type, full, meta) {
            var $status_number = full['is_exam_venue'];
            var $status = {
              'y': { title: 'Yes', class: ' bg-label-success' },
              'n': { title: 'No', class: ' bg-label-warning' },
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
          targets: 9, 
          orderable:  false
        }
      ],
      order: [],
      select:{
        style:"multi",
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
  }



  $(document).on('click', '#search', function() {
    config.data = {
      name : $('#name').val(),
      code : $('#code').val(),
      term_id : $('#term_id').val(),
      program_id : $('#program_id').val(),
      course_type : $('#course_type').val(),
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  $(document).on('click', '.change-default-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('status');
    var action = $(this).data('action');
    var actionText = action === 'set' ? 'set as default' : 'remove default status';
    
    if(id && status) {
      Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to ' + actionText + ' for this venue?',
        icon: 'question',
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
            type:"post",
            url: ajaxChangeDefaultStatusUrl,
            dataType : "json",
            data: {id:id, status:status},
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
      });
    }   
  });

  // Change Exam Venue Status
  $(document).on('click', '.change-exam-venue', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');

    if(id && status) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "post",
        url: ajaxExamVenueUrl,
        dataType: "json",
        data: {id:id, status:status},
        success: function(response) {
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
  });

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

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){

      return true;
      /*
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

      */
    }
  });
  $('#validation-form').validate({
    rules: {
      venue_name: {
        required: true,
      },
      parent_venue_id: {
          required: function(element) {
              var isRoom = $('#venue_type_id option:selected').data('is-room'); 
              return isRoom === 'y';
          }
      }
      // code: {
      //   required: true,
      // },
      // total_capacity: {
      //   required: true,
      // },
      // actual_capacity: {
      //   required: true,
      //   number: true,
      //   max: function () {
      //       return parseInt($('#total_capacity').val()); // Ensure actual_capacity ≤ total_capacity
      //   }
      // }
      /*,
      code_numeric: {
        required: true,
      },
      phone: {
        required: true,
      },
      email: {
        required: true,
      },
      country_id: {
        required: true,
      },
      state_id: {
        required: true,
      },
      city_id: {
        required: true,
      },
      pin: {
        required: true,
      },
      address: {
        required: true,
      }*/
      
    },
    messages: {
      venue_name: {
        required: "Please enter a venue_name",
      },
        parent_venue_id: {
            required: "Please select parent venue",
        }
      // code: {
      //   required: "Please enter code",
      // },
      // actual_capacity: {
      //   required: "Please enter actual capacity",
      //   number: "Please enter a valid number",
      //   max: "Actual capacity cannot be greater than total capacity",
      // }
      /*,
      code_numeric: {
        required: "Please enter code numeric",
      },
      
      total_capacity: {
        required: "Please enter total capacity",
      },
      phone: {
        required:" Please enter phone",
      },
      email: {
        required: "Please enter email",
      },
      country_id: {
        required: "Please enter country",
      },
      state_id: {
        required: "Please enter state",
      },
      city_id: {
        required:" Please enter city",
      },
      pin: {
        required: "Please enter pincode",
      },
      address: {
        required: "Please enter address",
      }*/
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

  $(document).on('change', '#venue_type_id', function() {
      var venueTypeId = $(this).val();

      $('#dynamic_room_type').html('');

      if (venueTypeId) {
          $.ajax({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "GET",
              url: roomType,  
              data: { venue_type_id: venueTypeId },
              success: function(data) {
                   $('#dynamic_room_type').html(data);
                  loadSelect2();
              },
              error: function(xhr, textStatus, errorThrown) {
                  console.error(xhr.responseText);
              }
          });
      }
  });


});

loadSelect2();