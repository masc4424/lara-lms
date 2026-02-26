// 'use strict';
// var course_code = null;
// var course_name = null;
// //Datatable
// window.onload = (function () {
//   var dt_ajax_table = '.datatables-ajax';

//   if (dt_ajax_table.length>0) {
//     var config = {
//       url: ajaxUrl,
//       language: {
//         searchPlaceholder: "Search "+page.toLowerCase()+" here",
//       },
//       columns: [
//         {data: 'id', width: '5%'},
//         {data: 'title_link', name: 'title_link', width: '15%'},
//         {data: 'program_name', name: 'program_name', width: '15%'},
//         {data: 'semester_name', name: 'semester_name', width: '10%'},
//         {data: 'course_code', name: 'course_code', width: '15%'},
//         // {data: 'title', name: 'title', width: '15%'},
//         {data: 'instructors', name: 'instructors', width: '10%'},
//         {data: 'progress', name: 'progress', width: '20%'},
//         {data: 'action', name: 'action', width: '5%', orderable: false, searchable: false, className: "text-center"}
//       ],
//       columnDefs: [
//         {
//           targets: 0,
//           searchable: false,
//           orderable: false,
//           visible:false,
//           render: function (data, type, full, meta) {
//             return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
//           },
//           checkboxes: {
//             selectRow: true,
//             selectAllRender: '<input type="checkbox" class="form-check-input">'
//           }
//         },
//         // {
//         //   targets: 2,
//         //   render: function (data, type, full, meta) {
//         //     var $instructors = full['instructors'];
//         //     if($instructors == '') {
//         //       return '<a href="javascript:void(0);" class="btn btn-primary btn-sm waves-effect waves-light">Assign</a>'
//         //     } else {
//         //       return data
//         //     }
//         //   }
//         // },
//        // Satyajit will work
//        /* {
//           targets: 3,
//           render: function (data, type, full, meta) {


//             var $status_number = full['id'];
//             var $class = ($status_number%2==0) ? 'bg-success' : 'bg-warning';
//             var $value = ($status_number%2==0) ? '75' : '50';
//             return (
//               '<div class="progress">\
//                 <div class="progress-bar '+$class+'" role="progressbar" style="width: '+$value+'%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">\
//                 '+$value+'%\
//                 </div>\
//             </div>'
//             );
//           }
//         },*/
//         { 
//           //targets: 3, 
//           orderable:  false
//         }
//       ],
//       order: [],
//       select: {
//         style: 'multi',
//         selector: 'td:first-child .dt-checkboxes'
//       }
//     };
//     loadDT(dt_ajax_table, config);
//     loadSelect2();
//   }

//   // Change Status
//   $(document).on('click', '.change-status', function() {
//     var id = $(this).data('id');
//     var status = $(this).data('inverse-status');
//     if(id && status)
//     {
//       $.ajax({
//         headers: {
//         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//         },
//         type:"post",
//         url: ajaxUpdateStatusUrl,
//         dataType : "json",
//         data: {id:id,status:status},
//         success:function(response){
//           if(response.error) {
//             toastr.error(response.error);
//           } else { 
//             toastr.success(response.success);
//             loadDT(dt_ajax_table, config);
//           }
//         },
//         error: function(XMLHttpRequest, textStatus, errorThrown) {
//           toastr.error("Something went wrong! Please try again");
//         }
//       });
//     }   
//   })

//   // on key up from input field
//   $('input.dt-input').on('keyup', function () {
//     filterColumn($(this).attr('data-column'), $(this).val());
//   });

//   // Filter form control to default size
//   // ? setTimeout used for multilingual table initialization
//   setTimeout(() => {
//     $('.dataTables_filter .form-control').removeClass('form-control-sm');
//     $('.dataTables_length .form-select').removeClass('form-select-sm');
//   }, 200);

//   // validation
//   $.validator.setDefaults({
//     submitHandler: function(form){
//       var data = $(form).serialize();
//       $.ajax({
//         url: $(form).attr('action'),
//         data: data,
//         type: 'POST',
//         success: function(response) {
//           $('.modal[data-id="commonModal"]').modal('hide');
//           if(response.errors) {
//             Swal.fire({
//               title: 'Warning',
//               html:  ajaxError(response.errors),
//               icon: 'warning',
//               customClass: {
//                 confirmButton: 'btn btn-primary'
//               },
//               buttonsStyling: false
//             });
//           } else {
//             loadDT(dt_ajax_table, config);
//             Swal.fire({
//               title: response.success,
//               text:  response.success_details,
//               icon: 'success',
//               customClass: {
//                 confirmButton: 'btn btn-primary'
//               },
//               buttonsStyling: false
//             });
//           }
//         },
//         error: function(XMLHttpRequest, textStatus, errorThrown) {
//           toastr.error("Something went wrong! Please try again");
//         }
//       });
//     }
//   });
//   $('#validation-form').validate({
//     rules: {
//       title: {
//         required: true,
//       },
//       course_code: {
//         required: true,
//       },
//       academic_group_id: {
//         required: true,
//       },
//       academic_struct_id: {
//         required: true,
//       },
//       course_template_header_id: {
//         required: true,
//       }
//     },
//     messages: {
//       title: {
//         required: "Please enter a title for the course",
//       },
//       course_code: {
//         required: "Please enter course code",
//       },
//       academic_group_id: {
//         required: "Select atleast one group",
//       },
//       academic_struct_id: {
//         required: "Select atleast one level",
//       },
//       course_template_header_id: {
//         required: "Choose one template",
//       }
//     },
//     errorElement: 'span',
//     errorPlacement: function (error, element) {
//       error.addClass('invalid-feedback');
//       element.closest('.form-group').append(error);
//     },
//     highlight: function (element, errorClass, validClass) {
//       $(element).addClass('is-invalid');
//     },
//     unhighlight: function (element, errorClass, validClass) {
//       $(element).removeClass('is-invalid');
//     }
//   });


//   // $(document).on('change', '#university_program_id', function() {
//   // config.data = {
//   //   university_program_id: $(this).val(),
//   //   datatable:true
//   // };
//   // loadDT(dt_ajax_table, config);
//   // });
//   // $(document).on('change', '#program_id', function() {
//   // config.data = {
//   //   university_program_id: $('#university_program_id').val(),
//   //   program_id: $('#program_id').val(),
//   //   datatable:true
//   // };
//   // loadDT(dt_ajax_table, config);
//   // });
//   // $(document).on('change', '#course_id', function() {
//   // config.data = {
//   //   course_id: $('#course_id').val(),
//   //   program_id: $('#program_id').val(),
//   //   datatable:true
//   // };
//   // loadDT(dt_ajax_table, config);
//   // });

//   // Get Form
//   $(document).on('click', '.form-open', function() {
//     var title = $(this).data('title'),
//         ajaxFormUrl = $(this).data('action');
//     $.ajax({
//       headers: {
//       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//       },
//       type:"get",
//       url: ajaxFormUrl,
//       dataType : "json",
//       beforeSend:function(){ 
//         $('.modal[data-id="commonModal"] .modal-title').html(title);
//         $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
//         $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
//         $('.modal[data-id="commonModal"]').modal('show');
//       },
//       success:function(data){
//         if(data.error) {
//           toastr.error(data.error);
//           $('.modal[data-id="commonModal"]').modal('hide');
//         } else {
//           $('.modal[data-id="commonModal"] form').attr('action',data.action)
//           $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
//           $('.modal[data-id="commonModal"] .modal-body').html(data.html);
//           $('.modal[data-id="commonModal"]').modal('show');
//           loadModalSelect2();
//         }

//       },
//       error: function(XMLHttpRequest, textStatus, errorThrown) {
//         toastr.error("Something went wrong! Please try again");
//       }
//     });   
//   })

//   $(document).on('submit', '.form-delete', function(event) {
//     event.preventDefault();
//     var termText = $(this).data('title'),
//         data = $(this).serialize(),
//         action = $(this).attr('action');
//     Swal.fire({
//       title: 'Are you sure you want to delete '+termText+' ?',
//       icon: 'warning',
//       showCancelButton: true,
//       confirmButtonText: 'Yes',
//       cancelButtonText: 'No',
//       customClass: {
//         confirmButton: 'btn btn-primary me-3',
//         cancelButton: 'btn btn-label-secondary'
//       },
//       buttonsStyling: false
//     }).then(function (result) {
//       if (result.value) {
//         $.ajax({
//           url: action,
//           data: data,
//           type: 'POST',
//           success: function(response) {
//             if(response.error) {
//               toastr.error(response.error);
//             } else {
//               loadDT(dt_ajax_table, config);
//               Swal.fire({
//                 title: response.success,
//                 text:  response.success_details,
//                 icon: 'success',
//                 customClass: {
//                   confirmButton: 'btn btn-primary'
//                 },
//                 buttonsStyling: false
//               }); 
//             }
//           },
//           error: function(XMLHttpRequest, textStatus, errorThrown) {
//             toastr.error("Something went wrong! Please try again");
//           }
//         });
//       }
//     });    
//   });

//   $(document).on('click','#filter', function(){
//     var course_code = $('#course_code').val();
//     var course_name = $('#course_name').val();
//     var university_program_id = $('#university_program_id').val();
//     var program_id = $('#program_id').val();
//     var course_id = $('#course_id').val();

//     config.data = {
//       course_code: course_code,
//       course_name: course_name,
//       university_program_id: university_program_id,
//       program_id: program_id,
//       course_id: course_id,
//       datatable:true
//     };
//     loadDT(dt_ajax_table, config);

//   });

//   $('#program_id').on('change',function(){

//     $('#course_id').empty();
//     $('#course_id').append('<option value="">Select Course</option>');

//     var program_id = $('#program_id').val();
//     var university_program_id = $('#university_program_id').val();
//     var urlLike = $('#program_id').data('action');
//     if(program_id)
//     {

//       $.ajax({
//         headers: {
//         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//         },
//         type:"GET",

//         url: urlLike,
//         data: {program_id : program_id,university_program_id:university_program_id},
//         success:function(data){   
       
//           $.each(data, function(id, returdata) {
//             $('#course_id').append('<option value="'+returdata['course_id']+'">'+returdata['course_name']+'</option>');
//           });
//         },
//         error: function(XMLHttpRequest, textStatus, errorThrown) {
//           console.log(XMLHttpRequest);
//         }
//       });

//     }

//   });
//   $('#university_program_id').on('change',function(){

//     $('#program_id').empty();
//     $('#program_id').append('<option value="">Select Semester</option>');

//     var university_program_id = $('#university_program_id').val();
//     var urlLike = $('#university_program_id').data('action');
//     if(university_program_id)
//     {
//       $.ajax({
//         headers: {
//         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//         },
//         type:"POST",
//         dataType : "json",
//         url: urlLike,
//         data: {university_program_id : university_program_id},
//         success:function(data){   
       
//           $.each(data, function(id, returndata) {
//             $('#program_id').append('<option value="'+ returndata['program_id'] +'">'+ returndata['title'] +'</option>');
//           });
//         },
//         error: function(XMLHttpRequest, textStatus, errorThrown) {
//           console.log(XMLHttpRequest);
//         }
//       });

//     }

//   });
// });


'use strict';
var course_code = null;
var course_name = null;

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';

  if (dt_ajax_table.length > 0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        {data: 'id', width: '5%'},
        {data: 'title_link', name: 'title_link', width: '15%'},
        // {data: 'program_name', name: 'program_name', width: '15%'},
        // {data: 'semester_name', name: 'semester_name', width: '10%'},
        // {data: 'course_code', name: 'course_code', width: '15%'},
        // {data: 'instructors', name: 'instructors', width: '10%'},
        {data: 'progress', name: 'progress', width: '20%'},
        {data: 'certificate', name: 'certificate', width: '10%', orderable: false, searchable: false, className: "text-center"},
        {data: 'action', name: 'action', width: '5%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          visible: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="' + full.id + '">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        {
          orderable: false
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };

    // Auto-detect default filter: check if all courses are completed
    $.ajax({
      url: ajaxUrl,
      type: 'GET',
      data: { check_default_status: true },
      success: function (response) {
        if (response && response.default_status) {
          $('#course_status_filter').val(response.default_status);
        } else {
          $('#course_status_filter').val('in_progress');
        }

        // Load datatable with determined default
        config.data = {
          course_status_filter: $('#course_status_filter').val(),
          datatable: true
        };
        loadDT(dt_ajax_table, config);
        loadSelect2();
      },
      error: function () {
        // Fallback: default to in_progress
        $('#course_status_filter').val('in_progress');
        config.data = {
          course_status_filter: 'in_progress',
          datatable: true
        };
        loadDT(dt_ajax_table, config);
        loadSelect2();
      }
    });

    // Change Status
    $(document).on('click', '.change-status', function () {
      var id = $(this).data('id');
      var status = $(this).data('inverse-status');
      if (id && status) {
        $.ajax({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "post",
          url: ajaxUpdateStatusUrl,
          dataType: "json",
          data: {id: id, status: status},
          success: function (response) {
            if (response.error) {
              toastr.error(response.error);
            } else {
              toastr.success(response.success);
              loadDT(dt_ajax_table, config);
            }
          },
          error: function (XMLHttpRequest, textStatus, errorThrown) {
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
    setTimeout(() => {
      $('.dataTables_filter .form-control').removeClass('form-control-sm');
      $('.dataTables_length .form-select').removeClass('form-select-sm');
    }, 200);

    // validation
    $.validator.setDefaults({
      submitHandler: function (form) {
        var data = $(form).serialize();
        $.ajax({
          url: $(form).attr('action'),
          data: data,
          type: 'POST',
          success: function (response) {
            $('.modal[data-id="commonModal"]').modal('hide');
            if (response.errors) {
              Swal.fire({
                title: 'Warning',
                html: ajaxError(response.errors),
                icon: 'warning',
                customClass: {confirmButton: 'btn btn-primary'},
                buttonsStyling: false
              });
            } else {
              loadDT(dt_ajax_table, config);
              Swal.fire({
                title: response.success,
                text: response.success_details,
                icon: 'success',
                customClass: {confirmButton: 'btn btn-primary'},
                buttonsStyling: false
              });
            }
          },
          error: function (XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });

    $('#validation-form').validate({
      rules: {
        title: {required: true},
        course_code: {required: true},
        academic_group_id: {required: true},
        academic_struct_id: {required: true},
        course_template_header_id: {required: true}
      },
      messages: {
        title: {required: "Please enter a title for the course"},
        course_code: {required: "Please enter course code"},
        academic_group_id: {required: "Select atleast one group"},
        academic_struct_id: {required: "Select atleast one level"},
        course_template_header_id: {required: "Choose one template"}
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

    // Search/Filter button click
    $(document).on('click', '#filter', function () {
      var course_status_filter = $('#course_status_filter').val();

      config.data = {
        course_status_filter: course_status_filter,
        datatable: true
      };
      loadDT(dt_ajax_table, config);
    });

    // Get Form
    $(document).on('click', '.form-open', function () {
      var title = $(this).data('title'),
          ajaxFormUrl = $(this).data('action');
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "get",
        url: ajaxFormUrl,
        dataType: "json",
        beforeSend: function () {
          $('.modal[data-id="commonModal"] .modal-title').html(title);
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true);
          $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
          $('.modal[data-id="commonModal"]').modal('show');
        },
        success: function (data) {
          if (data.error) {
            toastr.error(data.error);
            $('.modal[data-id="commonModal"]').modal('hide');
          } else {
            $('.modal[data-id="commonModal"] form').attr('action', data.action);
            $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
            $('.modal[data-id="commonModal"] .modal-body').html(data.html);
            $('.modal[data-id="commonModal"]').modal('show');
            loadModalSelect2();
          }
        },
        error: function (XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    });

    $(document).on('submit', '.form-delete', function (event) {
      event.preventDefault();
      var termText = $(this).data('title'),
          data = $(this).serialize(),
          action = $(this).attr('action');
      Swal.fire({
        title: 'Are you sure you want to delete ' + termText + ' ?',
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
            success: function (response) {
              if (response.error) {
                toastr.error(response.error);
              } else {
                loadDT(dt_ajax_table, config);
                Swal.fire({
                  title: response.success,
                  text: response.success_details,
                  icon: 'success',
                  customClass: {confirmButton: 'btn btn-primary'},
                  buttonsStyling: false
                });
              }
            },
            error: function (XMLHttpRequest, textStatus, errorThrown) {
              toastr.error("Something went wrong! Please try again");
            }
          });
        }
      });
    });

    $('#program_id').on('change', function () {
      $('#course_id').empty();
      $('#course_id').append('<option value="">Select Course</option>');

      var program_id = $('#program_id').val();
      var university_program_id = $('#university_program_id').val();
      var urlLike = $('#program_id').data('action');
      if (program_id) {
        $.ajax({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "GET",
          url: urlLike,
          data: {program_id: program_id, university_program_id: university_program_id},
          success: function (data) {
            $.each(data, function (id, returdata) {
              $('#course_id').append('<option value="' + returdata['course_id'] + '">' + returdata['course_name'] + '</option>');
            });
          },
          error: function (XMLHttpRequest, textStatus, errorThrown) {
            console.log(XMLHttpRequest);
          }
        });
      }
    });

    $('#university_program_id').on('change', function () {
      $('#program_id').empty();
      $('#program_id').append('<option value="">Select Semester</option>');

      var university_program_id = $('#university_program_id').val();
      var urlLike = $('#university_program_id').data('action');
      if (university_program_id) {
        $.ajax({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type: "POST",
          dataType: "json",
          url: urlLike,
          data: {university_program_id: university_program_id},
          success: function (data) {
            $.each(data, function (id, returndata) {
              $('#program_id').append('<option value="' + returndata['program_id'] + '">' + returndata['title'] + '</option>');
            });
          },
          error: function (XMLHttpRequest, textStatus, errorThrown) {
            console.log(XMLHttpRequest);
          }
        });
      }
    });

  }
});