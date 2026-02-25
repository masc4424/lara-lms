'use strict';
//Datatable
$(function () {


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
      term_name: {
        required: true,
      },
      semester_type_id: {
        required: true,
      },
      academic_group_id: {
        required: true,
      },
      academic_struct_id: {
        required: true,
      },
      start_date: {
        required: true,
      },
      end_date: {
        required: true,
      }
    },
    messages: {
      term_name: {
        required: "Please enter a title for the term",
      },
      semester_type_id: {
        required: "Select atleast one semester type",
      },
      academic_group_id: {
        required: "Select atleast one group",
      },
      academic_struct_id: {
        required: "Select atleast one level",
      },
      start_date: {
        required: "Choose term start date",
      },
      end_date: {
        required: "Choose term end date",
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


  $(document).on('click', '#search', function() {
    config.data = {
      term_name: $('#term_name').val(),
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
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

  // $('#gd_is_percentage').on('click', function(e){
  //   var is_percentage = $(this).val();
  //   var url = $(this).data('url');
  //   console.log(is_percentage);
  //   var is_percentage = $(this).is(':checked') ? 1 : 0;
  //   var url = $(this).data('url');
  //   console.log(url);

  //   if (is_percentage) {
  //       window.location.href = url+'?percent=yes';
  //   } else {
  //       window.location.href = url+'?percent=no';
  //   }

  // });

   $('#gd_is_percentage').on('click', function(e){
    var is_percentage = $(this).val();
    var is_percentage = $(this).is(':checked') ? 1 : 0;
    var section_id = $('#selectedSection').val();
    //var is_percentage = $('#gd_is_percentage').is(':checked') ? 1 : 0;
    if(section_id && is_percentage){
      window.location.href =  url+'?section_id='+section_id+'&percent=yes';
      return false;
    } 
    else if(is_percentage){
      window.location.href = url+'?percent=yes';
      return false;
    }
    else if(section_id){
      window.location.href =  url+'?section_id='+section_id;
      return false;
    }
    else{
      window.location.href =  url;
    }


  });

  $('#selectedSection').on('change', function(e){
   
    var section_id = $(this).val();
    var is_percentage = $('#gd_is_percentage').is(':checked') ? 1 : 0;
    if(section_id && is_percentage){
      window.location.href =  url+'?section_id='+section_id+'&percent=yes';
      return false;
    } 
    else if(is_percentage){
      window.location.href = url+'?percent=yes';
      return false;
    }
    else if(section_id){
      window.location.href =  url+'?section_id='+section_id;
      return false;
    }
    else{
      window.location.href =  url;
    }

  });

  $('#apply_grades_automatically').on('click', function(e){
    
    var is_automatic = $(this).is(':checked') ? 1 : 0;

    if (is_automatic) {
        $('.gradeclass').prop('disabled', true);
    } else {
      $('.gradeclass').prop('disabled', false);
    }

  });

  var config = {};
  var tableId = '#studentTable';
  loadStaticDT(tableId,config);



});