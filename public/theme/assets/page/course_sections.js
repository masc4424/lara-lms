'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';

  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url'),
        hideColumns = $('.card-datatable').data('hide-columns');
    let hideColumnsArray = String(hideColumns).split(',').map(r => r.trim());
    console.log(hideColumnsArray)
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'section_name', name: 'section_name', width: '20%'},
        {data: 'university_program_names', name: 'university_program_names', width: '30%'},
        {data: 'teacher_names', name: 'teacher_names', width: '30%'},
        {data: 'teacher_emails', name: 'teacher_emails', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 1,
          visible:(hideColumnsArray.includes('1')) ? false : true
        },
        {
          targets: 2,
          render: function ( data, type, row ) {
            if(data) {
              var uarray = data.split(',');
              const content = uarray.map((u, index) => (index + 1) + '. ' + u).join('<hr>');
              return uarray.length > 1 
                ? uarray[0] + 
                  '<a href="javascript:void(0);" data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" ' +
                  'data-bs-content="' + content + '" data-bs-original-title="Assigned Teachers"> +' + (uarray.length - 1) + ' more</a>'
                : data;

            } else {
              return data;
            }
          }
        },
        {
          targets: 3,
          render: function ( data, type, row ) {
            if(data) {
              var emailArray = data.split(',');
              const content = emailArray.map((email, index) => (index + 1) + '. ' + email).join('<hr>');
              return emailArray.length > 1 
                ? emailArray[0] + 
                  '<a href="javascript:void(0);" data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" ' +
                  'data-bs-content="' + content + '" data-bs-original-title="Teacher Emails"> +' + (emailArray.length - 1) + ' more</a>'
                : data;
            } else {
              return data;
            }
          }
        },
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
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
          if(response.errors) {
            toastr.error(ajaxError(response.errors));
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
        },
        complete:function() {
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
        }
      });
    }
  });

  $('#validation-form').validate({
    rules: {
      section_id: {
        required: true,
      }
    },
    messages: {
      section_id: {
        required: "Please choose one section",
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
            if(response.errors) {
              toastr.error(response.errors);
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