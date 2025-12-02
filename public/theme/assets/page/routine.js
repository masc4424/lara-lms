'use strict';
var totalRepetitions = $('.repetition-item').length;
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';

  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'full_name', name: 'full_name', width: '17%'},
        {data: 'role_name',  name: 'role_name', width: '20%'},
        {data: 'email', name: 'email', width: '20%'},
        {data: 'mobile', name: 'mobile', width: '13%'},
        {data: 'verified', name: 'verified', width: '10%'},
        {data: 'status', name: 'status', width: '10%'},
        {data: 'action', name: 'action', width: '10%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 1,
          render: function ( data, type, row ) {
            if(data) {
              var role_array = data.split(',');
              return role_array.length > 1 ? role_array[0]+'<a href="javascript:void(0);" data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" data-bs-content="'+role_array.join(', ')+'" data-bs-original-title="ROLE"> +'+(role_array.length-1)+' more</a>' : data;
            } else {
              return data;
            }
          }
        },
        {
          targets: 4,
          render: function (data, type, full, meta) {
            var $status_number = full['verified'];
            var $status = {
              '1': { title: 'Done', class: ' bg-label-success' },
              '0': { title: 'Pending', class: ' bg-label-warning' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        {
          targets: 5,
          render: function (data, type, full, meta) {
            var $status_number = full['status'];
            var $status = {
              '1': { title: 'Active', class: ' bg-label-success' },
              '0': { title: 'Inactive', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        { 
          targets: 6, 
          orderable:  false
        }
      ],
      order: []
    };
    loadDT(dt_ajax_table, config);
  }

  //Initial Dropdown Inputs
  if($('#term_id').val()) {
    $('#term_id').change();
  }

  //Allow Class for all Section
  $('input[name="allow_for_all_sections"]').on('change', function (e) {
    var afas = $('input[name="allow_for_all_sections"]:checked').val();
    (afas=='y') ? ($('#section_id').prop("disabled", true),$('#section_id').val([]).change(),$('#section_id').removeAttr('required')) : ($('#section_id').prop("disabled", false),$('#section_id').attr('required','required'));  


    (afas=='y') ? ($('#group_id').prop("disabled", true)) : ($('#group_id').prop("disabled", false));  

    
  })


  $('#section_id').on('change', function () {
    var Section_selected = $(this).val(); 
    if (Section_selected && Section_selected.length > 1) {
        $('#group_id').prop('disabled', true).val(null).trigger('change');
    } else {
        $('#group_id').prop('disabled', false);
    }
  });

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

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();
  loadDatePicker();
  loadTimePicker();
  loadTimePicker24format();

  // validation
  $.validator.setDefaults({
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
      },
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

  

  $(document).on('submit', '.form-delete', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    Swal.fire({
      title: 'Are you sure you want to delete '+termText+' ?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $.ajax({
          url: action,
          data: data,
          type: 'POST',
          success: function(response) {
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
              }); 
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });    
  });

  $(function () {
  // $('#add-repetition-row').on('click', function () {
  //   $.ajax({
  //     url: incidentRow+'?index=' + totalRepetitions,
  //     method: 'GET',
  //     dataType: 'json',
  //     success: function (response) {
  //       const $newItem = $(response.html);
  //       $('#repetition-container').append($newItem);
  //       //loadDatePicker();
  //       //validateDynamicFields();
  //       totalRepetitions++;
  //     },
  //     error: function () {
  //       alert('Unable to add');
  //     }
  //   });
  // });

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

});