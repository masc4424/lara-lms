'use strict';
var examination_id = null;
var exam_type = null;
var exam_status = null;
var dataTableInstances = {}; // Store table instances

window.onload = function () {
  console.log('=== EXAMINATION JS LOADED ===');
  
  var page = $('.card-datatable').data('page');
  var ajaxUrl = $('.card-datatable').data('ajax-url');
    
  function getCurrentTabFilter() {
    var activeTabPane = $('.tab-pane.active');
    console.log('Active Tab Pane:', activeTabPane);
    
    if (activeTabPane.length) {
      var filter = activeTabPane.find('.card-datatable').data('filter') || 'today';
      console.log('Filter found:', filter);
      return filter;
    }
    console.log('No active tab, returning default: today');
    return 'today';
  }
  
  // Initialize DataTable for each tab
  function initializeDataTable(tabId, filter) {
    var selector = '#' + tabId + ' .datatables-ajax';
    
    // Destroy existing instance if it exists
    if ($.fn.DataTable.isDataTable(selector)) {
      $(selector).DataTable().destroy();
    }
    
    console.log('Initializing DataTable for:', tabId, 'with filter:', filter);
    
    var table = $(selector).DataTable({
      ajax: {
        url: ajaxUrl,
        type: 'GET',
        data: function(d) {
          console.log('===== DATATABLE REQUEST =====');
          console.log('Tab ID:', tabId);
          console.log('Filter:', filter);
          console.log('Examination ID:', examination_id);
          console.log('Exam Type:', exam_type);
          console.log('Exam Status:', exam_status);
          
          // Add custom parameters
          d.tab_filter = filter;
          d.examination_id = examination_id;
          d.exam_type = exam_type;
          d.exam_status = exam_status;
          d.datatable = true;
          
          console.log('Request data being sent:', d);
          console.log('============================');
          
          return d;
        },
        error: function(xhr, error, code) {
          console.error('DataTables Ajax Error:', error, code);
          console.error('Response:', xhr.responseText);
        }
      },
      processing: true,
      serverSide: true,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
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
    });
    
    // Store instance
    dataTableInstances[tabId] = table;
    
    return table;
  }
  
  // Initialize all tabs
  $('.tab-pane').each(function() {
    var tabId = $(this).attr('id');
    var filter = $(this).find('.card-datatable').data('filter');
    console.log('Setting up tab:', tabId, 'with filter:', filter);
    initializeDataTable(tabId, filter);
  });

  // Handle tab switching
  $('#examTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var target = $(e.target).attr('data-bs-target').substring(1); // Remove # from target
    
    console.log('===== TAB SWITCHED =====');
    console.log('Target Tab:', target);
    console.log('========================');
    
    // Reload DataTable for the active tab
    if (dataTableInstances[target]) {
      console.log('Reloading DataTable for:', target);
      dataTableInstances[target].ajax.reload();
    }
  });

  // Filter button click
  $(document).on('click','#filter', function(){
    examination_id = $('#exam_id').find(":selected").val();
    exam_type = $('#exam_type').find(":selected").val();
    exam_status = $('#exam_status').find(":selected").val();

    console.log('===== FILTER CLICKED =====');
    console.log('Selected Exam ID:', examination_id);
    console.log('Selected Exam Type:', exam_type);
    console.log('Selected Exam Status:', exam_status);
    console.log('==========================');

    // Reload active tab's DataTable
    var activeTabId = $('.tab-pane.active').attr('id');
    if (dataTableInstances[activeTabId]) {
      console.log('Reloading active tab:', activeTabId);
      dataTableInstances[activeTabId].ajax.reload();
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
            // Reload active tab's DataTable
            var activeTabId = $('.tab-pane.active').attr('id');
            if (dataTableInstances[activeTabId]) {
              dataTableInstances[activeTabId].ajax.reload();
            }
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
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);   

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
          }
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
            // Reload active tab's DataTable
            var activeTabId = $('.tab-pane.active').attr('id');
            if (dataTableInstances[activeTabId]) {
              dataTableInstances[activeTabId].ajax.reload();
            }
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

  console.log('Initial tab filter on load:', getCurrentTabFilter());
};