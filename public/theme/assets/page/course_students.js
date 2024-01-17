'use strict';

$(function () {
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
        {data: 'student_name', name: 'student_name', width: '25%'},
        {data: 'email', name: 'email', width: '30%'},
        {data: 'roll_no', name: 'roll_no', width: '20%'},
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
        { 
          targets: 3, 
          orderable:  false
        }
      ],
      dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>><"table-responsive"t><"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      order: [],
      select: {
        style: 'multi'
      }
    };
    loadDT(dt_ajax_table, config);
  }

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
  $('#validation-form').validate();
});

