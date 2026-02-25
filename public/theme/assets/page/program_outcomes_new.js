'use strict';

window.onload = (function () {

  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';
  
  if (dt_ajax_table1.length) {
    var config1 = {
      url: ajaxUrl,
      data: {university_program_id:university_program_id},
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'po_id', name: 'po_id', width: '5%'},
        {data: 'sl_no', name: 'sl_no', width: '15%'},
        {data: 'description', name: 'description', width: '80%'},
        {data: 'pos_is_active', name: 'pos_is_active', width: '80%'},
        {data: 'action', name: 'action', width: '80%'},
      ],
      columnDefs  : [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="po_id[]" data-tab="#nav-assigned-student" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#nav-assigned-student">'
          }
        },

        {
          targets: 3,
          render: function (data, type, full, meta) {
            var $status_number = full['pos_is_active'];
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
          targets: 1, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
     var config2 = {
      url: ajaxUrl2,
      data: {university_program_id:university_program_id},
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'po_id', name: 'po_id', width: '5%'},
        {data: 'DT_RowIndex', name: 'DT_RowIndex', width: '15%'},
        {data: 'description', name: 'description', width: '80%'},
      ],
      columnDefs  : [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="po_id[]" data-tab="#nav-new-assign" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#nav-new-assign">'
          }
        },
        { 
          targets: 1, 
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

  // Change Status
  $(document).on('click', '.change_status_po', function() {
    var id = $(this).data('id'),
        status = $(this).data('inverse-status'),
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
            loadDT(dt_ajax_table1, config1);
            //loadDT(dt_ajax_table2, config2);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  });

  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table")
    var currentTab = $(e.target).data("bs-target");
    if(table==2) {
      loadDT(dt_ajax_table2, config2);
    } else {
      loadDT(dt_ajax_table1, config1);
    }
    btnEnableDisable(currentTab);
  });

  $(document).on('click', '#assign_student_search', function() {

    config1.data = {
      //term_id : $('#term_id').val(),
      course_id : $('#assign_student_course_id').val(),
      section_id : $('#assign_student_section_id').val(),
      section_id2 : $('#assign_student_section_id2').val(),
      section_id3 : $('#assign_student_section_id3').val(),
      //course_type : $('#course_type').val(),
      datatable:true
    };
    loadDT(dt_ajax_table1, config1);
  });

  $(document).on('click', '#search', function() {

    config2.data = {
      //term_id : $('#term_id').val(),
      course_id : $('#course_id').val(),
      section_id : $('#section_id').val(),
      section_id2 : $('#section_id2').val(),
      section_id3 : $('#section_id3').val(),
      //course_type : $('#course_type').val(),
      datatable:true
    };
    loadDT(dt_ajax_table2, config2);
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
          // loadModalSelect2();
          // loadDateTimePicker();
          // loadDateTimePickerDisablePreviousDay();
          // loadDatePicker();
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

  $(document).on('click', '.form_delete_po_program', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        id = $(this).data('id'),
        university_program_id = $(this).data('university_program_id'),
        action = $(this).data('action');
    Swal.fire({
      title: 'Remove PO',
      html: '<p>Are you sure you want to remove '+ termText +' ?   </p> <p>Removing them will also remove COs mapped in the courses assigned to B.tech in Civil Engineering.  </p> <p>You again have to do CO-PO mapping.</p>',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Remove it',
      cancelButtonText: 'No, Don’t Remove',
      customClass: {
        confirmButton: 'btn bg-label-primary',
        cancelButton: 'btn btn-primary me-3',
        title: 'text-danger'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $.ajax({
           headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
          url: action,
          type: 'POST',
          dataType : "json",
          data: {id:id,university_program_id:university_program_id},
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              loadDT(dt_ajax_table1, config1);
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
loadSelect2();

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
    if($(currentTab).find('button').hasClass('btn-secondary')) {
      $(currentTab).find('button').removeClass('btn-secondary').addClass('btn-primary');
    }
    $(currentTab).find('button').prop('disabled', false);
  } else {
    if($(currentTab).find('button').hasClass('btn-primary')) {
      $(currentTab).find('button').removeClass('btn-primary').addClass('btn-secondary');
    }
    $(currentTab).find('button').prop('disabled', true);
  }
}

// validation
  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
          $('.modal[data-id="commonModal"]').modal('hide');
          if(response.error) {
            toastr.error(response.error);
          } else {
            //loadDT(dt_ajax_table1, config1);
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
                //loadDT(dt_ajax_table1, config1);
                 window.location = response.redirect_url;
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
      detail: {
        required: true,
      },
    },
    messages: {  
      detail: {
        required: "Choose term start date",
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

