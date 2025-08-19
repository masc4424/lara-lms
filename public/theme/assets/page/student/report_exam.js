'use strict';

//Datatable
window.onload = (function () {
  var dt_ajax_table = '.datatables';
  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    if($(e.target).data("bs-target")=='#navs-top-profile') {
      $(dt_ajax_table).dataTable({
        paging        : false,
        searching     : false, 
        lengthChange  : false,
        bInfo         : false,    
        order         : [],
        language      : {
                          searchPlaceholder: "Search student here",
                        },
        columns       : [
                        {width: '10%'},
                        {width: '80%'},
                        {width: '10%'},
                      ],
        bDestroy      : true,
      });
    }
  });
  loadSelect2();

  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      window.location.href = $(form).attr('action')+'?'+data;
    }
  });
  $('#validation-form').validate({
    rules: {
     /* program_id: {
        required: true,
      },
      course_id: {
        required: true,
      },
      term_id: {
        required: true,
      },*/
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

  // Donut Chart
  // --------------------------------------------------------------------
  // Color constant
  let headingColor = config.colors.headingColor;
  let legendColor = config.colors.bodyColor;
  var borderColor = config.colors.borderColor;
  const chartColors = {
    donut: {
      series1: '#28c76f',
      series2: '#d34c4d',
      series3: '#e68f3c'
    },
  };
  const donutChartEl = document.querySelector('#analysisChart'),
  donutChartConfig = {
    chart: {
      height: 390,
      type: 'donut'
    },
    labels: chartData.analysisChart.labels,
    series: chartData.analysisChart.series,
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
                return chartData.analysisChart.correctValue+'%';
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
    series: chartData.accuracyChart.series,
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
    series: chartData.percentileChart.series,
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


$('#exam_summary').on('click', function () {
  var pdf_header_title = 'Exam Summary';
  var pdf_header_title_wrapper = '<div class="text-center pdf-header"><h4 class="card-title mb-0">'+ pdf_header_title +'</h4><hr /></div>';

  var old_html = $("#navs-top-home").html();
  var new_html = pdf_header_title_wrapper + old_html;


  // Add custom CSS for the PDF page
  var custom_css = '<style>';
  custom_css += '#hidden-print-div #exam_summary {display: none !important;}'; // Add your custom styles here
  custom_css += '</style>';

  // Include the custom CSS in the new HTML content
  new_html = custom_css + new_html;


  $("#hidden-print-div").html(new_html);
  $("#hidden-print-div").print();
});