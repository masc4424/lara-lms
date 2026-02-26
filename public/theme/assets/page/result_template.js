'use strict';

//Datatable
window.onload = (function () {
  
  var dt_ajax_table = '.datatables-ajax';

  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrlAccountRole,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'id', name: 'id', width: '5%', searchable: false, orderable: false},
        {data: 'formate', name: 'formate', width: '17%'},
        {data: 'template_name', name: 'template_name', width: '18%', searchable: false},
        {data: 'status', width: '10%', searchable: false},
        {data: 'action', width: '10%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 0,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        {
          targets: 3,
          render: function (data, type, full, meta) {
            var $status_number = full['status'];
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
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
  }

  //====== END Account Role=========//

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
    if(id)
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
  loadDatePicker();
  loadPophover();

  let accountUserImage = document.getElementById('uploadedAvatar');
  const fileInput = document.querySelector('.account-file-input'),
    resetFileInput = document.querySelector('.account-image-reset');



  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      return true;
    }
  });

  // $('#validation-form').validate({
  //   rules: {
  //   },
  //   messages: {},
  //   errorElement: 'span',
  //   errorPlacement: function (error, element) {
  //     error.addClass('invalid-feedback');
  //     element.closest('.form-group').append(error);
  //   },
  //   highlight: function (element, errorClass, validClass) {
  //     $(element).addClass('is-invalid');
  //   },
  //   unhighlight: function (element, errorClass, validClass) {
  //     $(element).removeClass('is-invalid');
  //   },
  //   submitHandler: function(form){
  //     var data = $(form).serialize();
  //     $.ajax({
  //       url: $(form).attr('action'),
  //       data: data,
  //       type: 'POST',
  //       success: function(response) {
  //         console.log(response);
  //         $('.modal[data-id="commonModal"]').modal('hide');
  //         loadDT(dt_ajax_table_role, config_role);
  //         if(response.status == "true"){
  //           Swal.fire({
  //             title: "Result Template",
  //             text:  response.success_details,
  //             icon: 'success',
  //             customClass: {
  //               confirmButton: 'btn btn-primary'
  //             },
  //             buttonsStyling: false
  //           }); 
  //         } else {
  //           Swal.fire({
  //             title: "Result Template",
  //             text:  response.success_details,
  //             icon: 'error',
  //             customClass: {
  //               confirmButton: 'btn btn-primary'
  //             },
  //             buttonsStyling: false
  //           }); 
  //         }
          
  //       },
  //       error: function(XMLHttpRequest, textStatus, errorThrown) {
  //         toastr.error("Something went wrong! Please try again");
  //       }
  //     });
  //   }

  // });

   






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

  $(document).on('change', '.form-check-input', function(event) {
    $('input[name="user_id[]"]:checked').length>0?$(".form-delete-all").removeClass("d-none"):$(".form-delete-all").addClass("d-none");
  });

  $(document).on('submit', '.form-delete-all', function(event) {
    event.preventDefault();
    var data = new Array();
    var title = $(this).data('title'),
        action = $(this).attr('action');
    if($('input[name="user_id[]"]:checked').length==0) {
      toastr.error("Please select atleast one "+title);
      $('button.remove-user[type="submit"]').prop('disabled',false);
      return false;
    }
    Swal.fire({
      title: 'Are you sure you want to delete selected '+title+' ?',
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
          url: action,
          data: $('input[name="user_id[]"]:checked').serialize()+'&user_type='+title,
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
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
          complete: function() {
            loadDT(dt_ajax_table, config);
            $('button.remove-user[type="submit"]').prop('disabled',false);
            $(".form-delete-all").addClass("d-none");
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      } else {
        $('button.remove-user[type="submit"]').prop('disabled',false);
      }
    });    
  });

  $(document).on('click', '#search', function() {
    config.data = {
      mobile_no: $('#mobile_no').val(),
      email : $('#email').val(),
      role : $('#role').val(),
      status : $('#status').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });


 


});
