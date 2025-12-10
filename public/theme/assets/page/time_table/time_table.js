'use strict';
loadSelect2();

$(document).ready(function() {
  // Term date range state
  let termDateRange = {
    start: null,
    end: null,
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
          
          // Generate all weeks for the entire term
          generateAllWeeks();
          
          // Find and select current week
          selectCurrentWeek();
          
          // Enable navigation buttons
          updateWeekNavigationButtons();
          
          // Trigger initial load
          triggerTimetableLoad();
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
   * Generate all weeks for the entire term
   */
  function generateAllWeeks() {
    termDateRange.allWeeks = [];
    
    if (!termDateRange.start || !termDateRange.end) return;
    
    // Start from the Monday of the week containing term start date
    let currentWeekStart = termDateRange.start.clone().startOf('isoWeek'); // isoWeek starts on Monday
    
    // If the Monday before term start is too early, use term start date
    if (currentWeekStart.isBefore(termDateRange.start)) {
      currentWeekStart = termDateRange.start.clone();
      // If term doesn't start on Monday, find next Monday
      if (currentWeekStart.isoWeekday() !== 1) {
        currentWeekStart.isoWeekday(1); // Move to Monday
        // If this Monday is after term start, it's the current week's Monday
        if (currentWeekStart.isBefore(termDateRange.start)) {
          currentWeekStart.add(7, 'days');
        }
      }
    }
    
    // Generate weeks until we reach term end
    while (currentWeekStart.isSameOrBefore(termDateRange.end)) {
      let weekStart = currentWeekStart.clone();
      let weekEnd = currentWeekStart.clone().endOf('isoWeek'); // Sunday
      
      // Constrain week end to term end
      if (weekEnd.isAfter(termDateRange.end)) {
        weekEnd = termDateRange.end.clone();
      }
      
      // Only add weeks that have at least some days within the term
      if (weekStart.isSameOrBefore(termDateRange.end)) {
        termDateRange.allWeeks.push({
          start: weekStart,
          end: weekEnd
        });
      }
      
      // Move to next Monday (7 days)
      currentWeekStart.add(7, 'days');
    }
  }

  /**
   * Select the current week (today's week) or first week
   */
  function selectCurrentWeek() {
    if (termDateRange.allWeeks.length === 0) {
      updateWeekDisplay();
      return;
    }
    
    const today = moment();
    let foundCurrentWeek = false;
    
    // Try to find the week that contains today
    for (let i = 0; i < termDateRange.allWeeks.length; i++) {
      const week = termDateRange.allWeeks[i];
      if (today.isBetween(week.start, week.end, null, '[]')) {
        termDateRange.currentWeekIndex = i;
        foundCurrentWeek = true;
        break;
      }
    }
    
    // If today is not within term, default to first week
    if (!foundCurrentWeek) {
      termDateRange.currentWeekIndex = 0;
    }
    
    updateWeekDisplay();
  }

  /**
   * Navigate between weeks
   */
  function navigateWeek(direction) {
    const newIndex = termDateRange.currentWeekIndex + direction;
    
    // Check bounds
    if (newIndex < 0 || newIndex >= termDateRange.allWeeks.length) {
      return; // Don't navigate outside available weeks
    }
    
    termDateRange.currentWeekIndex = newIndex;
    updateWeekDisplay();
    updateWeekNavigationButtons();
    triggerTimetableLoad();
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
      // Format: "08 Dec, 2025 - 14 Dec, 2025" (always showing both years with comma after month)
      const displayText = `${currentWeek.start.format('DD MMM, YYYY')} - ${currentWeek.end.format('DD MMM, YYYY')}`;
      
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
    
    // Disable previous button if at first week
    $('#prevWeekBtn').prop('disabled', termDateRange.currentWeekIndex === 0);
    
    // Disable next button if at last week
    $('#nextWeekBtn').prop('disabled', termDateRange.currentWeekIndex === termDateRange.allWeeks.length - 1);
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
      allWeeks: [],
      currentWeekIndex: 0
    };
    
    $('#weekRangeDisplay').text('Select Term to view weeks');
    $('#prevWeekBtn, #nextWeekBtn').prop('disabled', true);
  }

  // Initialize term date picker
  initTermDatePicker();
});