// //Datatable
// loadSelect2()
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
//         {data: 'student_id', name: 'student_id', width: '5%'},  
//         {data: 'term_name', name: 'term_name', width: '30%'},
//         {data: 'program_name', name: 'program_name', width: '30%'},
//         {data: 'semester_name', name: 'semester_name', width: '15%'},
//         {data: 'total_grade_point', name: 'total_grade_point', width: '15%'}
//       ],
//       columnDefs: [
//         {
//           // For Checkboxes
//           targets: 0,
//           searchable: false,
//           orderable: false,
//           render: function (data, type, full, meta) {
//             return '<input type="checkbox" class="dt-checkboxes form-check-input" name="student_id[]" value="'+full.student_id+'" data-tab="#navs-justified-home1">';
//           },
//           checkboxes: {
//             selectRow: false,
//             selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-home1">'
//           }
//         },
//       ],
//       order: [],
//       select: {
//         style: 'multi',
//         selector: 'td:first-child .dt-checkboxes'
//       }
//     };   
//       loadDT(dt_ajax_table, config);
//   }


//   $(document).on('click', '#search', function() {
//     config.data = {
//       term_id: $('#term_id').val(),
//       university_program_id: $('#university_program_id').val(),
//       program_id: $('#program_id').val(),
//       datatable:true
//     };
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
//   }, 500);

//   $(document).on('change', '.form-check-input', function(event) {
//     $('input[name="student_id[]"]:checked').length>0?$(".form-publish-all").removeClass("d-none"):$(".form-publish-all").addClass("d-none");
//   });

//   $(document).on('submit', '.form-publish-all', function(event) {
//     event.preventDefault();
//     var title = $(this).data('title'),
//         action = $(this).attr('action');
//     if($('input[name="student_id[]"]:checked').length==0) {
//       toastr.error("Please select atleast one "+title);
//       $('button.publish-user[type="submit"]').prop('disabled',false);
//       return false;
//     }
//     Swal.fire({
//       title: 'Are you sure you want to publish result selected checkbox?',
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
//           data: $('input[name="student_id[]"]:checked').serialize()+'&user_type='+title,
//           type: 'POST',
//           success: function(response) {
//             if(response.error) {
//               toastr.error(response.error);
//             } else {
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
//           complete: function() {
//             loadDT(dt_ajax_table, config);
//             $('button.publish-user[type="submit"]').prop('disabled',false);
//             $(".form-publish-all").addClass("d-none");
//           },
//           error: function(XMLHttpRequest, textStatus, errorThrown) {
//             toastr.error("Something went wrong! Please try again");
//           }
//         });
//       } else {
//         $('button.publish-user[type="submit"]').prop('disabled',false);
//       }
//     });    
//   });

// });

loadSelect2()
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here"
      },
      columns: [
        {data: 'term_name', name: 'term_name', width: '30%'},
        {data: 'program_name', name: 'program_name', width: '30%'},
        {data: 'semester_name', name: 'semester_name', width: '15%'},
        {data: 'total_grade_point', name: 'total_grade_point', width: '15%'}
      ],
      columnDefs: [],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };   
    loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {
  if (!$('#term_id').val() || !$('#university_program_id').val() || !$('#program_id').val()) {
    toastr.warning("Please select all filters (Term, University Program, and Program)");
    $(".form-publish-all").addClass("d-none");
    return false;
  }

  config.data = {
    term_id: $('#term_id').val(),
    university_program_id: $('#university_program_id').val(),
    program_id: $('#program_id').val(),
    datatable: true
  };

  var dt = loadDT(dt_ajax_table, config);

  $(".form-publish-all").addClass("d-none");
  
  $(dt_ajax_table)
    .off('xhr.dt')
    .on('xhr.dt', function(e, settings, json, xhr) {
      if (json && json.data && json.data.length > 0) {
        $(".form-publish-all").removeClass("d-none");
      } else {
        $(".form-publish-all").addClass("d-none");
      }
    });
  });


  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 500);

  $(document).on('submit', '.form-publish-all', function(event) {
    event.preventDefault();
    
    var title = $(this).data('title'),
        action = $(this).attr('action');

    if (!$('#term_id').val() || !$('#university_program_id').val() || !$('#program_id').val()) {
      toastr.error("Please select Term, University Program, and Program before publishing.");
      return false;
    }

    Swal.fire({
      title: 'Are you sure you want to publish results for this Term, Program & Term Category combination?',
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
          type: 'POST',
          data: {
            term_id: $('#term_id').val(),
            university_program_id: $('#university_program_id').val(),
            program_id: $('#program_id').val()
          },
          success: function(response) {
            if (response.error) {
              toastr.error(response.error);
            } else {
              Swal.fire({
                title: response.success,
                icon: 'success',
                customClass: { confirmButton: 'btn btn-primary' },
                buttonsStyling: false
              });
            }
          },
          complete: function() {
            loadDT(dt_ajax_table, config);
          },
          error: function() {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });
  });
});