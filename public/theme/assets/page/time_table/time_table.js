'use strict';
loadSelect2();

let termStartDate = null;
let termEndDate = null;
let currentWeekStart = null;
let currentWeekEnd = null;
let allWeeks = [];
let currentWeekIndex = 0;

window.onload = (function () {
    initializeTimetable();
});

function initializeTimetable() {
    // Check if URL has date parameters
    const urlParams = new URLSearchParams(window.location.search);
    const hasDateParams = urlParams.has('start_date') && urlParams.has('end_date');
    
    // Load term details on page load if term is selected
    const termId = $('#term_id_1').val();
    if (termId) {
        loadTermDetailsFromSelect(termId, hasDateParams);
    }

    // Event listeners
    $('#term_id_1').on('change', function() {
        const termId = $(this).val();
        if (termId) {
            loadTermDetailsFromSelect(termId, false);
        } else {
            resetWeekNavigation();
        }
    });

    $('#prevWeekBtn').on('click', function() {
        navigateWeek(-1);
    });

    $('#nextWeekBtn').on('click', function() {
        navigateWeek(1);
    });

    $('.calender_filter_data').on('click', function() {
        reloadPage();
    });
}

// Load term details from select option data attributes
function loadTermDetailsFromSelect(termId, hasDateParams) {
    const selectedOption = $('#term_id_1 option:selected');
    
    termStartDate = selectedOption.data('start-date');
    termEndDate = selectedOption.data('end-date');
    
    if (termStartDate && termEndDate) {
        generateWeeks();
        
        // If URL has date parameters, find that week, otherwise set current week
        if (hasDateParams) {
            const urlParams = new URLSearchParams(window.location.search);
            const urlStartDate = urlParams.get('start_date');
            setWeekFromDate(urlStartDate);
        } else {
            setCurrentWeek();
        }
        
        updateWeekDisplay();
        updateNavigationButtons();
    } else {
        toastr.error('Term dates not available');
        resetWeekNavigation();
    }
}

// Generate all weeks from term start to end date
function generateWeeks() {
    allWeeks = [];
    
    const start = moment(termStartDate);
    const end = moment(termEndDate);
    
    // Find the first Monday on or before term start date
    let weekStart = start.clone().startOf('isoWeek'); // ISO week starts on Monday
    
    while (weekStart.isBefore(end) || weekStart.isSame(end)) {
        let weekEnd = weekStart.clone().endOf('isoWeek'); // Sunday
        
        // If week end is after term end, use term end date
        if (weekEnd.isAfter(end)) {
            weekEnd = end.clone();
        }
        
        allWeeks.push({
            start: weekStart.format('YYYY-MM-DD'),
            end: weekEnd.format('YYYY-MM-DD'),
            display: `${weekStart.format('MMM DD')} - ${weekEnd.format('MMM DD, YYYY')}`
        });
        
        // Move to next week
        weekStart = weekStart.add(1, 'week');
    }
}

// Set current week based on today's date
function setCurrentWeek() {
    const today = moment();
    
    // Find which week contains today's date
    currentWeekIndex = allWeeks.findIndex(week => {
        return today.isBetween(week.start, week.end, null, '[]');
    });
    
    // If today is not within term dates, use first week
    if (currentWeekIndex === -1) {
        currentWeekIndex = 0;
    }
    
    // Set current week start and end
    if (allWeeks.length > 0) {
        currentWeekStart = allWeeks[currentWeekIndex].start;
        currentWeekEnd = allWeeks[currentWeekIndex].end;
    }
}

// Set week based on a specific date from URL
function setWeekFromDate(dateStr) {
    const targetDate = moment(dateStr);
    
    // Find which week contains this date
    currentWeekIndex = allWeeks.findIndex(week => {
        return targetDate.isBetween(week.start, week.end, null, '[]');
    });
    
    // If date not found in any week, use first week
    if (currentWeekIndex === -1) {
        currentWeekIndex = 0;
    }
    
    // Set current week start and end
    if (allWeeks.length > 0) {
        currentWeekStart = allWeeks[currentWeekIndex].start;
        currentWeekEnd = allWeeks[currentWeekIndex].end;
    }
}

// Navigate to previous/next week
function navigateWeek(direction) {
    const newIndex = currentWeekIndex + direction;
    
    // Check bounds
    if (newIndex < 0 || newIndex >= allWeeks.length) {
        return;
    }
    
    currentWeekIndex = newIndex;
    currentWeekStart = allWeeks[currentWeekIndex].start;
    currentWeekEnd = allWeeks[currentWeekIndex].end;
    
    // Update UI
    updateWeekDisplay();
    updateNavigationButtons();
    
    // Reload page with new week dates
    reloadPage();
}

// Update week display text
function updateWeekDisplay() {
    if (allWeeks.length > 0 && currentWeekIndex >= 0) {
        $('#weekRangeDisplay').html(`
            <i class="ti ti-calendar me-2"></i>
            <strong>${allWeeks[currentWeekIndex].display}</strong>
        `);
    } else {
        $('#weekRangeDisplay').text('Select Term to view weeks');
    }
}

// Update navigation button states
function updateNavigationButtons() {
    if (allWeeks.length === 0) {
        $('#prevWeekBtn, #nextWeekBtn').prop('disabled', true);
        return;
    }
    
    // Enable/disable based on position
    $('#prevWeekBtn').prop('disabled', currentWeekIndex === 0);
    $('#nextWeekBtn').prop('disabled', currentWeekIndex === allWeeks.length - 1);
}

// Reset week navigation
function resetWeekNavigation() {
    termStartDate = null;
    termEndDate = null;
    currentWeekStart = null;
    currentWeekEnd = null;
    allWeeks = [];
    currentWeekIndex = 0;
    
    $('#weekRangeDisplay').text('Select Term to view weeks');
    $('#prevWeekBtn, #nextWeekBtn').prop('disabled', true);
    
    // Clear timetable
    $('#timetableBody').html(`
        <tr>
            <td colspan="100%" class="text-center py-4 text-muted">
                <i class="ti ti-calendar-off ti-lg mb-2 d-block"></i>
                <p class="mb-0">No timetable data available. Please select filters and search.</p>
            </td>
        </tr>
    `);
}

// Reload page with current filters and week dates
function reloadPage() {
    const termId = $('#term_id_1').val();
    const universityProgramId = $('#university_program').val();
    const programId = $('#program').val();
    const courseId = $('#course').val();
    const sectionId = $('#section').val();
    const teacherId = $('#teacher').val();
    
    if (!termId || !universityProgramId || !programId) {
        toastr.warning('Please select Term, Program, and Semester');
        return;
    }
    
    if (!currentWeekStart || !currentWeekEnd) {
        toastr.warning('Week range not set. Please select a term.');
        return;
    }
    
    // Build URL with query parameters
    const params = new URLSearchParams({
        term_id: termId,
        university_program_id: universityProgramId,
        program_id: programId,
        start_date: currentWeekStart,
        end_date: currentWeekEnd
    });
    
    if (courseId) params.append('course_id', courseId);
    if (sectionId) params.append('section_id', sectionId);
    if (teacherId) params.append('teacher_id', teacherId);
    
    // Reload the page with parameters
    window.location.href = window.location.pathname + '?' + params.toString();
}