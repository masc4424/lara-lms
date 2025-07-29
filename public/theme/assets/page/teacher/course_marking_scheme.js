'use strict';

//Datatable
$(function () {
 

  $(document).on('change', '#marking_scheme', function() {
    var id = $(this).val();
    var course_id = $(this).data('id');
    var ajaxUrl = $(this).data('action');
    if(id)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUrl,
        dataType : "json",
        data: {id:id,course_id:course_id},
        success:function(response){
          console.log(response);
          if(response.success){
            $('.c_m_s').html(response.html);
          } 
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  })



  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();

  // validation
  $.validator.setDefaults({

    submitHandler: function(form){
      for(var instanceName in CKEDITOR.instances) {
        CKEDITOR.instances[ instanceName ].updateElement();
      }
      $.ajax({
        url: $(form).attr('action'),
        data: $(form).serialize(),
        type: 'POST',
        success: function(response) {
          $('.modal[data-id="commonModal"]').modal('hide');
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
      title: {
        required: true,
      },
      publish_on: {
        required: true,
      },
    },
    messages: {
      title: {
        required: "Please enter title",
      },
      publish_on: {
        required: "Please choose publish date",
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
          loadModalSelect2();
          loadDatePicker();
          initCkeditor('detail')
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });



  // Add Dynamic Question Option */
  $(document).on('click','#add_qua',function(){
    //var question_type_label_id = $('#question_type_id').val();
    var i = parseInt($('#i').val()) + 1;
    $('#i').val(i);
   // $("#rem_qua").prop("disabled",false);
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: routegetRubricRowTemplate,
      data: {i:i},
      success:function(data){   
        $('#dynamic_table').append(data).hide().fadeIn(500);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });

  /* Remove Dynamic Question Option */
  $(document).on('click','#rem_qua',function(){
    if($('#i').val()>1) {
      var i = parseInt($('#i').val()) - 1;
      $('#i').val(i);
      $('#dynamic_table .card:last-child').remove();
      //if($('#i').val()<=1) $("#rem_qua").prop("disabled",true);
    }
  });

  $(document).on('click', '#remove_row', function() {
  var rowId = $(this).data('rowid');
  $('#rubric_' + rowId).fadeOut(500, function() {
    $(this).remove();
  });

});


 // Side Modal //
  $(document).on('click', '.side_modal_open', function() {
    //var title = $(this).data('title'),
    var ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){         
        $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
        } else {
          $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  $(document).on('click', '.form-open-co', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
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
  })

  
  $('#gd_is_percentage').on('click', function(e){
    var is_percentage = $(this).val();
    var is_percentage = $(this).is(':checked') ? 1 : 0;
    var section_id = $('#selectedSection').val();
    //var is_percentage = $('#gd_is_percentage').is(':checked') ? 1 : 0;
    if(section_id && is_percentage){
      window.location.href =  url+'?section_id='+section_id+'&percent=yes';
      return false;
    } 
    else if(is_percentage){
      window.location.href = url+'?percent=yes';
      return false;
    }
    else if(section_id){
      window.location.href =  url+'?section_id='+section_id;
      return false;
    }
    else{
      window.location.href =  url;
    }


  });

  $('#selectedSection').on('change', function(e){
   
    var section_id = $(this).val();
    var is_percentage = $('#gd_is_percentage').is(':checked') ? 1 : 0;
    if(section_id && is_percentage){
      window.location.href =  url+'?section_id='+section_id+'&percent=yes';
      return false;
    } 
    else if(is_percentage){
      window.location.href = url+'?percent=yes';
      return false;
    }
    else if(section_id){
      window.location.href =  url+'?section_id='+section_id;
      return false;
    }
    else{
      window.location.href =  url;
    }

  });

  // var config = {};
  // var tableId = '#studentTable';
  // loadStaticDT(tableId,config);


  var dt_basic_table = $('#studentTable'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      order: [[1, 'desc']],
      dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      language: {
        searchPlaceholder: "Search here",
      },
      buttons: [
        {
          extend: 'collection',
          className: 'btn btn-label-primary dropdown-toggle',
          text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
          buttons: [
            {
              extend: 'csv',
              text: '<i class="ti ti-file-text me-1" ></i>Csv',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display
              }
            },
            {
              extend: 'excel',
              text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display                
              }
            },
            {
              extend: 'pdf',
              text: '<i class="ti ti-file-description me-1"></i>Pdf',
              className: 'dropdown-item',
              orientation:'landscape',              
              exportOptions: {
                columns: columns,
                // prevent avatar to be display
              }
            },
          ]
        },
      ],
    });
    //$('div.head-label').html('<h5 class="card-title mb-0">'+title+'</h5>');
  }




});