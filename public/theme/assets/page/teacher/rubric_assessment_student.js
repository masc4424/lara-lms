'use strict';
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
  }
});

//Datatable
window.onload = (function () {
  var dt_basic_table = $('.datatables-basic');

  if (dt_basic_table.length) {
   var dt = dt_basic_table.DataTable({
      pageLength: 10,
      lengthMenu: [10, 25, 50],
      ordering: false
    });


  }



  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();

  // $(document).on('change', '#section_id', function() {
  //   const sectionId = $(this).val();
  //   const currentUrl = window.location.href;
    
  //   const url = new URL(currentUrl);
    
  //   url.searchParams.delete('section_id');
    
  //   if (sectionId) {
  //       url.searchParams.append('section_id', sectionId);
  //   }
    
  //   window.location.href = url.toString();
  // });
  
  // function selectFirstSection() {
  //   const sectionSelect = $('#section_id');
    
  //   if (!sectionSelect.val()) {
  //     const firstOptionWithValue = sectionSelect.find('option[value!=""]').first();
      
  //     if (firstOptionWithValue.length) {
  //       sectionSelect.val(firstOptionWithValue.val());
        
  //       if ($.fn.select2) {
  //         sectionSelect.trigger('change.select2');
  //       }
        
  //       sectionSelect.trigger('change');
  //     }
  //   }
  // }

$(document).on('change', '#course_section', function(e) {
    var sectionRedirectUrl = $(this).val();
    if (sectionRedirectUrl) {
        window.location.href = sectionRedirectUrl; // Redirects to the selected route
    }
});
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
  
  // setTimeout(selectFirstSection, 300);


    $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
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
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then(function() {
              if(response.success)
              {
                window.location = response.redirect_url;
              }
              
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
      
    },
    messages: {
      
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

  $(document).on('click', '.side_modal_open', function() {
  //var title = $(this).data('title'),
    var ajaxFormUrl = $(this).data('action');
    let rubricId = $(this).data('rubric-id');
    let markingSchemeId = $(this).data('marking-scheme-id');
    let courseTitle = $(this).data('course-title');
    let customName = $(this).data('custom-name');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      data: {
          rubric_id: rubricId,
          tran_gc_marking_scheme_id: markingSchemeId,
          course_title: courseTitle,
          custom_name: customName,
      },
      dataType : "json",
      beforeSend:function(){         
        $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
        } else {
          $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
})

$(document).on('change', '.rubric-score-select', function () {
    const select = $(this);
    const selected = select.find('option:selected');
    const studentId = select.data('student-id');
    const rubricId = select.data('rubric-id');
    const indicatorId = select.val();

    select.prop('disabled', true);

    $.ajax({
        url: ajaxUrl,
        type: 'POST',
        data: {
            student_id: studentId,
            rubric_id: rubricId,
            gc_marking_scheme_custom_marks_indicators_id: indicatorId
        },
        success: function (response) {
            console.log(response);
            select.prop('disabled', false);
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            alert('Failed to save score');
            select.prop('disabled', false);
        }
    });
});

$('#cancel-rubric-btn').on('click', function(e) {
      Swal.fire({
          title: 'Are you sure?',
          text: "This will remove all saved scores for students.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Yes',
          cancelButtonText: 'No'
      }).then((result) => {
          if (result.isConfirmed) {
              $('#form_type').val('cancel');
              $('#rubric-final-submit-form').submit();
          }
      });
  });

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
          loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
})



});