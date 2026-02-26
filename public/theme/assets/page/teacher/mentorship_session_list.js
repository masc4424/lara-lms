'use strict';
var totalRepetitions = $('.repetition-item').length;
$(function () {

  // var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';
  var dt_ajax_table3 = '.datatables-ajax-3';
  // var dt_ajax_table4 = '.datatables-ajax-4';
  
  if ($(dt_ajax_table2).length) {
    // var config1 = {
    //   url: ajaxUrl,
    //   // language: {
    //   //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
    //   // },
    //   columns: [
    //     {data: 'session_name', name: 'session_name', width: '30%'},
    //     {data: 'total_mentee', name: 'total_mentee', width: '10%'},
    //     {data: 'start_time', name: 'start_time', width: '20%'},
    //     {data: 'end_time', name: 'end_time', width: '20%'},
    //     {data: 'status', name: 'status', width: '5%'},
    //     {data: 'action', name: 'action', width: '15%'},
    //   ],
    //   columnDefs  : [
    //     {
    //       targets: 4,
    //       render: function (data, type, row) {
    //         if (data === 'r') {
    //           return '<span class="badge bg-label-danger">Running</span>';
    //         } else if (data === 'u') {
    //           return '<span class="badge bg-label-info">Upcoming</span>';
    //         } else {
    //           return '<span class="badge bg-label-success text-black">Completed</span>';
    //         }
    //       }
    //     },
    //     { 
    //       targets: 5, 
    //       orderable:  false,
    //     }
    //   ],
    //   order: [],
    //   select: {
    //     style: 'multi',
    //     selector: 'td:first-child .dt-checkboxes'
    //   }
    // };
    var config2 = {
      url: ajaxUrl2,
      // language: {
      //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
      // },
      columns: [
        {data: 'session_name', name: 'session_name', width: '30%'},
        {data: 'total_mentee', name: 'total_mentee', width: '10%'},
        {data: 'start_time', name: 'start_time', width: '20%'},
        {data: 'end_time', name: 'end_time', width: '20%'},
        {data: 'status', name: 'status', width: '5%'},
        {data: 'action', name: 'action', width: '15%'},
      ],
      columnDefs  : [
        {
          targets: 4,
          render: function (data, type, row) {
            if (data === 'r') {
              return '<span class="badge bg-label-danger">Running</span>';
            } else if (data === 'u') {
              return '<span class="badge bg-label-info">Upcoming</span>';
            } else {
              return '<span class="badge bg-label-primary">Completed</span>';
            }
          }
        },
        // { 
        //   targets: 4, 
        //   orderable:  false,
        // }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    var config3 = {
      url: ajaxUrl3,
      // language: {
      //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
      // },
      columns: [
        {data: 'session_name', name: 'session_name', width: '30%'},
        {data: 'total_mentee', name: 'total_mentee', width: '10%'},
        {data: 'start_time', name: 'start_time', width: '20%'},
        {data: 'end_time', name: 'end_time', width: '20%'},
        {data: 'status', name: 'status', width: '5%'},
        {data: 'action', name: 'action', width: '15%'},
      ],
      columnDefs  : [
        {
          targets: 4,
          render: function (data, type, row) {
            if (data === 'r') {
              return '<span class="badge bg-label-success">Running</span>';
            } else if (data === 'u') {
              return '<span class="badge bg-label-info">Upcoming</span>';
            } else {
              return '<span class="badge bg-label-success">Completed</span>';
            }
          }
        },
        { 
          targets: 5, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    // var config4 = {
    //   url: ajaxUrl4,
    //   // language: {
    //   //   searchPlaceholder: "Search "+page.toLowerCase()+" here",
    //   // },
    //   columns: [
    //     {data: 'session_name', name: 'session_name', width: '30%'},
    //     {data: 'total_mentee', name: 'total_mentee', width: '10%'},
    //     {data: 'start_time', name: 'start_time', width: '20%'},
    //     {data: 'end_time', name: 'end_time', width: '20%'},
    //     {data: 'status', name: 'status', width: '5%'},
    //     {data: 'action', name: 'action', width: '15%'},
    //   ],
    //   columnDefs  : [
    //     {
    //       targets: 4,
    //       render: function (data, type, row) {
    //         if (data === 'r') {
    //           return '<span class="badge bg-label-danger">Running</span>';
    //         } else if (data === 'u') {
    //           return '<span class="badge bg-label-info">Upcoming</span>';
    //         } else {
    //           return '<span class="badge bg-label-success">Completed</span>';
    //         }
    //       }
    //     },
    //     { 
    //       targets: 5, 
    //       orderable:  false,
    //     }
    //   ],
    //   order: [],
    //   select: {
    //     style: 'multi',
    //     selector: 'td:first-child .dt-checkboxes'
    //   }
    // };

    // if(is_new == 'all')
    // {
    //   loadDT(dt_ajax_table1, config1);
    // }
    if(is_new == 'completed')
    {
      loadDT(dt_ajax_table2, config2);
    }
    else
    {
      loadDT(dt_ajax_table3, config3);
    }
    // else
    // {
    //   loadDT(dt_ajax_table4, config4);
    // }
  }

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
  var table = $(e.target).data("table")
    if (table == 2) {
      loadDT(dt_ajax_table2, config2);
    } 
    else if (table == 3) {
      loadDT(dt_ajax_table3, config3);
    }
  });


  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  if($('#term_id').val()) {
    $('#term_id').change();
  }

  // Class Mode Change
  $('input[name="class_mode"]').on('change', function (e) {
    var cm = $('input[name="class_mode"]:checked').val();
    (cm=='on') ? ($(".online-fields").removeClass('d-none'),$('.offline-fields').addClass('d-none')) : ($(".online-fields").addClass('d-none'),$('.offline-fields').removeClass('d-none'));
    var op = $('input[name="online_platform"]:checked').val();
    (cm=='on' && op=='3') ? $(".custom-platform").removeClass('d-none') : $(".custom-platform").addClass('d-none');  
  })

  $('input[name="isRepetition"]').on('change', function (e) {
    if ($(this).is(':checked')) {
        $(".repetition-fields").removeClass('d-none');
        $(".non-repetition-fields").addClass('d-none').find('input, textarea').val('');
        $(".non-repetition-fields").find('select').val('').trigger('change'); 
    } else {
        $(".repetition-fields").addClass('d-none').find('input, textarea').val('');
        $(".non-repetition-fields").removeClass('d-none');
        $(".repetition-fields").find('select').val('').trigger('change'); 

        $(".repetition-fields").find('input[type="checkbox"].repetition_week').prop('checked', false);

         $('.repetition_week').each(function() {
            toggleRowInputs(this);
        });
    }
  });

  $('input[name="online_platform"]').on('change', function (e) {
    var op = $('input[name="online_platform"]:checked').val();
    (op=='3') ? $(".custom-platform").removeClass('d-none') : $(".custom-platform").addClass('d-none');  
  })

    function toggleRowInputs(checkbox) {
    const row = $(checkbox).closest('tr');
    const beginAtInput = row.find('input[type="text"]');
    const durationInput = row.find('input[type="number"]');
    const teacherSelect = row.find('select[name$="_user_id"]'); 
    
    if ($(checkbox).is(':checked')) {
      beginAtInput.prop('disabled', false);
      durationInput.prop('disabled', false);
      teacherSelect.prop('disabled', false);
    } else{
      beginAtInput.val('').prop('disabled', true);
      durationInput.val('').prop('disabled', true);
      teacherSelect.val('').trigger('change').prop('disabled', true);

      beginAtInput.removeClass('is-invalid');
      durationInput.removeClass('is-invalid');
      teacherSelect.removeClass('is-invalid');
      
      beginAtInput.closest('td').find('.invalid-feedback').remove();
      durationInput.closest('td').find('.invalid-feedback').remove();
      teacherSelect.closest('.form-group').find('.invalid-feedback').remove();
    }
  }
    
  $('.repetition_week').each(function() {
      toggleRowInputs(this);
  });
  
  $('.repetition_week').on('change', function() {
      toggleRowInputs(this);
  });

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  loadSelect2();
  loadDatePicker();
  loadTimePicker();
  loadTimePicker24format();

  $.validator.setDefaults({
    // submitHandler: function(form){
    //   return true;
    // }
    submitHandler: function(form, event) {
      if(event) event.preventDefault();
      
      var $submitBtn = $(form).find('button[type="submit"]');
      $submitBtn.prop('disabled', true).html('Saving...');
      
      var formData = new FormData(form);
      var actionUrl = $(form).attr('data-action');
      
      if(!actionUrl) {
        console.error('Form action URL not defined');
        $submitBtn.prop('disabled', false).html('Save');
        return false;
      }
      
      $.ajax({
        url: actionUrl,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            $('button[type="submit"]').prop('disabled', false).html('Save');
            
            if (response.success) {
                Swal.fire({
                    title: 'Success!',
                    text: response.message || 'Routine created successfully',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = response.redirect_url || ajaxUrl;
                    }
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: response.message || 'Something went wrong',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    }
                });
            }
        },
        error: function(xhr) {
          $('button[type="submit"]').prop('disabled', false).html('Save');
          
          if (xhr.status === 422) {
              var errors = xhr.responseJSON.errors;
              var errorMessages = [];
              
              $.each(errors, function(key, value) {
                  if (key.startsWith('repetition_start_time.')) {
                      var rowNum = key.split('.')[1];
                      errorMessages.push('Row ' + (parseInt(rowNum) + 1) + ': ' + value[0]);
                  } else {
                      errorMessages.push(value[0]);
                  }
              });
              
              Swal.fire({
                  title: 'Validation Error!',
                  html: errorMessages.join('<br>'),
                  icon: 'error',
                  confirmButtonText: 'OK',
                  customClass: {
                      confirmButton: 'btn btn-primary'
                  }
              });
          } else {
              Swal.fire({
                  title: 'Error!',
                  text: 'Something went wrong. Please try again.',
                  icon: 'error',
                  confirmButtonText: 'OK',
                  customClass: {
                      confirmButton: 'btn btn-primary'
                  }
              });
          }
        }
      });
      return false;
    }
  });
  $('#validation-form').validate({
    rules: {
      term_id: {
        required: true,
      },
      program_id: {
        required: true,
      },
      course_id: {
        required: true,
      },
      instructor_id: {
        required: true,
      },
      class_mode: {
        required: true,
      },
      start_date: {
        required: true,
      },
      begin_at: {
        required: true,
      },
      duration: {
        required: true
      },
      program_id:{
        required:true
      }
    },
    messages: {
      term_id: {
        required: "Please choose a Term",
      },
      program_id: {
        required: "Please choose a program",
      },
      course_id: {
        required: "Please choose a course",
      },
      section_id: {
        required: "Please choose atleast one section",
      },
      instructor_id: {
        required: "Please choose one teacher",
      },
      class_mode: {
        required: "Please choose a class mode (online/offline)",
      },
      start_date: {
        required: "Please enter start date",
      },
      begin_at: {
        required: "Please enter start time",
      },
      duration: {
        required: "Please enter duration",
      },
      program_id:{
        required: "Please Select semester"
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

  $(function () {

  $('#add-repetition-row').on('click', function () {
    $.ajax({
      url: incidentRow + '?index=' + totalRepetitions,
      method: 'GET',
      dataType: 'json',
      success: function (response) {
        const $newItem = $(response.html);
        $('#repetition-container').append($newItem);
        
        loadTimePicker24format();
        
        totalRepetitions++;
      },
      error: function () {
        alert('Unable to add repetition row');
      }
    });
  });

  // Remove
  // $(document).on('click', '.remove-repetition', function (e) {
  //   e.preventDefault();
  //   var $row = $(this).closest('.repetition-item');
  //   $row.remove();
  //   //$('#validation-form').validate().resetForm();
  // });
  $(document).on('click', '.remove-repetition', function (e) {
    e.preventDefault();
    var $row = $(this).closest('.repetition-item');
    $row.remove();
    // Recalculate total after removal
    totalRepetitions = $('.repetition-item').length;
  });
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
});