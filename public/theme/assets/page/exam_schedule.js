'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');
  
  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        // {data: 'examination_schedule_id', width: '5%'},
        {data: 'schedule_title', name: 'schedule_title', width: '15%'},
        {data: 'schedule_on', name: 'schedule_on', width: '15%'},
        {data: 'publish_date', name: 'publish_date', width: '15%'},
        {data: 'term_name', name: 'term_name', width: '10%'},
        //{data: 'degree', name: 'degree', width: '10%'},
        {data: 'is_active', name: 'is_active', width: '10%'},
        {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        // {
        //   targets: 0,
        //   searchable: false,
        //   orderable: false,
        //   render: function (data, type, full, meta) {
        //     return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
        //   },
        //   checkboxes: {
        //     selectRow: true,
        //     selectAllRender: '<input type="checkbox" class="form-check-input">'
        //   }
        // },
        // {
        //   targets: 4,
        //   render: function(data, type, full, meta) {
        //     return data ? data : '-';
        //   }
        // },
        {
          targets: 4,
            render: function (data, type, full, meta) {
              var isActive = full['is_active'];
              var isFinalised = full['is_enrollment_finalise'];

              if (isActive === 'y' && isFinalised === 'y') {
                return '<span class="badge bg-label-info">Exam Enrollment Finalised</span>';
              }

              var $status = {
                'y': { title: 'Active', class: ' bg-label-success' },
                'n': { title: 'Inactive', class: ' bg-label-danger' },
              };
              
              if (typeof $status[isActive] === 'undefined') {
                return data;
              }

              return '<span class="badge' + $status[isActive].class + '">' + $status[isActive].title + '</span>';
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
    loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {
    config.data = {
      term_id: $('#term_id').val(),
      university_program_id: $('#university_program_id').val(),
      program_id: $('#program_id').val(),
      name: $('#name').val(),
      status : $('#status').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id'),
        status = $(this).data('inverse-status'),
        ajaxUpdateStatusUrl = $(this).data('action');
    if(id && status)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateStatusUrl,
        dataType : "json",
        data: {id:id,status:status},
        success:function(response){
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
  })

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
  loadPophover();
  loadDatePicker();
  
  // validation
  $.validator.addMethod("filesize", function (value, element, param) {
    if (element.files.length === 0) {
      return true;
    }
    return (element.files[0].size <= param * 1024 * 1024);
  },"File size must be less than {0} MB");

  $.validator.setDefaults({
    submitHandler: function(form){
      return true;
    }
  });
  $('#validation-form').validate({
    rules: {
      exam_paper_format: {
        required: true,
      },
      examination_name_id: {
        required: true,
      },
      schedule_title: {
        required: true,
      },
      application_end_date: {
        required: true,
      },
      start_date: {
        required: true,
      },
      end_date: {
        required: true,
      },
      term_id: {
        required: true,
      },
      // publish_date: {
      //   required: true,
      // },
      /*program_id: {
        required: true,
      },*/
      // schedule_pdf: {
      //   required: true,
      //   extension: "pdf|doc|docx|xls|xlsx|jpg|jpeg|png|gif",
      //   filesize: 10
      // }
    },
    messages: {
      exam_paper_format: {
        required: "Please choose exam format",
      },
      examination_name_id: {
        required: "Please choose examination name",
      },
      schedule_title: {
        required: "Please enter schedule title",
      },
      application_end_date: {
        required: "Please choose a student application end date",
      },
      start_date: {
        required: "Please choose a start date",
      },
      end_date: {
        required: "Please choose a end date",
      },
      term_id: {
        required: "Select a term",
      },
      program_id: {
        required: "Select a term category",
      },
      university_program_id: {
        required: "Select a program",
      },
      course_id: {
        required: "Select a course",
      },
      // publish_date :{
      //   required: "Please Select a publish Date"
      // },
      // schedule_pdf: {
      //   required: "Please select a file",
      //   extension: "Please upload a valid file format",
      //   filesize: "File size must be less than 10 MB"
      // }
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
            if(response.status === false) {
              toastr.error(response.message);
            } 
            else if(response.status === true) {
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

  $(document).on('submit', '.form-finalise', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    Swal.fire({
      title: 'Are you sure you want to finalize the ' + termText + ' for students?',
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

  $(document).on('submit', '.form-ready-for-process', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    Swal.fire({
      title: 'Are you sure you want to the ' + termText + ' is ready for result process?',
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

  $(document).on('submit', '.form-review-result-finalize', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    Swal.fire({
      title: 'Are you sure you want to the ' + termText + ' is finalize for review result process?',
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
});

$('input[name="is_modified_schedule"]').on("change",function(){
  "n"==$(this).val()?$('#modified_schedule_id').val("").change().attr("disabled",!0).attr("required",!1):$('#modified_schedule_id').attr("disabled",!1).attr("required",!0)
});

function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

$(document).on("click", ".delete-semester", function () {
  event.preventDefault();
  var row = $(this).closest(".accordion-item");
  var schedule_id = $(this).data("schedule-id");
  var program_id = $(this).data("program-id");
  var semester_id = $(this).data("semester-id");
  var duplicate_count = $(this).data("duplicate-count");
  var action = $(this).data("action");

  Swal.fire({
      title: duplicate_count > 0 ? 'Are you sure? Deleting this course will remove it from multiple programs or semester' : 'Are you sure you want to delete this course?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, Delete',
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
              type: 'DELETE',
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              success: function(response) {
                  if (response.success) {
                      Swal.fire({
                          title: response.success,
                          text: response.success_details,
                          icon: 'success',
                          customClass: {
                              confirmButton: 'btn btn-primary'
                          },
                          buttonsStyling: false
                      }).then(() => {
                        //alert(row.data('row-course-id'));
                         // row.data('row-course-id').remove(); // Remove deleted course from UI
                          var courseId = row.data('row-course-id');
                          $(`[data-row-course-id="${courseId}"]`).remove();
                      });
                  } else {
                      toastr.error(response.message);
                  }
              },
              error: function() {
                  toastr.error("Something went wrong! Please try again.");
              }
          });
      }
  });
});

$(document).on("click", ".delete-course", function () {
  event.preventDefault();
  var row = $(this).closest(".accordion-item");
  var schedule_id = $(this).data("schedule-id");
  var course_id = $(this).data("course-id");
  var duplicate_count = $(this).data("duplicate-count");
  var csrfToken = getCsrfToken(); // Get CSRF token dynamically
  var action = "/exam-schedule/" + schedule_id + "/course/" + course_id;

  console.log("Schedule ID:", schedule_id);
  console.log("Course ID:", course_id);
  console.log("CSRF Token:", csrfToken); // Debugging

  Swal.fire({
      title: duplicate_count > 0 ? 'Are you sure? Deleting this course will remove it from multiple programs or semester' : 'Are you sure you want to delete this course?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, Delete',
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
              type: 'DELETE',
              headers: {
                  "X-CSRF-TOKEN": csrfToken
              },
              success: function(response) {
                  if (response.success) {
                      Swal.fire({
                          title: response.success,
                          text: response.success_details,
                          icon: 'success',
                          customClass: {
                              confirmButton: 'btn btn-primary'
                          },
                          buttonsStyling: false
                      }).then(() => {
                        //alert(row.data('row-course-id'));
                         // row.data('row-course-id').remove(); // Remove deleted course from UI
                          var courseId = row.data('row-course-id');
                          $(`[data-row-course-id="${courseId}"]`).remove();
                      });
                  } else {
                      toastr.error(response.message);
                  }
              },
              error: function() {
                  toastr.error("Something went wrong! Please try again.");
              }
          });
      }
  });
});
  
// Get Form
$(document).on('click', '.form-open', function() {
  var title = $(this).data('title'),
      ajaxFormUrl = $(this).data('action');
  var termId = $(this).data('term-id');

  $.ajax({
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data: {
          term_id: termId 
      },
      type: "get",
      url: ajaxFormUrl,
      dataType: "json",
      beforeSend: function() {
          $('.modal[data-id="commonModal"] .modal-title').html(title);
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true);
          $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
          $('.modal[data-id="commonModal"]').modal('show');
      },
      success: function(data) {
          if (data.error) {
              toastr.error(data.error);
              $('.modal[data-id="commonModal"]').modal('hide');
          } else {
              // First update the modal content with the HTML
              $('.modal[data-id="commonModal"] .modal-body').html(data.html);
              
              // Now we can safely reference the select element
              var universityProgramSelect = $('#university_program_id');
              
              // Update the form action
              $('.modal[data-id="commonModal"] form').attr('action', data.action);
              
              var scheduleId = $('.form-open').data('schedule-id');
              
              // Add hidden inputs
              $('.modal[data-id="commonModal"] form').append('<input type="hidden" name="schedule_id" value="' + scheduleId + '">');
              $('.modal[data-id="commonModal"] form').append('<input type="hidden" name="term_id" value="' + termId + '">');
              
              // Initialize select2 and other plugins
              loadModalSelect2();
              loadDatePicker();
              
              // Enable the submit button
              $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
              
              // Add change event handler for university_program_id
              universityProgramSelect.on('change', function() {
                  var selectedValue = $(this).val();
                  var nextUrl = $(this).data('next-url');
                  
                  // Clear and disable the semester dropdown initially
                  var semesterSelect = $('#program_id');
                  semesterSelect.empty();
                  semesterSelect.append('<option value="">Select Semester</option>');
                  
                  if (selectedValue) {
                      // Fetch semesters based on selected university program
                      $.ajax({
                          headers: {
                              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                          },
                          type: 'GET',
                          url: nextUrl,
                          data: {
                              university_program_id: selectedValue,
                              term_id: termId
                          },
                          success: function(response) {
                              console.log('Response:', response);
                              if (response && Object.keys(response).length > 0) {
                                  $.each(response, function(id, name) {
                                      semesterSelect.append(
                                          $('<option></option>')
                                              .val(id)
                                              .text(name)
                                      );
                                  });
                              }
                          },
                          error: function(xhr, status, error) {
                              console.error('Semester fetch error:', error);
                              toastr.error('Failed to fetch semester list');
                          }
                      });
                  } else {
                      // If no program selected, just reinitialize select2 for empty semester dropdown
                      if (semesterSelect.hasClass('select2')) {
                          semesterSelect.trigger('change').select2();
                      }
                  }
              });
              // Add this code after the existing university_program_id change handler


              $(document).on('change', '#program_id', function() {
                var selectedSemester = $(this).val();
                var nextUrl = $(this).data('next-url');
                var courseSelect = $('#course_id');

                var university_program_id = $('#university_program_id').val();
                
                // Clear and reset course dropdown
                courseSelect.empty();
                courseSelect.append('<option value="">Select Course</option>');
                
                if (selectedSemester) {
                    // Fetch courses based on selected semester
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        type: 'GET',
                        url: nextUrl,
                        data: {
                            program_id: selectedSemester,
                            university_program_id: university_program_id,
                            term_id: $('input[name="term_id"]').val()
                        },
                        success: function(response) {
                            console.log('Course Response:', response);
                            courseSelect.empty();
                            courseSelect.empty().append(
                                $('<option></option>')
                                    .val('')
                                    .text('-- Select Course --')
                            );
                            if (response && Object.keys(response).length > 0) {
                                $.each(response, function(id, title) {
                                    courseSelect.append(
                                        $('<option></option>')
                                            .val(id)
                                            .text(title)
                                    );
                                });
                            }
                            
                           
                        },
                        error: function(xhr, status, error) {
                            console.error('Course fetch error:', error);
                            toastr.error('Failed to fetch course list');
                        }
                    });
                } else {
                    // If no semester selected, just reinitialize select2 for empty course dropdown
                    if (courseSelect.hasClass('select2')) {
                        courseSelect.trigger('change').select2();
                    }
                }
              });
          }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
      }
  });
});

// Process Pre/Post Exam Automatically
$(document).on('click', '.process-exam-auto', function(e) {
  e.preventDefault();
  
  var scheduleId = $(this).data('schedule-id');
  var button = $(this);
  
  if(!scheduleId) {
    toastr.error('Schedule ID not found');
    return;
  }

  Swal.fire({
    title: 'Are you sure?',
    text: 'This will process the pre/post exam automation for this schedule.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Yes, Process',
    cancelButtonText: 'Cancel',
    customClass: {
      confirmButton: 'btn btn-primary me-3',
      cancelButton: 'btn btn-label-secondary'
    },
    buttonsStyling: false
  }).then(function (result) {
    if (result.value) {
      // Disable button and show loading state
      button.prop('disabled', true).text('Processing...');
      
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: 'POST',
        url: '/exam-schedule/process-automation',
        data: {
          examination_schedule_id: scheduleId
        },
        dataType: 'json',
        success: function(response) {
          button.prop('disabled', false).text('Process Pre/Post Exam Automatically');
          
          if(response.success) {
            Swal.fire({
              title: 'Success!',
              text: response.message || 'Pre/Post exam automation processed successfully',
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
            
            // Optionally reload the datatable
            if(typeof loadDT !== 'undefined' && dt_ajax_table && config) {
              loadDT(dt_ajax_table, config);
            }
          } else {
            toastr.error(response.message || 'Failed to process automation');
          }
        },
        error: function(xhr, textStatus, errorThrown) {
          button.prop('disabled', false).text('Process Pre/Post Exam Automatically');
          
          var errorMessage = 'Something went wrong! Please try again.';
          
          if(xhr.responseJSON && xhr.responseJSON.message) {
            errorMessage = xhr.responseJSON.message;
          } else if(xhr.responseText) {
            try {
              var errorResponse = JSON.parse(xhr.responseText);
              if(errorResponse.message) {
                errorMessage = errorResponse.message;
              }
            } catch(e) {
              // Keep default error message
            }
          }
          
          toastr.error(errorMessage);
        }
      });
    }
  });
});

if($('#university_program_id').val()) {
  $('#university_program_id').change()
} else if($('#term_id').val()) {
  $('#term_id').change()
}

function loadExaminationModules(isGraded) {
  let url = $('#is_graded_wrapper').data('next-url');
  
  $.ajax({
    url: url,
    type: "GET",
    data: { is_graded: isGraded },
    success: function (response) {
      let $select = $('#examination_name_id');
      $select.empty();
      $select.append('<option value="">Select Examination Module</option>');

      $.each(response, function (key, value) {
        $select.append(
          `<option value="${value.examination_name_id}">${value.name}</option>`
        );
      });

      $select.trigger('change');
    }
  });
}

$('input[name="is_graded"]').on('change', function () {
  loadExaminationModules($(this).val());
});

let initial = $('input[name="is_graded"]:checked').val();
if (initial) {
  loadExaminationModules(initial);
}