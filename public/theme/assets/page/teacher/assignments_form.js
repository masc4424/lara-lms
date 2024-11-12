'use strict';

$(function () {
  loadSelect2();
  loadDateTimePicker();
  initCkeditor('instruction');
  $('#result_publish_type').on('change',function(){
    var result_publish_type = $('#result_publish_type').val();
    if(result_publish_type == 'pd')
    {
      $("#publish_time").removeClass('d-none');
      $('#publish_time_val').attr('required',true)
    }
    else
    {
      $("#publish_time").addClass('d-none');
      $('#publish_time_val').val('');
      $('#publish_time_val').attr('required',false);
    }
  });
  $('#exam_configuration_form').validate({
    rules: {
      name: {
        required: true,
      },
      course_id: {
        required: true,
      },
      result_publish_type: {
        required: true,
      },
      start_date: {
        required: true,
      },
      end_date: {
        required: true,
      },
      publish_time: {
        required: {
          depends: function (element) {
            return $('#result_publish_type').val() === 'pd';
          }
        }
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
});