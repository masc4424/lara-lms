'use strict';
var examination_id = null;
var exam_type = null;
var exam_status = null;

$(function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');
    
  function getCurrentTabFilter() {
    return $('.tab-pane.active .card-datatable').data('filter') || 'today';
  }
  
  if (dt_ajax_table.length) {
      var config = {
        url: ajaxUrl,
        language: {
          searchPlaceholder: "Search "+page.toLowerCase()+" here",
        },
        data: function(d) {
          // Add tab filter to request data
          d.tab_filter = getCurrentTabFilter();
          d.examination_id = examination_id;
          d.exam_type = exam_type;
          d.exam_status = exam_status;
          d.datatable = true;
        },
        columns: [
          {data: 'exam_name', name: 'exam_name', width: '25%'},
          {data: 'schedule', name: 'schedule', width: '20%'},
          {data: 'exam_type', name: 'exam_type', width: '10%'},
          {data: 'total_marks', name: 'total_marks', width: '10%'},
          {data: 'student_status', name: 'student_status', width: '15%'},
          {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"},
        ],
        columnDefs: [
          {
            targets: 5,
            orderable: false,
            searchable: false
          }
        ],
        order: [[1, 'desc']],
        responsive: true
      };
      
      // Initialize DataTable for each tab content
      $('.tab-pane').each(function() {
        var tabId = $(this).attr('id');
        var tabTable = $(this).find('.datatables-ajax');
        if (tabTable.length) {
          loadDT(tabTable, config);
        }
      });
  }

    // Handle tab switching
  $('#examTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var target = $(e.target).attr('data-bs-target');
    var tabFilter = $(target).find('.card-datatable').data('filter');
    
    // Reload DataTable for the active tab
    var activeTable = $(target).find('.datatables-ajax');
    if (activeTable.length && $.fn.DataTable.isDataTable(activeTable)) {
      activeTable.DataTable().ajax.reload();
    }
  });

  // Rest of your existing code...
  $(document).on('click','#filter', function(){
    examination_id = $('#exam_id').find(":selected").val();
    exam_type = $('#exam_type').find(":selected").val();
    exam_status = $('#exam_status').find(":selected").val();

    // Reload active tab's DataTable
    var activeTab = $('.tab-pane.active .datatables-ajax');
    if (activeTab.length && $.fn.DataTable.isDataTable(activeTab)) {
      activeTab.DataTable().ajax.reload();
    }
  });


  //==============================================//

  // Change Status
  $(document).on('click', '.change-status', function() {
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


  $(document).on('click','#filter', function(){
    examination_id = $('#exam_id').find(":selected").val();
    exam_type = $('#exam_type').find(":selected").val();
    exam_status = $('#exam_status').find(":selected").val();
    // program_id = $('#program_id').find(":selected").val();
    // university_program_id = $('#university_program_id').find(":selected").val();
    // course_id = $('#course_id').find(":selected").val();

    config.data = {
      examination_id: examination_id,
      exam_type: exam_type,
      exam_status:exam_status,
      // university_program_id:university_program_id,
      // program_id:program_id,
      // course_id:course_id,
      datatable:true
    };
    loadDT(dt_ajax_table, config);

  });
  
  // $(document).on('click', '#zoom_proc_exam', function(e) {
  //   e.preventDefault(); // Prevent form submission initially
    
  //   let examinationId = $(this).data('examination-id');
  //   let form = $(this).closest('form'); // Get the parent form

  //   $.ajax({
  //       url: getExamMeetingDetails,
  //       type: "GET",
  //       data: { examination_id: examinationId },
  //       success: function(response) {
  //           console.log("Meeting details stored in session");
            
  //           // Open both pages simultaneously
  //           window.open(zoomPage, "_blank"); // Open zoom in new tab
  //           form.submit(); // Submit form to processing page
            
  //           setTimeout(function() {
  //               $.ajax({
  //                   url: clearZoomSession,
  //                   type: "GET",
  //                   success: function() {
  //                       console.log("Zoom session cleared");
  //                   }
  //               });
  //           }, 2 * 60 * 1000);
  //       },
  //       error: function(error) {
  //           console.log("Error:", error.responseJSON);
  //       }
  //   });
  // });

  // $(document).on('click', '#zoom_proc_exam', function(e) {
  //   e.preventDefault(); // Prevent form submission initially
    
  //   let examinationId = $(this).data('examination-id');
  //   let form = $(this).closest('form'); // Get the parent form

  //   $.ajax({
  //       url: getExamMeetingDetails,
  //       type: "GET",
  //       data: { examination_id: examinationId },
  //       success: function(response) {
  //           console.log("Meeting details stored in session");
            
  //           // Load the Zoom page inside the container div
  //           $('#zoom_exam_div').html('<iframe src="' + zoomPage + '" width="100%" height="600" frameborder="0"></iframe>');
            
  //           // Submit form to processing page
  //           form.submit();
            
  //           setTimeout(function() {
  //               $.ajax({
  //                   url: clearZoomSession,
  //                   type: "GET",
  //                   success: function() {
  //                       console.log("Zoom session cleared");
  //                   }
  //               });
  //           }, 2 * 60 * 1000);
  //       },
  //       error: function(error) {
  //           console.log("Error:", error.responseJSON);
  //       }
  //   });
  // });


  $(document).on('click', '.send_link_to_student', function() {
    var ajaxUpdateStatusUrl = $(this).data('action');
    if(ajaxUpdateStatusUrl)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateStatusUrl,
        dataType : "json",
        success:function(response){
          if(response.error) {
            toastr.error(response.error);
          } else { 
            toastr.success(response.success);
            //loadDT(dt_ajax_table, config);
          }
          //toastr.success('Mail send successfully.');
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
        //  toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  });

  $(document).on('click', '.change-reupload-answersheet-status', function() {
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
            loadDT(dt_ajax_table, config);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  })

  $(document).on('click', '.show-conversion-toast', function(e) {
      e.preventDefault();
      
      var message = $(this).data('message');
      
      // Using Toastr
      toastr.success(message);
  });

});





