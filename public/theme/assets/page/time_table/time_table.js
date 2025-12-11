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
        searchTimetable();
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
        
        // Auto-search on term change
        searchTimetable();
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
    let weekStart = start.clone().startOf('isoWeek');
    
    while (weekStart.isBefore(end) || weekStart.isSame(end)) {
        let weekEnd = weekStart.clone().endOf('isoWeek');
        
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
    
    // Search with new week
    searchTimetable();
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
    renderEmptyTimetable();
}

// AJAX search function
function searchTimetable() {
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
    
    // Show loading state
    showLoadingState();
    
    // AJAX request to same route with fetch_timetable flag
    $.ajax({
        url: time_table_index, // Use current route
        method: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            fetch_timetable: true, // Flag to identify AJAX request
            term_id: termId,
            university_program_id: universityProgramId,
            program_id: programId,
            course_id: courseId,
            section_id: sectionId,
            teacher_id: teacherId,
            start_date: currentWeekStart,
            end_date: currentWeekEnd
        },
        success: function(response) {
            if (response.success) {
                renderTimetable(response.data);
                toastr.success('Timetable loaded successfully');
            } else {
                toastr.error(response.message || 'Failed to load timetable');
                renderEmptyTimetable();
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error);
            toastr.error('Error loading timetable. Please try again.');
            renderEmptyTimetable();
        }
    });
}

// Show loading state
function showLoadingState() {
    $('#timetableBody').html(`
        <tr>
            <td colspan="100%" class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3 text-muted">Loading timetable...</p>
            </td>
        </tr>
    `);
}

// Render timetable data
function renderTimetable(data) {
    const periodSchedule = data.period_schedule || [];
    const timetableData = data.timetable_data || [];
    const weekDates = data.week_dates || {};
    
    // Update table header
    let headerHtml = '<tr><th class="fw-bold" style="min-width: 80px; max-width: 100px;">Day / Period</th>';
    
    if (periodSchedule.length > 0) {
        periodSchedule.forEach(period => {
            headerHtml += `
                <th class="text-center" style="min-width: 100px; max-width: 130px;">
                    <div class="fw-bold small text-uppercase">${period.period_name}</div>
                    <small class="text-muted" style="font-size: 0.7rem;">${period.display_time}</small>
                </th>
            `;
        });
    }
    headerHtml += '</tr>';
    $('#timetableGrid thead').html(headerHtml);
    
    // Build table body
    const days = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
    const dayNames = {
        'mon': 'Monday',
        'tue': 'Tuesday',
        'wed': 'Wednesday',
        'thu': 'Thursday',
        'fri': 'Friday',
        'sat': 'Saturday',
        'sun': 'Sunday'
    };
    
    let bodyHtml = '';
    
    if (periodSchedule.length > 0) {
        days.forEach(day => {
            bodyHtml += '<tr>';
            
            // Day column
            const dayData = timetableData.find(d => d.day === day);
            const displayDate = dayData?.date || weekDates[day] || '-';
            const formattedDate = displayDate !== '-' ? moment(displayDate).format('Do MMM') : '-';
            
            bodyHtml += `
                <th class="table-light align-top p-2" style="font-size: 0.8rem;">
                    <div class="fw-bold">${dayNames[day]}</div>
                    <small class="text-muted" style="font-size: 0.65rem;">${formattedDate}</small>
                </th>
            `;
            
            // Period columns
            periodSchedule.forEach(period => {
                bodyHtml += `<td class="align-top p-1" data-period="${period.period_id}" data-day="${day}" style="font-size: 0.75rem;">`;
                
                if (dayData) {
                    const periodData = dayData.periods.find(p => p.period_id === period.period_id);
                    
                    if (periodData && periodData.courses && periodData.courses.length > 0) {
                        const maxDisplay = 2;
                        const totalCourses = periodData.courses.length;
                        
                        periodData.courses.slice(0, maxDisplay).forEach(course => {
                            bodyHtml += `
                                <div class="badge bg-label-primary mb-1 d-block text-start p-1" style="font-size: 0.7rem; white-space: normal;">
                                    <div class="fw-semibold">${escapeHtml(course.course_name)}</div>
                                    <small class="d-block" style="font-size: 0.65rem;">${escapeHtml(course.course_code)}</small>
                            `;
                            
                            if (course.section_name) {
                                bodyHtml += `<small class="d-block" style="font-size: 0.65rem;">Sec ${escapeHtml(course.section_name)}</small>`;
                            }
                            
                            bodyHtml += '</div>';
                        });
                        
                        const remaining = totalCourses - maxDisplay;
                        if (remaining > 0) {
                            bodyHtml += `<div class="text-center text-muted mt-1" style="font-size: 0.65rem;">+${remaining} more</div>`;
                        }
                    } else {
                        bodyHtml += '<div class="text-center text-muted py-2" style="font-size: 0.7rem;">-</div>';
                    }
                } else {
                    bodyHtml += '<div class="text-center text-muted py-2" style="font-size: 0.7rem;">-</div>';
                }
                
                bodyHtml += '</td>';
            });
            
            bodyHtml += '</tr>';
        });
    } else {
        bodyHtml = renderEmptyTimetable(true);
    }
    
    $('#timetableBody').html(bodyHtml);
}

// Render empty timetable
function renderEmptyTimetable(returnHtml = false) {
    const html = `
        <tr>
            <td colspan="100%" class="text-center py-4 text-muted">
                <i class="ti ti-calendar-off ti-lg mb-2 d-block"></i>
                <p class="mb-0">No timetable data available. Please select filters and search.</p>
            </td>
        </tr>
    `;
    
    if (returnHtml) {
        return html;
    }
    
    $('#timetableBody').html(html);
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}