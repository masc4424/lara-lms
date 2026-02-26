'use strict';

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  var validateForm = false;

  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrlAccountRole,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      searching: false,
      columns: [
        {data: 'id', name: 'id', width: '5%', searchable: false, orderable: false},
        {data: 'full_name', name: 'users.full_name', width: '20%'},
        {data: 'email', name: 'users.email', width: '20%'},
        {data: 'dob', name: 'dob', width: '10%'},
        {data: 'account_name', name: 'account_name', width: '10%', searchable: false},
        // {data: 'section_name', name: 'section_name', width: '10%', searchable: false},
        {data: 'role_name', name: 'role_name', width: '10%', searchable: false},
        {data: 'mobile', name: 'users.mobile', width: '10%'},
        {data: 'verified', width: '10%', searchable: false, class: 'text-center'},
        {data: 'status', width: '10%', searchable: false},
        {data: 'action', width: '10%', visible:isActionVisible, orderable: false, searchable: false, className: "text-center"}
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
          targets: 2,
          render: function ( data, type, row ) {
            if(data) {
              var role_array = data.split(',');
              return role_array.length > 1 ? role_array[0]+'<a href="javascript:void(0);" data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" data-bs-content="'+role_array.join(', ')+'" data-bs-original-title="ROLE"> +'+(role_array.length-1)+' more</a>' : data;
            } else {
              return data;
            }
          }
        },
        {
          targets: 3,
          render: function ( data, type, row ) {
            if(data) {
              var account_array = data.split(',');
              return account_array.length > 1 ? account_array[0]+'<a href="javascript:void(0);" data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" data-bs-content="'+account_array.join(', ')+'" data-bs-original-title="Account"> +'+(account_array.length-1)+' more</a>' : data;
            } else {
              return data;
            }
          }
        },
        {
          targets: 7,
          render: function (data, type, full, meta) {
            var $status_number = full['verified'];
            var $status = {
              '1': { title: 'Done', class: 'ti-shield-check text-success' },
              '0': { title: 'Pending', class: 'ti-shield-x text-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<i class="ti ' + $status[$status_number].class + ' fs-3"></i>'
            );
          }
        },
        {
          targets: 8,
          render: function (data, type, full, meta) {
            var $status_number = full['status'];
            var $status = {
              '1': { title: 'Active', class: ' bg-label-success' },
              '0': { title: 'Inactive', class: ' bg-label-danger' },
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


  // Datatable for Account & Role //

    var dt_ajax_table_role = '.datatables-ajax-a';

  if ($(dt_ajax_table_role).length>0) {
    var columnsConfig = [
      { data: 'account_name', name: 'account_name', width: '13%' },
      { data: 'role_name', name: 'role_name', width: '5%' }
    ];
    if (!isStudent) {
      columnsConfig.push({
        data: 'action',
        width: '10%',
        orderable: false,
        searchable: false,
        className: "text-center"
      });
    }
    var config_role = {
      searching: false,
      paging: false,
      ordering: false,
      info:false,
      lengthChange:false,
      url: ajaxUrlAccountRole,
      columns: columnsConfig,
        
      columnDefs: [
      ],
    };
    loadDT(dt_ajax_table_role, config_role);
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

  if (accountUserImage) {
    const resetImage = accountUserImage.src;
    fileInput.onchange = () => {
      if (fileInput.files[0]) {
        accountUserImage.src = window.URL.createObjectURL(fileInput.files[0]);
        resetFileInput.classList.remove('d-none');
      }
    };
    resetFileInput.onclick = () => {
      fileInput.value = '';
      accountUserImage.src = resetImage;
      resetFileInput.classList.add('d-none');
    };
  }

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      if($(form).attr('id') == 'validation-form-2' && validateForm == false)
      {
        Swal.fire({
          title: "Are you sure you want to deactivate your account?",
          text: 'Once you deactivate your account, there is no going back. Please be certain.',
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
            validateForm = true;
            $(form).submit();
          } else {
            $('button[type="submit"]').prop('disabled', false);
          }
        });
      }
      else
      {
        return true;
      }
    }
  });


  $('#validation-form-1').validate({
    rules: {
      fname: {
        required: true,
        lettersonly: true
      },
      mname: {
        lettersonly: true
      },
      lname: {
        required: true,
        lettersonly: true
      },
      gender: {
        required: true,
      },
      email: {
        required: true,
        email: true,
        // remote: "/check-unique-email/"
      },
      mobile: {
        required: true,
        digits:true,
        minlength:10,
        maxlength:10,
      },
      dob: {
        required: true,
      },
      roll_no: {
        required: (isStudent) ? true : false,
      },
      role: {
        required: (requiredRole) ? true : false,
      },
      academic_struct_id: {
        required: true,
      },
      term_id: {
        required: (isStudent) ? true : false,
      },
      university_program_id: {
        required: (isStudent) ? true : false,
      },
      program_id: {
        required: (isStudent) ? true : false,
      },
      // employee_id: {
      //   required: (!isStudent) ? true : false,
      // },
      pin_code: {
        number: true
      },
      rpin_code: {
        number: true
      },
      identification_number:{
        required: true
      }
    },
    messages: {
      fname: {
        required: "Please enter first name",
        lettersonly: "Name field should allow only characters"
      },
      mname: {
        lettersonly: "Name field should allow only characters"
      },
      lname: {
        required: "Please enter last name",
        lettersonly: "Name field should allow only characters"
      },
      gender: {
        required: "Please choose gender",
      },
      email: {
        required: "Please enter email id",
        email: "Please enter a valid email",
        // remote: "Email Id already Exists"
      },
      mobile: {
        required: "Please enter mobile number",
        digits: "Please enter 10 digit mobile number",
        minlength: "Please enter 10 digit mobile number",
        maxlength: "Please enter 10 digit mobile number"
      },
      dob: {
        required: "Please enter date of birth",
      },
      roll_no: {
        required: "Please enter student id",
      },
      role: {
        required: "Please select a role",
      },
      academic_struct_id: {
        required: "Please select an account",
      },
      term_id: {
        required: "Please select a term",
      },
      university_program_id: {
        required: "Please select a program",
      },
      program_id: {
        required: "Please select a semester",
      },
      // employee_id: {
      //   required: "Please enter an employee id",
      // },
      pin_code: {
        number: "Pincode should allow only number"
      },
      rpin_code: {
        number: "Pincode should allow only number"
      },
      identification_number:{
        required: "Please enter Student Identification Number"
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

  $('#validation-form-2').validate({
    rules: {
      accountActivation: {
        required: true,
      }
    },
    messages: {
      accountActivation: {
        required: "Please confirm you want to deactivate account",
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

  $('#validation-form-3').validate({
    rules: {
      new_password: {
          required: true,
          minlength: 8,
          pattern: /(?=.*[a-z])(?=.*[0-9!@#$%^&*(),.?":{}|<>])/
      },
      confirm_password: {
          required: true,
          equalTo: "#newPassword"
      },
      current_password: {
        required: true,
      },
    },
    
    messages: {
      new_password: {
          required: "Please enter new password",
          minlength: "Password must be at least 8 characters long.",
          pattern: "Password must contain at least one lowercase character and one number or special character."
      },
      confirm_password: {
          required: "Please confirm your new password.",
          equalTo: "The new password and its confirm are not the same"
      },
      current_password: {
        required: "Please enter your current password",
      },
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

  $('#validation-form').validate({
    rules: {
    },
    messages: {},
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
          console.log(response);
          $('.modal[data-id="commonModal"]').modal('hide');
          loadDT(dt_ajax_table_role, config_role);
          if(response.status == "true"){
            Swal.fire({
              title: "Roles & Account",
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }); 
          } else {
            Swal.fire({
              title: "Roles & Account",
              text:  response.success_details,
              icon: 'error',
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

  $('#validation-import-form').validate({
    rules: {
      role: {
        required: true,
      },
      formFile: {
        required: true,
        extension: 'xlsx'
      },
      academic_group_id: {
        required: true,
      },
      academic_struct_id: {
        required: true,
      }
    },
    messages: {
      role: {
        required: "Please select role",
      },
      formFile: {
        required: "Please upload file",
        extension:"Please upload a .xlsx file format",
      },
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
      var formData = new FormData(document.getElementById("validation-import-form"));
      $.ajax({
        url: $(form).attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        type: 'POST',
        success: function(response) {
          console.log(response);
          $('.modal[data-id="importModal"]').modal('hide');
          if(response.error) {
            Swal.fire({
              title: 'Warning',
              text:  response.error,
              //html:  ajaxError(response.error),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {
            //loadDT(dt_ajax_table, config);
            var newsuccessdetails = response.success_details  + '<span class="h6">Please review the log and validate the records before saving the data into the system.</span>';
            Swal.fire({
              title: response.success,
              html:  newsuccessdetails,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then(function() {
              if(response.success)
              {
                window.location = response.redirect;
              }
              
            });
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong. Please check the data in your file — some entries may be missing or incorrectly formatted.");
        }
      });
    }
  });

  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
        console.log(ajaxFormUrl);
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
          //$('.modal[data-id="commonModal"] form').attr('id','stfFrm');
          $('.modal[data-id="commonModal"] form').attr('action',data.action);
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
  });

  $(document).on('click', '.form-import', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
        console.log(ajaxFormUrl);
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="importModal"] .modal-title').html(title);
        $('.modal[data-id="importModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="importModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="importModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="importModal"]').modal('hide');
        } else {
          //$('.modal[data-id="importModal"] form').attr('id','stfFrm');
          $('.modal[data-id="importModal"] form').attr('action',data.action);
          $('.modal[data-id="importModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="importModal"] .modal-body').html(data.html);
          $('.modal[data-id="importModal"]').modal('show');
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  $(document).on('click', '.form-export', function() {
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
        $('.modal[data-id="exportModal"] .modal-title').html(title);
        $('.modal[data-id="exportModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="exportModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="exportModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="exportModal"]').modal('hide');
        } else {
          //$('.modal[data-id="exportModal"] form').attr('id','stfFrm');
          $('.modal[data-id="exportModal"] form').attr('action',data.action);
          $('.modal[data-id="exportModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="exportModal"] .modal-body').html(data.html);
          $('.modal[data-id="exportModal"]').modal('show');
          $('#accordionTwo').find('.form-select, .form-control').each(function() {
            $('#export_'+$(this).attr('id')).val($(this).val());
          })
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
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
      full_name : $('#full_name').val(),
      role : $('#role').val(),
      status : $('#status').val(),
      verified : $('#verified').val(),
      term_id : $('#term_id').val(),
      university_program_id : $('#university_program_id').val(),
      program_id : $('#program_id').val(),
      account : $('#account').val(),
      identification_number : $('#identification_number').val(),
      academic_struct_id : $('#academic_struct_id').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });


  $(document).on('submit', '.form-delete-role', function(event) {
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
              loadDT(dt_ajax_table_role, config_role);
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


    // Change Status
  $(document).on('click','.switch_account', function(e){
    var struct_id = $(this).data('struct_id');
    var role_id = $(this).data('role');
    var group_id = $(this).data('group_id');
    //console.log(role_id);
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"post",
      url: switch_account_url,
      dataType : "json",
      data: {struct_id:struct_id,group_id:group_id,role_id:role_id},
      success:function(response){
        if(response.error) {
          toastr.error(response.error);
        } else { 
          toastr.success(response.success);
          setTimeout(function(){
            location.reload(true);
          }, 1000);
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  })

  $("select[name^='program_sections']").on("change", function () {
        let programStudentId = $(this).attr("name").match(/\[(\d+)\]/)[1]; // extract id
        let sectionId = $(this).val();

        $.ajax({
             headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
            url: updateSection,
            type: "POST",
            data: {
               
                program_student_id: programStudentId,
                section_id: sectionId
            },
            success: function (response) {
                if (!response.success) {
                    alert("Error: " + response.msg);
                }
                // Optional: small confirmation (silent otherwise)
                // console.log("Section updated for Program Student ID: " + programStudentId);
            },
            error: function (xhr) {
                console.error("AJAX Error:", xhr.responseText);
            }
        });
    });

  $('#signature_img').on('change', function () {
    const fileInput = this;
    if (fileInput.files && fileInput.files[0]) {
      const reader = new FileReader();
      reader.onload = function (e) {
        if ($('#uploadedSignature').length === 0) {
          $('.avatar-preview').html(
            '<img id="uploadedSignature" class="d-block w-px-100 h-px-100 rounded" />'
          );
        }

        $('#uploadedSignature').attr('src', e.target.result);
      };
      reader.readAsDataURL(fileInput.files[0]);
    }
  });
});

function validateFileSize(input) {
  const file = input.files[0];
  const maxFileUploadSize = 50; // in KB
  const maxSize = Number(maxFileUploadSize) * 1024;

  if (file.size > maxSize) {
    alert("File size exceeds "+maxFileUploadSize+" KB. Please upload a smaller file.");
    input.value = ''; // Clear the input
  }
}
