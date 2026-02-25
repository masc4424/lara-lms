'use strict';

window.onload = (function () {

  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';
  
  if (dt_ajax_table1.length) {
    var config1 = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'checkbox', name: 'checkbox', width: '25%'},

        {data: 'name', name: 'name', width: '25%'},
        
        {data: 'email', name: 'email', width: '25%'},

        {data: 'mobile', name: 'mobile', width: '25%'},
        

        // {data: 'name', name: 'name', width: '25%'},
        // {data: 'is_active', name: 'is_active', width: '20%'},
        // {data: 'terms', name: 'terms', width: '30%'},
        // {data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}

      ],
      columnDefs  : [
        
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: []
    };
     var config2 = {
      url: ajaxUrl2,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'checkbox', name: 'checkbox', width: '25%'},
        
     
        {data: 'name', name: 'name', width: '25%'},
        
        {data: 'email', name: 'email', width: '25%'},

        {data: 'mobile', name: 'mobile', width: '25%'},
        
      ],
      columnDefs  : [
        
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: []
    };


    if(is_new == 'assing')
    {
      loadDT(dt_ajax_table1, config1);
    }
    else
    {
      loadDT(dt_ajax_table2, config2);
    }

    
  }


  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table")
    if(table==2) {
      loadDT(dt_ajax_table2, config2);
    } else {
      loadDT(dt_ajax_table1, config1);
    }
    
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

  let clickedButtonValue = null;

  $(document).on('click', '.submit-btn', function () {
    clickedButtonValue = 'delete';
  });

  $('#exam_configuration_form1').on('submit', function(e) {
    if ($('input[name="assign_exam_teacher_student_id[]"]:checked').length === 0) {
      e.preventDefault();
      return;
    }
    if (clickedButtonValue) {
      $(this).append(
        $('<input>').attr({
          type: 'hidden',
          name: 'submit',
          value: clickedButtonValue
        })
      );
    }
  });
});