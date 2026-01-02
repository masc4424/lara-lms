'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');
  
  if ($(dt_ajax_table).length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'schedule_title', name: 'schedule_title', width: '15%'},
        {data: 'schedule_on', name: 'schedule_on', width: '15%'},
        {data: 'publish_date', name: 'publish_date', width: '15%'},
        {data: 'term_name', name: 'term_name', width: '10%'},
        //{data: 'degree', name: 'degree', width: '10%'},
        {data: 'is_active', name: 'is_active', width: '10%'},
        {data: 'action', name: 'action', width: '15%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        // {
        //   targets: 4,
        //   render: function(data, type, full, meta) {
        //     return data ? data : '-';
        //   }
        // },
        {
          targets: 4,
            render: function (data, type, full, meta) {
              var isActive = full['is_active'];
              var isFinalised = full['is_enrollment_finalise'];

              if (isActive === 'y' && isFinalised === 'y') {
                return '<span class="badge bg-label-info">Exam Enrollment Finalised</span>';
              }

              var $status = {
                'y': { title: 'Active', class: ' bg-label-success' },
                'n': { title: 'Inactive', class: ' bg-label-danger' },
              };
              
              if (typeof $status[isActive] === 'undefined') {
                return data;
              }

              return '<span class="badge' + $status[isActive].class + '">' + $status[isActive].title + '</span>';
            }
        },
        { 
          targets: 5, 
          orderable:  false,
        }
      ],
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
      name: $('#name').val(),
      status : $('#status').val(),
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();
  loadPophover();
  loadDatePicker();

});