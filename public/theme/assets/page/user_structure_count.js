'use strict';

// Global variable to store extracted parameters
let attendanceParams = {
  term_id: null,
  program_id: null,
  course_id: null,
  academic_struct_id: null
};

window.onload = (function () {
  loadDateRangePicker();
  loadStudentEngagementLast7Days();
  loadCourseByStructure();
  // initializeProgressCharts();
  loadAttendanceBarChart();
  loadTeacherActivity();
  
  // Initialize date range picker events after other components load
  initializeDateRangePickerEvents();
  
  // Initialize View All click handler
  initializeViewAllHandler();
});

function initializeViewAllHandler() {
  // Add click event handler for View All button
  $(document).on('click', '#viewAllAttendance', function(e) {
    e.preventDefault();
    
    let baseUrl = student_activity_attendance_base_url;
    let queryParams = [];
    
    // Add parameters if they exist
    if (attendanceParams.term_id) {
      queryParams.push('term_id=' + attendanceParams.term_id);
    }
    if (attendanceParams.program_id) {
      queryParams.push('program_id=' + attendanceParams.program_id);
    }
    if (attendanceParams.course_id) {
      queryParams.push('course_id=' + attendanceParams.course_id);
    }
    if (attendanceParams.base_academic_structure_id) {
      queryParams.push('academic_struct_id=' + attendanceParams.base_academic_structure_id);
    }
    
    // Construct the final URL
    let finalUrl = baseUrl;
    if (queryParams.length > 0) {
      finalUrl += '?' + queryParams.join('&');
    }
    
    console.log('Redirecting to:', finalUrl);
    console.log('Current attendance params:', attendanceParams);
    
    // Redirect to the URL
    window.location.href = finalUrl;
  });
}

function initializeDateRangePickerEvents() {
  // Initialize engagement chart date picker
  const checkEngagementPicker = setInterval(() => {
    const picker = $('#bs-rangepicker-engagement').data('daterangepicker');
    if (picker) {
      clearInterval(checkEngagementPicker);
      console.log('Engagement date range picker found, setting up event handler');
      
      // IMPORTANT: Remove any existing handlers first
      $('#bs-rangepicker-engagement').off('apply.daterangepicker');
      $('#bs-rangepicker-engagement').on('apply.daterangepicker', function(ev, picker) {
        console.log('Engagement date range changed:', {
          startDate: picker.startDate.format('YYYY-MM-DD'),
          endDate: picker.endDate.format('YYYY-MM-DD')
        });
        callStudentEngagement(false);
      });
    }
  }, 100);

  // Initialize attendance chart date picker - SIMPLIFIED SINGLE HANDLER
  const checkAttendancePicker = setInterval(() => {
    const picker = $('#bs-rangepicker-attendance').data('daterangepicker');
    if (picker) {
      clearInterval(checkAttendancePicker);
      console.log('Attendance date range picker found, setting up event handler');
      
      // CRITICAL: Remove ALL existing event handlers first
      $('#bs-rangepicker-attendance').off('apply.daterangepicker hide.daterangepicker');
      
      // Add ONLY ONE event handler
      $('#bs-rangepicker-attendance').on('apply.daterangepicker', function(ev, picker) {
        console.log('Attendance date range changed - SINGLE CALL:', {
          startDate: picker.startDate.format('YYYY-MM-DD'),
          endDate: picker.endDate.format('YYYY-MM-DD')
        });
        
        // Prevent multiple rapid calls
        if ($(this).data('loading')) {
          console.log('Already loading, skipping duplicate call');
          return;
        }
        
        $(this).data('loading', true);
        
        // Load the chart
        loadAttendanceBarChart();
        
        // Reset loading flag after a delay
        setTimeout(() => {
          $(this).data('loading', false);
        }, 1000);
      });
    }
  }, 100);

  // Stop checking after 10 seconds
  setTimeout(() => {
    clearInterval(checkEngagementPicker);
    clearInterval(checkAttendancePicker);
  }, 10000);
}

function initializeProgressCharts() {
  // Get theme colors
  let cardColor, headingColor, labelColor;
  
  const isDarkStyle = document.documentElement.getAttribute('data-theme') === 'dark' || 
                      document.body.classList.contains('dark-style');
  
  if (!$('.chart-progress').attr('data-series') || $('.chart-progress').attr('data-series') === '54') {
    // Show skeleton/spinner instead
    $('.chart-progress').html('<div class="spinner-border spinner-border-sm" role="status"></div>');
    return;
  }

  if (isDarkStyle) {
    cardColor = '#2f3349';
    headingColor = '#cbcbe2';
    labelColor = '#a8aaae';
  } else {
    cardColor = '#fff';
    headingColor = '#5d596c';
    labelColor = '#a8aaae';
  }

  // Define color palette
  const colors = {
    primary: '#7367F0',
    secondary: '#A8AAAE',
    success: '#28C76F',
    info: '#00CFE8',
    warning: '#FF9F43',
    danger: '#EA5455'
  };

  // Radial bar chart configuration function
  function radialBarChart(color, value, show) {
    const radialBarChartOpt = {
      chart: {
        height: show == 'true' ? 58 : 53,
        width: show == 'true' ? 58 : 43,
        type: 'radialBar'
      },
      plotOptions: {
        radialBar: {
          hollow: {
            size: show == 'true' ? '50%' : '33%'
          },
          dataLabels: {
            show: show == 'true' ? true : false,
            value: {
              offsetY: -10,
              fontSize: '15px',
              fontWeight: 500,
              fontFamily: 'Public Sans',
              color: headingColor
            }
          },
          track: {
            background: '#E7E7E7'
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

  // Initialize all progress charts
  const chartProgressList = document.querySelectorAll('.chart-progress');
  if (chartProgressList) {
    chartProgressList.forEach(function (chartProgressEl) {
      const colorKey = chartProgressEl.dataset.color;
      const color = colors[colorKey] || colors.primary;
      const series = chartProgressEl.dataset.series;
      const progress_variant = chartProgressEl.dataset.progress_variant || 'false';
      
      const optionsBundle = radialBarChart(color, series, progress_variant);
      const chart = new ApexCharts(chartProgressEl, optionsBundle);
      chart.render();
    });
  }
}

function loadStudentEngagementLast7Days() {
  // Calculate last 7 days date range (6 days ago + today = 7 days)
  const endDate = moment().format('YYYY-MM-DD');
  const startDate = moment().subtract(7, 'days').format('YYYY-MM-DD');
  
  console.log('Loading student engagement for date range:', { startDate, endDate });
  
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    url: student_engagement_by_structure,
    type: "GET",
    data: {
      start_date: startDate,
      end_date: endDate
    },
    dataType: "json",
    beforeSend: function() {
      console.log('Loading student engagement data for last 7 days...');
    },
    success: function (response) {
      console.log('Student engagement data loaded successfully:', response);
      
      // Store data globally for later use
      window.studentEngagementData = response;
      
      // Load the chart with initial data
      loadLineChart(response, true);
      
      // Try to initialize date range picker events after initial data load
      setTimeout(() => {
        if (!$('#bs-rangepicker-engagement').data('daterangepicker-events-bound')) {
          initializeDateRangePickerEvents();
          $('#bs-rangepicker-engagement').data('daterangepicker-events-bound', true);
        }
      }, 1000);
    },
    error: function (xhr, status, error) {
      console.error('Error loading student engagement data:', {
        status: status,
        error: error,
        response: xhr.responseText
      });
    }
  });
}

function callStudentEngagement(init) {
  let startDate, endDate;
  
  if (init) {
    // Use last 7 days for initial load
    endDate = moment().format('YYYY-MM-DD');
    startDate = moment().subtract(6, 'days').format('YYYY-MM-DD');
  } else {
    // Get dates from the date range picker
    const picker = $('#bs-rangepicker-engagement').data('daterangepicker');
    if (picker && picker.startDate && picker.endDate) {
      startDate = picker.startDate.format('YYYY-MM-DD');
      endDate = picker.endDate.format('YYYY-MM-DD');
    } else {
      console.warn('Date range picker not available, using default dates');
      endDate = moment().format('YYYY-MM-DD');
      startDate = moment().subtract(6, 'days').format('YYYY-MM-DD');
    }
  }
  
  console.log('Calling student engagement with dates:', { startDate, endDate });
  
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    url: student_engagement_by_structure,
    type: "GET",
    data: {
      start_date: startDate,
      end_date: endDate
    },
    dataType: "json",
    beforeSend: function() {
      console.log('Loading student engagement data...');
      // Block the card during loading (check if block function exists)
      if (typeof $.fn.block !== 'undefined') {
        $('.card-daterangepickr').block({
          message: '<div class="spinner-border text-white" role="status"></div>',
          timeout: 10000,
          css: {
            backgroundColor: 'transparent',
            border: '0'
          },
          overlayCSS: {
            opacity: 0.5
          }
        });
      }
    },
    success: function (response) {
      console.log('Student engagement data loaded successfully:', response);
      loadLineChart(response, init);
    },
    error: function (xhr, status, error) {
      console.error('Error loading student engagement data:', {
        status: status,
        error: error,
        response: xhr.responseText
      });
    },
    complete: function() {
      // Unblock the card (check if unblock function exists)
      if (typeof $.fn.unblock !== 'undefined') {
        $('.card-daterangepickr').unblock();
      }
    }
  });
}

function loadLineChart(chartData, init) {
  // Get theme colors
  let cardColor, headingColor, labelColor, borderColor, legendColor;
  
  const isDarkStyle = document.documentElement.getAttribute('data-theme') === 'dark' || 
                      document.body.classList.contains('dark-style');
  
  if (isDarkStyle) {
    cardColor = '#2f3349';
    headingColor = '#cbcbe2';
    labelColor = '#a8aaae';
    legendColor = '#cbcbe2';
    borderColor = '#444564';
  } else {
    cardColor = '#fff';
    headingColor = '#5d596c';
    labelColor = '#a8aaae';
    legendColor = '#5d596c';
    borderColor = '#e7e3f0';
  }

  const lineChartEl = document.querySelector('#lineChart');
  
  if (!lineChartEl) {
    console.error('Line chart element not found');
    return;
  }

  // Ensure we have valid chart data
  const series = chartData && chartData.lineChart && chartData.lineChart.series ? chartData.lineChart.series : [];
  const categories = chartData && chartData.lineChart && chartData.lineChart.categories ? chartData.lineChart.categories : [];

  console.log('Loading line chart with data:', { series, categories });

  const lineChartConfig = {
    chart: {
      height: 250,
      type: 'line',
      zoom: { enabled: false },
      toolbar: { show: false }
    },
    series: [{
      name: 'Student Visits',
      data: series
    }],
    markers: {
      strokeWidth: 7,
      strokeColors: [cardColor],
      colors: ['#ffab00']
    },
    stroke: {
      curve: 'straight'
    },
    colors: ['#ffab00'],
    grid: {
      borderColor: borderColor,
      xaxis: {
        lines: { show: true }
      },
      padding: { top: -20 }
    },
    xaxis: {
      categories: categories,
      labels: {
        style: {
          colors: labelColor,
          fontSize: '13px'
        }
      }
    },
    yaxis: {
      min: 0,
      max: 50, // Changed to fixed 50 max
      tickAmount: 5, // This will create 5 ticks: 0, 10, 20, 30, 40, 50
      labels: {
        style: {
          colors: labelColor,
          fontSize: '13px'
        },
        formatter: function (value) {
          return Math.round(value);
        }
      }
    },
    tooltip: {
      theme: isDarkStyle ? 'dark' : 'light'
    }
  };

  // Destroy existing chart if it exists
  if (window.myChart) {
    window.myChart.destroy();
  }

  // Check if ApexCharts is available
  if (typeof ApexCharts !== 'undefined') {
    window.myChart = new ApexCharts(lineChartEl, lineChartConfig);
    window.myChart.render();
    console.log('Line chart rendered successfully');
  } else {
    console.error('ApexCharts library is not loaded');
  }
}

// Global variables to store course data and current index
let allCourses = [];
let currentCourseIndex = 0;

function loadCourseByStructure() {
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    url: course_by_structure,
    type: "GET",
    dataType: "json",
    beforeSend: function() {
      console.log('Loading course by structure data...');
    },
    success: function (response) {
      console.log('Course by structure data loaded successfully:', response);

      if (response.status === 'success' && response.data.course_data_check.length > 0) {
        // Collect all courses from all structures
        allCourses = [];
        
        for (let structure of response.data.course_data_check) {
          if (structure.has_courses && structure.courses.length > 0) {
            // Add structure info to each course for context
            structure.courses.forEach(course => {
              course.structure_name = structure.structure_name;
              course.academic_struct_id = structure.academic_struct_id;
            });
            allCourses = allCourses.concat(structure.courses);
          }
        }

        console.log('Total courses found:', allCourses.length);

        if (allCourses.length > 0) {
          // Start with the first course
          currentCourseIndex = 0;
          displayCourse(currentCourseIndex);
          setupNavigationButtons();
        } else {
          console.log('No courses found in any structure');
          $("#courseTitle").text("No Course Available");
          hideNavigationButtons();
        }
      } else {
        console.log('No course data available');
        $("#courseTitle").text("No Course Available");
        hideNavigationButtons();
      }
    },
    error: function (xhr, status, error) {
      console.error('Error loading course by structure data:', {
        status: status,
        error: error,
        response: xhr.responseText
      });
      
      $("#courseTitle").text("Error Loading Course");
      hideNavigationButtons();
    }
  });
}

function displayCourse(index) {
  if (index < 0 || index >= allCourses.length) {
    return;
  }

  const courseData = allCourses[index];
  console.log('Displaying course:', courseData);

  // Update course title with course code
  if (courseData.course_code && courseData.course_title) {
    $("#courseTitle").text(`${courseData.course_title} (${courseData.course_code})`);
  } else if (courseData.course_code) {
    $("#courseTitle").text(courseData.course_code);
  } else if (courseData.course_title) {
    $("#courseTitle").text(courseData.course_title);
  } else {
    $("#courseTitle").text("No Course Available");
  }

  // Handle course image
  if (courseData.image_html) {
    console.log('Loading image HTML:', courseData.image_html);
    $("#courseImageContainer").html(courseData.image_html);
  } else {
    console.log('No image HTML provided by backend');
    $("#courseImageContainer").empty();
  }

  // Update stats
  $("#studentCount").text(courseData.student_count);
  $("#classesTaken").text(courseData.classes_taken);
  $("#attendancePercentage").text(parseFloat(courseData.attendance_percentage).toFixed(1) + "%");
  $("#courseCompletion").text(parseFloat(courseData.course_completion_percentage).toFixed(1) + "%");
  $("#quizAssigned").text(courseData.quiz_assigned);

  // FIX: Ensure attendance_percentage is a proper number for the chart
  const attendanceValue = parseFloat(courseData.attendance_percentage) || 0;
  
  // Update progress circle with new data
  $(".chart-progress").attr("data-series", attendanceValue);
  
  console.log('Setting chart data-series to:', attendanceValue);
  
  // Reinitialize progress charts to reflect new data
  reinitializeProgressChart();

  // Update navigation button states
  updateNavigationButtons();
}

function reinitializeProgressChart() {
  // Clear existing chart and destroy any ApexCharts instance
  const chartElement = document.querySelector('.chart-progress');
  if (chartElement) {
    // Destroy existing chart if it exists (check both ways ApexCharts might store instance)
    if (chartElement._apexChart) {
      chartElement._apexChart.destroy();
    }
    
    // Alternative check for ApexCharts instance
    const charts = window.Apex?._chartInstances;
    if (charts) {
      charts.forEach((chart, index) => {
        if (chart.el === chartElement) {
          chart.chart.destroy();
          charts.splice(index, 1);
        }
      });
    }
    
    // Clear the container
    chartElement.innerHTML = '';
    
    // Reinitialize with new data after a short delay to ensure cleanup
    setTimeout(() => {
      initializeProgressCharts();
    }, 150);
  }
}

function setupNavigationButtons() {
  console.log('Setting up navigation buttons');
  
  // Remove any existing click handlers first
  $(".ti-chevron-left").parent().off('click.courseNav');
  $(".ti-chevron-right").parent().off('click.courseNav');
  
  // Left arrow - Previous course
  $(".ti-chevron-left").parent().on('click.courseNav', function(e) {
    console.log('Left arrow clicked, current index:', currentCourseIndex);
    e.preventDefault();
    e.stopPropagation();
    
    if (currentCourseIndex > 0 && !$(this).hasClass('disabled')) {
      currentCourseIndex--;
      displayCourse(currentCourseIndex);
    }
  });

  // Right arrow - Next course  
  $(".ti-chevron-right").parent().on('click.courseNav', function(e) {
    console.log('Right arrow clicked, current index:', currentCourseIndex);
    e.preventDefault();
    e.stopPropagation();
    
    if (currentCourseIndex < allCourses.length - 1 && !$(this).hasClass('disabled')) {
      currentCourseIndex++;
      displayCourse(currentCourseIndex);
    }
  });
  
  console.log('Navigation buttons set up successfully');
}

function updateNavigationButtons() {
  const totalCourses = allCourses.length;
  
  // Handle Previous Button (Left Arrow)
  if (currentCourseIndex <= 0) {
    $(".ti-chevron-left").parent()
      .addClass('disabled')
      .css({
        'opacity': '0.3',
        'cursor': 'not-allowed',
        'pointer-events': 'none'
      });
  } else {
    $(".ti-chevron-left").parent()
      .removeClass('disabled')
      .css({
        'opacity': '1',
        'cursor': 'pointer',
        'pointer-events': 'auto'
      });
  }

  // Handle Next Button (Right Arrow)
  if (totalCourses <= 1 || currentCourseIndex >= totalCourses - 1) {
    $(".ti-chevron-right").parent()
      .addClass('disabled')
      .css({
        'opacity': '0.3',
        'cursor': 'not-allowed',
        'pointer-events': 'none'
      });
  } else {
    $(".ti-chevron-right").parent()
      .removeClass('disabled')
      .css({
        'opacity': '1',
        'cursor': 'pointer',
        'pointer-events': 'auto'
      });
  }

  console.log(`Course ${currentCourseIndex + 1} of ${totalCourses}`);
}

function hideNavigationButtons() {
  $(".ti-chevron-left").parent()
    .addClass('disabled')
    .css({
      'opacity': '0.3',
      'cursor': 'not-allowed',
      'pointer-events': 'none'
    });
    
  $(".ti-chevron-right").parent()
    .addClass('disabled')
    .css({
      'opacity': '0.3',
      'cursor': 'not-allowed',
      'pointer-events': 'none'
    });
}

function loadAttendanceBarChart() {
  // Prevent multiple simultaneous calls
  if (window.attendanceChartLoading) {
    console.log('Attendance chart already loading, preventing duplicate call');
    return;
  }
  
  window.attendanceChartLoading = true;
  
  // Get date range from picker
  let startDate, endDate;
  const picker = $('#bs-rangepicker-attendance').data('daterangepicker');
  
  if (picker && picker.startDate && picker.endDate) {
    startDate = picker.startDate.format('YYYY-MM-DD');
    endDate = picker.endDate.format('YYYY-MM-DD');
    console.log('Using picker dates:', { startDate, endDate });
  } else {
    // Default to last 7 days
    endDate = moment().format('YYYY-MM-DD');
    startDate = moment().subtract(6, 'days').format('YYYY-MM-DD');
    console.log('Using default dates (picker not available):', { startDate, endDate });
  }

  console.log('Loading attendance bar chart for date range:', { startDate, endDate });

  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    url: attendance_bar_chart_url,
    type: "GET",
    data: {
      start_date: startDate,
      end_date: endDate
    },
    dataType: "json",
    beforeSend: function() {
      console.log('AJAX call started for attendance chart');
      // Block the card during loading
      if (typeof $.fn.block !== 'undefined') {
        $('.attendance-bar-chart-card').block({
          message: '<div class="spinner-border text-white" role="status"></div>',
          timeout: 10000,
          css: {
            backgroundColor: 'transparent',
            border: '0'
          },
          overlayCSS: {
            opacity: 0.5
          }
        });
      }
    },
    success: function (response) {
      console.log('AJAX call successful for attendance chart:', response);
      
      if (response.status === 'success' && response.data) {
        // Extract parameters for the View All link
        extractAttendanceParams(response.data);
        
        renderAttendanceBarChart(response.data);
        updateAttendanceSummary(response.data);
      } else if (response.data) {
        extractAttendanceParams(response.data);
        renderAttendanceBarChart(response.data);
        updateAttendanceSummary(response.data);
      } else {
        console.error('Invalid response structure:', response);
        $('#attendanceBarChart').html('<div class="alert alert-warning">No attendance data available for the selected date range</div>');
      }
    },
    error: function (xhr, status, error) {
      console.error('AJAX error for attendance chart:', {
        status: status,
        error: error,
        response: xhr.responseText
      });
      
      $('#attendanceBarChart').html('<div class="alert alert-danger">Error loading attendance data. Please try again.</div>');
    },
    complete: function() {
      console.log('AJAX call completed for attendance chart');
      
      // Reset loading flag
      window.attendanceChartLoading = false;
      
      // Unblock the card
      if (typeof $.fn.unblock !== 'undefined') {
        $('.attendance-bar-chart-card').unblock();
      }
    }
  });
}

function extractAttendanceParams(responseData) {
  // Reset parameters
  attendanceParams = {
    term_id: null,
    program_id: null,
    course_id: null,
    academic_struct_id: null,
    base_academic_structure_id: null
  };
  
  console.log('Extracting parameters from response data:', responseData);
  
  // Extract base_academic_structure_id from the response data
  if (responseData.data && responseData.data.academic_structure_id) {
    attendanceParams.base_academic_structure_id = responseData.data.academic_structure_id;
    console.log('Found base_academic_structure_id:', attendanceParams.base_academic_structure_id);
  }
  
  if (responseData.attendance_data && Array.isArray(responseData.attendance_data)) {
    let bestMatch = null;
    let fallbackMatch = null;
    
    // Loop through attendance data to find structures with complete data
    for (let structureData of responseData.attendance_data) {
      console.log('Checking structure:', structureData.structure_name, structureData);
      
      // Check if this structure has terms
      if (structureData.terms && Array.isArray(structureData.terms) && structureData.terms.length > 0) {
        const firstTerm = structureData.terms[0];
        
        // Check if this term has all required data
        const hasTermId = firstTerm.term_id != null;
        const hasPrograms = (firstTerm.university_programs && Object.keys(firstTerm.university_programs).length > 0) ||
                           (firstTerm.term_catagory && Object.keys(firstTerm.term_catagory).length > 0);
        const hasCourses = firstTerm.courses && typeof firstTerm.courses === 'object' && Object.keys(firstTerm.courses).length > 0;
        
        console.log(`Structure ${structureData.academic_struct_id} completeness:`, {
          hasTermId,
          hasPrograms,
          hasCourses,
          termId: firstTerm.term_id
        });
        
        // If this structure has all three required fields, prioritize it
        if (hasTermId && hasPrograms && hasCourses) {
          console.log(`Found complete match in structure: ${structureData.structure_name} (${structureData.academic_struct_id})`);
          
          bestMatch = {
            academic_struct_id: structureData.academic_struct_id,
            term_id: firstTerm.term_id,
            term: firstTerm,
            structure: structureData
          };
          
          // Break immediately when we find a complete match
          break;
        } 
        // Keep partial matches as fallback
        else if (hasTermId && !fallbackMatch) {
          console.log(`Found partial match in structure: ${structureData.structure_name} (${structureData.academic_struct_id})`);
          
          fallbackMatch = {
            academic_struct_id: structureData.academic_struct_id,
            term_id: firstTerm.term_id,
            term: firstTerm,
            structure: structureData
          };
        }
      }
    }
    
    // Use best match if available, otherwise fallback
    const selectedMatch = bestMatch || fallbackMatch;
    
    if (selectedMatch) {
      console.log('Selected match:', selectedMatch);
      
      // Set the IDs from the selected structure
      attendanceParams.term_id = selectedMatch.term_id;
      attendanceParams.academic_struct_id = selectedMatch.academic_struct_id;
      
      const term = selectedMatch.term;
      
      // Also check for base_academic_structure_id in the term data as fallback
      if (!attendanceParams.base_academic_structure_id && term.base_academic_structure_id) {
        attendanceParams.base_academic_structure_id = term.base_academic_structure_id;
        console.log('Found base_academic_structure_id from term:', attendanceParams.base_academic_structure_id);
      }
      
      // Extract program_id from university_programs or term_catagory
      if (term.university_programs && Object.keys(term.university_programs).length > 0) {
        attendanceParams.program_id = Object.keys(term.university_programs)[0];
        console.log('Found program_id from university_programs:', attendanceParams.program_id);
      } else if (term.term_catagory && Object.keys(term.term_catagory).length > 0) {
        attendanceParams.program_id = Object.keys(term.term_catagory)[0];
        console.log('Found program_id from term_catagory:', attendanceParams.program_id);
      }
      
      // Extract course_id from courses
      if (term.courses && typeof term.courses === 'object') {
        const programKeys = Object.keys(term.courses);
        if (programKeys.length > 0) {
          const firstProgramCourses = term.courses[programKeys[0]];
          if (firstProgramCourses && typeof firstProgramCourses === 'object') {
            const courseKeys = Object.keys(firstProgramCourses);
            if (courseKeys.length > 0) {
              attendanceParams.course_id = courseKeys[0];
              console.log('Found course_id from nested structure:', attendanceParams.course_id);
            }
          }
        }
      }
      
      // Also check courses_attendance as additional fallback for course_id
      if (!attendanceParams.course_id) {
        const structure = selectedMatch.structure;
        if (structure.courses_attendance && Array.isArray(structure.courses_attendance) && structure.courses_attendance.length > 0) {
          const firstCourse = structure.courses_attendance[0];
          if (firstCourse.course_id) {
            attendanceParams.course_id = firstCourse.course_id;
            console.log('Found course_id from courses_attendance fallback:', attendanceParams.course_id);
          }
        }
      }
    }
    
    // Final fallback: check all structures for course_attendance data if no term-based data found
    if (!attendanceParams.term_id) {
      console.log('No term data found, checking for courses_attendance across all structures...');
      
      for (let structureData of responseData.attendance_data) {
        if (structureData.courses_attendance && Array.isArray(structureData.courses_attendance) && structureData.courses_attendance.length > 0) {
          const firstCourse = structureData.courses_attendance[0];
          if (firstCourse.course_id) {
            attendanceParams.course_id = firstCourse.course_id;
            attendanceParams.academic_struct_id = structureData.academic_struct_id;
            console.log('Found course_id from courses_attendance final fallback:', attendanceParams.course_id);
            break;
          }
        }
      }
    }
  }
  
  console.log('Final extracted parameters:', attendanceParams);
  
  // Log which structure was selected
  if (attendanceParams.academic_struct_id) {
    const selectedStructure = responseData.attendance_data.find(s => s.academic_struct_id === attendanceParams.academic_struct_id);
    console.log(`Selected academic structure: ${selectedStructure?.structure_name} (ID: ${attendanceParams.academic_struct_id})`);
  }
  
  // Log base_academic_structure_id info
  if (attendanceParams.base_academic_structure_id) {
    console.log(`Base academic structure ID: ${attendanceParams.base_academic_structure_id}`);
  }
}

function AttendanceBarChartConfig(responseData) {
  // Direct color and font configuration
  const cardColor = '#fff';
  const labelColor = '#a5a3ae';
  const borderColor = '#dbdade';
  const headingColor = '#5d596c';
  const primaryColor = '#7367f0';
  const labelPrimaryColor = '#7367f029';
  const fontFamily = 'Public Sans, Helvetica, Arial, sans-serif';

  let series = [];
  let categories = [];

  // Get the selected course's daily attendance
  let dailyData = [];
  if (responseData.attendance_data && Array.isArray(responseData.attendance_data)) {
    for (let structure of responseData.attendance_data) {
      if (structure.courses_attendance && structure.courses_attendance.length > 0) {
        const firstCourse = structure.courses_attendance[0];
        if (firstCourse.daily_attendance && firstCourse.daily_attendance.length > 0) {
          dailyData = firstCourse.daily_attendance;
          break;
        }
      }
    }
  }

  if (dailyData.length > 0) {
    dailyData.sort((a, b) => new Date(a.date) - new Date(b.date));
    dailyData.forEach(item => {
      categories.push(moment(item.date).format('DD/M'));
      // FIX: Use total_routines instead of percentage
      //series.push(parseInt(item.total_routines) || 0);
      series.push(parseInt(item.present) || 0);

      console.log("Datweee"+item.present);
    });
  } else {
    console.warn('No daily_attendance data found, generating empty chart');
    const picker = $('#bs-rangepicker-attendance').data('daterangepicker');
    let startDate = picker?.startDate || moment().subtract(6, 'days');
    let endDate = picker?.endDate || moment();

    let current = startDate.clone();
    while (current.isSameOrBefore(endDate)) {
      categories.push(current.format('DD/M'));
      series.push(0);
      current.add(1, 'day');
    }
  }

  // Calculate dynamic padding for single bar
  const barCount = categories.length;
  const sidePadding = barCount === 1 ? 250 : -10;

  // Generate colors array - highlight max value
  const maxValue = Math.max(...series);
  const colorArr = series.map(v => v === maxValue ? primaryColor : labelPrimaryColor);

  // Calculate dynamic max Y-axis value (round up to nearest 10)
  const maxSeriesValue = Math.max(...series);
  const yAxisMax = maxSeriesValue > 0 ? Math.ceil(maxSeriesValue / 10) * 10 : 10;

  // Chart options
  const attendanceBarChartOpt = {
    chart: {
      height: 300,
      parentHeightOffset: 0,
      type: 'bar',
      toolbar: { show: false }
    },
    plotOptions: {
      bar: {
        columnWidth: barCount === 1 ? '20px' : '20%',
        startingShape: 'rounded',
        endingShape: 'rounded',
        borderRadius: 8,
        distributed: true,
        dataLabels: { position: 'top' }
      }
    },
    grid: {
      show: false,
      padding: { 
        top: 0, 
        bottom: 0, 
        left: sidePadding, 
        right: sidePadding 
      }
    },
    colors: colorArr,
    dataLabels: {
      enabled: true,
      formatter: val => (val > 0 ? Math.round(val) : ''),
      offsetY: -20,
      style: {
        fontSize: '11px',
        colors: [headingColor],
        fontWeight: '600',
        fontFamily: fontFamily
      }
    },
    series: [{ name: 'Total Present Student', data: series }],
    legend: { show: false },
    tooltip: {
      enabled: true,
      // FIX: Update tooltip to show total routines
      y: { formatter: val => Math.round(val) + ' Students' },
      x: {
        formatter: (value, { dataPointIndex }) =>
          dailyData[dataPointIndex]?.date || categories[dataPointIndex]
      }
    },
    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
    xaxis: {
      categories: categories,
      axisBorder: { show: true, color: borderColor },
      axisTicks: { show: true, color: borderColor, width: 1 },
      labels: {
        style: {
          colors: labelColor,
          fontSize: '13px',
          fontFamily: fontFamily
        },
        rotate: categories.length > 7 ? -45 : 0,
        maxHeight: 80
      },
      tickAmount: categories.length,
      min: 0,
      max: categories.length - 1
    },
    yaxis: {
      min: 0,
      max: yAxisMax, // Dynamic max based on data
      tickAmount: 5,
      labels: {
        offsetX: -15,
        formatter: val => Math.round(val),
        style: {
          fontSize: '13px',
          colors: labelColor,
          fontFamily: fontFamily
        }
      },
      title: {
        text: 'Number of Routines',
        style: {
          color: labelColor,
          fontSize: '12px',
          fontFamily: fontFamily
        }
      }
    },
    fill: { opacity: 1, type: 'solid' },
    responsive: [
      {
        breakpoint: 1441,
        options: { plotOptions: { bar: { columnWidth: '41%' } } }
      },
      {
        breakpoint: 768,
        options: {
          chart: { height: 250 },
          plotOptions: { bar: { columnWidth: '60%' } }
        }
      },
      {
        breakpoint: 590,
        options: {
          plotOptions: { bar: { columnWidth: '80%', borderRadius: 5 } },
          xaxis: {
            labels: { rotate: -45, style: { fontSize: '11px' } }
          },
          dataLabels: { style: { fontSize: '10px', fontWeight: '400' } }
        }
      }
    ]
  };

  return attendanceBarChartOpt;
}

// Render Attendance Bar Chart
// --------------------------------------------------------------------
function renderAttendanceBarChart(responseData) {
  const attendanceBarChartEl = document.querySelector('#attendanceBarChart'),
    attendanceBarChartConfig = AttendanceBarChartConfig(responseData);
  
  if (attendanceBarChartEl) {
    if (window.attendanceBarChart?.destroy) {
      window.attendanceBarChart.destroy();
    }
    attendanceBarChartEl.innerHTML = '';
    window.attendanceBarChart = new ApexCharts(attendanceBarChartEl, attendanceBarChartConfig);
    window.attendanceBarChart.render();
  }
}

//===========Attendance===========================/

// function renderAttendanceBarChart(responseData) {
//   let cardColor, headingColor, labelColor, borderColor;

//   const isDarkStyle = document.documentElement.getAttribute('data-theme') === 'dark' ||
//                       document.body.classList.contains('dark-style');

//   if (isDarkStyle) {
//     cardColor = '#2f3349';
//     headingColor = '#cbcbe2';
//     labelColor = '#a8aaae';
//     borderColor = '#444564';
//   } else {
//     cardColor = '#fff';
//     headingColor = '#5d596c';
//     labelColor = '#a8aaae';
//     borderColor = '#e7e3f0';
//   }

//   const barChartEl = document.querySelector('#attendanceBarChart');
//   if (!barChartEl) return console.error('Attendance bar chart element not found');

//   let series = [];
//   let categories = [];

//   // Get the selected course's daily attendance
//   let dailyData = [];
//   if (responseData.attendance_data && Array.isArray(responseData.attendance_data)) {
//     for (let structure of responseData.attendance_data) {
//       if (structure.courses_attendance && structure.courses_attendance.length > 0) {
//         const firstCourse = structure.courses_attendance[0];
//         if (firstCourse.daily_attendance && firstCourse.daily_attendance.length > 0) {
//           dailyData = firstCourse.daily_attendance;
//           break; // Use the first course with data
//         }
//       }
//     }
//   }

//   if (dailyData.length > 0) {
//     // Sort by date ascending
//     dailyData.sort((a, b) => new Date(a.date) - new Date(b.date));
//     dailyData.forEach(item => {
//       categories.push(moment(item.date).format('DD/M'));
//       series.push((parseFloat(item.percentage) || 0) / 100 * 50); // scale 100 → 50
//     });
//   } else {
//     console.warn('No daily_attendance data found, generating empty chart');
//     const picker = $('#bs-rangepicker-attendance').data('daterangepicker');
//     let startDate = picker?.startDate || moment().subtract(6, 'days');
//     let endDate = picker?.endDate || moment();

//     let current = startDate.clone();
//     while (current.isSameOrBefore(endDate)) {
//       categories.push(current.format('DD/M'));
//       series.push(0);
//       current.add(1, 'day');
//     }
//   }

//   const barChartConfig = {
//     chart: { height: 300, type: 'bar', toolbar: { show: false }, background: 'transparent' },
//     series: [{ name: 'Attendance', data: series }],
//     plotOptions: { 
//       bar: { 
//         horizontal: false, 
//         columnWidth: '30%', 
//         endingShape: 'flat', 
//         borderRadius: 8, 
//         borderRadiusApplication: 'end', 
//         distributed: true,
//         // FIX: Use `position: 'top'` to place labels at the top of the bar
//         dataLabels: {
//           position: 'top',
//         },
//       } 
//     },
//     colors: series.map(v => v === Math.max(...series) ? '#696cff' : '#d9d9ff'),
//     dataLabels: {
//       enabled: true,
//       formatter: function(val) {
//         return val > 0 ? Math.round(val) : '';
//       },
//       style: { fontSize: '11px', fontWeight: '600', colors: ['#5d596c'] },
//       // FIX: Use a static negative offset for spacing above the bar
//       offsetY: -20, 
//     },
//     stroke: { show: true, width: 2, colors: ['transparent'] },
//     xaxis: { 
//       categories, 
//       labels: { style: { colors: labelColor, fontSize: '13px' }, rotate: categories.length > 7 ? -45 : 0, maxHeight: 80 }, 
//       axisBorder: { show: true, color: borderColor, height: 1 },
//       axisTicks: { show: true, color: borderColor, width: 1 },
//       tickAmount: categories.length, 
//       min: 0, 
//       max: categories.length - 1 
//     },
//     yaxis: { 
//       min: 0, 
//       max: 50, 
//       tickAmount: 5, 
//       labels: { style: { colors: labelColor, fontSize: '13px' }, formatter: val => Math.round(val) },
//       axisBorder: { show: true, color: borderColor, width: 1 }
//     },
//     grid: { 
//       borderColor, 
//       strokeDashArray: 0, 
//       xaxis: { lines: { show: false } }, 
//       yaxis: { lines: { show: false } }, 
//       padding: { top: 0, right: 10, bottom: 0, left: 0 } 
//     },
//     fill: { opacity: 1, type: 'solid' },
//     tooltip: {
//       theme: isDarkStyle ? 'dark' : 'light',
//       y: { formatter: val => Math.round(val) + '% Attendance' },
//       x: { 
//         formatter: (value, { dataPointIndex }) => {
//           return dailyData[dataPointIndex]?.date || categories[dataPointIndex];
//         }
//       }
//     },
//     legend: { show: false },
//     responsive: [{ 
//       breakpoint: 480, 
//       options: { 
//         chart: { height: 250 }, 
//         plotOptions: { bar: { columnWidth: '80%' } }, 
//         xaxis: { labels: { rotate: -45, style: { fontSize: '11px' } } } 
//       } 
//     }]
//   };

//   if (window.attendanceBarChart?.destroy) window.attendanceBarChart.destroy();
//   barChartEl.innerHTML = '';
//   if (typeof ApexCharts !== 'undefined') {
//     window.attendanceBarChart = new ApexCharts(barChartEl, barChartConfig);
//     window.attendanceBarChart.render();
//   }
// }

function updateAttendanceSummary(responseData) {
  // Update summary statistics if elements exist
  if (responseData.summary) {
    // Overall attendance percentage
    const overallPercentage = responseData.summary.overall_attendance_percentage || 0;
    $('.overall-attendance-percentage').text(Math.round(overallPercentage) + '%');
    
    // Total structures
    const totalStructures = responseData.summary.total_structures || 0;
    $('.total-structures-count').text(totalStructures);
  }
  
  // Update last 7 classes data if available
  if (responseData.chart_data && responseData.chart_data.length > 0) {
    $('.last-classes-count').text(responseData.chart_data.length);
    
    // Calculate average of selected date range
    const avgAttendance = responseData.chart_data.reduce((sum, item) => sum + item.percentage, 0) / responseData.chart_data.length;
    $('.avg-attendance-percentage').text(Math.round(avgAttendance) + '%');
  }
  
  // Update individual structure cards if they exist
  if (responseData.attendance_data && Array.isArray(responseData.attendance_data)) {
    responseData.attendance_data.forEach((structureData, index) => {
      const structureCard = $(`.structure-card[data-structure-id="${structureData.academic_struct_id}"]`);
      if (structureCard.length > 0) {
        structureCard.find('.structure-attendance-percentage').text(Math.round(structureData.overall_attendance_percentage) + '%');
        structureCard.find('.structure-total-courses').text(structureData.total_courses);
        structureCard.find('.structure-name').text(structureData.structure_name);
      }
    });
  }
  
  console.log('Attendance summary updated');
}

function loadTeacherActivity() {
    // Hide all states first
    $('#loading-state').removeClass('d-none');
    $('#empty-state').addClass('d-none');
    $('#error-state').addClass('d-none');
    $('#teachers-list').addClass('d-none');
    
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: teacher_activity_by_structure,
        type: "GET",
        dataType: "json",
        data: {
            date: new Date().toISOString().slice(0, 10) // "YYYY-MM-DD"
        },
        success: function(response) {
            console.log('Teacher Activity Response:', response);
            
            $('#loading-state').addClass('d-none');
            
            if (response.status === 'success' && response.data && response.data.length > 0) {
                // Clear existing teachers
                $('#teachers-list').empty();
                
                response.data.forEach(function(teacher) {
                    const teacherName = teacher.full_name || 'Unknown Teacher';
                    const totalClasses = teacher.total_class || 0;
                    const classText = totalClasses === 1 ? 'Class' : 'Classes';
                    
                    // Generate initials from name
                    const initials = teacherName.split(' ')
                        .map(name => name.charAt(0).toUpperCase())
                        .slice(0, 2)
                        .join('');
                    
                    // Clone the template
                    const teacherItem = $('#teacher-template').children().first().clone();
                    
                    // Populate data using only text/attribute changes
                    teacherItem.find('.teacher-name').text(teacherName);
                    teacherItem.find('.teacher-classes').text(totalClasses + ' ' + classText);
                    teacherItem.find('.teacher-initials').text(initials);
                    
                    // Handle avatar image
                    if (teacher.user_img) {
                        teacherItem.find('.teacher-initials').addClass('d-none');
                        teacherItem.find('.teacher-image')
                            .removeClass('d-none')
                            .attr('src', teacher.user_img)
                            .attr('alt', teacherName);
                    } else {
                        teacherItem.find('.teacher-image').addClass('d-none');
                        teacherItem.find('.teacher-initials').removeClass('d-none');
                    }
                    
                    // Add to list
                    $('#teachers-list').append(teacherItem);
                });
                
                $('#teachers-list').removeClass('d-none');
            } else {
                $('#empty-state').removeClass('d-none');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching teacher activity:', error);
            $('#loading-state').addClass('d-none');
            $('#error-state').removeClass('d-none');
        }
    });
}