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
});

$('#validation-form').validate({
  rules: {
    "course_student_id[]": {
      required: true,
    }
  },
  messages: {
    "course_student_id[]": {
      required: "Please choose atleast one student",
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