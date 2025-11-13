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
        {data: 'process_name', name: 'process_name', width: '20%'},
        {data: 'total_acsg', name: 'total_acsg', width: '20%'},
        {data: 'total_surp', name: 'total_surp', width: '20%'},
        {data: 'finalize', name: 'finalize', width: '20%'},
        {data: 'publish', name: 'publish', width: '20%'},
        // {data: 'status', name: 'status', width: '25%', className: "d-none"},
        // {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center d-none"}
      ],
      columnDefs: [

      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };   
    loadDT(dt_ajax_table, config);
  }

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 500);

  // Tab click handler for loading content via AJAX
  $('.nav-tabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    const target = $(e.target);
    const tabPaneId = target.data('bs-target');
    const tabPane = $(tabPaneId);
    const dataUrl = target.data('url');
    
    // Check if content is already loaded
    if (!tabPane.data('loaded') && dataUrl) {
      
      // Load content via AJAX
      $.ajax({
        url: dataUrl,
        type: 'GET',
        success: function(response) {
          tabPane.html(response);
          tabPane.data('loaded', true);
        },
        error: function(xhr, status, error) {
        }
      });
    }
  });

  // Load active tab content on page load
  const activeTab = $('.nav-tabs button.active');
  if (activeTab.length > 0) {
    const tabPaneId = activeTab.data('bs-target');
    const tabPane = $(tabPaneId);
    const dataUrl = activeTab.data('url');
    
    if (dataUrl && !tabPane.data('loaded')) {
      // Show loading indicator
      
      // Load content via AJAX
      $.ajax({
        url: dataUrl,
        type: 'GET',
        success: function(response) {
          tabPane.html(response);
          tabPane.data('loaded', true);
        },
        error: function(xhr, status, error) {
        }
      });
    }
  }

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

  $(document).on('click', '.form-req-res', function() {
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
        $('.modal[data-id="reqresModal"] .modal-title').html(title);
        $('.modal[data-id="reqresModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="reqresModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="reqresModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="reqresModal"]').modal('hide');
        } else {
          $('.modal[data-id="reqresModal"] form').attr('action',data.action)
          $('.modal[data-id="reqresModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="reqresModal"] .modal-body').html(data.html);
          $('.modal[data-id="reqresModal"]').modal('show');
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