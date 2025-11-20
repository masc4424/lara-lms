'use strict';
loadSelect2();
//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'title', name: 'courses.title', width: '30%'},
        {data: 'course_code', name: 'courses.course_code', width: '20%'},
        {data: 'grading_scheme', name: 'rfh.name', width: '25%'},
        {data: 'marking_scheme', name: 'msh.name', width: '25%'},
      ],
      columnDefs: [],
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
      university_program_id: $('#university_program_id').val(),
      program_id: $('#program_id').val(),
      course_id: $('#course_id').val(),
      // name: $('#name').val(),
      code: $('#code').val(),
      course_type: $('#course_type').val(),
      course_category_id: $('#course_category_id').val(),
      gc_marking_scheme_header_id: $('#gc_marking_scheme_header_id').val(),
      result_formate_header_id: $('#result_formate_header_id').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 500);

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
          
          // Handle validation errors
          if(response.errors) {
            // Clear previous validation errors
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            
            // Display each validation error
            $.each(response.errors, function(field, messages) {
              var fieldElement = $('[name="' + field + '"]');
              fieldElement.addClass('is-invalid');
              
              // Create error message element
              var errorElement = $('<span class="invalid-feedback">' + messages[0] + '</span>');
              fieldElement.closest('.form-group').append(errorElement);
              
              // Also show toast notification for the first error
              if(field === Object.keys(response.errors)[0]) {
                toastr.error(messages[0]);
              }
            });
            
            // Reopen the modal if it was closed
            $('.modal[data-id="commonModal"]').modal('show');
          } 
          // Handle single error message
          else if(response.error) {
            toastr.error(response.error);
          } 
          // Handle success
          else {
            loadDT(dt_ajax_table, config);
            Swal.fire({
              title: response.success,
              text: response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            }).then(function() {
              if(response.success) {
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
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })
});