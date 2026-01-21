// 'use strict';
// loadSelect2();
// window.onload = (function () {
//   var dt_ajax_table = '.datatables-ajax';
//   if ($(dt_ajax_table).length>0) {
//     var page = $('.card-datatable').data('page'),
//         ajaxUrl = $('.card-datatable').data('ajax-url');
//     var config = {
//       url: ajaxUrl,
//       language: {
//         searchPlaceholder: "Search "+page.toLowerCase()+" here",
//       },
//       columns: [
//         {data: 'examination_name', name: 'name', width: '30%'},
//         {data: 'schedule_exam', width: '20%'},
//         {data: 'due_date', width: '15%'},
//         {data: 'submitted', width: '8%', className: 'text-center'},
//         {data: 'not_submitted', width: '10%', className: 'text-center'},
//         {data: 'reviewed', width: '8%', className: 'text-center'},
//         {data: 'pending_review', width: '12%', className: 'text-center'},
//         {data: 'status', name: 'status', width: '10%'},
//         {data: 'result_status', width: '10%'},
//         {data: 'total_marks', name: 'total_marks', width: '10%'},
//         {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
//       ],
//       columnDefs  : [
//         {
//           targets: 7,
//           render: function (data, type, full, meta) {
//             var $status_number = full['status'];
//             var $status = {
//               'on': { title: 'Published', class: ' bg-label-success' },
//               'off': { title: 'Draft', class: ' bg-label-warning' },
//             };
//             if (typeof $status[$status_number] === 'undefined') {
//               return data;
//             }
//             return (
//               '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
//             );
//           }
//         },
//       ],
//       order: []
//     };
//     loadDT(dt_ajax_table, config);  
//   }

//   $(document).on('click', '#search', function() {
//     config.data = {
 
//       exam_name: $('#exam_name').val(),
//       sort_by: $('#sort_by').val(),
//       status : $('#status').val(),
    
//       datatable:true
//     };
//     console.log('Search params:', config.data);
//     loadDT(dt_ajax_table, config);
//   });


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
//   $(document).on('click', '.publish-result', function(event) {
//     event.preventDefault();
//     var total_student = $(this).data('total-student-give-exam'),
//         total_result_publish = $(this).data('total-student-result-publish'),
//         examination_id = $(this).data('exam-id'),
//         action = $(this).data('action');
//     var alertText = "";
//     if(total_student > total_result_publish) {
//       alertText = 'You have checked only '+total_result_publish+' out of '+total_student+' students.'
//     }
//     Swal.fire({
//       title: alertText+'Do you sure you want to publish result ?',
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
//           headers: {
//             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//           },
//           url: action,
//           data: {examination_id:examination_id},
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
// });


'use strict';
loadSelect2();
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
  
    
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      data: function(d) {
        d.term_id = $('#term_id').val();
        d.course_id = $('#course_id').val();
        d.section_id = $('#section_id').val();
        d.exam_name = $('#exam_name').val();
        d.sort_by = $('#sort_by').val();
        d.status = $('#status').val();
        d.datatable = true;
      },
      columns: [
        {data: 'examination_name', name: 'name', width: '30%'},
        {data: 'schedule_exam', width: '20%'},
        {data: 'due_date', width: '15%'},
        {data: 'submitted', width: '8%', className: 'text-center'},
        {data: 'not_submitted', width: '10%', className: 'text-center'},
        {data: 'reviewed', width: '8%', className: 'text-center'},
        {data: 'pending_review', width: '12%', className: 'text-center'},
        {data: 'status', name: 'status', width: '10%'},
        {data: 'result_status', width: '10%'},
        {data: 'total_marks', name: 'total_marks', width: '10%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          targets: 7,
          render: function (data, type, full, meta) {
            var $status_number = full['status'];
            var $status = {
              'on': { title: 'Published', class: ' bg-label-success' },
              'off': { title: 'Draft', class: ' bg-label-warning' },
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
      order: []
    };
    loadDT(dt_ajax_table, config);  
  }

  $(document).on('click', '#search', function() {
    $(dt_ajax_table).DataTable().ajax.reload();
  });

  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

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
              $(dt_ajax_table).DataTable().ajax.reload();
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
  
  $(document).on('click', '.publish-result', function(event) {
    event.preventDefault();
    var total_student = $(this).data('total-student-give-exam'),
        total_result_publish = $(this).data('total-student-result-publish'),
        examination_id = $(this).data('exam-id'),
        action = $(this).data('action');
    var alertText = "";
    if(total_student > total_result_publish) {
      alertText = 'You have checked only '+total_result_publish+' out of '+total_student+' students.'
    }
    Swal.fire({
      title: alertText+'Do you sure you want to publish result ?',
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
          data: {examination_id:examination_id},
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              $(dt_ajax_table).DataTable().ajax.reload();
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