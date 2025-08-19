'use strict';

window.onload = (function () {

  var dt_ajax_table1 = '.datatables-ajax-1',
      page1 = $('.card-datatable-1').data('page'),
      ajaxUrl1 = $('.card-datatable-1').data('ajax-url');

  var dt_ajax_table2 = '.datatables-ajax-2',
      page2 = $('.card-datatable-2').data('page'),
      ajaxUrl2 = $('.card-datatable-2').data('ajax-url');
  
  if (dt_ajax_table1.length) {
    var config1 = {
      url: ajaxUrl1,
      searching:false,
      language: {
        searchPlaceholder: "Search "+page1.toLowerCase()+" here",
      },
      columns: [
        {data: 'library_integrate_question_id', name: 'library_integrate_question_id', width: '5%'},
        {data: 'question', name: 'question', width: '50%'},
        {data: 'question_type', name: 'question_type', width: '25%'},
        {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"},
      ],
      columnDefs  : [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="library_integrate_question_id[]" data-tab="#navs-justified-home" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-home">'
          }
        },
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: []
    };
     var config2 = {
      url: ajaxUrl2,
      language: {
        searchPlaceholder: "Search "+page2.toLowerCase()+" here",
      },
      columns: [
        {data: 'question_id', name: 'question_id', width: '5%'},
        {data: 'question', name: 'question', width: '50%'},
        {data: 'question_type', name: 'question_type', width: '25%'},
        {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"},
      ],
      columnDefs  : [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="question_id[]" data-tab="#navs-justified-profile" value="'+data+'">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
          }
        },
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: []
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

  loadSelect2();


  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table");
    var currentTab = $(e.target).data("bs-target");
    if(table==2) {
      loadDT(dt_ajax_table2, config2);
    } else {
      loadDT(dt_ajax_table1, config1);
    }
    btnEnableDisable(currentTab);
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

  $(document).on('change', '.filter_data', function() {

   

    config2.data = {
      courseId: $('#course').val(),
      question_type_id: $('#question_type_id').val(),
      datatable:true
    };
  

    loadDT(dt_ajax_table2, config2);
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
    
  });



  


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