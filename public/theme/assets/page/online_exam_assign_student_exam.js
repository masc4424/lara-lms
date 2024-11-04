'use strict';

//Datatable
$(function () {
  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';

  if($(dt_ajax_table1).length>0) {
    var config1 = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'id', name: 'id', width: '5%'},
        {data: 'fname', name: 'fname', width: '30%'},
        {data: 'email', name: 'email', width: '40%'},
        {data: 'identification_number', name: 'identification_number', width: '25%'},
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="student_id[]" data-tab="#nav-new-assign" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#nav-new-assign">'
          }
        },   
      ],
      order: [],
      select:{
        style:"multi",
        selector: 'td:first-child .dt-checkboxes'
      },
    };

    var config2 = {
      url: ajaxUrl2,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'id', name: 'id', width: '5%'},
        {data: 'fname', name: 'fname', width: '30%'},
        {data: 'center', name: 'center', width: '40%'},
        {data: 'slot', name: 'slot', width: '25%'},
        {data: 'room_no', name: 'room_no', width: '25%'},
        {data: 'action', name: 'action', width: '25%'},
      ],
      columnDefs  : [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="student_id[]" data-tab="#nav-new-assign" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#nav-new-assign">'
          }
        },
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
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
  loadSelect2();
  loadDatePicker();

  if($("#academic_struct_id").val()) {
    $("#academic_struct_id").change();
  }

  // Get Form
  $(document).on('click', '.form-open', function () {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "GET",
        url: ajaxFormUrl,
        dataType: "json",
        beforeSend: function () {
            $('.modal[data-id="commonModal"] .modal-title').html(title);
            $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', true);
            $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
            $('.modal[data-id="commonModal"]').modal('show');
        },
        success: function (data) {
            if (data.error) {
                toastr.error(data.error);
                $('.modal[data-id="commonModal"]').modal('hide');
            } else {
                $('.modal[data-id="commonModal"] form').attr('action', data.action);
                $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled', false);
                $('.modal[data-id="commonModal"] .modal-body').html(data.html);
                $('.modal[data-id="commonModal"]').modal('show');
                loadModalSelect2();
                loadDateTimePicker();
            }
        },
        error: function () {
            toastr.error("Something went wrong! Please try again");
        }
    });
  });

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
    var ajaxUpdateStatusUrl = $(this).data('action');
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

  // validation
  $.validator.setDefaults({
    submitHandler: function(form,event){
      return true;
    }
  });
  $('#validation-form').validate({
    rules: {
      name: {
        required: true,
      },
      publish_on: {
        required: true,
      },
      expires_on: {
        required: true,
      },
    },
    messages: {
      name: {
        required: "Please enter title",
      },
      publish_on: {
        required: "Please choose publish date",
      },
      expires_on: {
        required: "Please choose expiry date",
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

  $(document).on('change', '#sort_by', function() {
    config.data = {
      sortby: $(this).val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  })

  $('#assignStudent').prop('disabled', true).removeClass('btn-primary');

  $(document).on('change', '.dt-checkboxes', function () {
    if ($('.dt-checkboxes:checked').length > 0) {
      $('#assignStudent').prop('disabled', false).addClass('btn-primary');
    } else {
      $('#assignStudent').prop('disabled', true).removeClass('btn-primary');
    }
  });

});