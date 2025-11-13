'use strict';
loadSelect2();
//Datatable
$(function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'id', name: 'id', width: '5%'},
        {data: 'full_name', name: 'users.full_name', width: '30%'},
        {data: 'account_name', name: 'account_name', width: '20%'},
        {data: 'email', name: 'users.email', width: '30%'},
        {data: 'mobile', name: 'users.mobile', width: '15%'},
      ],
      columnDefs: [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="teacher__id[]" value="'+data+'">';
          },          
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
          }
        },
        { 
          targets: 4, 
          orderable:  false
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
      mobile_no: $('#mobile_no').val(),
      email : $('#email').val(),
      full_name : $('#full_name').val(),
      role : $('#role').val(),
      status : $('#status').val(),
      verified : $('#verified').val(),
      term_id : $('#term_id').val(),
      university_program_id : $('#university_program_id').val(),
      program_id : $('#program_id').val(),
      account : $('#account').val(),
      identification_number : $('#identification_number').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  // Enable/Disable assign button based on checkbox selection
  $(document).on('change', '.dt-checkboxes', function () {
    if ($('.dt-checkboxes:checked').length > 0) {
      $('#assignBtn').prop('disabled', false);
    } else {
      $('#assignBtn').prop('disabled', true);
    }
  });

  // Also handle "Select All" checkbox inside DataTable
  $(document).on('change', '.dataTables_wrapper thead input[type="checkbox"]', function () {
    if ($('.dt-checkboxes:checked').length > 0) {
      $('#assignBtn').prop('disabled', false);
    } else {
      $('#assignBtn').prop('disabled', true);
    }
  });

  $(document).on('draw.dt', '.datatables-ajax', function () {
    $('#assignBtn').prop('disabled', true);
  });  

  // $(document).on('click', '#search', function() {
  //   config.data = {
  //     term_name: $('#term_name').val(),
    
  //     datatable:true
  //   };
  //   loadDT(dt_ajax_table, config);
  // });

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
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
                // window.location = response.redirect_url;
              }
              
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
      term_name: {
        required: true,
      },
      semester_type_id: {
        required: true,
      },
      academic_group_id: {
        required: true,
      },
      academic_struct_id: {
        required: true,
      },
      start_date: {
        required: true,
      },
      end_date: {
        required: true,
      }
    },
    messages: {
      term_name: {
        required: "Please enter a title for the term",
      },
      semester_type_id: {
        required: "Select atleast one semester type",
      },
      academic_group_id: {
        required: "Select atleast one group",
      },
      academic_struct_id: {
        required: "Select atleast one level",
      },
      start_date: {
        required: "Choose term start date",
      },
      end_date: {
        required: "Choose term end date",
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