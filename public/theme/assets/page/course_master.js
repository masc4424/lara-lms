'use strict';

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';

  if (dt_ajax_table.length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        // {data: 'mst_courses_id', width: '5%'},
        {data: 'sl_no', name: 'sl_no', width: '5%', searchable: false},
        {data: 'course_code', name: 'course_code', width: '15%'},
        {data: 'course_name', name: 'course_name', width: '30%'},
        {data: 'account_name', name: 'account_name', width: '30%'},
        {data: 'marking_scheme', name: 'marking_scheme', width: '30%'},
        {data: 'grading_scheme', name: 'grading_scheme', width: '20%'},
        {data: 'academic_course', name: 'academic_course', width: '20%'},
        {data: 'exam_paper', name: 'exam_paper', width: '20%'},
        {data: 'is_active', name: 'is_active', width: '5%'},
        {data: 'action', name: 'action', width: '5%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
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
          targets: 8,
          searchable: false,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Published', class: ' bg-label-success' },
              'n': { title: 'Unpublished', class: ' bg-label-danger' },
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
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
  }

  loadSelect2();

  $(document).on('click', '#search', function() {
    config.data = {
      name: $('#name').val(),
      code: $('#code').val(),
      course_type : $('#course_type').val(),
      course_category_id : $('#course_category_id').val(),
      academic_struct_id : $('#academic_struct_id').val(),
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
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

  // Change Status
  $(document).on('click', '.change-academic-course', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
    if(id && status)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateAcademicCourseUrl,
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

  $(document).on('click', '.change-exam-paper', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
    if(id && status)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateExamPaperUrl,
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
      title: {
        required: true,
      },
      course_code: {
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
      },
      section_create_methode: {
        required: true,
      },
    },
    messages: {
      title: {
        required: "Please enter a title for the course",
      },
      course_code: {
        required: "Please enter course code",
      },
      academic_group_id: {
        required: "Select atleast one group",
      },
      academic_struct_id: {
        required: "Select atleast one level",
      },
      course_template_header_id: {
        required: "Choose one template",
      },
      section_create_methode: {
        required: "Choose an option",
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
  $(document).on('change', '#course_type_id', function() {
    const courseTypeId = $(this).val();
    console.log("Course type selected:", courseTypeId);
    
    if (courseTypeId) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url: ajaxElectivedata,
        dataType: "json",
        data: { course_type_id: courseTypeId },
        success: function(response) {
          console.log("Response:", response);
         
          if (response.is_elective === 'y') {
            $('#is_elective_course').prop('checked', true);
          } else {
            $('#is_elective_course').prop('checked', false);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.error("Ajax error:", textStatus, errorThrown);
          toastr.error("Failed to fetch course type details!");
        }
      });
    } else {
      $('#is_elective_course').prop('checked', false);
    }
  });

});