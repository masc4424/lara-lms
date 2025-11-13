'use strict';
$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
  }
});

//Datatable
window.onload = (function () {
  var dt_basic_table = $('.datatables-basic');

  if (dt_basic_table.length) {
   var dt = dt_basic_table.DataTable({
      pageLength: 10,
      lengthMenu: [10, 25, 50],
      ordering: false
    });


  }

  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();

  // $(document).on('change', '#section_id', function() {
  //   const sectionId = $(this).val();
  //   const currentUrl = window.location.href;
    
  //   const url = new URL(currentUrl);
    
  //   url.searchParams.delete('section_id');
    
  //   if (sectionId) {
  //       url.searchParams.append('section_id', sectionId);
  //   }
    
  //   window.location.href = url.toString();
  // });

$(document).on('change', '#course_section', function(e) {
    var sectionRedirectUrl = $(this).val();
    if (sectionRedirectUrl) {
        window.location.href = sectionRedirectUrl; // Redirects to the selected route
    }
});

  $('#cancel-assessment-btn').on('click', function(e) {
      Swal.fire({
          title: 'Are you sure?',
          text: "This will remove all saved scores for students.",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          cancelButtonColor: '#3085d6',
          confirmButtonText: 'Yes',
          cancelButtonText: 'No'
      }).then((result) => {
          if (result.isConfirmed) {
              $('#form_type').val('cancel');
              $('#rubric-fetch-data-form').submit();
          }
      });
  });
  $(document).on('click', '.side_modal_open', function() {
  //var title = $(this).data('title'),
    var ajaxFormUrl = $(this).data('action');
    let rubricId = $(this).data('rubric-id');
    let markingSchemeId = $(this).data('marking-scheme-id');
    let courseTitle = $(this).data('course-title');
    let customName = $(this).data('custom-name');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      data: {
          rubric_id: rubricId,
          tran_gc_marking_scheme_id: markingSchemeId,
          course_title: courseTitle,
          custom_name: customName,
      },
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