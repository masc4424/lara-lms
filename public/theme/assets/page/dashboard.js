'use strict';
  window.onload = (function () {
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: ajaxFirstLoginAlert,
      type:"get",
      dataType : "json",
      success: function (data) {
        if(data.success) {
          $('.modal[data-id="firstLoginModal"] .modal-body').html(data.html);
          $('.modal[data-id="firstLoginModal"]').modal('show');
        }
      }
    });
    var dt_multilingual_table = $('.datatables-ajax');
    // Multilingual DataTable
    // --------------------------------------------------------------------
    if (dt_multilingual_table.length) {
      var table_language = dt_multilingual_table.DataTable({
        order: [[ 1, 'desc' ]],
        language: {
          searchPlaceholder: "Search announcement here"
        }
      });
    }
    // Filter form control to default size
    // ? setTimeout used for multilingual table initialization
    setTimeout(() => {
      $('.dataTables_filter .form-control').removeClass('form-control-sm');
      $('.dataTables_length .form-select').removeClass('form-select-sm');
    }, 300);
  });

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
    // Color constant
    const chartColors = {
      column: {
        series1: '#826af9',
        series2: '#d2b0ff',
        bg: '#f8d3ff'
      },
      donut: {
        series1: '#fee802',
        series2: '#3fd0bd',
        series3: '#826bf8',
        series4: '#2b9bf4'
      },
      area: {
        series1: '#29dac7',
        series2: '#60f2ca',
        series3: '#a5f8cd'
      }
    };
    // Line Chart
    // --------------------------------------------------------------------
    const lineChartEl = document.querySelector('#lineChart');
    setTimeout(function() {
      callStudentEngagement(true);
    }, 500); 
    $('#bs-rangepicker-basic').on('apply.daterangepicker', function(ev, picker) {
      callStudentEngagement(false);   
    });

    function callStudentEngagement(init)
    {
      var startDate = moment($('#bs-rangepicker-basic').data('daterangepicker').startDate).format('YYYY-MM-DD');
      var endDate = moment($('#bs-rangepicker-basic').data('daterangepicker').endDate).format('YYYY-MM-DD');
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxStudentEngagement,
        type:"get",
        data:{start_date:startDate,end_date:endDate},
        dataType : "json",
        success: function (response) {
          loadLineChart(response,init);
        },
        error: function (error) {
          console.log(error);
        }
      });
    }
    function loadLineChart(chartData,init)
    {
      var lineChartConfig = {
        chart: {
          height: 400,
          type: 'line',
          parentHeightOffset: 0,
          zoom: {
            enabled: false
          },
          toolbar: {
            show: false
          }
        },
        series: [
          {
            data: chartData.lineChart.series
          }
        ],
        markers: {
          strokeWidth: 7,
          strokeOpacity: 1,
          strokeColors: [cardColor],
          colors: [config.colors.warning]
        },
        dataLabels: {
          enabled: false
        },
        stroke: {
          curve: 'straight'
        },
        colors: [config.colors.warning],
        grid: {
          borderColor: borderColor,
          xaxis: {
            lines: {
              show: true
            }
          },
          padding: {
            top: -20
          }
        },
        tooltip: {
          custom: function ({ series, seriesIndex, dataPointIndex, w }) {
            return '<div class="px-3 py-2">' + '<span>' + series[seriesIndex][dataPointIndex] + '%</span>' + '</div>';
          }
        },
        xaxis: {
          categories: chartData.lineChart.categories,
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false
          },
          labels: {
            style: {
              colors: labelColor,
              fontSize: '13px'
            }
          }
        },
        yaxis: {
          labels: {
            style: {
              colors: labelColor,
              fontSize: '13px'
            }
          }
        }
      };
      if (typeof lineChartEl !== undefined && lineChartEl !== null) {
        if (window.myChart)
          window.myChart.destroy();

        window.myChart = new ApexCharts(lineChartEl, lineChartConfig);
        window.myChart.render();
      }
    }
  })

  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id');
    var status = $(this).attr('inverse-status');
    var ajaxUpdateStatusUrl = $(this).data('action');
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
            //alert(status);
          } else { 
            toastr.success(response.success);
            // loadDT(dt_ajax_table, config);
            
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
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  });