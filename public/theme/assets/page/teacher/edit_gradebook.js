'use strict';
//Datatable
$(function () {
  var dt_ajax_table = '.datatables-ajax-list';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable-list').data('page'),
        ajaxUrl = $('.card-datatable-list').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'student_name', name: 'student_name', width: '13%'},
        {data: 'physics_quiz', name: 'physics_quiz', width: '11%'},
        {data: 'numericals', name: 'numericals', width: '11%'},
        {data: 'physics_quiz', name: 'physics_quiz', width: '11%'},
        {data: 'physics_quiz', name: 'physics_quiz', width: '11%'},
        {data: 'viva', name: 'viva', width: '11%'},
        {data: 'lab_practicals', name: 'lab_practicals', width: '11%'},
        {data: 'total_percentage', name: 'total_percentage', width: '11%'},
        {data: 'grade', name: 'grade', width: '11%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs: [        
        { 
          targets: 1, 
          orderable:  false
        }
      ],
      order: [[2, 'desc']],
      dom: '<"row"<"col-sm-6"l><"col-sm-6 text-end"f>>t<"row"<"col-sm-6"i><"col-sm-6 text-end"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      searching: true,
      bLengthChange: false,
      paging: true,
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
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
            loadDT(dt_ajax_table, config);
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
                // window.location = response.redirect_url;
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
      term_name: {
        required: true,
      },
      semester_type_id: {
        required: true,
      },
      academic_group_id: {
        required: true,
      },
      academic_struct_id: {
        required: true,
      },
      start_date: {
        required: true,
      },
      end_date: {
        required: true,
      }
    },
    messages: {
      term_name: {
        required: "Please enter a title for the term",
      },
      semester_type_id: {
        required: "Select atleast one semester type",
      },
      academic_group_id: {
        required: "Select atleast one group",
      },
      academic_struct_id: {
        required: "Select atleast one level",
      },
      start_date: {
        required: "Choose term start date",
      },
      end_date: {
        required: "Choose term end date",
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


  $(document).on('click', '#search', function() {
    config.data = {
      term_name: $('#term_name').val(),
    
      datatable:true
    };
    loadDT(dt_ajax_table, config);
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

});