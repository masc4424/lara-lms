'use strict';
loadSelect2();

window.onload = (function () {


  var dt_ajax_table = '.datatables-ajax';
  if (dt_ajax_table.length) {
    var config = {
      url: ajaxUrl,
      data: {
        section_id: $('#section_id').val(),
        datatable: true
      },
      language: {
        searchPlaceholder: "Search student here",
      },
      columns: [
        {data: 'name', name: 'name', width: '25%'},
        {data: 'is_active', name: 'is_active', width: '10%'},
        {data: 'marks', name: 'marks', width: '10%'},
        {data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          targets: 2,
          orderable: false,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'n': { title: 'Not Checking', class: 'bg-label-success' },
              'p': { title: 'Pertial', class: 'bg-label-success' },
              'c': { title: 'Complete', class: 'bg-label-success' }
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
          targets: 1, 
          orderable:  false,
        }
      ],
      order: [],
      drawCallback: function(settings) {
        console.log('Draw callback triggered');
        console.log('Settings JSON:', settings.json);
        console.log('Total Student:', settings.json ? settings.json.totalStudent : 'undefined');
        
        // Update total student count from AJAX response
        if (settings.json && settings.json.totalStudent !== undefined) {
          console.log('Updating total student to:', settings.json.totalStudent);
          $('#total-student').text(settings.json.totalStudent);
        } else {
          console.log('No totalStudent in response');
        }
      }
    };
    loadDT(dt_ajax_table, config);
  }

  // $(document).on('click', '#search', function() {
  //   config.data = {
 
  //     section_id: $('#section_id').val(),
    
  //     datatable:true
  //   };
  //   loadDT(dt_ajax_table, config);
  // });

  $(document).on('click', '#search', function() {
    var section_id = $('#section_id').val();
    
    config.data = {
      section_id: section_id,
      datatable: true
    };
    
    loadDT(dt_ajax_table, config);
    
    // Separate AJAX call to update total student count
    $.ajax({
      url: ajaxUrl,
      type: 'GET',
      data: {
        section_id: section_id,
        datatable: true,
        _: new Date().getTime() // Cache buster
      },
      success: function(response) {
        if (response && response.totalStudent !== undefined) {
          $('#total-student').text(response.totalStudent);
        }
      }
    });
  });

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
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
});

// get courses by term
$(function () {
  $(document).on('change', '.term', function() {
    var termId = $(this).attr('id');
    var termValue = $(this).val();
    if(termValue)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: "/course-mgt/get-courses/"+termValue,
        dataType : "json",
        success:function(data){ 
          $('.course[data-ref-id="'+termId+'"]').select2({
            data: data
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });
    }
    else
    {
      $('.course[data-ref-id="'+termId+'"]').empty();
    }
    
  })
});

// validation
$(function () {
  $.validator.setDefaults({
    submitHandler: function () {
      return true
    }
  });
  $('#validation-form').validate({
    rules: {
      name: {
        required: true,
      },
    },
    messages: {
      name: {
        required: "Please enter program title",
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
});