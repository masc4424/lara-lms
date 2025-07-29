// question_analysis_chart.js

$(function () {
  // Plugin to display multiline text in the center of the doughnut chart
  const centerTextPlugin = {
    id: 'centerText',
    beforeDraw: function (chart) {
      const { width, height, ctx } = chart;
      ctx.save();

      // These values will be updated by AJAX data
      const text1 = chart.config.options.centerText.count;
      const text2 = 'students';

      const fontSize1 = (height / 10).toFixed(2);  // Bigger font for number
      const fontSize2 = (height / 10).toFixed(2);  // Smaller font for label

      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';

      // Draw first line
      ctx.font = `${fontSize1}px sans-serif`;
      ctx.fillStyle = '#333';
      ctx.fillText(text1, width / 2, height / 2 - 10);

      // Draw second line
      ctx.font = `${fontSize2}px sans-serif`;
      ctx.fillStyle = '#666';
      ctx.fillText(text2, width / 2, height / 2 + 20);

      ctx.restore();
    }
  };

  // Initialize chart when accordion is being opened
  $('#headingOne button').on('click', function () {
    // Check if the accordion is currently closed (will be opened)
    if ($(this).hasClass('collapsed')) {
      // Button has 'collapsed' class when accordion is closed
      // So this is the right time to load data - accordion will open
      console.log("Accordion is opening - loading chart data...");
      loadChartData();
    }
  });

  // Alternative approach - listen for the bootstrap event
  $('#collapseOne').on('show.bs.collapse', function () {
    // This event fires when accordion is being opened
    console.log("Accordion show event - loading chart data...");
    loadChartData();
  });

  // Show Q button immediately when the accordion is opened
  $('#collapseThree').on('show.bs.collapse', function () {
    $('#qButton').removeClass('d-none');
  });
  
  // Hide Q button when the accordion is closed
  $('#collapseThree').on('hide.bs.collapse', function () {
    $('#qButton').addClass('d-none');
  });
  
  $('#collapseThree').on('shown.bs.collapse', function () {
    // initializeBarChart();
    console.log('Accordion 3 expanded');
    fetchChartData();
  });
  
  // Add click handler for the Q button with proper event handling
  $(document).on('click', '#qButton', function(e) {
    // Prevent the default behavior
    e.preventDefault();
    // Prevent the click from propagating to the accordion button
    e.stopPropagation();
    console.log('Q button clicked');
    // Add your action here
  });

  // Load chart data via AJAX
  function loadChartData() {
    const assessmentId = $('#firstChart').data('assessment-id');
    console.log("Assessment ID:", assessmentId);
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url: qa_summry_data, // e.g., "/chart-summary-data"
      data: { assessment_id: assessmentId },
      dataType: "json",
      beforeSend: function () {
        console.log("Loading chart data...");
      },
      success: function (response) {
        if (response.success) {
          const chartData = response.data;
          initializeChart(chartData.pass_fail);
          initializeRadialChart(chartData.average_performance);
          console.log("Chart data loaded successfully");
        } else {
          console.error("Failed to load chart data:", response.error);
          toastr.error("Failed to load chart data");
        }
      },
      error: function (xhr, status, error) {
        console.error("AJAX Error:", error);
        toastr.error("Something went wrong! Please try again");
      },
    });
  }

  function initializeChart(passFailData) {
    const ctx = document.getElementById('doughnutChart');
  
    if (window.myDoughnutChart) {
      window.myDoughnutChart.destroy();
    }
  
    if (ctx) {
      const chartHeight = 200;
      $(ctx).attr('height', chartHeight);
      $(ctx).attr('width', $(ctx).parent().width());
    }
  
    const pass = passFailData.pass;
    const fail = passFailData.fail;
    const totalStudents = passFailData.total_students;
    const passCount = passFailData.pass_count;
    const failCount = passFailData.fail_count;
  
    const data = {
      labels: ['Pass', 'Fail'],
      datasets: [
        {
          data: [pass, fail],
          backgroundColor: [
            'rgb(40, 208, 148)', // Pass
            'rgb(253, 172, 52)'  // Fail
          ],
          borderWidth: 0,
          cutout: '75%'
        }
      ]
    };
  
    const config = {
      type: 'doughnut',
      data: data,
      options: {
        responsive: false,
        maintainAspectRatio: false,
        centerText: {
          count: totalStudents
        },
        plugins: {
          legend: {
            display: false
          },
          tooltip: {
            callbacks: {
              label: function (context) {
                const index = context.dataIndex;
                const label = context.label;
                const percentage = context.raw;
                const count = index === 0 ? passCount : failCount;
                return `${label}: ${percentage}% (${count} students)`;
              }
            }
          }
        },
        animation: {
          animateScale: true,
          animateRotate: true,
          duration: 1000
        }
      },
      plugins: [centerTextPlugin]
    };
  
    window.myDoughnutChart = new Chart(ctx, config);
  
    // Optional: Update custom legend elements if you're rendering outside Chart.js
    $('.ct-series-1 div').text(pass + ' %');
    $('.ct-series-2 div').text(fail + ' %');
  }
  

  function initializeRadialChart(performanceData) {
    const radialContainer = document.getElementById('average-perform');
    radialContainer.innerHTML = '<div id="radialChart"></div>';
  
    const radialChartElement = document.querySelector('#radialChart');
  
    // Use data from AJAX response
    const actual = performanceData.actual;
    const total = performanceData.total;
    const percentage = performanceData.percentage;
  
    const radialChartConfig = {
      chart: {
        height: 500,
        type: 'radialBar',
        sparkline: { enabled: true },
      },
      colors: ['#7367F0'],
      series: [percentage], // Directly use actual as percentage
      plotOptions: {
        radialBar: {
          offsetY: 0,
          startAngle: -90,
          endAngle: 90,
          hollow: {
            size: '65%'
          },
          track: {
            strokeWidth: '65%',
            background: '#e6e6e6'
          },
          dataLabels: {
            name: {
              show: false
            },
            value: {
              fontSize: '50px',
              color: '#333',
              fontWeight: 500,
              offsetY: -5,
              formatter: function () {
                return `${actual} / ${total}`;
              }
            }
          }
        }
      },
      labels: ['Performance'],
      grid: {
        show: false,
        padding: {
          bottom: 5
        }
      },
      stroke: {
        lineCap: 'square'
      },
      responsive: [
        {
          breakpoint: 1442,
          options: {
            chart: { height: 325 },
            plotOptions: {
              radialBar: {
                hollow: { size: '65%' },
                dataLabels: { value: { fontSize: '25px' } }
              }
            }
          }
        },
        {
          breakpoint: 1025,
          options: {
            chart: { height: 400 },
            plotOptions: {
              radialBar: {
                hollow: { size: '65%' },
                dataLabels: { value: { fontSize: '18px' } }
              }
            }
          }
        }
      ]
    };
  
    if (radialChartElement) {
      const radialChart = new ApexCharts(radialChartElement, radialChartConfig);
      radialChart.render();
    }
  }  


  function fetchChartData() {
    const button = document.getElementById('chartThree');

    if (!button) {
        console.error('Chart button not found');
        return;
    }

    const assessmentId = button.getAttribute('data-assessment-id');
    const courseId = button.getAttribute('data-course-id');

    if (!assessmentId || !courseId) {
        console.error('Missing assessment or course ID');
        return;
    }

    // Append query parameters to qa_chart_data URL
    const url = `${qa_chart_data}?assessment_id=${assessmentId}&course_id=${courseId}`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            console.log('Chart Data:', data);
            initializeBarChart(data);
        })
        .catch(error => {
            console.error('Error fetching chart data:', error);
        });
  }

  function initializeBarChart(data) {
      const ctx = document.getElementById('barChart').getContext('2d');
    
      // Set larger dimensions for the chart container
      const chartContainer = document.getElementById('barChart').parentElement;
      if (chartContainer) {
          chartContainer.style.height = '400px'; // Increase height
          chartContainer.style.width = '100%';   // Use full width of parent
      }
    
      // Make the canvas itself larger
      const canvas = document.getElementById('barChart');
      canvas.style.height = '500px';
      canvas.style.width = '100%';
    
      const isRtl = false;
      const cardColor = '#fff';
      const headingColor = '#566a7f';
      const legendColor = '#697a8d';
      const borderColor = '#eceef1';
      const labelColorx = '#697a8d';
      const labelColory = '#697a8d';

      if (window.myBarChart) {
          window.myBarChart.destroy();
      }

      window.myBarChart = new Chart(ctx, {
          type: 'bar',
          data: {
              labels: data.labels,
              datasets: [{
                  label: 'Accuracy (%)',
                  data: data.data,
                  backgroundColor: '#4285F4',
                  borderRadius: 5,
                  barPercentage: 0.5,
                  categoryPercentage: 0.3
              }]
          },
          options: {
              responsive: true,
              maintainAspectRatio: false,
              animation: {
                  duration: 500
              },
              plugins: {
                  tooltip: {
                      rtl: isRtl,
                      backgroundColor: cardColor,
                      titleColor: headingColor,
                      bodyColor: legendColor,
                      borderWidth: 1,
                      borderColor: borderColor,
                      callbacks: {
                          label: context => `${context.parsed.y}% accuracy`
                      }
                  },
                  legend: {
                      display: false
                  }
              },
              scales: {
                  x: {
                      grid: {
                          color: borderColor,
                          drawBorder: false
                      },
                      ticks: {
                          color: labelColorx,
                          font: {
                              size: 14,
                              weight: 'bold'
                          }
                      },
                      barPercentage: 0.9,
                      categoryPercentage: 0.3
                  },
                  y: {
                      min: 0,
                      max: 100,
                      grid: {
                          color: borderColor,
                          drawBorder: false
                      },
                      ticks: {
                          stepSize: 25,
                          color: labelColory,
                          font: {
                              size: 14
                          }
                      }
                  }
              }
          }
      });
  }

  $(document).on('click', '.side_modal_open', function () {
    var ajaxFormUrl = $(this).data('action');
    const assessmentId = $(this).data('assessment-id');
    const courseId = $(this).data('course-id');

    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "get",
        url: ajaxFormUrl,
        data: {
            assessment_id: assessmentId,
            course_id: courseId
        },
        dataType: "json",
        beforeSend: function () {
            $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
        },
        success: function (data) {
            if (data.error) {
                toastr.error(data.error);
                $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
            } else {
                $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
                $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
            }
        },
        error: function () {
            toastr.error("Something went wrong! Please try again");
        }
    });
  });
});