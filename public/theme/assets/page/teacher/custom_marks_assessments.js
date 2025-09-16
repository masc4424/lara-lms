'use strict';

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  var ajaxUrl = $(dt_ajax_table).data('ajax-url');

  if (dt_ajax_table.length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search course here",
      },
      columns: [
        {data: 'assessment_name', name: 'assessment_name', width: '25%'},
        {data: 'status', name: 'status', width: '20%'}, 
        // {data: 'marking_submit_status', name: 'marking_submit_status', width: '20%'},
        {data: 'action', name: 'action', width: '30%'},
      ],
      columnDefs: [
        
      ],
      order: []
    };
    loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {
    config.data = {
      holiday_name: $('#holiday_name').val(),
      sort_by : $('#sort_by').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  $('#section_id').on('change', function () {
    const sectionId = $(this).val();
    const ajaxUrl = $('.datatables-ajax').data('ajax-url');

    let config = {
      url: ajaxUrl,
      data: {
        section_id: sectionId 
      },
      columns: [
        {data: 'assessment_name', name: 'assessment_name', width: '25%'},
        {data: 'status', name: 'status', width: '20%'}, 
        {data: 'action', name: 'action', width: '5%'}
      ],
      order: []
    };

    loadDT('.datatables-ajax', config);
  });
    // $('#section_id').trigger('change');

  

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

  $(document).on('change', '#course_section', function(e) {
    var sectionRedirectUrl = $(this).val();
    if (sectionRedirectUrl) {
        window.location.href = sectionRedirectUrl; // Redirects to the selected route
    }
});

// Update DataTable configuration - no additional ajax data needed since it's in the route
$(document).ready(function() {
    // DataTable will automatically use the route with parameters
    if (typeof dt_ajax_table !== 'undefined') {
        dt_ajax_table.ajax.url($('.card-datatable').data('ajax-url')).load();
    }
});

// Change Status
$(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
    var ajaxUpdateStatusUrl = $(this).data('action');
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

  loadSelect2();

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
      publish_on: {
        required: true,
      },
    },
    messages: {
      title: {
        required: "Please enter title",
      },
      publish_on: {
        required: "Please choose publish date",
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
  $(document).on('click', '.submit-marks-btn', function () {
    let btn = $(this);
    let course_id = btn.data('course');
    let msid = btn.data('msid');
    let mshid = btn.data('mshid');

    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to submit the marks?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: marksSubmit,
                type: "POST",
                data: {
                   _token: $('meta[name="csrf-token"]').attr('content'),
                    course_id: course_id,
                    msid: msid,
                    mshid: mshid
                },
                success: function (response) {
                  Swal.fire('Success', response.message, 'success');
                  
                  // ✅ Re-fetch current section_id
                  const currentSectionId = $('#section_id').val();

                  // ✅ Update config with section_id and reload DT
                  config.data = {
                    section_id: currentSectionId
                  };
                  loadDT(dt_ajax_table, config);
                },

                error: function (xhr) {
                    Swal.fire('Error', xhr.responseJSON.message || 'Something went wrong', 'error');
                }
            });
        }
    });
});

});