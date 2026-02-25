'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  
  if (dt_ajax_table.length) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" ",
      },
      columns: [
        {data: 'paragraph_contain_id', width: '5%'},
        {data: 'contain', name: 'contain', width: '70%'},
        {data: 'view', name: 'view', width: '10%'},
        //{data: 'is_active', name: 'is_active', width: '10%'},
        
        {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        // {
        //   targets: 3,
        //   render: function (data, type, full, meta) {
        //     var $status_number = full['is_active'];
        //     var $status = {
        //       'y': { title: 'Active', class: ' bg-label-success' },
        //       'n': { title: 'Inactive', class: ' bg-label-danger' },
        //     };
        //     if (typeof $status[$status_number] === 'undefined') {
        //       return data;
        //     }
        //     return (
        //       '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
        //     );
        //   }
        // },
        // { 
        //   targets: 3 , 
        //   orderable:  false,
        // }
      ],
      order: [],
      select: {
        style: 'multi'
      }

    };
    loadDT(dt_ajax_table, config);
    loadSelect2();
  }




  $(document).on('click', '#search', function() {


    if($('[data-parent="0"]').length>0)
      {
        var fls0 = $('[data-parent="0"]').attr('id');
        var label0 = $('#'+fls0).val();

        var label1 = '';
        var label2 = '';
        var label3 = '';
        var label4 = '';
        var label5 = '';
        var label6 = '';
        var label7 = '';

        if($('[data-parent="0"]').attr('data-child') > 0)
        {
          var fls1 = 'label_1_'+$('#'+fls0).attr('data-child');
          label1 = $('#'+fls1).val();

          if($('#'+fls1).attr('data-child')>0)
          {
          var fls2 = 'label_1_'+$('#'+fls1).attr('data-child');
          label2 = $('#'+fls2).val();

          if($('#'+fls2).attr('data-child')>0)
          {
          var fls3 = 'label_1_'+$('#'+fls2).attr('data-child');
          label3 = $('#'+fls3).val();


          if($('#'+fls3).attr('data-child')>0)
          {
          var fls4 = 'label_1_'+$('#'+fls3).attr('data-child');
          label4 = $('#'+fls4).val();


          if($('#'+fls4).attr('data-child')>0)
          {
          var fls5 = 'label_1_'+$('#'+fls4).attr('data-child');
          label5 = $('#'+fls5).val();

          if($('#'+fls5).attr('data-child')>0)
          {
          var fls6 = 'label_1_'+$('#'+fls5).attr('data-child');
          label6 = $('#'+fls6).val();

          if($('#'+fls6).attr('data-child')>0)
          {

          var fls7 = 'label_1_'+$('#'+fls6).attr('data-child');
          label7 = $('#'+fls7).val();
          }
          }
          }
          }
          }

          }

        }
      }

    config.data = {
      term_id: $('#term_id').val(),
      program_id: $('#program_id').val(),
      course_id: $('#course_id').val(),


      label0 : label0,
      label1 : label1,
      label2 : label2,
      label3 : label3,

      label4 : label4,
      label5 : label5,
      label6 : label6,
      label7 : label7,
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });




  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).data('inverse-status');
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



     // validation
  $.validator.setDefaults({


    submitHandler: function(form){

      for(var instanceName in CKEDITOR.instances) {
        CKEDITOR.instances[ instanceName ].updateElement();
      }

      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
          $('.modal[data-id="commonModal"]').modal('hide');
          if(response.errors) {
            Swal.fire({
              title: 'Warning',
              html:  ajaxError(response.errors),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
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
  $('#validation-form').validate({
    rules: {
      title: {
        required: true,
      },
      course_code: {
        required: true,
      },
      academic_group_id: {
        required: true,
      },
      academic_struct_id: {
        required: true,
      },
      course_template_header_id: {
        required: true,
      }
    },
    messages: {
      title: {
        required: "Please enter a title for the course",
      },
      course_code: {
        required: "Please enter course code",
      },
      academic_group_id: {
        required: "Select atleast one group",
      },
      academic_struct_id: {
        required: "Select atleast one level",
      },
      course_template_header_id: {
        required: "Choose one template",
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
          initCkeditor('passage');
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })



 
});

