'use strict';

window.onload = (function () {
  var dt_basic_table = $('.datatables-basic'),
    dt_basic;


     // Radial bar chart functions
    let cardColor, headingColor, legendColor, labelColor;
    if (isDarkStyle) {
      cardColor = config.colors_dark.cardColor;
      labelColor = config.colors_dark.textMuted;
      legendColor = config.colors_dark.bodyColor;
      headingColor = config.colors_dark.headingColor;
    } else {
      cardColor = config.colors.cardColor;
      labelColor = config.colors.textMuted;
      legendColor = config.colors.bodyColor;
      headingColor = config.colors.headingColor;
    }
    // Progress Chart
    
  // DataTable with buttons
  // --------------------------------------------------------------------

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      order: [[1, 'desc']],
      dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      searching:false,
      bLengthChange:false,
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
                        //result = result + item.lastChild.firstChild.textContent;
                        result = result + item.querySelector('.emp_name').textContent;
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
                        //result = result + item.lastChild.firstChild.textContent;
                        result = result + item.querySelector('.emp_name').textContent;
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
                        //result = result + item.lastChild.firstChild.textContent;
                        result = result + item.querySelector('.emp_name').textContent;
                      } else if (item.classList !== undefined && item.classList.contains('chart-progress')) {
                        // Extract the percentage value from data-series attribute
                        result = result + item.getAttribute('data-series') + '%';
                      } else if (item.innerText === undefined) {
                        result = result + item.textContent;
                      } else result = result + item.innerText;
                    });
                    return result;
                  }
                }
              },
              customize: function(doc) {
                // Center align the "Total Classes Attended" column (index 2)
                doc.content[1].table.body.forEach(function(row) {
                    // Apply 'center' alignment to the third column (index 2)
                    if (row[2]) {
                        row[2].alignment = 'center';
                    }
                });
                
                // Also center the header for consistency
                doc.content[1].table.headerRows = 1;
                doc.content[1].table.body[0][2].alignment = 'center';
                
                // Center the entire table on the page
                doc.content[1].alignment = 'center';
            
                // Set margins to center the content
                doc.pageMargins = [40, 60, 40, 60]; // [left, top, right, bottom]
                
                // Optionally, you can set the width of the table to be a percentage of the page width
                doc.content[1].table.widths = ['*', '*', '*', '*']; // Adjust based on your columns
              }
            },
          ]
        },
      ],      

      fnDrawCallback: function (settings) {
        applyDTChartStyles();
      }
    }  
    
    
    );
    //$('div.head-label').html('<h5 class="card-title mb-0">View your score</h5>');
  }

  //chartProgressList();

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
      term_id: {
        required: true,
      },
      course_id: {
        required: true,
      },
    },
    messages: {
      program_id: {
        required: "Please select a program",
      },
      term_id: {
        required: "Please select a term",
      },
      course_id: {
        required: "Please select a course",
      }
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
  // All progress chart

  function applyDTChartStyles() {
      const chartProgressList = document.querySelectorAll('.chart-progress');
      if (chartProgressList) {
        chartProgressList.forEach(function (chartProgressEl) {
          const color = config.colors[chartProgressEl.dataset.color],
            series = chartProgressEl.dataset.series;
          const progress_variant = chartProgressEl.dataset.progress_variant
            ? chartProgressEl.dataset.progress_variant
            : 'false';
          const optionsBundle = radialBarChart(color, series, progress_variant);
          const chart = new ApexCharts(chartProgressEl, optionsBundle);
          chart.render();
        });
      }
  }
    
  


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
              color: headingColor
            }
          },
          track: {
            background: config.colors_label.secondary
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
});