'use strict';
loadSelect2();

window.onload = (function () {
    var dt_ajax_table = '.datatables-ajax',
        page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    
    var dataTable = null;

    function radialBarChart(color, value, show) {
        return {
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
                        show: show == 'true',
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
                    top: -12,
                    bottom: -15,
                    left: -10,
                    right: -15
                }
            },
            series: [value],
            labels: show == 'true' ? [''] : ['Progress']
        };
    }

    function getPercentageColor(value) {
        if (value >= 75) return '#28c76f';
        if (value >= 50) return '#ff9f43';
        if (value >= 25) return '#ffc107';
        return '#ea5455';
    }

    function renderCharts() {
        setTimeout(function () {
            $('.chart-container').each(function () {
                var $container = $(this);
                if ($container.data('chart-rendered')) return;
                
                var chartId = $container.attr('id');
                var value = parseFloat($container.data('value'));
                
                if (isNaN(value)) return;
                
                var color = getPercentageColor(value);
                var chartOptions = radialBarChart(color, value, 'true');
                
                $container.empty();
                var chart = new ApexCharts(document.querySelector('#' + chartId), chartOptions);
                chart.render();
                
                $container.data('chart-rendered', true);
            });
        }, 100);
    }

    if ($(dt_ajax_table).length) {
        var defaultTermId = $('#term_id option:selected').val() || $('#term_id option:first').val();

        var config = {
            ajax: {
                url: ajaxUrl + "?term_id=" + defaultTermId, 
                type: "GET"
            },
            processing: true,
            serverSide: true,
            searching: false,
            columns: [
                { data: 'institute', name: 'institute' },
                { data: 'section', name: 'section' },
                { data: 'students', name: 'students' },
                {
                    data: 'completion',
                    name: 'completion',
                    render: function (data, type, row, meta) {
                        if (type === 'display') {
                            var completionValue = parseFloat(data);
                            if (isNaN(completionValue)) return data;
                            var chartId = 'completion-chart-' + meta.row;
                            return '<div class="d-flex justify-content-center"><div id="' + chartId + '" class="chart-container" data-value="' + completionValue + '"></div></div>';
                        }
                        return data;
                    }
                },
                {
                    data: 'attendance',
                    name: 'attendance',
                    render: function (data, type, row, meta) {
                        if (type === 'display') {
                            var attendanceValue = parseFloat(data);
                            if (isNaN(attendanceValue)) return data;
                            var chartId = 'attendance-chart-' + meta.row;
                            return '<div class="d-flex justify-content-center"><div id="' + chartId + '" class="chart-container" data-value="' + attendanceValue + '"></div></div>';
                        }
                        return data;
                    }
                },
                { data: 'certificate_issued', name: 'certificate_issued' },
                {
                    data: 'assignment',
                    name: 'assignment',
                    render: function (data, type, row, meta) {
                        if (type === 'display') {
                            var assignmentValue = parseFloat(data);
                            if (isNaN(assignmentValue)) return data;
                            var chartId = 'assignment-chart-' + meta.row;
                            return '<div class="d-flex justify-content-center"><div id="' + chartId + '" class="chart-container" data-value="' + assignmentValue + '"></div></div>';
                        }
                        return data;
                    }
                    },
                    {
                    data: 'quiz',
                    name: 'quiz',
                    render: function (data, type, row, meta) {
                        if (type === 'display') {
                            var quizValue = parseFloat(data);
                            if (isNaN(quizValue)) return data;
                            var chartId = 'quiz-chart-' + meta.row;
                            return '<div class="d-flex justify-content-center"><div id="' + chartId + '" class="chart-container" data-value="' + quizValue + '"></div></div>';
                        }
                        return data;
                    }
                    },
                    {
                    data: 'exam',
                    name: 'exam',
                    render: function (data, type, row, meta) {
                        if (type === 'display') {
                            var examValue = parseFloat(data);
                            if (isNaN(examValue)) return data;
                            var chartId = 'exam-chart-' + meta.row;
                            return '<div class="d-flex justify-content-center"><div id="' + chartId + '" class="chart-container" data-value="' + examValue + '"></div></div>';
                        }
                        return data;
                    }
                    }
            ],
            order: [],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            drawCallback: function () {
                renderCharts();
            }
        };

        dataTable = $(dt_ajax_table).DataTable(config);
        
        $(document).on('click', '#search', function () {
            var term_id = $('#term_id').val();
            var rcountry_id = $('#rcountry_id').val();
            var rstate_id = $('#rstate_id').val();
            var rcity_id = $('#rcity_id').val();
            var institute_id = $('#institute_id').val();
            
            var queryParams = [];
            
            if (term_id) {
                queryParams.push("term_id=" + term_id);
            }
            if (rcountry_id) {
                queryParams.push("rcountry_id=" + rcountry_id);
            }
            if (rstate_id) {
                queryParams.push("rstate_id=" + rstate_id);
            }
            if (rcity_id) {
                queryParams.push("rcity_id=" + rcity_id);
            }
            if (institute_id) {
                queryParams.push("institute_id=" + institute_id);
            }
            
            var newUrl = ajaxUrl;
            if (queryParams.length > 0) {
                newUrl += "?" + queryParams.join("&");
            }
            
            dataTable.ajax.url(newUrl).load();
        });
    }
    if ($("#term_id").val()) {
      $("#term_id").trigger("change");
    }

    $(document).on('click', '.form-export', function(e) {
        e.preventDefault(); 
        
        var $btn = $(this);
        var formUrl = $btn.data('action');
        var originalHtml = $btn.html();

        $btn.prop('disabled', true);
        $btn.html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Exporting...');

        var $form = $('<form>', {
            action: formUrl,
            method: 'GET',
            style: 'display:none'
        });

        $('#accordionTwo').find('.form-select, .form-control').each(function() {
            var name = $(this).attr('id');
            var value = $(this).val();
            
            if (value && value !== '') {
                $form.append($('<input>', { 
                    type: 'hidden', 
                    name: name, 
                    value: value 
                }));
            }
        });

        $('body').append($form);
        $form.submit();
        $form.remove();

        setTimeout(function() {
            $btn.prop('disabled', false);
            $btn.html(originalHtml);
        }, 3000);
    });

});