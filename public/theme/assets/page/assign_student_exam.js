'use strict';

window.onload = (function () {

  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';
  
  if (dt_ajax_table1.length) {
    var config1 = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'assign_exam_student_id', name: 'assign_exam_student_id', width: '5%'},
        {data: 'name', name: 'name', width: '30%'},
        {data: 'email', name: 'email', width: '30%'},
        {data: 'mobile', name: 'mobile', width: '25%'},
        {data: 'is_live_streaming_required', name: 'is_live_streaming_required', width: '25%'},
        {data: 'is_photo_verification_required', name: 'is_photo_verification_required', width: '20%'},
        {data: 'action', name: 'action', width: '25%'},
      ],
      columnDefs  : [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="assign_exam_student_id[]" data-tab="#nav-assigned-student" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#nav-assigned-student">'
          }
        },
        {
          targets: 4,
          render: function (data, type, row) {
            return data === 'y' ? 'Required' : 'Not Required';
          }
        },
        {
          targets: 5,
          render: function (data, type, row) {
            return data === 'y' ? 'Required' : 'Not Required';
          }
        },
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
     var config2 = {
      url: ajaxUrl2,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'user_id', name: 'user_id', width: '5%'},
        {data: 'name', name: 'name', width: '30%'},
        {data: 'email', name: 'email', width: '40%'},
        {data: 'mobile', name: 'mobile', width: '25%'},
      ],
      columnDefs  : [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="student_id[]" data-tab="#nav-new-assign" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#nav-new-assign">'
          }
        },
        
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };


    if(is_new == 'assing')
    {
      loadDT(dt_ajax_table1, config1);
    }
    else
    {
      loadDT(dt_ajax_table2, config2);
    }

    
  }
  // Get Form
  // $(document).on('click', '.student-form-open', function() {
  //   console.log('Button clicked');
  //   var title = $(this).data('title'),
  //       ajaxFormUrl = $(this).data('action');
    
  //   $.ajax({
  //       headers: {
  //           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //       },
  //       type: "get",
  //       url: ajaxFormUrl,
  //       dataType: "json",
  //       beforeSend: function() {
  //           $('.modal[data-id="commonModal"] .modal-title').html(title);
  //           $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true);
  //           $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
  //           $('.modal[data-id="commonModal"]').modal('show');
  //       },
  //       success: function(data) {
  //           if (data.error) {
  //               toastr.error(data.error);
  //               $('.modal[data-id="commonModal"]').modal('hide');
  //           } else {
  //               $('.modal[data-id="commonModal"] form').attr('action', data.action);
  //               $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
  //               $('.modal[data-id="commonModal"] .modal-body').html(data.html);
  //               $('.modal[data-id="commonModal"]').modal('show');
  //               loadModalSelect2();
  //               loadDatePicker();
                
  //               // Add form submit handler for DataTable reload
  //               $('.modal[data-id="commonModal"] form').off('submit').on('submit', function(e) {
  //                   e.preventDefault();
  //                   var form = $(this);
  //                   var formData = new FormData(this);
                    
  //                   $.ajax({
  //                       headers: {
  //                           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //                       },
  //                       type: form.attr('method') || 'POST',
  //                       url: form.attr('action'),
  //                       data: formData,
  //                       processData: false,
  //                       contentType: false,
  //                       dataType: "json",
  //                       success: function(response) {
  //                           if (response.success) {
  //                               toastr.success(response.success);
  //                               $('.modal[data-id="commonModal"]').modal('hide');
                                
  //                               // Reload DataTable after successful form submission
  //                               if (typeof dt_ajax_table1 !== 'undefined' && typeof config1 !== 'undefined') {
  //                                   loadDT(dt_ajax_table1, config1);
  //                               }
  //                           } else if (response.error) {
  //                               toastr.error(response.error);
  //                           }
  //                       },
  //                       error: function(xhr) {
  //                           toastr.error("Something went wrong! Please try again");
  //                       }
  //                   });
  //               });
  //           }
  //       },
  //       error: function(XMLHttpRequest, textStatus, errorThrown) {
  //           toastr.error("Something went wrong! Please try again");
  //       }
  //   });
  // });

  $('#validation-form').validate({
    rules: {
        'student_id[]': {
            required: true,
            minlength: 1
        }
    },
    messages: {
        'student_id[]': {
            required: "Please select at least one student",
            minlength: "Please select at least one student"
        }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
        error.addClass('invalid-feedback');
        
        // Special handling for select2 multiple dropdown
        if (element.hasClass('select2')) {
            error.insertAfter(element.next('.select2-container'));
        } else {
            element.closest('.form-group').append(error);
        }
    },
    highlight: function (element, errorClass, validClass) {
        $(element).addClass('is-invalid');
        
        if ($(element).hasClass('select2')) {
            $(element).next('.select2-container').find('.select2-selection').addClass('is-invalid');
        }
    },
    unhighlight: function (element, errorClass, validClass) {
        $(element).removeClass('is-invalid');
        
        if ($(element).hasClass('select2')) {
            $(element).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
        }
    }
});

$(document).on('click', '.not-started', function() {
	toastr.error("Exam Has been ended cannot assign student into it.");
});

$(document).on('click', '.student-form-open', function() {
    console.log('Button clicked');
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "get",
        url: ajaxFormUrl,
        dataType: "json",
        beforeSend: function() {
            $('.modal[data-id="commonModal"] .modal-title').html(title);
            $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true);
            $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
            $('.modal[data-id="commonModal"]').modal('show');
        },
        success: function(data) {
            if (data.error) {
                toastr.error(data.error);
                $('.modal[data-id="commonModal"]').modal('hide');
            } else {
                $('.modal[data-id="commonModal"] form').attr('action', data.action);
                $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
                $('.modal[data-id="commonModal"] .modal-body').html(data.html);
                $('.modal[data-id="commonModal"]').modal('show');
                loadModalSelect2();
                loadDatePicker();
                
                $('.modal[data-id="commonModal"] form').validate({
                    rules: {
                        'student_id[]': {
                            required: true,
                            minlength: 1
                        }
                    },
                    messages: {
                        'student_id[]': {
                            required: "Please select at least one student",
                            minlength: "Please select at least one student"
                        }
                    },
                    errorElement: 'span',
                    errorPlacement: function (error, element) {
                        error.addClass('invalid-feedback');
                        
                        if (element.hasClass('select2')) {
                            error.insertAfter(element.next('.select2-container'));
                        } else {
                            element.closest('.form-group').append(error);
                        }
                    },
                    highlight: function (element, errorClass, validClass) {
                        $(element).addClass('is-invalid');
                        
                        if ($(element).hasClass('select2')) {
                            $(element).next('.select2-container').find('.select2-selection').addClass('is-invalid');
                        }
                    },
                    unhighlight: function (element, errorClass, validClass) {
                        $(element).removeClass('is-invalid');
                        
                        if ($(element).hasClass('select2')) {
                            $(element).next('.select2-container').find('.select2-selection').removeClass('is-invalid');
                        }
                    }
                });
                
                $('.modal[data-id="commonModal"] form').off('submit').on('submit', function(e) {
                    e.preventDefault();
                    
                    if (!$(this).valid()) {
                        return false;
                    }
                    
                    var form = $(this);
                    var formData = new FormData(this);
                    
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        type: form.attr('method') || 'POST',
                        url: form.attr('action'),
                        data: formData,
                        processData: false,
                        contentType: false,
                        dataType: "json",
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.success);
                                $('.modal[data-id="commonModal"]').modal('hide');
                                
                                if (typeof dt_ajax_table1 !== 'undefined' && typeof config1 !== 'undefined') {
                                    loadDT(dt_ajax_table1, config1);
                                }
                            } else if (response.error) {
                                toastr.error(response.error);
                            }
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                var errors = xhr.responseJSON.errors;
                                if (errors) {
                                    Object.keys(errors).forEach(function(key) {
                                        toastr.error(errors[key][0]);
                                    });
                                }
                            } else {
                                toastr.error("Something went wrong! Please try again");
                            }
                        }
                    });
                });
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
        }
    });
});
  


  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table")
    var currentTab = $(e.target).data("bs-target");
    if(table==2) {
      loadDT(dt_ajax_table2, config2);
    } else {
      loadDT(dt_ajax_table1, config1);
    }
    btnEnableDisable(currentTab);
  });

  $(document).on('click', '#assign_student_search', function() {

    config1.data = {
      term_id : $('#term_id_for_assigned').val(),
      university_program_id : $('#university_program_id_for_assigned').val(),
      program_id : $('#program_id_for_assigned').val(),
      course_id : $('#assign_student_course_id').val(),
      course_id2 : $('#assign_student_course_id_two').val(),
      section_id : $('#assign_student_section_id').val(),
      section_id2 : $('#assign_student_section_id2').val(),
      section_id3 : $('#assign_student_section_id3').val(),
      //course_type : $('#course_type').val(),
      datatable:true
    };
    loadDT(dt_ajax_table1, config1);
  });

  $(document).on('click', '#search', function() {

    config2.data = {
      term_id : $('#term_id').val(),
      university_program_id : $('#university_program_id').val(),
      program_id : $('#program_id').val(),
      course_id : $('#course_id').val(),
      course_id2 : $('#course_id_two').val(),
      section_id : $('#section_id').val(),
      section_id2 : $('#section_id2').val(),
      section_id3 : $('#section_id3').val(),
      //course_type : $('#course_type').val(),
      datatable:true
    };
    loadDT(dt_ajax_table2, config2);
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
  });

  // Get Form
  $(document).on('click', '.change-status-form-open', function() {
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
          $('.modal[data-id="commonModal"] form').attr('action',data.action);
          $('.modal[data-id="commonModal"] form').attr('id','validation-form-reset-exam');
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
         // loadModalSelect2();
         // loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  $(document).on('submit', '#validation-form-reset-exam', function(e) {
    e.preventDefault();
    var form = $(this),
        actionUrl = form.attr('action'),
        formData = form.serialize();

    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "POST",
      url: actionUrl,
      data: formData,
      dataType: "json",
      success: function (data) {
        if (data.errors) {
          toastr.error(data.errors);
        } else if (data.success_details) {
          toastr.success(data.success_details, data.success);
          $('.modal[data-id="commonModal"]').modal('hide');
        }
      },
      error: function() {
        toastr.error("Something went wrong! Please try again");
      }
    });
  });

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
loadSelect2();

// get courses by term
$(function () {
  $(document).on('change', '.term', function() {
    var termId = $(this).attr('id');
    var termValue = $(this).val();
    if(termValue)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: "/course-mgt/get-courses/"+termValue,
        dataType : "json",
        success:function(data){ 
          $('.course[data-ref-id="'+termId+'"]').select2({
            data: data
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });
    }
    else
    {
      $('.course[data-ref-id="'+termId+'"]').empty();
    }
    
  })
});

$(document).on('change','.form-check-input', function() {
  var currentTab = $(this).data('tab');
  btnEnableDisable(currentTab);
});

function btnEnableDisable(currentTab)
{
  if($(currentTab).find('input.dt-checkboxes:checked').length>0) {
    if($(currentTab).find('button').hasClass('btn-secondary')) {
      $(currentTab).find('button').removeClass('btn-secondary').addClass('btn-primary');
    }
    $(currentTab).find('button').prop('disabled', false);
  } else {
    if($(currentTab).find('button').hasClass('btn-primary')) {
      $(currentTab).find('button').removeClass('btn-primary').addClass('btn-secondary');
    }
    $(currentTab).find('button').prop('disabled', true);
  }
}


// validation
$(function () {
  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      //var data = $(form).serialize();
      var data = new FormData($(form)[0]);//Aivie Ladge-webel 28.12.23
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        cache: false,//Aivie Ladge-webel 28.12.23
        contentType: false,//Aivie Ladge-webel 28.12.23
        processData: false,//Aivie Ladge-webel 28.12.23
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
            //loadDT(dt_ajax_table, config);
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
      time_elapsed: {
        required: true,
      },
    },
    messages: {
      time_elapsed: {
        required: "Please enter time in minute.",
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

  $(document).on('click', '.change_photo_verification_status', function() {
    var id = $(this).data('id'),
        status = $(this).data('inverse-status'),
        ajaxUpdateStatusUrl = $(this).data('action');
        
    if(id && status) {
      $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "post",
        url: ajaxUpdateStatusUrl,
        dataType: "json",
        data: {id: id, status: status},
        success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else { 
                toastr.success(response.success);
                if (typeof dt_ajax_table1 !== 'undefined' && typeof config1 !== 'undefined') {
                  loadDT(dt_ajax_table1, config1);
                } else {
                    location.reload();
                }
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    } else {
        toastr.error("Missing required data for status update");
    }   
  });

  $(document).on('click', '.change_live_streaming_status', function() {
    var id = $(this).data('id'),
        status = $(this).data('inverse-status'),
        ajaxUpdateStatusUrl = $(this).data('action');
        
    if(id && status) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "post",
        url: ajaxUpdateStatusUrl,
        dataType: "json",
        data: {id: id, status: status},
        success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else { 
                toastr.success(response.success);
                if (typeof dt_ajax_table1 !== 'undefined' && typeof config1 !== 'undefined') {
                  loadDT(dt_ajax_table1, config1);
                } else {
                    location.reload();
                }
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    } else {
        toastr.error("Missing required data for status update");
    }   
  });
  // // Get Form
  // $(document).on('click', '.student-form-open', function() {
  //   console.log('Button clicked'); 
  //   var title = $(this).data('title'),
  //       ajaxFormUrl = $(this).data('action');
  //   $.ajax({
  //     headers: {
  //     'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //     },
  //     type:"get",
  //     url: ajaxFormUrl,
  //     dataType : "json",
  //     beforeSend:function(){ 
  //       $('.modal[data-id="commonModal"] .modal-title').html(title);
  //       $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
  //       $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
  //       $('.modal[data-id="commonModal"]').modal('show');
  //     },
  //     success:function(data){
  //       if(data.error) {
  //         toastr.error(data.error);
  //         $('.modal[data-id="commonModal"]').modal('hide');
  //       } else {
  //         $('.modal[data-id="commonModal"] form').attr('action',data.action)
  //         $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
  //         $('.modal[data-id="commonModal"] .modal-body').html(data.html);
  //         $('.modal[data-id="commonModal"]').modal('show');
  //         loadModalSelect2();
  //         loadDatePicker();
  //         loadDT(dt_ajax_table1, config1);
  //       }

  //     },
  //     error: function(XMLHttpRequest, textStatus, errorThrown) {
  //       toastr.error("Something went wrong! Please try again");
  //     }
  //   });   
  // })
  

});