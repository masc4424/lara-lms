'use strict';
 
$(document).ready(function() {
  var dt_ajax_table = '.datatables-ajax',
      $cardDatatable = $('.card-datatable');
  
  // Check if the card-datatable element exists
  if ($cardDatatable.length === 0) {
    console.error('No .card-datatable element found');
    return;
  }
  
  var page = $cardDatatable.data('page'),
      ajaxUrl = $cardDatatable.data('ajax-url');
  
  console.log('AJAX URL:', ajaxUrl);
  
  // Check if the datatables-ajax element exists
  if ($(dt_ajax_table).length === 0) {
    console.error('No .datatables-ajax table found');
    return;
  }
 
  var config = {
    processing: true,
    serverSide: true,
    ajax: ajaxUrl,
    language: {
      searchPlaceholder: "Search timetable here",
    },
    columns: [
      { data: 'name', name: 'name', width: '25%' },
      { data: 'working_days', name: 'working_days', width: '25%' },
      { data: 'status', name: 'status', width: '15%' },
      { data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center" }
    ],
    columnDefs: [
      {
        targets: 1,
        render: function (data, type, full, meta) {
          var $status = {
            'Active': { title: 'Active', class: ' bg-label-success' },
            'Inactive': { title: 'Inactive', class: ' bg-label-danger' },
          };
 
          if (typeof $status[data] === 'undefined') {
            return data;
          }
 
          return '<span class="badge ' + $status[data].class + '">' + $status[data].title + '</span>';
        }
      },
      {
        targets: 2,
        orderable: false
      }
    ],
    order: []
  };
 
  loadDT(dt_ajax_table, config);
});