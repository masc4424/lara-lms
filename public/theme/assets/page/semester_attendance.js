'use strict';

window.onload = (function () {
    var dt_ajax_table = '.datatables-ajax',
        ajaxUrl = $('.card-datatable').data('ajax-url');

    // let cardColor, headingColor, legendColor, labelColor;
    // if (isDarkStyle) {
    //   cardColor = config.colors_dark.cardColor;
    //   labelColor = config.colors_dark.textMuted;
    //   legendColor = config.colors_dark.bodyColor;
    //   headingColor = config.colors_dark.headingColor;
    // } else {
    //   cardColor = config.colors.cardColor;
    //   labelColor = config.colors.textMuted;
    //   legendColor = config.colors.bodyColor;
    //   headingColor = config.colors.headingColor;
    // }

    if ($(dt_ajax_table).length) {
        var config = {
            ajax: {
                url: ajaxUrl,
                type: "GET"
            },
            columns: [
                { data: 'full_name', name: 'full_name' },
                { data: 'course_name', name: 'course_name' },
                { data: 'classes_attended', name: 'classes_attended' },
                { data: 'attendance', name: 'attendance' },
            ],
            columnDefs: [
              {
                targets: 1,
                render: function ( data, type, row ) {
                  if(data) {
                    var course_array = data.split(',');
                    var actionUrl = semesterAttendanceCourseUrl
                    .replace(':user_id', row.id)
                    .replace(':term_id', row.term_id);

                    if (course_array.length > 1) {
                      return course_array[0] +
                        ' <a href="javascript:void(0);" class="side_modal_open" ' +
                        'data-action="' + actionUrl + '" ' +
                        'data-bs-html="true" data-bs-original-title="COURSE">' +
                        ' +' + (course_array.length - 1) + ' more</a>';
                    } else {
                      return data;
                    }
                  } else {
                    return data;
                  }
                }
              },
            ],
            order: [],
        };
        loadDT(dt_ajax_table, config);
        // $(dt_ajax_table).on('draw.dt', function () {
        //   applyDTChartStyles();
        // });
    }

    loadSelect2();
    
    // function applyDTChartStyles() {
    //   const chartProgressList = document.querySelectorAll('.chart-progress');
    //   if (chartProgressList) {
    //     chartProgressList.forEach(function (chartProgressEl) {
    //       const color = config.colors[chartProgressEl.dataset.color],
    //         series = chartProgressEl.dataset.series;
    //       const progress_variant = chartProgressEl.dataset.progress_variant
    //         ? chartProgressEl.dataset.progress_variant
    //         : 'false';
    //       const optionsBundle = radialBarChart(color, series, progress_variant);
    //       const chart = new ApexCharts(chartProgressEl, optionsBundle);
    //       chart.render();
    //     });
    //   }
    // }

    // function radialBarChart(color, value, show) {
    //   const radialBarChartOpt = {
    //     chart: {
    //       height: show == 'true' ? 48 : 53,
    //       width: show == 'true' ? 48 : 43,
    //       type: 'radialBar'
    //     },
    //     plotOptions: {
    //       radialBar: {
    //         hollow: {
    //           size: show == 'true' ? '45%' : '33%'
    //         },
    //         dataLabels: {
    //           show: show == 'true' ? true : false,
    //           value: {
    //             offsetY: -10,
    //             fontSize: '12px',
    //             fontWeight: 500,
    //             fontFamily: 'Public Sans',
    //             color: headingColor
    //           }
    //         },
    //         track: {
    //           background: config.colors_label.secondary
    //         }
    //       }
    //     },
    //     stroke: {
    //       lineCap: 'round'
    //     },
    //     colors: [color],
    //     grid: {
    //       padding: {
    //         top: show == 'true' ? -12 : -15,
    //         bottom: show == 'true' ? -17 : -15,
    //         left: show == 'true' ? -17 : -5,
    //         right: -15
    //       }
    //     },
    //     series: [value],
    //     labels: show == 'true' ? [''] : ['Progress']
    //   };
    //   return radialBarChartOpt;
    // }

    $(document).on('click', '.side_modal_open', function() {
      var ajaxFormUrl = $(this).data('action');
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: ajaxFormUrl,
        dataType : "json",
        beforeSend:function(){         
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
        },
        success:function(data){
          if(data.error) {
            toastr.error(data.error);
            $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
          } else {
            $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
            $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });   
    });

    $(document).on('click', '.form-export', function() {
      var title = $(this).data('title'),
          ajaxFormUrl = $(this).data('action');
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: ajaxFormUrl,
        dataType : "json",
        beforeSend:function(){ 
          $('.modal[data-id="exportModal"] .modal-title').html(title);
          $('.modal[data-id="exportModal"] .modal-footer button[type="submit"]').prop('disabled',true);
          $('.modal[data-id="exportModal"] .modal-body').html(modal_ajax_loader);
          $('.modal[data-id="exportModal"]').modal('show');
        },
        success:function(data){
          if(data.error) {
            toastr.error(data.error);
            $('.modal[data-id="exportModal"]').modal('hide');
          } else {
            //$('.modal[data-id="exportModal"] form').attr('id','stfFrm');
            $('.modal[data-id="exportModal"] form').attr('action',data.action);
            $('.modal[data-id="exportModal"] .modal-footer button[type="submit"]').prop('disabled',false);
            $('.modal[data-id="exportModal"] .modal-body').html(data.html);
            $('.modal[data-id="exportModal"]').modal('show');
            $('#accordionTwo').find('.form-select, .form-control').each(function() {
              $('#export_'+$(this).attr('id')).val($(this).val());
            })
          }
  
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });   
    });

    $(document).on('click', '#search', function() {
      config.data = {
        term_id : $('#term_id').val(),
        university_program_id : $('#university_program_id').val(),
        program_id : $('#program_id').val(),
        datatable:true
      };
      loadDT(dt_ajax_table, config);
    });
});