'use strict';
loadSelect2();

var dt_ajax_table = '.datatables-ajax';
var currentDataTable = null;
var currentConfig = null;

//Datatable
$(function () {
  if ($(dt_ajax_table).length > 0) {
    // Initialize the first (active) tab's DataTable
    initializeDataTable($('.tab-pane.active .card-datatable'));
  }

  // Tab change event
  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var targetTab = $(e.target).attr('data-bs-target');
    var targetDataTable = $(targetTab).find('.card-datatable');
    
    // Destroy current DataTable if exists
    if (currentDataTable) {
      currentDataTable.destroy();
      currentDataTable = null;
    }
    
    // Initialize new DataTable for the active tab
    initializeDataTable(targetDataTable);
  });

  function initializeDataTable(cardElement) {
      var page = cardElement.data('page'),
          ajaxUrl = cardElement.data('ajax-url'),
          filter = cardElement.data('filter');
      
      // Destroy existing table first
      if ($.fn.DataTable.isDataTable(cardElement.find('.datatables-ajax'))) {
          cardElement.find('.datatables-ajax').DataTable().destroy();
      }
      
      var config = {
          processing: true,
          serverSide: true,
          ajax: {
              url: ajaxUrl,
              data: function(d) {
                  d.filter = filter;
              },
              error: function(xhr, error, code) {
                  console.log('DataTable AJAX Error:', xhr.responseText);
                  console.log('Status:', xhr.status);
                  console.log('Error:', error);
              }
          },
          lengthChange: false,
          language: {
              searchPlaceholder: "Search " + page.toLowerCase() + " here",
          },
          columns: [
              {data: 'name', name: 'name', width: '20%'},
              {data: 'exam_start_at', name: 'exam_start_at', width: '20%'},
              {data: 'exam_end_at', name: 'exam_end_at', width: '20%'},
              {data: 'invigilators', name: 'invigilators', width: '20%'},
              {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
          ],
          order: [],
          select: {
              style: 'multi',
              selector: 'td:first-child .dt-checkboxes'
          }
      };
      
      currentConfig = config;
      currentDataTable = cardElement.find('.datatables-ajax').DataTable(config);
  }

  // Function to reload current DataTable
  function reloadCurrentDataTable() {
    if (currentDataTable && $.fn.DataTable.isDataTable(currentDataTable.table().node())) {
      try {
        currentDataTable.ajax.reload(null, false); // false to maintain current page
      } catch (error) {
        console.error('Error reloading DataTable:', error);
        // Fallback: reinitialize the DataTable
        var activeCardElement = $('.tab-pane.active .card-datatable');
        if (activeCardElement.length > 0) {
          initializeDataTable(activeCardElement);
        }
      }
    }
  }

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    if (currentDataTable) {
      filterColumn($(this).attr('data-column'), $(this).val());
    }
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 500);

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      var $submitButton = $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]');
      $submitButton.prop('disabled', true); 
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
          // $('.modal[data-id="commonModal"]').modal('hide');
          if(response.errors) {
            var errorMessages = [];
            $.each(response.errors, function(field, messages) {
              $.each(messages, function(index, message) {
                errorMessages.push(message);
              });
            });

            Swal.fire({
              title: 'Validation Error',
              html: errorMessages.join('<br>'),
              icon: 'error',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
            $submitButton.prop('disabled', false);
          } else if(response.error) {
              Swal.fire({
                title: 'Error',
                text: response.error,
                icon: 'error',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              });
              $submitButton.prop('disabled', false);
            } else {
              // Show success message first
              $('.modal[data-id="commonModal"]').modal('hide');
              Swal.fire({
                title: response.success,
                text: response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }).then(function() {
                // Reload DataTable after success message
                reloadCurrentDataTable();
                
                if(response.redirect_url) {
                  window.location = response.redirect_url;
                }
              });
            }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
          $submitButton.prop('disabled', false);
        }
      });
    }
  });
  
  $('#validation-form').validate({
    rules: {
      name: {
        required: true,
      },
      instruction_page_duration: {
        required: true,
      },
      ans_sheet_upload_duration: {
        required: true,
      },
      exam_start_at: {
        required: true,
      },
      exam_end_at: {
        required: true,
      }
    },
    messages: {
      name: {
        required: "Please enter a title for the slot",
      },
      instruction_page_duration: {
        required: "Please enter instruction page duration",
      },
      ans_sheet_upload_duration: {
        required: "Please enter answer sheet upload duration",
      },
      exam_start_at: {
        required: "Please enter start date and time",
      },
      exam_end_at: {
        required: "Please enter end date and time",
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
          loadDateTimePicker();
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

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
              Swal.fire({
                title: response.success,
                text: response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }).then(function() {
                  location.reload();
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

  $(document).on('click', '#add_teacher_row', function () {
    $.ajax({
      url: slotRow,
      type: 'GET',
      success: function(response) {
        $('#more_assignment_entries').append(response.html);
        loadSelect2();
      },
      error: function(xhr) {
        console.error('Error loading row:', xhr);
      }
    });
  });

});