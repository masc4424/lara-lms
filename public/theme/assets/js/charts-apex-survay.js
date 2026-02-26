function getDonutChartOptions(labels, series, legendColor, headingColor, chartColors) {
  return {
    chart: {
      height: 390,
      type: 'donut'
    },
    labels: labels,
    series: series,
    colors: [
      chartColors.donut.series1,
      chartColors.donut.series4,
      chartColors.donut.series3,
      chartColors.donut.series2
    ],
    stroke: {
      show: false,
      curve: 'straight'
    },
    dataLabels: {
      enabled: true,
      formatter: function (val) {
        return parseInt(val, 10) + '%';
      }
    },
    legend: {
      show: true,
      position: 'bottom',
      markers: { offsetX: -3 },
      itemMargin: {
        vertical: 3,
        horizontal: 10
      },
      labels: {
        colors: legendColor,
        useSeriesColors: false
      }
    },
    plotOptions: {
      pie: {
        donut: {
          labels: {
            show: true,
            name: {
              fontSize: '2rem',
              fontFamily: 'Public Sans'
            },
            value: {
              fontSize: '1.2rem',
              color: legendColor,
              fontFamily: 'Public Sans',
              formatter: function (val) {
                return parseInt(val, 10) + '%';
              }
            },
            total: {
              show: true,
              fontSize: '1.5rem',
              color: headingColor,
              label: labels[0] || 'Total',
              formatter: function () {
                return series[0] + '%';
              }
            }
          }
        }
      }
    },
    responsive: [
      {
        breakpoint: 992,
        options: {
          chart: { height: 380 },
          legend: {
            position: 'bottom',
            labels: {
              colors: legendColor,
              useSeriesColors: false
            }
          }
        }
      },
      {
        breakpoint: 576,
        options: {
          chart: { height: 320 },
          plotOptions: {
            pie: {
              donut: {
                labels: {
                  show: true,
                  name: { fontSize: '1.5rem' },
                  value: { fontSize: '1rem' },
                  total: { fontSize: '1.5rem' }
                }
              }
            }
          },
          legend: {
            position: 'bottom',
            labels: {
              colors: legendColor,
              useSeriesColors: false
            }
          }
        }
      },
      {
        breakpoint: 420,
        options: {
          chart: { height: 280 },
          legend: { show: false }
        }
      },
      {
        breakpoint: 360,
        options: {
          chart: { height: 250 },
          legend: { show: false }
        }
      }
    ]
  };
}
  

