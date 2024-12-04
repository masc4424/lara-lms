'use strict';

//Datatable
$(function () {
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
              { data: 'class_name', name: 'class_name', width: '20%' },
              { data: 'status', name: 'status', width: '20%' },
              { data: 'class_type', name: 'class_type', width: '15%' },
              { data: 'program', name: 'program', width: '15%' },
              { data: 'schedule', name: 'schedule', width: '15%' },
              { data: 'time', name: 'time', width: '15%' },
              { data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center" }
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
        // $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-footer button').hide();
        $('.modal[data-id="commonModal"] .modal-footer button.okay-button').show();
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

/*  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
          $('.modal[data-id="commonModal"]').modal('hide');
          if(response.error) {
            toastr.error(response.error);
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
            }).then(function() {
              if(response.success)
              {
                //window.location = response.redirect_url;
              }
              
            });
          }
           
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
  });*/

  $(document).on('click','#filter', function(){
    var course_code = $('#course_code').val();
    var course_name = $('#course_name').val();
    var university_program_id = $('#university_program_id').val();
    var program_id = $('#program_id').val();
    var course_id = $('#course_id').val();

    config.data = {
      course_code: course_code,
      course_name: course_name,
      university_program_id: university_program_id,
      program_id: program_id,
      course_id: course_id,
      datatable:true
    };
    loadDT(dt_ajax_table, config);

  });

  $('#program_id').on('change',function(){

    $('#course_id').empty();
    $('#course_id').append('<option value="">Select Course</option>');

    var program_id = $('#program_id').val();
    var university_program_id = $('#university_program_id').val();
    var urlLike = $('#program_id').data('action');
    if(program_id)
    {

      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"GET",

        url: urlLike,
        data: {program_id : program_id,university_program_id:university_program_id},
        success:function(data){   
       
          $.each(data, function(id, returdata) {
            $('#course_id').append('<option value="'+returdata['course_id']+'">'+returdata['course_name']+'</option>');
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });

    }

  });
  
  $('#university_program_id').on('change',function(){

    $('#program_id').empty();
    $('#program_id').append('<option value="">Select Semester</option>');

    var university_program_id = $('#university_program_id').val();
    var urlLike = $('#university_program_id').data('action');
    if(university_program_id)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"POST",
        dataType : "json",
        url: urlLike,
        data: {university_program_id : university_program_id},
        success:function(data){   
       
          $.each(data, function(id, returndata) {
            $('#program_id').append('<option value="'+ returndata['program_id'] +'">'+ returndata['title'] +'</option>');
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });

    }

  });

});