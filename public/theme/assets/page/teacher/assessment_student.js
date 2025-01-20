'use strict';

//Datatable
$(function () {
  var dt_basic_table = $('.datatables-basic'),
  dt_basic;

  // if (dt_ajax_table.length>0) {
  //   var config = {
  //     url: ajaxUrl,
  //     language: {
  //       searchPlaceholder: "Search course here",
  //     },
  //     columns: [
  //       {data: 'assessment_name', name: 'assessment_name', width: '25%'},
  //       {data: 'status', name: 'status', width: '25%'},
  //       {data: 'action', name: 'action', width: '5%'},
  //     ],
  //     columnDefs: [
  //       {
  //         targets: 1,
  //         render: function (data, type, row) {
  //           return `<span class="btn btn-label-primary btn-sm">0/72 marked</span>`;
  //         }
  //       }
  //     ],
  //     order: []
  //   };
  //   loadDT(dt_ajax_table, config);
  // }

  // $(document).on('click', '#search', function() {
  //   config.data = {
  //     holiday_name: $('#holiday_name').val(),
  //     sort_by : $('#sort_by').val(),
  //     datatable:true
  //   };
  //   loadDT(dt_ajax_table, config);
  // });
  

  // Change Status
  // $(document).on('click', '.change-status', function() {
  //   var id = $(this).data('id');
  //   var status = $(this).data('inverse-status');
  //   var ajaxUpdateStatusUrl = $(this).data('action');
  //   if(id && status)
  //   {
  //     $.ajax({
  //       headers: {
  //       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //       },
  //       type:"post",
  //       url: ajaxUpdateStatusUrl,
  //       dataType : "json",
  //       data: {id:id,status:status},
  //       success:function(response){
  //         if(response.error) {
  //           toastr.error(response.error);
  //         } else { 
  //           toastr.success(response.success);
  //           loadDT(dt_ajax_table, config);
  //         }
  //       },
  //       error: function(XMLHttpRequest, textStatus, errorThrown) {
  //         toastr.error("Something went wrong! Please try again");
  //       }
  //     });
  //   }   
  // })

  // on key up from input field

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();

  // validation
  // $.validator.setDefaults({
  //   submitHandler: function(form){
  //     var data = $(form).serialize();
  //     $.ajax({
  //       url: $(form).attr('action'),
  //       data: data,
  //       type: 'POST',
  //       success: function(response) {
  //         $('.modal[data-id="commonModal"]').modal('hide');
  //         if(response.errors) {
  //           Swal.fire({
  //             title: 'Warning',
  //             html:  ajaxError(response.errors),
  //             icon: 'warning',
  //             customClass: {
  //               confirmButton: 'btn btn-primary'
  //             },
  //             buttonsStyling: false
  //           });
  //         } else {
  //           loadDT(dt_ajax_table, config);
  //           Swal.fire({
  //             title: response.success,
  //             text:  response.success_details,
  //             icon: 'success',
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
  // $('#validation-form').validate({
  //   rules: {
  //     title: {
  //       required: true,
  //     },
  //     publish_on: {
  //       required: true,
  //     },
  //   },
  //   messages: {
  //     title: {
  //       required: "Please enter title",
  //     },
  //     publish_on: {
  //       required: "Please choose publish date",
  //     },
  //   },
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
  //   }
  // });
});