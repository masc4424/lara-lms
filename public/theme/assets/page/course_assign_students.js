'use strict';
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';

  if (dt_ajax_table.length>0) {
    var config = {
      url: $(".card-datatable").data('action'),
      data: {
        datatable:true,
        assigned:false
      },
      language: {
        searchPlaceholder: "Search student here",
      },
      columns: [
        {data: 'student_id', width: '5%'},
        {data: 'student_name', name: 'student_name', width: '20%'},
        {data: 'email', name: 'email', width: '20%'},
        {data: 'program_name', name: 'program_name', width: '20%'},
        {data: 'section', name: 'section', width: '20%'},
        {data: 'roll_no', name: 'roll_no', width: '15%'}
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
        }
      ],
      dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>><"table-responsive"t><"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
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
      //term_id : $('#term_id').val(),
      university_program_id : $('#university_program_id').val(),
      program_id : $('#program_id').val(),
      section_id : $('#section_id').val(),
      section_id2 : $('#section_id2').val(),
      section_id3 : $('#section_id3').val(),
      datatable:true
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