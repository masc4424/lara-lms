'use strict';

window.onload = (function () {
  loadSelect2();
  var dt_ajax_table1 = '.datatables-ajax-1';
  //var dt_ajax_table2 = '.datatables-ajax-2';
  
  if (dt_ajax_table1.length) {
    var config1 = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search  here",
      },
      columns: [
        {data: 'assign_exam_student_id', name: 'assign_exam_student_id', width: '5%'},
        {data: 'registration_no', name: 'registration_no', width: '30%'},
        //{data: 'registration_no', name: 'registration_no', width: '40%'},
        //{data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="assign_exam_student_id[]" data-tab="#navs-justified-profile" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
          }
        },
        { 
          targets: 1, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi'
      }
    };
     
  }

  loadDT(dt_ajax_table1, config1);

  
  $(document).on('click', '#search', function() {
    // var from_role_id = $('#from_role_id').val()
    // console.log()
    if($('#role_id').val() == ''){
      toastr.error('Please select Role to Assign!');
      return false;
    }
    config1.data = {
      role_id: $('#role_id').val(),
      from_role_id: $('#from_role_id').val(),
      datatable:true
    };
    loadDT(dt_ajax_table1, config1);
  });


  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table")
      var currentTab = $(e.target).data("bs-target");
      //loadDT(dt_ajax_table1, config1);
      if(currentTab=='#navs-justified-profile') {
        btnEnableDisable(currentTab);
      }
  });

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
});


// get courses by term
$(function () {
  $(document).on('change', '.term', function() {
    var termId = $(this).attr('id');
    var termValue = $(this).val();
    if(termValue)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: "/course-mgt/get-courses/"+termValue,
        dataType : "json",
        success:function(data){ 
          $('.course[data-ref-id="'+termId+'"]').select2({
            data: data
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });
    }
    else
    {
      $('.course[data-ref-id="'+termId+'"]').empty();
    }
    
  })
});

$(document).on('change','.form-check-input', function() {
  var currentTab = $(this).data('tab');
  btnEnableDisable(currentTab);
})

function btnEnableDisable(currentTab)
{
  if($(currentTab).find('input.dt-checkboxes:checked').length>0) {
    if($(currentTab).find('.roleAssign').hasClass('btn-secondary')) {
      $(currentTab).find('.roleAssign').removeClass('btn-secondary').addClass('btn-primary');
    }
    $(currentTab).find('.roleAssign').prop('disabled', false);
  } else {
    if($(currentTab).find('.roleAssign').hasClass('btn-primary')) {
      $(currentTab).find('.roleAssign').removeClass('btn-primary').addClass('btn-secondary');
    }
    $(currentTab).find('.roleAssign').prop('disabled', true);
  }
}

$('.calculate_process').on('change',function(){
  var calculate_process = $(this).val();
 
  if(calculate_process == 'Automatic')
  {

    var student_count = Number($(this).attr('mata-student'));
    var teacher_count = Number($(this).attr('mata-teacher'));
    var remainder = student_count % teacher_count;
    var devided_val = parseInt(student_count / teacher_count);
    var lastRecode = devided_val + remainder;
    var ch = 0;
    $('.assigned_student_amount').each(function($i){
      console.log('s');
      if(ch == 0)
      {
        $(this).val(lastRecode);
      }
      else
      {
        $(this).val(devided_val);
      }
      
      ch += 1;
    });
  }
});

// validation
$(function () {
  $.validator.setDefaults({
    submitHandler: function () {
      return true
    }
  });
  $('#validation-form').validate({
    rules: {
      name: {
        required: true,
      },
    },
    messages: {
      name: {
        required: "Please enter program title",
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
});