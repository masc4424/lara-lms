'use strict';
loadSelect2();
//Datatable
window.onload = (function () {
  loadDateTimePickerDisablePreviousDay();
  loadDateTimePicker();
  loadDatePicker();

  var dt_ajax_table = '.datatables-ajax';

    if ($(dt_ajax_table).length > 0) {

      var page = $('.card-datatable').data('page'),
          ajaxUrl = $('.card-datatable').data('ajax-url');

      var config = {
          ajax: ajaxUrl,
          language: {
              searchPlaceholder: "Search classes here",
          },
          columns: [
            { data: 'class_name', name: 'class_name', width: '5%' },
            { data: 'status', name: 'status', width: '5%' },
            { data: 'class_type', name: 'class_type', width: '5%' },
            { data: 'program', name: 'program', width: '5%' },
            { data: 'schedule', name: 'schedule', width: '5%' },
            { data: 'time', name: 'time', width: '5%' },
            { data: 'action', name: 'action', width: '5%', orderable: false, searchable: false, className: "text-center"}
          ],
          columnDefs: [
            
          ],
          
          order: [],
          
      };

      loadDT(dt_ajax_table, config);
    }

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

        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').hide();
        $('.modal[data-id="commonModal"] .modal-footer button[type="button"]').hide();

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
  })


/*
  $.validator.setDefaults({

    submitHandler: function(form, event){
      event.preventDefault();
      for(var instanceName in CKEDITOR.instances) {
        CKEDITOR.instances[ instanceName ].updateElement();
      }
      var formData = new FormData(document.getElementById("validation-form"));
      // console.log(formData);
      // return false;
      $.ajax({
         headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: $(form).attr('action'),
        data: formData,
        processData: false,
        contentType: false,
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

*/

//==========================================================//

 $.validator.setDefaults({
    submitHandler: function(form, event){
      event.preventDefault();
      for(var instanceName in CKEDITOR.instances) {
        CKEDITOR.instances[ instanceName ].updateElement();
      }
      var formData = new FormData(document.getElementById("validation-form"));
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: $(form).attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        type: 'POST',
        beforeSend:function() {
          $(form).find('button[type="submit"]').html('<span class="spinner-grow me-1" role="status" aria-hidden="true"></span> Submitting...')
        },
        success: function(response) {
          console.log(response);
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
              title: 'Success',
              html:  ajaxError(response.success_details),
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
            loadDT(dt_ajax_table, config);
          } 
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        },
        complete: function() {
          $(form).find('button[type="submit"]').html('Submit');
        }
      });
    }
  });

























  //==============================================================//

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


  $(document).on('click', '#search', function() {
    config.data = {
      term_id: $('#term_id_1').val(),
      course_id : $('#course_id').val(),
      section_id : $('#section_id').val(),
      start_on : $('#start_on').val(),

      end_at : $('#end_at').val(),
      type : $('#type').val(),      
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });






});