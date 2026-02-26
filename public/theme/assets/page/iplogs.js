'use strict';
loadDatePicker();
loadSelect2();

// Improved function to parse user agent and extract browser information
function parseBrowser(userAgent) {
  // Convert to lowercase for case-insensitive matching
  userAgent = userAgent.toLowerCase();

  // Comprehensive browser detection
  const browserPatterns = [
    { 
      name: 'Edge', 
      regex: /edg(?:e)?\/(\d+)/, 
      additionalCheck: (ua) => ua.includes('edge') || ua.includes('edg/')
    },
    { 
      name: 'Chrome', 
      regex: /chrome\/(\d+)/, 
      additionalCheck: (ua) => ua.includes('chrome') && !ua.includes('edg') && !ua.includes('opr')
    },
    { 
      name: 'Firefox', 
      regex: /firefox\/(\d+)/, 
      additionalCheck: (ua) => ua.includes('firefox')
    },
    { 
      name: 'Safari', 
      regex: /safari\/(\d+)/, 
      additionalCheck: (ua) => ua.includes('safari') && !ua.includes('chrome')
    },
    { 
      name: 'Opera', 
      regex: /opr\/(\d+)/, 
      additionalCheck: (ua) => ua.includes('opr/')
    },
    { 
      name: 'Internet Explorer', 
      regex: /msie (\d+)/, 
      additionalCheck: (ua) => ua.includes('msie') || ua.includes('trident')
    },
    { 
      name: 'Microsoft Edge', 
      regex: /edg(e)?\/(\d+)/, 
      additionalCheck: (ua) => ua.includes('edge') || ua.includes('edg/')
    }
  ];

  // Try each browser pattern
  for (let browser of browserPatterns) {
    const match = userAgent.match(browser.regex);
    if (match && browser.additionalCheck(userAgent)) {
      return browser.name;
    }
  }

  // Fallback with some additional context
  return `Unknown Browser (Raw UA: ${userAgent.substring(0, 50)}...)`;
}

$(function () {
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length > 0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search logs here",
      },
      columns: [
        {
          data: 'id', 
          name: 'id', 
          width: '10%',
          type: 'num'
        },
        {data: 'user_name', name: 'user_name', width: '30%'},
        {data: 'date_time', name: 'date_time', width: '25%'},
        {data: 'action_taken', name: 'action_taken', width: '20%'},
        {data: 'category', name: 'category', width: '15%'},
        {data: 'ip_address', name: 'ip_address', width: '20%'},
        {data: 'location', name: 'location', width: '20%'},
        {
          data: 'user_agent', 
          name: 'user_agent', 
          width: '20%',
          render: function(data, type, row) {
            return parseBrowser(data);
          }
        }
      ],
      order: [[0, 'desc']],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
      processing: true,
      serverSide: true
    };
    loadDT(dt_ajax_table, config);
  }
  
  $(document).on('click', '#search', function() {
    config.data = {
      category: $('#category').val(),
      user_id: $('#user_id').val(),
      created_at: $('#created_at').val(),
      updated_at: $('#updated_at').val(),
      datatable: true
    };
    loadDT(dt_ajax_table, config);
  });
});