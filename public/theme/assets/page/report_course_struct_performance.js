'use strict';

window.onload = (function () {
  var dt_basic_table = $('.datatables-basic'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      order: [[1, 'desc']],
      language: {
        searchPlaceholder: "Search here", 
      },
      searching: false,
      dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      buttons: [
        {
          extend: 'collection',
          className: 'btn btn-label-primary dropdown-toggle',
          text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
          buttons: [
            {
              extend: 'csv',
              text: '<i class="ti ti-file-text me-1" ></i>Csv',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('user-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            },
            {
              extend: 'excel',
              text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('user-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              }
            },
            {
              extend: 'pdf',
              text: '<i class="ti ti-file-description me-1"></i>Pdf',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display
                format: {
                  body: function (inner, coldex, rowdex) {
                    if (inner.length <= 0) return inner;
                    var el = $.parseHTML(inner);
                    var result = '';
                    $.each(el, function (index, item) {
                      if (item.classList !== undefined && item.classList.contains('user-name')) {
                        result = result + item.lastChild.firstChild.textContent;
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              },
              customize: function (doc) {
                if (!doc || !doc.content || !doc.content[1] || !doc.content[1].table) {
                  console.error('PDF export structure is unexpected');
                  return;
                }
            
                doc.pageOrientation = 'landscape';
                doc.pageSize = 'A4';
                doc.defaultStyle.fontSize = 9;
                
                doc.styles.tableHeader.fontSize = 10;
                doc.styles.tableHeader.alignment = 'center';
            
                var columnCount = doc.content[1].table.body[0].length;
                doc.content[1].table.widths = Array(columnCount).fill('*');
            
                doc.content[1].table.body.forEach(function (row) {
                  row.forEach(function (cell) {
                    cell.alignment = 'center';
                  });
                });
            
                doc.content[1].margin = [0, 20, 0, 20];
                doc.content[1].alignment = 'center';
            
                doc.content[1].layout = 'lightHorizontalLines';
            
                console.log('PDF Export Customization Applied');
              }
            },
          ]
        },
      ],
    });
    $('div.head-label').html('<h5 class="card-title mb-0">View your score</h5>');
  }

  // Delete Record
  $('.datatables-basic tbody').on('click', '.delete-record', function () {
    dt_basic.row($(this).parents('tr')).remove().draw();
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);

  loadSelect2();

  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      window.location.href = $(form).attr('action')+'?'+data;
    }
  });
  $('#validation-form').validate({
    rules: {
      program_id: {
        required: true,
      },
      course_id: {
        required: true,
      },
      term_id: {
        required: true,
      },
      exam_id: {
        required: true,
      },
    },
    messages: {
      program_id: {
        required: "Please select a program",
      },
      course_id: {
        required: "Please select a course",
      },
      term_id: {
        required: "Please select a term",
      },
      exam_id: {
        required: "Please select a exam",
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

  if($('#program_id').val()) {
    $('#program_id').change()
  } else if($('#term_id').val()) {
    $('#term_id').change()
  }

  // --------------------------------------------------------------------
  // Color Variables
  const greyLightColor = '#EDF1F4',
    blueColor = '#2B9AFF',
    blueLightColor = '#84D0FF';

  // Color constant
  let cardColor = config.colors.cardColor;
  let headingColor = config.colors.headingColor;
  let labelColor = config.colors.textMuted;
  let legendColor = config.colors.bodyColor;
  var borderColor = config.colors.borderColor;
  const chartColors = {
    donut: {
      series1: '#28c76f',
      series2: '#d34c4d',
      series3: '#e68f3c'
    },
  };

  const chartList = document.querySelectorAll('.chartjs');
  chartList.forEach(function (chartListItem) {
    chartListItem.height = chartListItem.dataset.height;
  });

  // Check if chartData exists and has required properties, if not set defaults
  if (typeof chartData === 'undefined' || !chartData || Object.keys(chartData).length === 0) {
    chartData = {
      lineChart: {
        maxMark: 100,
        xLabels: [],
        highestMarks: [],
        myMarks: []
      },
      analysisChart: {
        labels: ['Correct 0%', 'Incorrect 0%', 'Not Attempted 0%'],
        series: [0, 0, 0],
        correctValue: 0
      },
      accuracyChart: {
        series: [0]
      },
      percentileChart: {
        series: [0]
      }
    };
  }

  const lineAreaChart = document.getElementById('lineAreaChart');
  if (lineAreaChart) {
    const lineAreaChartVar = new Chart(lineAreaChart, {
      type: 'line',
      data: {
        labels: chartData.lineChart.xLabels || [],
        datasets: [
          {
            label: 'My Marks',
            data: chartData.lineChart.myMarks || [],
            tension: 0.4,
            fill: true,
            backgroundColor: 'rgba(43, 154, 255, 0.2)',
            borderColor: blueColor,
            borderWidth: 2,
            pointStyle: 'circle',
            pointRadius: 4,
            pointHoverRadius: 6,
            pointHoverBorderWidth: 2,
            pointBackgroundColor: blueColor,
            pointBorderColor: '#fff',
            pointHoverBackgroundColor: blueColor,
            pointHoverBorderColor: cardColor
          },
          {
            label: 'Highest Marks',
            data: chartData.lineChart.highestMarks || [],
            tension: 0.4,
            fill: true,
            backgroundColor: 'rgba(237, 241, 244, 0.5)',
            borderColor: greyLightColor,
            borderWidth: 2,
            pointStyle: 'circle',
            pointRadius: 4,
            pointHoverRadius: 6,
            pointHoverBorderWidth: 2,
            pointBackgroundColor: greyLightColor,
            pointBorderColor: '#fff',
            pointHoverBackgroundColor: greyLightColor,
            pointHoverBorderColor: cardColor
          },
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'top',
            rtl: isRtl,
            align: 'start',
            labels: {
              usePointStyle: true,
              padding: 35,
              boxWidth: 6,
              boxHeight: 6,
              color: legendColor
            }
          },
          tooltip: {
            // Updated default tooltip UI
            rtl: isRtl,
            backgroundColor: cardColor,
            titleColor: headingColor,
            bodyColor: legendColor,
            borderWidth: 1,
            borderColor: borderColor
          }
        },
        scales: {
          x: {
            grid: {
              color: 'transparent',
              borderColor: borderColor
            },
            ticks: {
              color: labelColor
            }
          },
          y: {
            min: 0,
            max: chartData.lineChart.maxMark || 100,
            grid: {
              color: 'transparent',
              borderColor: borderColor
            },
            ticks: {
              stepSize: 100,
              color: labelColor
            }
          }
        }
      }
    });
  }

  const donutChartEl = document.querySelector('#analysisChart'),
  donutChartConfig = {
    chart: {
      height: 390,
      type: 'donut'
    },
    labels: chartData.analysisChart.labels || ['Correct 0%', 'Incorrect 0%', 'Not Attempted 0%'],
    series: chartData.analysisChart.series || [0, 0, 0],
    colors: [
      chartColors.donut.series1,
      chartColors.donut.series2,
      chartColors.donut.series3,
    ],
    stroke: {
      show: false,
      curve: 'straight'
    },
    dataLabels: {
      enabled: true,
      formatter: function (val, opt) {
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
              label: 'Correct',
              formatter: function (w) {
                return (chartData.analysisChart.correctValue || 0) + '%';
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
          chart: {
            height: 380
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
        breakpoint: 576,
        options: {
          chart: {
            height: 320
          },
          plotOptions: {
            pie: {
              donut: {
                labels: {
                  show: true,
                  name: {
                    fontSize: '1.5rem'
                  },
                  value: {
                    fontSize: '1rem'
                  },
                  total: {
                    fontSize: '1.5rem'
                  }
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
          chart: {
            height: 280
          },
          legend: {
            show: false
          }
        }
      },
      {
        breakpoint: 360,
        options: {
          chart: {
            height: 250
          },
          legend: {
            show: false
          }
        }
      }
    ]
  };
  if (typeof donutChartEl !== undefined && donutChartEl !== null) {
    const donutChart = new ApexCharts(donutChartEl, donutChartConfig);
    donutChart.render();
  }

  // --------------------------------------------------------------------
  const expensesRadialChartEl = document.querySelector('#accuracyChart'),
  expensesRadialChartConfig = {
    chart: {
      height: 280,
      sparkline: {
        enabled: true
      },
      parentHeightOffset: 0,
      type: 'radialBar'
    },
    colors: [config.colors.warning],
    series: chartData.accuracyChart.series || [0],
    plotOptions: {
      radialBar: {
        offsetY: 0,
        startAngle: -90,
        endAngle: 90,
        hollow: {
          size: '65%'
        },
        track: {
          strokeWidth: '45%',
          background: borderColor
        },
        dataLabels: {
          name: {
            show: false
          },
          value: {
            fontSize: '22px',
            color: headingColor,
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
            height: 235
          },
          plotOptions: {
            radialBar: {
              dataLabels: {
                value: {
                  fontSize: '18px'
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
            height: 136
          },
          plotOptions: {
            radialBar: {
              hollow: {
                size: '65%'
              },
              dataLabels: {
                value: {
                  fontSize: '18px'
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
            height: 120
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
            height: 145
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
            height: 105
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
  if (typeof expensesRadialChartEl !== undefined && expensesRadialChartEl !== null) {
    const expensesRadialChart = new ApexCharts(expensesRadialChartEl, expensesRadialChartConfig);
    expensesRadialChart.render();
  }

  const expensesRadialChartE2 = document.querySelector('#percentileChart'),
  expensesRadialChartConfig2 = {
    chart: {
      height: 280,
      sparkline: {
        enabled: true
      },
      parentHeightOffset: 0,
      type: 'radialBar'
    },
    colors: [config.colors.success],
    series: chartData.percentileChart.series || [0],
    plotOptions: {
      radialBar: {
        offsetY: 0,
        startAngle: -90,
        endAngle: 90,
        hollow: {
          size: '65%'
        },
        track: {
          strokeWidth: '45%',
          background: borderColor
        },
        dataLabels: {
          name: {
            show: false
          },
          value: {
            fontSize: '22px',
            color: headingColor,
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
            height: 235
          },
          plotOptions: {
            radialBar: {
              dataLabels: {
                value: {
                  fontSize: '18px'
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
            height: 136
          },
          plotOptions: {
            radialBar: {
              hollow: {
                size: '65%'
              },
              dataLabels: {
                value: {
                  fontSize: '18px'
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
            height: 120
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
            height: 145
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
            height: 105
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
  if (typeof expensesRadialChartE2 !== undefined && expensesRadialChartE2 !== null) {
    const expensesRadialChart2 = new ApexCharts(expensesRadialChartE2, expensesRadialChartConfig2);
    expensesRadialChart2.render();
  }
});

$('#button_course_performance').on('click', function () {
  var pdf_header_title = 'Course Performance';
  var pdf_header_title_wrapper = '<div class="text-center pdf-header"><h4 class="card-title mb-0">'+ pdf_header_title +'</h4><hr /></div>';

   // Assuming you have a canvas with the ID 'myCanvas'
  var canvas = document.getElementById('lineAreaChart');
  
  if (canvas) {
    var canvasImage = canvas.toDataURL('image/png'); // Convert canvas to data URL

    // Include the canvas image in the HTML content
    var canvasImageHtml = '<div class="card mb-3"><div class="card-body pt-2"><img src="' + canvasImage + '" style="width: 100%; height: auto;" /></div></div>';
    

    var old_html = $("#course-performance").html();
    var new_html = pdf_header_title_wrapper + canvasImageHtml + old_html;


    // Add custom CSS for the PDF page
    var custom_css = '<style>';
    custom_css += '#hidden-print-div #canvas-line-area-chart{display: none;}'; // Add your custom styles here
    custom_css += '</style>';

    // Include the custom CSS in the new HTML content
    new_html = custom_css + new_html;


    $("#hidden-print-div").html(new_html);
    $("#hidden-print-div").print();
  } else {
    console.error('Canvas element not found');
  }
});