'use strict';

//Datatable
// $(function () {
//   loadDateTimePickerDisablePreviousDay();
//   loadDateTimePicker();
//   loadDatePicker();

//   var dt_ajax_table = '.datatables-ajax';
//   console.log(dt_ajax_table);
//   if (dt_ajax_table.length>0) {
//     var config = {
//       url: ajaxUrl,
//       language: {
//         searchPlaceholder: "Search "+page.toLowerCase()+" here",
//       },
//       columns: [
//             { data: 'student', title: 'Student Name' },
//             { data: 'physics_quiz', title: 'Physics Quiz' },
//             { data: 'numericals', title: 'Numericals' },
//             { data: 'mid_term', title: 'Mid Term Examination' },
//             { data: 'biology_quiz', title: 'Biology Quiz' },
//             { data: 'viva', title: 'Viva' },
//             { data: 'lab_practicals', title: 'Lab Practicals' },
//             { data: 'total_percentage', title: 'Total Percentage' },
//             { data: 'grade', title: 'Grade' }
//         ],
//         order: []
//       };
//     loadDT(dt_ajax_table, config);
//   }

//   loadSelect2();

// });

$(function () {
  // var dt_basic_table = $('.datatables-basic'),
  //   dt_basic;

  // // DataTable with buttons
  // // --------------------------------------------------------------------

  // if (dt_basic_table.length) {
  //   dt_basic = dt_basic_table.DataTable({
  //     order: [[1, 'desc']],
  //     dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
  //     displayLength: 10,
  //     lengthMenu: [10, 25, 50, 75, 100, 200],
  //     searching:false,
  //     bLengthChange:false,
  //     buttons: [
  //       {
  //         extend: 'collection',
  //         className: 'btn btn-label-primary dropdown-toggle',
  //         text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
  //         buttons: [
  //           {
  //             extend: 'csv',
  //             text: '<i class="ti ti-file-text me-1" ></i>Csv',
  //             className: 'dropdown-item',
  //             exportOptions: {
  //               columns: columns,
  //               // prevent avatar to be display
  //               format: {
  //                 body: function (inner, coldex, rowdex) {
  //                   if (inner.length <= 0) return inner;
  //                   var el = $.parseHTML(inner);
  //                   var result = '';
  //                   $.each(el, function (index, item) {
  //                     if (item.classList !== undefined && item.classList.contains('user-name')) {
  //                      // result = result + item.lastChild.firstChild.textContent;
  //                       result = result + item.querySelector('.avatar-sm img').getAttribute('alt');
  //                     } else if (item.innerText === undefined) {
  //                       result = result + item.textContent;
  //                     } else result = result + item.innerText;
  //                   });
  //                   return result;
  //                 }
  //               }
  //             }
  //           },
  //           {
  //             extend: 'excel',
  //             text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
  //             className: 'dropdown-item',
  //             exportOptions: {
  //               columns: columns,
  //               // prevent avatar to be display
  //               format: {
  //                 body: function (inner, coldex, rowdex) {
  //                   if (inner.length <= 0) return inner;
  //                   var el = $.parseHTML(inner);
  //                   var result = '';
  //                   $.each(el, function (index, item) {
  //                     if (item.classList !== undefined && item.classList.contains('user-name')) {
  //                       result = result + item.lastChild.firstChild.textContent;
  //                     } else if (item.innerText === undefined) {
  //                       result = result + item.textContent;
  //                     } else result = result + item.innerText;
  //                   });
  //                   return result;
  //                 }
  //               }
  //             }
  //           },
  //           {
  //             extend: 'pdf',
  //             text: '<i class="ti ti-file-description me-1"></i>Pdf',
  //             className: 'dropdown-item',
  //             exportOptions: {
  //               columns: columns,
  //               // prevent avatar to be display
  //               format: {
  //                 body: function (inner, coldex, rowdex) {
  //                   if (inner.length <= 0) return inner;
  //                   var el = $.parseHTML(inner);
  //                   var result = '';
  //                   $.each(el, function (index, item) {
  //                     if (item.classList !== undefined && item.classList.contains('user-name')) {
  //                       result = result + item.lastChild.firstChild.textContent;
  //                     } else if (item.innerText === undefined) {
  //                       result = result + item.textContent;
  //                     } else result = result + item.innerText;
  //                   });
  //                   return result;
  //                 }
  //               }
  //             }
  //           },
  //         ]
  //       },
  //     ],
  //   });
  //   //$('div.head-label').html('<h5 class="card-title mb-0">View your score</h5>');
  // }

  // // Delete Record
  // $('.datatables-basic tbody').on('click', '.delete-record', function () {
  //   dt_basic.row($(this).parents('tr')).remove().draw();
  // });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);

  loadSelect2();

  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      window.location.href = $(form).attr('action')+'?'+data;
    }
  });
  $('#validation-form').validate({
    rules: {
      program_id: {
        required: true,
      },
      term_id: {
        required: true,
      },
    },
    messages: {
      program_id: {
        required: "Please select a program",
      },
      term_id: {
        required: "Please select a term",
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

  if($('#program_id').val()) {
    $('#program_id').change()
  } else if($('#term_id').val()) {
    $('#term_id').change()
  }
});