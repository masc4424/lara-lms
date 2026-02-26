/**
 * DataTables Basic
 */

'use strict';
loadSelect2()

let fv, offCanvasEl;

// datatable (jquery)
window.onload = (function () {
  var dt_basic_table = $('.datatables-basic'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------

  // if (dt_basic_table.length) {
  //   dt_basic = dt_basic_table.DataTable({
  //     order: [[0, 'asc']],
  //     dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
  //     displayLength: 10,
  //     lengthMenu: [10, 25, 50, 75, 100, 200],
  //     language: {
  //       searchPlaceholder: "Search "+title.toLowerCase().replace('today&#039;s', "today's") +" here",
  //     },
  //     searching: false,
  //     buttons: [
  //       {
  //         extend: 'collection',
  //         className: 'btn btn-label-primary dropdown-toggle',
  //         text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
  //         buttons: [
  //           {
  //             extend: 'csv',
  //             text: '<i class="ti ti-file-text me-1" ></i>Csv',
  //             className: 'dropdown-item',
  //             exportOptions: {
  //               columns: columns,
  //               // prevent avatar to be display
  //               format: {
  //                 body: function (inner, coldex, rowdex) {
  //                   if (inner.length <= 0) return inner;
  //                   var el = $.parseHTML(inner);
  //                   var result = '';
  //                   $.each(el, function (index, item) {
  //                     if (item.classList !== undefined && item.classList.contains('user-name')) {
  //                       //result = result + item.lastChild.firstChild.textContent;
  //                       result = result + item.querySelector('.emp_name').textContent;
  //                     } else if (item.innerText === undefined) {
  //                       result = result + item.textContent;
  //                     } else result = result + item.innerText;
  //                   });
  //                   return result;
  //                 }
  //               }
  //             }
  //           },
  //           {
  //             extend: 'excel',
  //             text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
  //             className: 'dropdown-item',
  //             exportOptions: {
  //               columns: columns,
  //               // prevent avatar to be display
  //               format: {
  //                 body: function (inner, coldex, rowdex) {
  //                   if (inner.length <= 0) return inner;
  //                   var el = $.parseHTML(inner);
  //                   var result = '';
  //                   $.each(el, function (index, item) {
  //                     if (item.classList !== undefined && item.classList.contains('user-name')) {
  //                       //result = result + item.lastChild.firstChild.textContent;
  //                       result = result + item.querySelector('.emp_name').textContent;
  //                     } else if (item.innerText === undefined) {
  //                       result = result + item.textContent;
  //                     } else result = result + item.innerText;
  //                   });
  //                   return result;
  //                 }
  //               }
  //             }
  //           },
  //         ]
  //       },
  //     ],
  //   });
  //   $('div.head-label').html('<h5 class="card-title mb-0">'+title+'</h5>');
  // }

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      order: [[0, 'asc']],
      dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      language: {
        searchPlaceholder: "Search " + title.toLowerCase().replace('today&#039;s', "today's") + " here",
      },
      searching: false,
    });
  }


  $(document).ready(function() {
        // This runs when everything (including images) is loaded
        var city_name = $('.first-active-button').data('city-name');
        
        if (city_name) {
          $('.institute-table-city-name').text(city_name + ' (' + center_details_count + ')');
        }
  });

  // Attendance Chart
  const attendanceChartEl = document.querySelector('#attendanceChart');

  if (attendanceChartEl !== null && typeof attendanceChartEl !== 'undefined') {
    const Present = chartData.attendancePercent; // your attendance %
    const Absent = 100 - Number(Present);
    const attendanceChartConfig = {
      chart: {
        height: 120,
        width: 120,
        parentHeightOffset: 0,
        type: 'donut'
      },
      labels: ['Present', 'Absent'],
      series: [Present, Absent],
      colors: [config.colors.success, 'rgba(0,0,0,0.08)'], // light gray for the empty portion
      stroke: { width: 0 },
      dataLabels: {
        enabled: false,
        formatter: function (val, opt) {
          return parseInt(val) + '%';
        }
      },
      legend: { show: false },
      tooltip: { theme: false },
      grid: {
        padding: { top: 15, right: -20, left: -20 }
      },
      states: {
        hover: { filter: { type: 'none' } }
      },
      plotOptions: {
        pie: {
          donut: {
            size: '70%',
            labels: {
              show: true,
              value: {
                fontSize: '1.125rem',
                fontFamily: 'Public Sans',
                color: config.colors.headingColor,
                fontWeight: 500,
                offsetY: -12,
                formatter: function (val) {
                  return parseInt(val) + '%';
                }
              },
              name: {
                offsetY: 18,
                fontFamily: 'Public Sans',
                formatter: () => 'Present'
              },
              total: {
                show: true,
                showAlways: true,
                color: config.colors.success,
                fontSize: '.75rem',
                label: 'Attendance',
                fontFamily: 'Public Sans',
                formatter: () => Present + '%'
              }
            }
          }
        }
      },
      responsive: [
        {
          breakpoint: 1025,
          options: { chart: { height: 140, width: 140 } }
        },
        {
          breakpoint: 769,
          options: { chart: { height: 150 } }
        },
        {
          breakpoint: 426,
          options: { chart: { height: 120 } }
        }
      ]
    };

    const attendanceChart = new ApexCharts(attendanceChartEl, attendanceChartConfig);
    attendanceChart.render();
    loadTooltip();
  }

  // Course Completion Chart
  const courseCompletionChartEl = document.querySelector('#courseCompletionChart');
  
  if (courseCompletionChartEl !== null && typeof courseCompletionChartEl !== 'undefined') {
    const courseCompletionPercent = chartData.courseCompletionPercent;

    const courseCompletionChartConfig = {
      chart: {
        width: 150,
        height: 200,
        sparkline: {
          enabled: true
        },
        parentHeightOffset: 0,
        type: 'radialBar'
      },
      colors: [config.colors.warning],
      series: [courseCompletionPercent],
      plotOptions: {
        radialBar: {
          offsetY: 0,
          startAngle: -90,
          endAngle: 90,
          hollow: {
            size: '58%'
          },
          track: {
            strokeWidth: '30%',
            background: config.colors.borderColor
          },
          dataLabels: {
            name: {
              show: false
            },
            value: {
              fontSize: '24px',
              color: config.colors.headingColor,
              fontWeight: 500,
              offsetY: -5
            }
          }
        }
      },
      grid: {
        show: false,
        padding: {
          bottom: 5
        }
      },
      stroke: {
        lineCap: 'round'
      },
      labels: ['Progress'],
      responsive: [
        {
          breakpoint: 1442,
          options: {
            chart: {
              height: 160
            },
            plotOptions: {
              radialBar: {
                dataLabels: {
                  value: {
                    fontSize: '24px'
                  }
                },
                hollow: {
                  size: '60%'
                }
              }
            }
          }
        },
        {
          breakpoint: 1025,
          options: {
            chart: {
              height: 180
            },
            plotOptions: {
              radialBar: {
                hollow: {
                  size: '65%'
                },
                dataLabels: {
                  value: {
                    fontSize: '24px'
                  }
                }
              }
            }
          }
        },
        {
          breakpoint: 769,
          options: {
            chart: {
              height: 160
            },
            plotOptions: {
              radialBar: {
                hollow: {
                  size: '55%'
                }
              }
            }
          }
        },
        {
          breakpoint: 426,
          options: {
            chart: {
              height: 200
            },
            plotOptions: {
              radialBar: {
                hollow: {
                  size: '65%'
                }
              }
            },
            dataLabels: {
              value: {
                offsetY: 0
              }
            }
          }
        },
        {
          breakpoint: 376,
          options: {
            chart: {
              height: 145
            },
            plotOptions: {
              radialBar: {
                hollow: {
                  size: '60%'
                }
              }
            }
          }
        }
      ]
    };
    
    const courseCompletionChart = new ApexCharts(courseCompletionChartEl, courseCompletionChartConfig);
    courseCompletionChart.render();
  }

  // Certificate Issued Chart
  const certificateIssuedEl = document.querySelector('#certificateIssuedChart');

  if (certificateIssuedEl !== null && typeof certificateIssuedEl !== 'undefined') {
    const certificateIssuedConfig = {
      chart: {
        height: 90,
        width: 120,
        type: 'line',
        parentHeightOffset: 0,
        toolbar: {
          show: false
        }
      },
      grid: {
        borderColor: config.colors.borderColor,
        strokeDashArray: 6,
        xaxis: {
          lines: {
            show: true
          }
        },
        yaxis: {
          lines: {
            show: false
          }
        },
        padding: {
          top: -18,
          left: -4,
          right: 7,
          bottom: -10
        }
      },
      colors: [config.colors.info],
      stroke: {
        width: 2
      },
      series: [
        {
          data: [0, 25, 10, 40, 25, 55]
        }
      ],
      tooltip: {
        enabled: false
      },
      xaxis: {
        labels: {
          show: false
        },
        axisTicks: {
          show: false
        },
        axisBorder: {
          show: false
        }
      },
      yaxis: {
        labels: {
          show: false
        }
      },
      markers: {
        size: 3.5,
        fillColor: config.colors.info,
        strokeColors: 'transparent',
        strokeWidth: 3.2,
        discrete: [
          {
            seriesIndex: 0,
            dataPointIndex: 5,
            fillColor: '#fff',
            strokeColor: config.colors.info,
            size: 5,
            shape: 'circle'
          }
        ],
        hover: {
          size: 5.5
        }
      },
      responsive: [
        {
          breakpoint: 1442,
          options: {
            chart: {
              height: 90,
              width: 110
            }
          }
        },
        {
          breakpoint: 1025,
          options: {
            chart: {
              height: 86,
              width: 100
            }
          }
        },
        {
          breakpoint: 769,
          options: {
            chart: {
              height: 90,
              width: 100
            }
          }
        }
      ]
    };

    const certificateIssuedChart = new ApexCharts(certificateIssuedEl, certificateIssuedConfig);
    certificateIssuedChart.render();
  }

  // Term Selector Handler
  // --------------------------------------------------------------------
  $('.term-selector').on('click', function(e) {
      e.preventDefault();
      
      const termId = $(this).data('term-id');
      
      // Get current URL and update term_id parameter
      const currentUrl = new URL(window.location.href);
      currentUrl.searchParams.set('term_id', termId);
      
      // Redirect to updated URL
      window.location.href = currentUrl.toString();
  });

  $(document).ready(function() {
      const currentUrl = new URL(window.location.href);
      const urlTermId = currentUrl.searchParams.get('term_id');
      
      // If URL doesn't have term_id but we have an active term, add it and reload
      if (!urlTermId) {
          const activeTermId = $('.term-selector.active').data('term-id');
          
          if (activeTermId) {
              currentUrl.searchParams.set('term_id', activeTermId);
              // Reload the page with the new URL
              window.location.href = currentUrl.toString();
          }
      }
  });
});