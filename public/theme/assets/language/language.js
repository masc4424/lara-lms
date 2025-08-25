'use strict';

$(document).ready(function () {
  // Initialize DataTable when the document is ready
  function initializeDataTable(tableId, tabId) {
    // Check if DataTable already exists and destroy it
    if ($.fn.DataTable.isDataTable(tableId)) {
      $(tableId).DataTable().destroy();
    }
    
    // Add Bootstrap classes to ensure visibility
    $(tableId).addClass('d-table w-100');
    
    var table = $(tableId).DataTable({
      'paging': true,
      'lengthChange': true,
      'searching': true,
      'ordering': true,
      'info': true,
      'autoWidth': false,
      'responsive': true,
      'columnDefs': [
        { 
          'orderable': false, 
          'targets': tableId === '#langIndex' ? [4, 5] : [4], // Different for different tables
          'searchable': false
        }
      ],
      'order': [[1, 'asc']], // Default sort by Name column
      'language': {
        'emptyTable': 'No languages available',
        'info': 'Showing _START_ to _END_ of _TOTAL_ languages',
        'infoEmpty': 'Showing 0 to 0 of 0 languages',
        'lengthMenu': 'Show _MENU_ languages',
        'search': 'Search languages:'
      },
      'initComplete': function(settings, json) {
        // Add Bootstrap classes after initialization
        $(tableId).removeClass('d-none').addClass('d-table w-100');
        $(tableId + '_wrapper').removeClass('d-none').addClass('d-block');
        
        // Force redraw
        this.api().columns.adjust().draw();
      }
    });
    
    return table;
  }

  // Initialize main language table
  setTimeout(function() {
    initializeDataTable('#langIndex', '#home');
  }, 300);

  // Handle Bootstrap tab switching
  $('a[data-bs-toggle="tab"], a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    var target = $(e.target).attr('href');
    
    // IMPORTANT: Hide all tab panes first
    $('.tab-pane').removeClass('show active').addClass('d-none');
    
    setTimeout(function() {
      // Show current tab and add Bootstrap visibility classes
      $(target).removeClass('d-none').addClass('show active d-block');
      
      if (target === '#home') {
        if ($.fn.DataTable.isDataTable('#langIndex')) {
          var table = $('#langIndex').DataTable();
          $('#langIndex').removeClass('d-none').addClass('d-table w-100');
          $('#langIndex_wrapper').removeClass('d-none').addClass('d-block');
          table.columns.adjust().draw();
        } else {
          initializeDataTable('#langIndex', '#home');
        }
      } else if (target === '#profile') {
        if ($.fn.DataTable.isDataTable('#frontstaticTable')) {
          var table = $('#frontstaticTable').DataTable();
          $('#frontstaticTable').removeClass('d-none').addClass('d-table w-100');
          $('#frontstaticTable_wrapper').removeClass('d-none').addClass('d-block');
          table.columns.adjust().draw();
        } else {
          initializeDataTable('#frontstaticTable', '#profile');
        }
      } else if (target === '#admin') {
        if ($.fn.DataTable.isDataTable('#adminstaticTable')) {
          var table = $('#adminstaticTable').DataTable();
          $('#adminstaticTable').removeClass('d-none').addClass('d-table w-100');
          $('#adminstaticTable_wrapper').removeClass('d-none').addClass('d-block');
          table.columns.adjust().draw();
        } else {
          initializeDataTable('#adminstaticTable', '#admin');
        }
      } else if (target === '#flash') {
        if ($.fn.DataTable.isDataTable('#flashTable')) {
          var table = $('#flashTable').DataTable();
          $('#flashTable').removeClass('d-none').addClass('d-table w-100');
          $('#flashTable_wrapper').removeClass('d-none').addClass('d-block');
          table.columns.adjust().draw();
        } else {
          initializeDataTable('#flashTable', '#flash');
        }
      } else if (target === '#email') {
        if ($.fn.DataTable.isDataTable('#emailstaticTable')) {
          var table = $('#emailstaticTable').DataTable();
          $('#emailstaticTable').removeClass('d-none').addClass('d-table w-100');
          $('#emailstaticTable_wrapper').removeClass('d-none').addClass('d-block');
          table.columns.adjust().draw();
        } else {
          initializeDataTable('#emailstaticTable', '#email');
        }
      }
    }, 150);
  });

  // Handle form submissions for delete actions
  $(document).on('submit', 'form[action*="/languages/"]', function(e) {
    return confirm('Are you sure you want to delete this language?');
  });

  // Force visibility on page load
  setTimeout(function() {
    // Hide all tabs first
    $('.tab-pane').removeClass('show active').addClass('d-none');
    
    // Show only the home tab
    $('#home').removeClass('d-none').addClass('show active d-block');
    $('#langIndex').removeClass('d-none').addClass('d-table w-100');
    $('#langIndex_wrapper').removeClass('d-none').addClass('d-block');
  }, 100);
});