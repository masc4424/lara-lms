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

  if ($(dt_ajax_table).length > 0) {
    var config = {
      ajax: {
        url: ajaxUrl,
        data: function(d) {
          d.term_id = $('#term_id').val();
          d.department_id = $('#department_id').val();
          d.university_program_id = $('#university_program_id').val();
          d.program_id = $('#program_id').val();
          d.course_id = $('#course_id').val();
          d.datatable = true;
        }
      },
      processing: true,
      serverSide: true,
      language: {
        searchPlaceholder: "Search " + page.toLowerCase() + " here",
      },
      columns: [
        { data: 'section', name: 'section' },
        { data: 'student_count', name: 'student_count' },
        { data: 'classes', name: 'classes' },
        { data: 'faculty', name: 'faculty' },
        { 
          data: 'attendance', 
          name: 'attendance',
          render: function (data, type, row, meta) {
            if (type === 'display') {
              // Extract numeric value (remove % if present)
              var attendanceValue = parseFloat(data);
              if (isNaN(attendanceValue)) {
                return data;
              }
              
              // Create unique ID for this chart
              var chartId = 'attendance-chart-' + meta.row;
              
              // Return container div with center alignment
              return '<div class="d-flex justify-content-center"><div id="' + chartId + '" class="chart-container" data-value="' + attendanceValue + '"></div></div>';
            }
            return data;
          }
        },
        { 
          data: 'completion', 
          name: 'completion',
          render: function (data, type, row, meta) {
            if (type === 'display') {
              // Extract numeric value (remove % if present)
              var completionValue = parseFloat(data);
              if (isNaN(completionValue)) {
                return data;
              }
              
              // Create unique ID for this chart
              var chartId = 'completion-chart-' + meta.row;
              
              // Return container div with center alignment
              return '<div class="d-flex justify-content-center"><div id="' + chartId + '" class="chart-container" data-value="' + completionValue + '"></div></div>';
            }
            return data;
          }
        },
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

  $(document).on('click', '#search', function() {
    $('#dataTableCard').show();

    // Destroy existing datatable if it exists
    if (dataTable) {
      dataTable.destroy();
    }

    // Initialize or reload datatable
    dataTable = $(dt_ajax_table).DataTable(config);
  });

  $(document).ready(function () {
    function toggleSearchButton() {
      const termSelected = $('#term_id').val() !== '';
      const departmentSelected = $('#department_id').val() !== '';
      const universityProgramSelected = $('#university_program_id').val() !== '';
      const programSelected = $('#program_id').val() !== '';
      const courseSelected = $('#course_id').val() !== '';
  
      if (termSelected && departmentSelected && courseSelected && universityProgramSelected && programSelected) {
        $('#search').prop('disabled', false);
      } else {
        $('#search').prop('disabled', true);
      }
    }
  
    toggleSearchButton();
  
    $('#term_id, #department_id, #university_program_id, #program_id, #course_id').on('change', function () {
      toggleSearchButton();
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

  $('#validation-form').validate({
    rules: {
      term_id: {
        required: true,
      },
      department_id: {
        required: true,
      },
    },
    messages: {
      term_id: {
        required: "Please select a term",
      },
      department_id: {
        required: "Please select a department",
      },
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

  if ($('#term_id').val()) {
    $('#term_id').change();
  }
  
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

});