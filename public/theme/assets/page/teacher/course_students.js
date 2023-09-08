'use strict';

$(function () {
  var dt_ajax_table = '.datatables-ajax';

  if (dt_ajax_table.length>0) {
    var config = {
      url: $(".card-datatable").data('action'),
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
          render: function () {
            return '<input type="checkbox" class="dt-checkboxes form-check-input">';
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

  loadSelect2();
  for(var i=0; i<sectionRow; i++)
  {
    validateForm(i);
  }
});

$(document).on('click', '.form-section', function() {
  sectionRow = sectionRow+1;
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"post",
    url: ajaxCreateSectionUrl,
    data: {row:sectionRow},
    success:function(response){
      if(response.error) {
        toastr.error(response.error);
      } else {
        $("#section-container").append(response.html)
        loadSelect2();
        validateForm(sectionRow)
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });
})

$(document).on('click', '.item-edit', function() {
  var row = $(this).data('row');
  $('#section_id'+row).prop('disabled',false);
  $('#teacher_id'+row).prop('disabled',false);
  $('#action'+row).removeClass('d-none');
})

function validateForm(id)
{
  $('#validation-form-'+id).validate({
    rules: {
      section_id: {
        required: true,
      },
      "teacher_id[]": {
        required: true,
      }
    },
    messages: {
      section_id: {
        required: "Please choose one section",
      },
      "teacher_id[]": {
        required: "Please choose atleast one teacher",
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
}