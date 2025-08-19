'use strict';

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';

  if (dt_ajax_table.length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
        emptyTable: "No results found" 
      },
      data: {
        term_id : $('#term_id').val()
      },


      columns: [
        {data: 'ps_program_student_id', width: '5%'},
        {data: 'full_name', name: 'full_name', width: '15%'},
        {data: 'status', name: 'status', width: '8%'},
        {data: 'program_name', name: 'program_name', width: '17%'},
        {data: 'promoted_to', name: 'promoted_to', width: '15%'},
       
        {data: 'email', name: 'email', width: '12%'},
        {data: 'action', name: 'action', width: '10%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            if(full.lest_term_id == full.term_id){
              return '<input type="checkbox" class="dt-checkboxes form-check-input" disabled>';
            } else {
              return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.ps_program_student_id+'">';
            }
            
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        /*{
          targets: 5,
          render: function (data, type, full, meta) {
            var $status_number = full['is_active'];
            var $status = {
              'y': { title: 'Published', class: ' bg-label-success' },
              'n': { title: 'Unpublished', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },*/
        { 
          targets: 6, 
          orderable:  false
        }
      ],
      order: [],
      select:{
        style:"multi",
      }
    };
    loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {

    var university_program_id = $('#university_program_id').val();
    var semester_program_id = $('#semester_program_id').val();
    if(university_program_id != '' ){ //&& program_id != ''
        config.data = {
        term_id : $('#term_id').val(),
        university_program_id : $('#university_program_id').val(),
        semester_program_id : $('#semester_program_id').val(),
        //course_type : $('#course_type').val(),
        datatable:true
      };
      loadDT(dt_ajax_table, config);
    } else {
      toastr.error("Please select University Program and Program");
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


  $(document).on('change','.form-check-input', function() {
    if($('input.dt-checkboxes:checked').length>0) {
      
      $('.bulk-regBtn').prop('disabled', false);
    } else{
      $('.bulk-regBtn').prop('disabled', true);
    }

  });

  $('.bulk-regBtn').on('click', function(){
    var val = [];
    var university_program_id = $('#university_program_id').val();
    // var program_id = $('#program_id').val();
    // var term_id = $('#term_id').val();
    $('.dt-checkboxes:checkbox:checked').each(function(i){
      val[i] = $(this).val();
    });


    if(university_program_id != ''){
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: temp_register_url,
        dataType : "json",
        data: {university_program_id:university_program_id,student_id:val},
        success:function(response){
          console.log(response);
          if(response.status) {
            // console.log(response.action);
            // toastr.success(response.message);
            window.location.href = response.action;
          } else { 
            toastr.error("Something went wrong! Please try again");
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    } else {
      toastr.error("Please select University Program and Program");
    }


  });

  // Student register individually //
  $(document).on('click', '.st_register', function() {
    var student_id = [];
    student_id[0] = $(this).data('id');
    var university_program_id = $('#university_program_id').val();
    var program_id = $('#program_id').val();
    var term_id = $('#term_id').val();

    if(university_program_id != ''){
        $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: temp_register_url,
        dataType : "json",
        data: {university_program_id:university_program_id,student_id:student_id},
        success:function(response){
          console.log(response);
          if(response.status) {
            // console.log(response.action);
            // toastr.success(response.message);
            window.location.href = response.action;
          } else { 
            toastr.error("Something went wrong! Please try again");
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    } else {
      toastr.error("Please select program and semester first");
    }
    

  })

  // Student unregister individually //
  $(document).on('click', '.st_unregister', function() {
    var student_id = $(this).data('id');
      Swal.fire({
      title: "Are you sure you want to Un-registert?",
      text: 'Un-registering the student will remove the student from all assigned courses for the term. The data will be lost as well.',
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
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"post",
          url: ur_register_url,
          dataType : "json",
          data: {student_id:student_id},
          success:function(response){
            console.log(response);
            if(response.status) {
              toastr.success(response.message);
              loadDT(dt_ajax_table, config);
            } else { 
              toastr.error("Something went wrong! Please try again");
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      } else {
        $('button[type="submit"]').prop('disabled', false);
      }
    });
      
  })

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

  $(document).on('change','#program_id',function(){
    var program_id=$(this).find(":selected").val();
    if(program_id){
      $("#exporttemplate").removeClass('disablehref');
    } else {
      $("#exporttemplate").addClass('disablehref');
    }
    
  });


    // validation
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
                window.location = response.redirect;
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


});

loadSelect2();