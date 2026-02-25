'use strict';

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
        emptyTable: "<div class='mt-4 mb-3'>No "+page.toLowerCase()+" added yet.</div><div class='mb-4'>"+$('.create-button').html()+"</div>",
      },
      columns: [
        // {data: 'announcements_id', width: '5%'},
        {data: 'title', name: 'title', width: '20%'},
        {data: 'created_by', name: 'created_by', width: '20%'},
        {data: 'program', name: 'program', width: '20%'},
        {data: 'course', name: 'course', width: '20%'},
        {data: 'is_active', name: 'is_active', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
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
        {
          targets: 4,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Active', class: ' bg-label-success' },
              'n': { title: 'Inactive', class: ' bg-label-danger' },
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
          orderable:  false
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
      fnDrawCallback: function (settings) {
        if($(dt_ajax_table).find('.dataTables_empty').length==0) {
          $(".create-button").removeClass('d-none')
        } else {
          if($('.form-open').length>1) {
            $(".create-button").addClass('d-none')
          }
        }
      },
    };
    loadDT(dt_ajax_table, config);
  }
  loadSelect2();
  loadDatePicker();

  if($("#academic_struct_id").val()) {
    $("#academic_struct_id").change();
  }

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
  });


  $(document).on('click', '#search', function() {
    config.data = {
 
      course_id: $('#course_id').val(),
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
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
      title: 'Are you sure you want to delete '+termText+'?',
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

});