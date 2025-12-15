'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';

  if (dt_ajax_table.length>0) {
    var config = {
      url: $(".card-datatable").data('action'),
      data: {
        datatable:true,
        assigned:true
      },
      language: {
        searchPlaceholder: "Search student here",
      },
      columns: [
        {data: 'course_student_id', width: '5%'},
        {data: 'student_name', name: 'u.full_name', width: '20%'},
        {data: 'email', name: 'u.email', width: '30%'},
        {data: 'identification_number', name: 'u.identification_number', width: '25%'},
        {data: 'group_name', name: 'group_name', width: '25%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="course_student_id[]" value="'+data+'">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        {
          targets: 2,
          render: function (data, type, full, meta) {
            var email = full['email'];
            return (
              '<a href="mailto:'+email+'">' + email + '</a>'
            );
          }
        },
      ],
      dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>><"table-responsive"t><"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    //$(window).on('load', function () {
      loadDT(dt_ajax_table, config);
    //});
    loadSelect2();
  }

  $(document).on('click', '#search', function() {
    config.data = {
      //term_id : $('#term_id').val(),
      university_program_id : $('#university_program_id').val(),
      section_id : $('#section_id').val(),
      section_id2 : $('#section_id2').val(),
      section_id3 : $('#section_id3').val(),
      datatable:true,
      assigned:true
    };
    loadDT(dt_ajax_table, config);
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
  $.validator.setDefaults({
    submitHandler: function(form){
      if($(form).find('input[name="course_student_id[]"]:checked').length==0) {
        toastr.error("Please select atleast one student");
        $(form).find('button[type="submit"]').prop('disabled',false);
        return false;
      } else {
        Swal.fire({
          title: 'Are you sure you want to remove students ?',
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
            var data = $(form).serialize();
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
                  toastr.success(response.success);
                }
              },
              complete: function() {
                $(form).find('button[type="submit"]').prop('disabled',false);
              },
              error: function(XMLHttpRequest, textStatus, errorThrown) {
                toastr.error("Something went wrong! Please try again");
              }
            });
          } else {
            $(form).find('button[type="submit"]').prop('disabled',false);
          }
        })
      }
    }
  });
  $('#validation-form1').validate();



  // Bulk upload //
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
          //$('.modal[data-id="commonModal"] form').attr('id','stfFrm');
          $('.modal[data-id="commonModal"] form').attr('action',data.action);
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
  });

  $.validator.setDefaults({ 
    submitHandler: function(form){
      //return true;  
      //var data = $(form).serialize();alert(data);
      var formData = new FormData(document.getElementById("validation-form"));
      $.ajax({
        url: $(form).attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        type: 'POST',
        success: function(response) {
          //alert(response.error);
          $('.modal[data-id="commonModal"]').modal('hide');


          if(response.error) {
            Swal.fire({
              title: 'Warning',
              text:  response.error,
              //html:  ajaxError(response.error),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {
            //loadDT(dt_ajax_table, config);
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
                if(response.redirect){
                  window.location = response.redirect;
                } else {
                  loadDT(dt_ajax_table, config);
                }
                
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
      role: {
      required: true,
      },
      formFile: {
      required: true,
      extension: 'xlsx'
      },
      academic_group_id: {
      required: true,
      },
      academic_struct_id: {
      required: true,
      }
    },
    messages: {
        role: {
        required: "Please select role",
        },
        formFile: {
          required: "Please upload file",
          extension:"Please upload a .xlsx file format",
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
  // End of bulk upload

  $(document).on('change', '#course_section', function(e) {
    var sectionRedirectUrl = $(this).val();
    if (sectionRedirectUrl) {
      window.location.href = sectionRedirectUrl; // Redirects to the selected route
    }
  });

  // Handle delete button click
  $(document).on('click', '.delete-btn', function(e) {
    e.preventDefault();
    var form = $(this).closest('form');
    var studentName = form.data('title');

    // Show confirmation modal
    Swal.fire({
      title: 'Are you sure you want to delete ' + studentName + '?',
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
          url: form.attr('action'),
          type: 'POST',
          data: form.serialize(),
          success: function(response) {
            if (response.status === 'true') {
              toastr.success(response.success);
              $('#section_tab'+response.section_id).html(response.total_student);
              location.reload();
              // loadDT(dt_ajax_table, config); // Reload DataTable on success
            } else {
              toastr.error('Failed to delete student.');
            }
          },
          error: function() {
            toastr.error('Something went wrong! Please try again.');
          }
        });
      }
    });
  });



$(document).on('change', '.checkall', function() {
    $('.group_std').prop('checked', $(this).prop('checked'));
});

$(document).on('change', '.group_std', function() {
  if ($('.group_std:checked').length === $('.group_std').length) {
      $('.checkall').prop('checked', true);
  } else {
      $('.checkall').prop('checked', false);
  }
});


  $(document).on('click', '.group_remove', function() {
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
        $('.modal[data-id="reqresModal"] .modal-title').html(title);
        $('.modal[data-id="reqresModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="reqresModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="reqresModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="reqresModal"]').modal('hide');
        } else {
          //$('.modal[data-id="reqresModal"] form').attr('id','stfFrm');
          $('.modal[data-id="reqresModal"] form').attr('action',data.action);
          $('.modal[data-id="reqresModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="reqresModal"] .modal-body').html(data.html);
          $('.modal[data-id="reqresModal"]').modal('show');
          loadModalSelect2();
          loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });


  $(document).on('click', '.remove_group_from_std', function(e){
    var  url = $(this).data('url');
    console.log(url);
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: url,
      dataType : "json",
      beforeSend:function(){ 
       
      },
      success:function(data){
        Swal.fire({
          title: "Success",
          text:  data.success,
          icon: 'success',
          customClass: {
            confirmButton: 'btn btn-primary'
          },
          buttonsStyling: false
        }); 

        loadDT(dt_ajax_table, config);

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });  

  });



});

