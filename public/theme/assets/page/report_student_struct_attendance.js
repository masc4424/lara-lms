'use strict';

window.onload = (function () {
    // Check if ApexCharts is loaded
    if (typeof ApexCharts === 'undefined') {
        console.error('ApexCharts library is not loaded. Please include ApexCharts script.');
        return;
    }

    // Configuration colors and variables
    const config = {
        colors: {
            primary: '#696cff'
        }
    };
    
    const cardColor = '#ffffff';
    const labelColor = '#a8aaae';
    const headingColor = '#5d596c';

    // Course Completion Radial Chart
    const courseCompletionEl = document.querySelector('#courseCompletionChart');

    if (courseCompletionEl) {
        // Get the percentage from data attribute
        const completionPercentage = parseFloat(courseCompletionEl.getAttribute('data-percentage')) || 0;
        console.log('completionPercentage',completionPercentage);
        
        const courseCompletionOptions = {
            series: [completionPercentage],
            labels: ['Course Progress'],
            chart: {
                height: 120, // Match the container height
                width: 120,  // Match the container width
                type: 'radialBar'
            },
            plotOptions: {
                radialBar: {
                    offsetY: 0,
                    startAngle: -140,
                    endAngle: 130,
                    hollow: {
                        size: '55%' // Reduced from 65% to make circle thicker
                    },
                    track: {
                        background: '#e7e7ff',
                        strokeWidth: '100%'
                    },
                    dataLabels: {
                        name: {
                            show: false // Hide name to save space
                        },
                        value: {
                            offsetY: 5,
                            color: headingColor,
                            fontSize: '18px', // Smaller font for compact size
                            fontWeight: '500',
                            fontFamily: 'inherit',
                            formatter: function () {
                                return Math.round(completionPercentage) + '%'; // CHANGED: Convert to integer
                            }
                        }
                    }
                }
            },
            colors: [config.colors.primary],
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'dark',
                    shadeIntensity: 0.5,
                    gradientToColors: [config.colors.primary],
                    inverseColors: true,
                    opacityFrom: 1,
                    opacityTo: 0.6,
                    stops: [30, 70, 100]
                }
            },
            stroke: {
                dashArray: 10
            },
            grid: {
                padding: {
                    top: -10,
                    bottom: -10,
                    left: -10,
                    right: -10
                }
            },
            states: {
                hover: {
                    filter: {
                        type: 'none'
                    }
                },
                active: {
                    filter: {
                        type: 'none'
                    }
                }
            }
        };

        // Render the course completion chart
        try {
            const courseCompletionChart = new ApexCharts(courseCompletionEl, courseCompletionOptions);
            courseCompletionChart.render();
        } catch (error) {
            console.error('Error rendering course completion chart:', error);
        }
    } else {
        console.error('Course completion chart element not found');
    }

    // Attendance Radial Chart
    const attendanceChartEl = document.querySelector('#attendanceChart');
    
    if (attendanceChartEl) {
        // Get the percentage from data attribute
        const attendancePercentage = parseFloat(attendanceChartEl.getAttribute('data-percentage')) || 0;
        
        const borderColor = '#e7e7ff';
        
        const attendanceChartConfig = {
            chart: {
                height: 120, // Match container height
                width: 120,  // Match container width
                type: 'radialBar'
            },
            colors: ['#ffab00'], // Warning color for attendance
            series: [attendancePercentage],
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
                            fontSize: '18px', // Smaller font for compact size
                            color: headingColor,
                            fontWeight: 500,
                            offsetY: -5,
                            fontFamily: 'inherit',
                            formatter: function (val) {
                                return parseInt(val) + '%';
                            }
                        }
                    }
                }
            },
            grid: {
                show: false,
                padding: {
                    top: -10,
                    bottom: -10,
                    left: -10,
                    right: -10
                }
            },
            stroke: {
                lineCap: 'round'
            },
            labels: ['Attendance']
        };

        // Render the attendance chart
        try {
            const attendanceChart = new ApexCharts(attendanceChartEl, attendanceChartConfig);
            attendanceChart.render();
        } catch (error) {
            console.error('Error rendering attendance chart:', error);
        }
    } else {
        console.error('Attendance chart element not found');
    }
});