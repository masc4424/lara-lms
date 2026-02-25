'use strict';

//Datatable
$(function () {
 

  $(document).on('change', '#gc_marking_scheme_header_id', function() {
    var id = $(this).val();
    var course_id = $(this).data('id');
    var ajaxUrl = $(this).data('action');
    
    if(id) {
        $.ajax({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            type: "post",
            url: ajaxUrl,
            dataType: "json",
            data: {id:id, course_id:course_id},
            success: function(response){
                console.log(response);
                if(response.success){
                    $('.c_m_s').html(response.html);
                } 
            },
            error: function(XMLHttpRequest, textStatus, errorThrown) {
                toastr.error("Something went wrong! Please try again");
            }
        });
    } else {
        $('.c_m_s').html('');
    }   
  });

  $(document).on('click', '#editButton', function (e) {
    e.preventDefault();
    
    $('#markingSchemeNameContainer').hide();
    $('#dropdownContainer').show(); 
    $('#gc_marking_scheme_header_id').prop('disabled', false);
    $('#saveEditContainer').removeClass('d-none');
    $('#editContainer').addClass('d-none');
  });
  
  $(document).on('click', '#saveButton', function (e) {
    e.preventDefault();
  
    const ajaxUrl = $(this).data('action');
    const courseId = $(this).data('id');
    const markingScheme = $('#gc_marking_scheme_header_id').val();
  
    $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "POST",
        url: ajaxUrl,
        dataType: "json",
        data: {
            gc_marking_scheme_header_id: markingScheme,
            course_id: courseId
        },
        success:function(response){
          if(response.success) {
            toastr.success(response.message);
            const selectedName = $('#gc_marking_scheme_header_id option:selected').text();
            $('#markingSchemeName').text(selectedName);  
            $('#markingSchemeNameContainer').show();    
            $('#dropdownContainer').hide();            
            $('#saveEditContainer').addClass('d-none');
            $('#editContainer').removeClass('d-none');
  
            // Disable the dropdown after save
            $('#gc_marking_scheme_header_id').prop('disabled', true);
          } else {
            toastr.error(response.message);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
      },      
    });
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
      for(var instanceName in CKEDITOR.instances) {
        CKEDITOR.instances[ instanceName ].updateElement();
      }
      $.ajax({
        url: $(form).attr('action'),
        data: $(form).serialize(),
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


   // Side Modal //
  $(document).on('click', '.side_modal_open', function() {
    //var title = $(this).data('title'),
    var ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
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

  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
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










