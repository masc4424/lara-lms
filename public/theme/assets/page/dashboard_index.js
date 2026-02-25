'use strict';

// Retrieve data from the window object
const page = window.pageData.page;
const ajaxUrl = window.pageData.ajaxUrl;
const ajaxUpdateStatusUrl = window.pageData.ajaxUpdateStatusUrl;
const ajaxStudentEngagement = window.pageData.ajaxStudentEngagement;
const csrfToken = window.pageData.csrfToken;
const getFirstLoginAlertUrl = window.pageData.getFirstLoginAlertUrl;

// Initialize DataTables
$(function () {
  // First Login Alert Modal AJAX call
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': csrfToken
    },
    url: getFirstLoginAlertUrl,
    type: "get",
    dataType: "json",
    success: function (data) {
      if (data.success) {
        $('.modal[data-id="firstLoginModal"] .modal-body').html(data.html);
        $('.modal[data-id="firstLoginModal"]').modal('show');
      }
    }
  });

  // Multilingual DataTable
  const dt_multilingual_table = $('.datatables-ajax');
  if (dt_multilingual_table.length) {
    const table_language = dt_multilingual_table.DataTable({
      order: [[1, 'desc']],
      language: {
        searchPlaceholder: "Search announcement here"
      }
    });
  }

  // Adjust DataTables input sizes
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);
});

// Date range picker and student engagement chart
$(function () {
  loadDateRangePicker();
  let cardColor, headingColor, labelColor, borderColor, legendColor;
  
  if (isDarkStyle) {
    cardColor = config.colors_dark.cardColor;
    headingColor = config.colors_dark.headingColor;
    labelColor = config.colors_dark.textMuted;
    legendColor = config.colors_dark.bodyColor;
    borderColor = config.colors_dark.borderColor;
  } else {
    cardColor = config.colors.cardColor;
    headingColor = config.colors.headingColor;
    labelColor = config.colors.textMuted;
    legendColor = config.colors.bodyColor;
    borderColor = config.colors.borderColor;
  }

  const chartColors = {
    column: { series1: '#826af9', series2: '#d2b0ff', bg: '#f8d3ff' },
    donut: { series1: '#fee802', series2: '#3fd0bd', series3: '#826bf8', series4: '#2b9bf4' },
    area: { series1: '#29dac7', series2: '#60f2ca', series3: '#a5f8cd' }
  };

  // Load line chart after a delay
  setTimeout(function () {
    callStudentEngagement(true);
  }, 500);

  $('#bs-rangepicker-basic').on('apply.daterangepicker', function (ev, picker) {
    callStudentEngagement(false);
  });

  function callStudentEngagement(init) {
    const startDate = moment($('#bs-rangepicker-basic').data('daterangepicker').startDate).format('YYYY-MM-DD');
    const endDate = moment($('#bs-rangepicker-basic').data('daterangepicker').endDate).format('YYYY-MM-DD');
    
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': csrfToken
      },
      url: ajaxStudentEngagement,
      type: "get",
      data: { start_date: startDate, end_date: endDate },
      dataType: "json",
      success: function (response) {
        loadLineChart(response, init);
      },
      error: function (error) {
        console.error(error);
      }
    });
  }

  function loadLineChart(chartData, init) {
    const lineChartEl = document.querySelector('#lineChart');
    const lineChartConfig = {
      chart: { height: 400, type: 'line', zoom: { enabled: false }, toolbar: { show: false } },
      series: [{ data: chartData.lineChart.series }],
      markers: { strokeWidth: 7, strokeColors: [cardColor], colors: [config.colors.warning] },
      stroke: { curve: 'straight' },
      colors: [config.colors.warning],
      grid: { borderColor: borderColor, xaxis: { lines: { show: true } }, padding: { top: -20 } },
      xaxis: { categories: chartData.lineChart.categories, labels: { style: { colors: labelColor, fontSize: '13px' } } },
      yaxis: { labels: { style: { colors: labelColor, fontSize: '13px' } } }
    };

    if (lineChartEl && typeof ApexCharts !== 'undefined') {
      if (window.myChart) window.myChart.destroy();
      window.myChart = new ApexCharts(lineChartEl, lineChartConfig);
      window.myChart.render();
    }
  }
});

$(document).on('click', '.change-status', function () {
  const id = $(this).data('id');
  const status = $(this).attr('inverse-status');
  const updateStatusUrl = $(this).data('action');
  
  if (id && status) {
    $.ajax({
      headers: { 'X-CSRF-TOKEN': csrfToken },
      type: "post",
      url: updateStatusUrl,
      dataType: "json",
      data: { id: id, status: status },
      success: function (response) {
        if (response.error) {
          toastr.error(response.error);
        } else {
          toastr.success(response.success);
          var status_button = '#status_' + id;
          var status_dd_button = '.status_dd_' + id;
          if(status == 'y')
          {
            $(status_button).removeClass();
            $(status_button).addClass('badge  bg-label-success');
            $(status_button).text("Active");             
            $(status_dd_button).text('Inactive');

           // $(status_dd_button).data('inverse-status').text('n');
            $(status_dd_button).attr('inverse-status','n');

          }
          else if(status == 'n')
          {
            $(status_button).removeClass();
            $(status_button).addClass('badge bg-label-danger');
            $(status_button).text("Inactive");
            $(status_dd_button).text('Active');

            $(status_dd_button).attr('inverse-status','y');
          }
        }
      },
      error: function () {
        toastr.error("Something went wrong! Please try again");
      }
    });
  }
});

function updateStatusBadge(id, status) {
  const statusButton = '#status_' + id;
  const statusDropdownButton = '.status_dd_' + id;
  
  if (status === 'y') {
    $(statusButton).removeClass().addClass('badge bg-label-success').text("Active");
    $(statusDropdownButton).text('Inactive').attr('inverse-status', 'n');
  } else if (status === 'n') {
    $(statusButton).removeClass().addClass('badge bg-label-danger').text("Inactive");
    $(statusDropdownButton).text('Active').attr('inverse-status', 'y');
  }
}
