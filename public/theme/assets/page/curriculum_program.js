'use strict';

window.onload = (function () {

  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');
  
  var dataTable = null; // Store datatable instance

  // Radial Bar Chart Function
  function radialBarChart(color, value, show) {
    const radialBarChartOpt = {
      chart: {
        height: show == 'true' ? 48 : 53,
        width: show == 'true' ? 48 : 43,
        type: 'radialBar'
      },
      plotOptions: {
        radialBar: {
          hollow: {
            size: show == 'true' ? '45%' : '33%'
          },
          dataLabels: {
            show: show == 'true' ? true : false,
            value: {
              offsetY: -10,
              fontSize: '12px',
              fontWeight: 500,
              fontFamily: 'Public Sans',
              color: typeof headingColor !== 'undefined' ? headingColor : '#566a7f'
            }
          },
          track: {
            background: typeof config !== 'undefined' && config.colors_label ? config.colors_label.secondary : '#e7e7e7'
          }
        }
      },
      stroke: {
        lineCap: 'round'
      },
      colors: [color],
      grid: {
        padding: {
          top: show == 'true' ? -12 : -15,
          bottom: show == 'true' ? -17 : -15,
          left: show == 'true' ? -17 : -5,
          right: -15
        }
      },
      series: [value],
      labels: show == 'true' ? [''] : ['Progress']
    };
    return radialBarChartOpt;
  }

  // Function to get color based on completion percentage
  function getCompletionColor(value) {
    if (value >= 75) return '#28c76f'; // Green
    if (value >= 50) return '#ff9f43'; // Orange
    if (value >= 25) return '#ffc107'; // Yellow
    return '#ea5455'; // Red
  }

  // Function to render charts
  function renderCharts() {
    setTimeout(function() {
      $('.completion-chart-container').each(function() {
        var $container = $(this);
        var chartId = $container.attr('id');
        var value = parseFloat($container.data('value'));
        
        // Skip if already rendered
        if ($container.data('chart-rendered')) {
          return;
        }
        
        if (!isNaN(value)) {
          var color = getCompletionColor(value);
          var chartOptions = radialBarChart(color, value, 'true');
          
          // Clear any existing content
          $container.empty();
          
          // Render new chart
          var chart = new ApexCharts(document.querySelector('#' + chartId), chartOptions);
          chart.render();
          
          // Mark as rendered
          $container.data('chart-rendered', true);
        }
      });
    }, 100);
  }

  if ($(dt_ajax_table).length > 0) {
    var config = {
      ajax: {
        url: ajaxUrl,
        data: function(d) {
          d.term_id = $('#term_id').val();
          d.department_id = $('#department_id').val();
          d.university_program_id = $('#university_program_id').val();
          d.datatable = true;
        }
      },
      processing: true,
      serverSide: true,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        { data: 'name', name: 'name' },
        { data: 'level_of_study', name: 'level_of_study' },
        { data: 'semester_count', name: 'semester_count' },
        { data: 'no_of_courses', name: 'no_of_courses' },
        // { 
        //   data: 'completion', 
        //   name: 'completion',
        //   render: function (data, type, row, meta) {
        //     if (type === 'display') {
        //       // Extract numeric value (remove % if present)
        //       var completionValue = parseFloat(data);
        //       if (isNaN(completionValue)) {
        //         return data;
        //       }
              
        //       // Create unique ID for this chart using row index
        //       var chartId = 'completion-chart-' + meta.row;
              
        //       // Return container div with center alignment
        //       return '<div class="d-flex justify-content-center"><div id="' + chartId + '" class="completion-chart-container" data-value="' + completionValue + '"></div></div>';
        //     }
        //     return data;
        //   }
        // },
        { data: 'actions', name: 'actions', orderable: false, searchable: false },
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      },
      pageLength: 100,
      drawCallback: function() {
        // Render charts after table is drawn
        renderCharts();
      }
    };
  }

  $(document).on('click', '#search', function (e) {
    $('#dataTableCard').show();

    // Destroy existing datatable if it exists
    if (dataTable) {
      dataTable.destroy();
    }

    // Initialize or reload datatable
    dataTable = $(dt_ajax_table).DataTable(config);

    $('.form-export').removeClass('disabled');
  });

  $(document).ready(function () {
    function toggleSearchButton() {
      const termSelected = $('#term_id').val() !== '';
      const departmentSelected = $('#department_id').val() !== '';

      if (termSelected && departmentSelected) {
        $('#search').prop('disabled', false);
      } else {
        $('#search').prop('disabled', true);
      }
    }

    toggleSearchButton();

    $('#term_id, #department_id').on('change', function () {
      toggleSearchButton();

      $('.form-export').addClass('disabled');

    });
  });

  if (typeof term_id !== 'undefined' && term_id !== '') {
    $('#term_id').change();
  }

  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);

  loadSelect2();

  if ($('#term_id').val()) {
    $('#term_id').change();
  }

  $(document).on('click', '.form-export', function(e) {
    e.preventDefault(); 

    var formUrl = $(this).data('action');

    var $form = $('<form>', {
        action: formUrl,
        method: 'GET',
        style: 'display:none'
    });

    $('#accordionTwo').find('.form-select, .form-control').each(function() {
      var name = $(this).attr('id');
      var value = $(this).val();
      $form.append($('<input>', { type: 'hidden', name: name, value: value }));
    });

    $('body').append($form);
    $form.submit();
    $form.remove();
  });

  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

});