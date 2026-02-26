'use strict';
loadSelect2();
loadDatePicker();

window.onload = (function () {
  var dt_ajax_table1 = '.datatables-ajax-1';  // Gradebook table
  var dt_ajax_table2 = '.datatables-ajax-2';  // Attendance table
  
  var dataTable1 = null;
  var dataTable2 = null;
  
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

  // Function to get color based on percentage
  function getPercentageColor(value) {
    if (value >= 75) return '#28c76f'; // Green
    if (value >= 50) return '#ff9f43'; // Orange
    if (value >= 25) return '#ffc107'; // Yellow
    return '#ea5455'; // Red
  }

  // Function to render charts
  function renderCharts() {
    setTimeout(function() {
      $('.chart-container').each(function() {
        var $container = $(this);
        var chartId = $container.attr('id');
        var value = parseFloat($container.data('value'));
        
        // Skip if already rendered
        if ($container.data('chart-rendered')) {
          return;
        }
        
        if (!isNaN(value)) {
          var color = getPercentageColor(value);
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
  
  // Config for GRADEBOOK (table 1)
  var config1 = {
    ajax: {
      url: ajaxUrl,
      data: function(d) {
        d.term_id = $('#term_id').val();
        d.course_id = $('#course_id').val();
        d.section_id = $('#section_id').val();
        d.datatable = true;
      }
    },
    processing: true,
    serverSide: true,
    columns: [
      {data: 'full_name', name: 'full_name'},
      {data: 'total_marks', name: 'total_marks'},
      {data: 'grade', name: 'grade'},
    ],
    order: [[0, 'asc']],
    pageLength: 25
  };
  
  // Config for ATTENDANCE (table 2)
  var config2 = {
    ajax: {
      url: ajaxUrl2,
      data: function(d) {
        d.term_id = $('#term_id').val();
        d.course_id = $('#course_id').val();
        d.section_id = $('#section_id').val();
        d.datatable = true;
      }
    },
    processing: true,
    serverSide: true,
    columns: [
      {data: 'full_name', name: 'full_name'},
      {data: 'class_attended', name: 'class_attended'},
      {data: 'assessment', name: 'assessment'},
      {data: 'attendance', name: 'attendance'},
      {data: 'course_completion', name: 'course_completion'},
    ],
    columnDefs: [
      {
        targets: 3, // attendance column (0-indexed)
        render: function (data, type, row, meta) {
          if (type === 'display') {
            var attendanceValue = parseFloat(data);
            if (isNaN(attendanceValue)) {
              return data;
            }
            var chartId = 'attendance-chart-' + meta.row;
            return '<div class="d-flex justify-content-center"><div id="' + chartId + '" class="chart-container" data-value="' + attendanceValue + '"></div></div>';
          }
          return data;
        }
      },
      {
        targets: 4, // course_completion column (0-indexed)
        render: function (data, type, row, meta) {
          if (type === 'display') {
            var completionValue = parseFloat(data);
            if (isNaN(completionValue)) {
              return data;
            }
            var chartId = 'completion-chart-' + meta.row;
            return '<div class="d-flex justify-content-center"><div id="' + chartId + '" class="chart-container" data-value="' + completionValue + '"></div></div>';
          }
          return data;
        }
      }
    ],
    order: [[0, 'asc']],
    pageLength: 25,
    drawCallback: function() {
      renderCharts();
    }
  };
  
  // Initialize tables based on active tab
  if (is_new == 'gradebook') {
    dataTable1 = $(dt_ajax_table1).DataTable(config1);
  } else {
    dataTable2 = $(dt_ajax_table2).DataTable(config2);
  }

  // Handle tab switching
  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table");
    
    if (dataTable1 !== null) {
      dataTable1.destroy();
      dataTable1 = null;
    }
    if (dataTable2 !== null) {
      dataTable2.destroy();
      dataTable2 = null;
    }
    
    if (table == 1) {
      dataTable1 = $(dt_ajax_table1).DataTable(config1);
    } else if (table == 2) {
      dataTable2 = $(dt_ajax_table2).DataTable(config2);
    }
  });
  
  // Handle search button click
  $(document).on('click', '#search', function () {
    $('#dataTableCard').show();
  
    var activeTab = $('.nav-link.active').attr('aria-controls');
  
    if (activeTab === 'nav-attendance-attendance') {
      if (dataTable2 !== null) {
        dataTable2.destroy();
      }
      dataTable2 = $(dt_ajax_table2).DataTable(config2);
    } else if (activeTab === 'nav-gradebook-attendance') {
      if (dataTable1 !== null) {
        dataTable1.destroy();
      }
      dataTable1 = $(dt_ajax_table1).DataTable(config1);
    }
  });

  // Toggle search button based on selections
  $(document).ready(function () {
    function toggleSearchButton() {
      const termSelected = $('#term_id').val() !== '';
      const courseSelected = $('#course_id').val() !== '';
      const sectionSelected = $('#section_id').val() !== '';
  
      if (termSelected && courseSelected && sectionSelected) {
        $('#search').prop('disabled', false);
      } else {
        $('#search').prop('disabled', true);
      }
    }
  
    toggleSearchButton();
  
    $('#term_id, #course_id, #section_id').on('change', function () {
      toggleSearchButton();
    });
  });
  
  // Handle export button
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
    var activeTab = $('.nav-tabs .nav-link.active').data('table');
    $form.append($('<input>', { type: 'hidden', name: 'attendance_type', value: activeTab }));
    $('body').append($form);
    $form.submit();
    $form.remove();
  });
  
  // Remove small class from datatable controls
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);
});