'use strict';

$(function () {
  var dt_ajax_table1 = '.datatables-ajax-1';
  var dt_ajax_table2 = '.datatables-ajax-2';

  
  
  if (dt_ajax_table1.length) {
    var config1 = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'question_id', width: '10%'},        
        {data: 'question', name: 'question', width: '25%'},
        {data: 'type', name: 'type', width: '25%'},
        {data: 'marks', name: 'marks', width: '15%'},      
        {data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}

      ],
      columnDefs  : [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            //return '<input type="radio" class="" name="question_id["'+full.question_id+'"]" value="'+full.question_id+'">';
            return '<input class="form-check-input" type="radio" value="'+full.question_id+'" name="questions_id" id="questions_id"></input>';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="radio" class="">'
          }
        },        
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        //style: 'multi'
      }
    };
    
    var config2 = {
      url: ajaxUrl2,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'question_id', width: '10%'},        
        {data: 'question', name: 'question', width: '25%'},
        {data: 'type', name: 'type', width: '25%'},
        {data: 'marks', name: 'marks', width: '15%'},      
        {data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            //return '<input type="radio" class="dt-checkboxes form-check-input" name="question_id['+full.question_id+']" value="'+full.question_id+'">';
            return '<input class="form-check-input question_id_cls" type="radio" value="'+full.question_id+'" name="questions_id" id="questions_id"></input>';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input class="form-check-input" type="radio"></input>'
          }
        },        
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi'
      }
    };

    if(tab_name == 'new')
    {
      console.log('new');
      loadDT(dt_ajax_table2, config2);
    }
    else
    {
      console.log("eeeee");
      loadDT(dt_ajax_table2, config2);
    }    
  }


  $(document).on('click', '#search', function() {
    config2.data = {
 
      course_id : $('#course_id').val(),
      question_difficulty_id : $('#question_difficulty_id').val(),
      question_type_id : $('#question_type_id').val(),
      marks : $('#marks').val(),
      library_id : $('#library_id').val(),
      examination_name_id : $('#examination_name_id').val(),
    
      datatable:true
    };
    loadDT(dt_ajax_table2, config2);
  });


  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table")
    if(table==2) {
      loadDT(dt_ajax_table2, config2);
    } else {
      loadDT(dt_ajax_table1, config1);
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
            loadDT(dt_ajax_table1, config1);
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

  loadSelect2();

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


  $(document).on('click', '#inlineRadio1', function(e){
    if($(this).is(":checked")){
      $('.library').addClass('d-none');
    
      $('.question').removeClass('d-none');
    }
  });

  $(document).on('click', '#inlineRadio2', function(e){
    if($(this).is(":checked")){
      $('.question').addClass('d-none');
      $('.library').removeClass('d-none');
    }
  });


//});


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

// validation
$(function () {

  // $.validator.setDefaults({
  //   submitHandler: function () {
  //     return true
  //   }
  // });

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
          console.log(response.next_url);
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
            Swal.fire({
              title: response.success,
              text:  response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then(function (result) {
              console.log(response.next_url);
      				if (result.value) {
      					window.location.href=response.next_url;
      				}
      			});
          }
        },
        complete: function() {
            $(form).find('button[type="submit"]').prop('disabled',false);
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
          $(form).find('button[type="submit"]').prop('disabled',false);
        }
      });
    }
  });


  $('#validation-form').validate({
    rules: {
      add_on_opt: {
        required: true,
      },
    },
    messages: {
      add_on_opt: {
        required: "Please enter Addon opt",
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

/*view question*/
$(document).on('click', '.form-open_question_show', function() {
    var title = $(this).data('title'),
    ajaxFormUrl = $(this).data('action');

    $('.modal-footer').hide();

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
          loadDatePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
});


$(document).on('click', '.form-open', function() {
  var title = $(this).data('title'),
      sl_id = $(this).data('sl'),
      examid = $(this).data('examid'),
      exam_detail_id = $(this).data('exam_detail_id'),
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

        $('.modal[data-id="commonModal"] #sl_id').val(sl_id);
        $('.modal[data-id="commonModal"] #exam_id').val(examid);
        $('.modal[data-id="commonModal"] #exam_detail_id').val(exam_detail_id);

        $('.modal[data-id="commonModal"]').modal('show');
        loadModalSelect2();
        loadDatePicker();
        initCkeditor('lebel_txt',110);
      }

    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });   
});

$(document).on('click', '.question_id_cls', function(e){
  var exam_id = $('#sl_examination_id').val(),
  exam_conf_details_id = $('#exam_conf_details_id').val(),
  lable_id = $('#lable_id').val(),
  sl_no = $('#sl_no').val(),
  question_id = $(this).val(),
  _token = $("input[name=_token]").val(),
  offline_question_assign_url = $('#offline_question_assign').val(),
  weitage = $('.weitage_'+question_id).val();

  /*if(sl_no == ''){
    Swal.fire({
      title: 'Warning',
      html:  "Please enter serial no.",
      icon: 'warning',
      customClass: {
        confirmButton: 'btn btn-primary'
      },
      buttonsStyling: false
    });
    return false;
  }*/
  $.ajax({
      url: offline_question_assign_url,
      data: {
        exam_id:exam_id,exam_conf_details_id:exam_conf_details_id,lable_id:lable_id,sl_no:sl_no,question_id:question_id,weitage:weitage,_token: _token,
      },
      type: 'POST',
      success: function(response) 
      {
        console.log(response);
        if(response.errors) 
        {
          Swal.fire({
            title: 'Warning',
            html:  ajaxError(response.errors),
            icon: 'warning',
            customClass: {
              confirmButton: 'btn btn-primary'
            },
            buttonsStyling: false
          });
        } 
        else 
        {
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
              console.log(1111);
             // window.location.href=response.next_url;
             //loadDT(dt_ajax_table1, config2);
             loadDT(dt_ajax_table2, config2);
            }
          });
        }
      },
      complete: function() {
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });


});

});

