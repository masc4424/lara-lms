'use strict';
loadSelect2();

$(document).ready(function() {
  // Term date range state
  let termDateRange = {
    start: null,
    end: null,
    currentMonth: null,
    currentYear: null,
    allWeeks: [],
    currentWeekIndex: 0
  };

  /**
   * Initialize term-based date picker
   */
  function initTermDatePicker() {
    // Load term dates on term selection
    $('#term_id_1').on('change', function() {
      const termId = $(this).val();
      if (termId) {
        loadTermDates(termId);
      } else {
        resetDatePicker();
      }
    });

    // Month dropdown change
    $('#monthDropdown').on('change', function() {
      const month = parseInt($(this).val());
      if (month >= 0) {
        termDateRange.currentMonth = month;
        generateWeeksForMonth();
      }
    });

    // Year dropdown change
    $('#yearDropdown').on('change', function() {
      const year = parseInt($(this).val());
      if (year) {
        termDateRange.currentYear = year;
        populateMonthsForYear(year);
        generateWeeksForMonth();
      }
    });

    // Previous week button
    $('#prevWeekBtn').on('click', function() {
      navigateWeek(-1);
    });

    // Next week button
    $('#nextWeekBtn').on('click', function() {
      navigateWeek(1);
    });

    // Initialize with current term if selected
    const currentTermId = $('#term_id_1').val();
    if (currentTermId) {
      loadTermDates(currentTermId);
    }
  }

  /**
   * Load term dates from server
   */
  function loadTermDates(termId) {
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: term_details,
      type: 'GET',
      data: { term_id: termId },
      success: function(response) {
        if (response.success) {
          termDateRange.start = moment(response.data.start_date);
          termDateRange.end = moment(response.data.end_date);
          
          // Set current month and year to term start
          termDateRange.currentMonth = termDateRange.start.month();
          termDateRange.currentYear = termDateRange.start.year();
          
          populateYearDropdown();
          populateMonthsForYear(termDateRange.currentYear);
          generateWeeksForMonth();
          
          // Enable navigation buttons
          updateWeekNavigationButtons();
        }
      },
      error: function(xhr, status, error) {
        console.error('Error loading term dates:', error);
        toastr.error('Failed to load term dates');
        resetDatePicker();
      }
    });
  }

  /**
   * Populate year dropdown based on term range
   */
  function populateYearDropdown() {
    const $yearDropdown = $('#yearDropdown');
    $yearDropdown.empty();
    
    if (!termDateRange.start || !termDateRange.end) return;
    
    const startYear = termDateRange.start.year();
    const endYear = termDateRange.end.year();
    
    for (let year = startYear; year <= endYear; year++) {
      $yearDropdown.append(`<option value="${year}">${year}</option>`);
    }
    
    // Select current year
    $yearDropdown.val(termDateRange.currentYear);
  }

  /**
   * Populate months for selected year
   */
  function populateMonthsForYear(year) {
    const $monthDropdown = $('#monthDropdown');
    $monthDropdown.empty().append('<option value="">Select Month</option>');
    
    if (!termDateRange.start || !termDateRange.end) return;
    
    const months = moment.months();
    const startYear = termDateRange.start.year();
    const endYear = termDateRange.end.year();
    const startMonth = termDateRange.start.month();
    const endMonth = termDateRange.end.month();
    
    let firstMonth = 0;
    let lastMonth = 11;
    
    // Determine valid month range for selected year
    if (year === startYear && year === endYear) {
      firstMonth = startMonth;
      lastMonth = endMonth;
    } else if (year === startYear) {
      firstMonth = startMonth;
    } else if (year === endYear) {
      lastMonth = endMonth;
    }
    
    // Add valid months
    for (let m = firstMonth; m <= lastMonth; m++) {
      $monthDropdown.append(`<option value="${m}">${months[m]}</option>`);
    }
    
    // Select current month if valid
    if (termDateRange.currentMonth >= firstMonth && termDateRange.currentMonth <= lastMonth) {
      $monthDropdown.val(termDateRange.currentMonth);
    } else {
      // Default to first available month
      termDateRange.currentMonth = firstMonth;
      $monthDropdown.val(firstMonth);
    }
  }

  /**
   * Generate weeks for selected month
   */
  function generateWeeksForMonth() {
    termDateRange.allWeeks = [];
    termDateRange.currentWeekIndex = 0;
    
    if (!termDateRange.currentYear || termDateRange.currentMonth === null) {
      updateWeekDisplay();
      return;
    }
    
    // Get first day of the month
    let currentDate = moment([termDateRange.currentYear, termDateRange.currentMonth, 1]);
    const monthEnd = moment(currentDate).endOf('month');
    
    // Adjust to start from Monday of the first week
    let startOfWeek = currentDate.clone().startOf('week').isoWeekday(1);
    
    // If the month doesn't start on Monday, use the actual first day of month
    if (startOfWeek.month() !== termDateRange.currentMonth) {
      startOfWeek = currentDate.clone();
    }
    
    while (startOfWeek.isSameOrBefore(monthEnd)) {
      let weekStart = startOfWeek.clone();
      let weekEnd = startOfWeek.clone().add(6, 'days');
      
      // Constrain week end to month end
      if (weekEnd.isAfter(monthEnd)) {
        weekEnd = monthEnd.clone();
      }
      
      // Constrain week to term dates
      if (weekStart.isBefore(termDateRange.start)) {
        weekStart = termDateRange.start.clone();
      }
      if (weekEnd.isAfter(termDateRange.end)) {
        weekEnd = termDateRange.end.clone();
      }
      
      // Only add weeks that fall within the selected month and term range
      if (weekStart.isSameOrAfter(termDateRange.start) && weekStart.isSameOrBefore(termDateRange.end)) {
        if (weekStart.month() === termDateRange.currentMonth || weekEnd.month() === termDateRange.currentMonth) {
          termDateRange.allWeeks.push({
            start: weekStart,
            end: weekEnd
          });
        }
      }
      
      // Move to next week
      startOfWeek.add(7, 'days');
    }
    
    // Set to first week by default
    if (termDateRange.allWeeks.length > 0) {
      termDateRange.currentWeekIndex = 0;
      updateWeekDisplay();
      updateWeekNavigationButtons();
      triggerTimetableLoad();
    } else {
      updateWeekDisplay();
      updateWeekNavigationButtons();
    }
  }

  /**
   * Navigate between weeks
   */
  function navigateWeek(direction) {
    const newIndex = termDateRange.currentWeekIndex + direction;
    
    // Check if we need to change months
    if (newIndex < 0) {
      // Go to previous month
      navigateMonth(-1);
      // Set to last week of previous month
      if (termDateRange.allWeeks.length > 0) {
        termDateRange.currentWeekIndex = termDateRange.allWeeks.length - 1;
      }
    } else if (newIndex >= termDateRange.allWeeks.length) {
      // Go to next month
      navigateMonth(1);
      // Set to first week of next month
      termDateRange.currentWeekIndex = 0;
    } else {
      // Stay in current month, just change week
      termDateRange.currentWeekIndex = newIndex;
    }
    
    updateWeekDisplay();
    updateWeekNavigationButtons();
    triggerTimetableLoad();
  }

  /**
   * Navigate months
   */
  function navigateMonth(direction) {
    let newMonth = termDateRange.currentMonth + direction;
    let newYear = termDateRange.currentYear;
    
    // Handle year boundaries
    if (newMonth < 0) {
      newMonth = 11;
      newYear--;
    } else if (newMonth > 11) {
      newMonth = 0;
      newYear++;
    }
    
    // Check if new date is within term range
    const newDate = moment([newYear, newMonth, 1]);
    const termStart = moment([termDateRange.start.year(), termDateRange.start.month(), 1]);
    const termEnd = moment([termDateRange.end.year(), termDateRange.end.month(), 1]);
    
    if (newDate.isBefore(termStart) || newDate.isAfter(termEnd)) {
      return; // Don't navigate outside term range
    }
    
    termDateRange.currentMonth = newMonth;
    termDateRange.currentYear = newYear;
    
    $('#yearDropdown').val(newYear);
    populateMonthsForYear(newYear);
    generateWeeksForMonth();
  }

  /**
   * Update week range display
   */
  function updateWeekDisplay() {
    const $display = $('#weekRangeDisplay');
    
    if (termDateRange.allWeeks.length === 0) {
      $display.text('No weeks available');
      return;
    }
    
    const currentWeek = termDateRange.allWeeks[termDateRange.currentWeekIndex];
    if (currentWeek) {
      const displayText = `${currentWeek.start.format('DD MMM')} - ${currentWeek.end.format('DD MMM YYYY')}`;
      $display.text(displayText);
      
      // Store dates for calender_time_table.js
      const weekRangePicker = document.getElementById('weekRangePicker');
      if (weekRangePicker) {
        $(weekRangePicker).data('start', currentWeek.start.toDate());
        $(weekRangePicker).data('end', currentWeek.end.toDate());
      }
    }
  }

  /**
   * Update week navigation button states
   */
  function updateWeekNavigationButtons() {
    if (!termDateRange.start || !termDateRange.end || termDateRange.allWeeks.length === 0) {
      $('#prevWeekBtn, #nextWeekBtn').prop('disabled', true);
      return;
    }
    
    // Check if we can go to previous week/month
    let canGoPrev = false;
    if (termDateRange.currentWeekIndex > 0) {
      canGoPrev = true;
    } else {
      // Check if previous month is available
      const currentDate = moment([termDateRange.currentYear, termDateRange.currentMonth, 1]);
      const termStart = moment([termDateRange.start.year(), termDateRange.start.month(), 1]);
      canGoPrev = currentDate.isAfter(termStart);
    }
    
    // Check if we can go to next week/month
    let canGoNext = false;
    if (termDateRange.currentWeekIndex < termDateRange.allWeeks.length - 1) {
      canGoNext = true;
    } else {
      // Check if next month is available
      const currentDate = moment([termDateRange.currentYear, termDateRange.currentMonth, 1]);
      const termEnd = moment([termDateRange.end.year(), termDateRange.end.month(), 1]);
      canGoNext = currentDate.isBefore(termEnd);
    }
    
    $('#prevWeekBtn').prop('disabled', !canGoPrev);
    $('#nextWeekBtn').prop('disabled', !canGoNext);
  }

  /**
   * Trigger timetable load
   */
  function triggerTimetableLoad() {
    if (termDateRange.allWeeks.length === 0) return;
    
    // Check if required filters are selected
    const term = $('#term_id_1').val();
    const uniProgram = $('#university_program').val();
    const program = $('#program').val();
    
    if (term && uniProgram && program) {
      // Call the global loadTimetableData function from calender_time_table.js
      if (typeof window.loadTimetableData === 'function') {
        window.loadTimetableData();
      }
    }
  }

  /**
   * Reset date picker
   */
  function resetDatePicker() {
    termDateRange = {
      start: null,
      end: null,
      currentMonth: null,
      currentYear: null,
      allWeeks: [],
      currentWeekIndex: 0
    };
    
    $('#monthDropdown').empty().append('<option value="">Select Month</option>');
    $('#yearDropdown').empty().append('<option value="">Year</option>');
    $('#weekRangeDisplay').text('Select a month to view weeks');
    $('#prevWeekBtn, #nextWeekBtn').prop('disabled', true);
  }

  // Initialize term date picker
  initTermDatePicker();
});