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
        {data: 'question_id', width: '10%'},
        
        {data: 'question', name: 'question', width: '25%'},
        {data: 'type', name: 'type', width: '25%'},
        {data: 'marks', name: 'marks', width: '15%'},
      
        {data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}

      ],
      columnDefs  : [

        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="question_id["'+full.question_id+'"]" value="'+full.question_id+'">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi'
      }
    };
     var config2 = {
      url: ajaxUrl2,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
         {data: 'question_id', width: '10%'},
        
        {data: 'question', name: 'question', width: '25%'},
        {data: 'type', name: 'type', width: '25%'},
        {data: 'marks', name: 'marks', width: '15%'},
      
        {data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}

      ],
      columnDefs  : [


        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="question_id['+full.question_id+']" value="'+full.question_id+'">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="all-checkboxes form-check-input">'
          }
        },

        
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi'
      }
    };

    if(tab_name == 'new')
    {

      loadDT(dt_ajax_table2, config2);

    }
    else
    {
      loadDT(dt_ajax_table1, config1);
    }

    
  }


  $(document).on('click', '#search', function() {
    config2.data = {
 
      term_id : $('#term_id').val(),
      course_id : $('#course_id').val(),
      question_difficulty_id : $('#question_difficulty_id').val(),
      question_type_id : $('#question_type_id').val(),
      marks : $('#marks').val(),
      library_id : $('#library_id').val(),
    
      datatable:true
    };
    loadDT(dt_ajax_table2, config2);
  });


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
            loadDT(dt_ajax_table1, config1);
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

              
              loadDT(dt_ajax_table1, config1);



              Swal.fire({
                title: 'Question Deleted',
                text:  'You have successfully deleted '+termText+'',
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


  $(document).on('click', '#inlineRadio1', function(e){
    if($(this).is(":checked")){
      $('.library').addClass('d-none');
    
      $('.question').removeClass('d-none');
    }
  });

  $(document).on('click', '#inlineRadio2', function(e){
    if($(this).is(":checked")){
      $('.question').addClass('d-none');
      $('.library').removeClass('d-none');
    }
  });

  /*view question*/
$(document).on('click', '.form-open_question_show', function() {
    var title = $(this).data('title'),
    ajaxFormUrl = $(this).data('action');

    $('.modal-footer').hide();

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
          loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })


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

  // Function to check if any checkbox is selected
  function anyCheckboxSelected() {
    return $('.dt-checkboxes:checked').length > 0;
  }

  // Function to check if any marks field is empty or null
  function anyMarksEmptyOrNull() {
    var anyEmptyOrNull = false;
    $('.dt-checkboxes:checked').each(function() {
        var marksValue = $('input[name="weightage[' + $(this).val() + ']"]').val().trim();
        // Check if marks value is less than 0 or null
        if (marksValue === undefined || marksValue === '' || parseFloat(marksValue) < 0 || isNaN(parseFloat(marksValue))) {
            anyEmptyOrNull = true;
            return false; // Exit loop early
        }
    });
    return anyEmptyOrNull;
  }

  // Function to enable/disable save button based on conditions
  function updateSaveButtonStatus() {
    var checkboxChecked = anyCheckboxSelected();
    var marksEmptyOrNull = anyMarksEmptyOrNull();

    // Log checkbox and marks status for debugging
    console.log('Checkbox Checked:', checkboxChecked);
    console.log('Marks Empty or Null:', marksEmptyOrNull);

    // Enable/disable save button based on conditions
    if (checkboxChecked && !marksEmptyOrNull) {
        $('#saveButton').prop('disabled', false);
    } else {
        $('#saveButton').prop('disabled', true);
    }
  }

  // Event listener for checkbox changes
  $(document).on('change', '.dt-checkboxes', function() {
    updateSaveButtonStatus();
  });

  $(document).on('change', '.all-checkboxes', function() {
    updateSaveButtonStatus();
  });

  // Event listener for marks field changes
  $(document).on('input', '.form-control', function() {
    updateSaveButtonStatus();
  });

  // Initial check on page load
  $(document).ready(function() {
    $('#saveButton').prop('disabled', true); // Disable save button by default
    updateSaveButtonStatus();
  });
  $(document).on('click', '#clearAll', function () {
    // Uncheck all checkboxes manually
    $('.dt-checkboxes').prop('checked', false);
    $('.all-checkboxes').prop('checked', false);

    // Use DataTables API to deselect rows and remove 'selected' class
    let table = $('.datatables-ajax-2').DataTable(); // Or datatables-ajax-1 based on active tab
    table.rows().deselect(); // Deselects all selected rows

    // Also manually remove any lingering 'selected' class
    $('.datatables-ajax-2 tbody tr').removeClass('selected');

    // Disable Save button again
    $('#saveButton').prop('disabled', true);
  });
});
