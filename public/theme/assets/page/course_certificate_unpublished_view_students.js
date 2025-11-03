'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length > 0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      ajax: ajaxUrl,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        {data: 'course_student_id', name: 'course_student_id', width: '1%'},
        {data: 'full_name', name: 'full_name', width: '15%'},
        {data: 'score', name: 'score', width: '10%'},
        {data: 'grade', name: 'grade', width: '10%'},
        {data: 'action', name: 'action', width: '10%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          // For Checkboxes
          targets: 0,
          searchable: false,
          orderable: false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="course_student_id[]" value="'+full.id+'" data-tab="#navs-justified-home1">';
          },
          checkboxes: {
            selectRow: false,
            selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-home1">'
          }
        },
        { 
          targets: 2, 
          orderable:  false,
        }
      ],
      order: [],
    };
    loadDT(dt_ajax_table, config);
  }
});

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

$(document).on('click', '.change-status', function(e) {
    e.preventDefault();

    const button = $(this);
    const courseStudentId = button.data('course-student-id');
    const url = button.data('action');

    console.log('Debug:', { courseStudentId, url }); 

    if (!courseStudentId || !url) {
        console.error('Missing data attributes');
        return;
    }

    $.ajax({
        url: url,
        type: 'POST',
        data: {
            course_student_id: courseStudentId,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        
        success: function(response) {
            if (response.status === 'success') {
                toastr.success(response.message);
                setTimeout(() => location.reload(), 1000);
            } else {
                toastr.error(response.message);
            }
        },
        error: function(xhr) {
            toastr.error(xhr.responseJSON?.message || 'An error occurred.');
        },
        complete: function() {
            button.prop('disabled', false).text('Publish');
        }
    });
});


