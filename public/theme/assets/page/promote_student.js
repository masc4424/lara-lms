'use strict';
var exam_type = 'e';
var dt_ajax_table = '.datatables-ajax-e';
//Datatable
window.onload = (function () {
  var page = $('.card-datatable[data-exam-type="e"]').data('page');
  if (dt_ajax_table.length>0) {
    var config = {
      url: $('.card-datatable[data-exam-type="e"]').data('ajax-url'),
      language: {
        //searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      data: {
        datatable:true,
        exam_type:exam_type,
      },
      columns: [
        {data: 'program_student_id', width: '5%'},
        {data: 'full_name', name: 'full_name', width: '15%'},
        {data: 'email', name: 'email', width: '10%'},
      ],
      columnDefs: [

        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="program_student_id[]" value="'+full.program_student_id+'">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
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
    loadSelect2();
  }


  $(document).on('click', '#search', function() {
    config.data = { 
      active_term_id: $('#active_term_id').val(),
      exam_type : exam_type,    
      datatable:true

    };
    loadDT(dt_ajax_table, config);
  });



  

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    exam_type = $(e.target).data("exam-type");
    dt_ajax_table = '.datatables-ajax-'+exam_type;
    page = $('.card-datatable[data-exam-type="'+exam_type+'"]').data('page');
    config.url = $('.card-datatable[data-exam-type="'+exam_type+'"]').data('ajax-url')
    config.language = {
      searchPlaceholder: "Search "+page.toLowerCase()+" here",
    };
    config.data = {
      datatable:true,
      exam_type:exam_type,
    };
    loadDT(dt_ajax_table, config);
  });


    $(document).on('click', '#search2', function() {
    config.data = { 
      term_id: $('#term_id').val(),
      program_id: $('#program_id').val(),
      university_program_id: $('#university_program_id').val(),
      exam_type : exam_type,    
      datatable:true

    };
    loadDT(dt_ajax_table, config);
  });

  // Get Form
  $(document).on('click', '.form-open', function() {
    var id = $(this).data('id'),
        title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      data:{id:id},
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
          loadDateTimePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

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

  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      if($(form).find('input[name="program_student_id[]"]:checked').length==0) {
        toastr.error("Please select atleast one student");
        $(form).find('button[type="submit"]').prop('disabled',false);
        return false;
      } else {
        var data = $(form).serialize();
        var successURL = $(form).attr('success-url');
        $.ajax({
          url: $(form).attr('action'),
          data: data,
          type: 'POST',
          success: function(response) {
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
              }).then(function (result) {
                if (result.value) {
                  window.location.href = successURL;
                } else {
                  $(form).find('button[type="submit"]').prop('disabled',false);
                }
              });
            }
          },
          complete: function() {
            $(form).find('button[type="submit"]').prop('disabled',false);
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    }
  });
  $('#validation-form').validate();



});