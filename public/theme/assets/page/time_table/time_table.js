'use strict'; 
loadSelect2(); 
 
let termStartDate = null; 
let termEndDate = null; 
let currentWeekStart = null; 
let currentWeekEnd = null; 
let allWeeks = []; 
let currentWeekIndex = 0; 
let currentPopover = null;
 
window.onload = (function () { 
    initializeTimetable(); 
}); 
 
function initializeTimetable() { 
    const urlParams = new URLSearchParams(window.location.search); 
    const hasDateParams = urlParams.has('start_date') && urlParams.has('end_date'); 
     
    const termId = $('#term_id_1').val(); 
    if (termId) { 
        loadTermDetailsFromSelect(termId, hasDateParams); 
    } 
 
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

    // Close popover when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.timetable-popover, .show-more-courses').length) {
            closePopover();
        }
    });
} 
 
function loadTermDetailsFromSelect(termId, hasDateParams) { 
    const selectedOption = $('#term_id_1 option:selected'); 
     
    termStartDate = selectedOption.data('start-date');  
    termEndDate = selectedOption.data('end-date'); 
     
    if (termStartDate && termEndDate) { 
        generateWeeks(); 
         
        if (hasDateParams) { 
            const urlParams = new URLSearchParams(window.location.search); 
            const urlStartDate = urlParams.get('start_date'); 
            setWeekFromDate(urlStartDate); 
        } else { 
            setCurrentWeek(); 
        } 
         
        updateWeekDisplay(); 
        updateNavigationButtons(); 
         
        searchTimetable(); 
    } else { 
        toastr.error('Term dates not available'); 
        resetWeekNavigation(); 
    } 
} 
 
function generateWeeks() { 
    allWeeks = [];  
     
    const start = moment(termStartDate); 
    const end = moment(termEndDate); 
     
    let weekStart = start.clone().startOf('isoWeek'); 
     
    while (weekStart.isBefore(end) || weekStart.isSame(end)) { 
        let weekEnd = weekStart.clone().endOf('isoWeek'); 
         
        if (weekEnd.isAfter(end)) { 
            weekEnd = end.clone(); 
        } 
         
        allWeeks.push({ 
            start: weekStart.format('YYYY-MM-DD'), 
            end: weekEnd.format('YYYY-MM-DD'), 
            display: `${weekStart.format('MMM DD')} - ${weekEnd.format('MMM DD, YYYY')}` 
        }); 
         
        weekStart = weekStart.add(1, 'week'); 
    } 
} 
 
function setCurrentWeek() { 
    const today = moment(); 
    const termStart = moment(termStartDate);
    const termEnd = moment(termEndDate);
     
    if (today.isBetween(termStart, termEnd, null, '[]')) {
        currentWeekIndex = allWeeks.findIndex(week => { 
            return today.isBetween(week.start, week.end, null, '[]'); 
        }); 
        
        if (currentWeekIndex === -1) {
            currentWeekIndex = 0; 
        }
    } else if (today.isBefore(termStart)) {
        currentWeekIndex = 0;
    } else {
        currentWeekIndex = allWeeks.length - 1;
    }
     
    if (allWeeks.length > 0) { 
        currentWeekStart = allWeeks[currentWeekIndex].start; 
        currentWeekEnd = allWeeks[currentWeekIndex].end; 
    } 
} 
 
function setWeekFromDate(dateStr) { 
    const targetDate = moment(dateStr); 
     
    currentWeekIndex = allWeeks.findIndex(week => { 
        return targetDate.isBetween(week.start, week.end, null, '[]'); 
    }); 
     
    if (currentWeekIndex === -1) { 
        currentWeekIndex = 0; 
    } 
     
    if (allWeeks.length > 0) { 
        currentWeekStart = allWeeks[currentWeekIndex].start; 
        currentWeekEnd = allWeeks[currentWeekIndex].end; 
    } 
} 
 
function navigateWeek(direction) { 
    const newIndex = currentWeekIndex + direction; 
     
    if (newIndex < 0 || newIndex >= allWeeks.length) { 
        return; 
    } 
     
    currentWeekIndex = newIndex; 
    currentWeekStart = allWeeks[currentWeekIndex].start; 
    currentWeekEnd = allWeeks[currentWeekIndex].end; 
     
    updateWeekDisplay(); 
    updateNavigationButtons(); 
     
    searchTimetable(); 
} 
 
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
 
function updateNavigationButtons() { 
    if (allWeeks.length === 0) { 
        $('#prevWeekBtn, #nextWeekBtn').prop('disabled', true); 
        return; 
    } 
     
    $('#prevWeekBtn').prop('disabled', currentWeekIndex === 0); 
    $('#nextWeekBtn').prop('disabled', currentWeekIndex === allWeeks.length - 1); 
} 
 
function resetWeekNavigation() {  
    termStartDate = null; 
    termEndDate = null; 
    currentWeekStart = null; 
    currentWeekEnd = null; 
    allWeeks = []; 
    currentWeekIndex = 0; 
     
    $('#weekRangeDisplay').text('Select Term to view weeks'); 
    $('#prevWeekBtn, #nextWeekBtn').prop('disabled', true); 
     
    renderEmptyTimetable(); 
} 
 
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
     
    showLoadingState(); 
     
    $.ajax({ 
        url: time_table_index, 
        method: 'POST', 
        data: { 
            _token: $('meta[name="csrf-token"]').attr('content'), 
            fetch_timetable: true, 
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

function renderTimetable(data) {
    const periodSchedule = data.period_schedule || [];
    const timetableData = data.timetable_data || [];
    const weekDates = data.week_dates || {};
    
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
            
            const dayData = timetableData.find(d => d.day === day);
            const displayDate = dayData?.date || weekDates[day] || '-';
            const formattedDate = displayDate !== '-' ? moment(displayDate).format('Do MMM') : '-';
            const fullDate = displayDate !== '-' ? moment(displayDate).format('MMMM D, YYYY') : '';
            
            bodyHtml += `
                <th class="table-light align-top p-2" style="font-size: 0.8rem;">
                    <div class="fw-bold">${dayNames[day]}</div>
                    <small class="text-muted" style="font-size: 0.65rem;">${formattedDate}</small>
                </th>
            `;
            
            periodSchedule.forEach(period => {
                const cellId = `cell-${day}-${period.period_id}`;
                bodyHtml += `<td class="align-top p-1 position-relative" id="${cellId}" data-period="${period.period_id}" data-day="${day}" style="font-size: 0.75rem;">`;
                
                if (dayData) {
                    const periodData = dayData.periods.find(p => p.period_id === period.period_id);
                    
                    if (periodData && periodData.courses && periodData.courses.length > 0) {
                        const maxDisplay = 2;
                        const totalCourses = periodData.courses.length;
                        
                        periodData.courses.slice(0, maxDisplay).forEach(course => {
                            bodyHtml += renderCourseCard(course);
                        });
                        
                        const remaining = totalCourses - maxDisplay;
                        if (remaining > 0) {
                            const allCoursesJson = JSON.stringify(periodData.courses).replace(/"/g, '&quot;');
                            bodyHtml += `
                                <div class="text-center mt-1">
                                    <a href="javascript:void(0);" 
                                       class="show-more-courses text-primary" 
                                       style="font-size: 0.7rem; cursor: pointer; text-decoration: none;"
                                       data-cell-id="${cellId}"
                                       data-courses='${allCoursesJson}'
                                       data-day="${dayNames[day]}"
                                       data-full-date="${fullDate}"
                                       data-period="${period.period_name}"
                                       data-time="${period.display_time}">
                                        +${remaining} more
                                    </a>
                                </div>
                            `;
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
    attachShowMoreEvents();
}

function renderCourseCard(course) {
    let html = '<div class="badge bg-label-primary mb-1 d-block text-start p-1" style="font-size: 0.7rem; white-space: normal;">';
    html += `<div class="fw-semibold">${escapeHtml(course.course_name)}</div>`;
    html += `<small class="d-block" style="font-size: 0.65rem;">${escapeHtml(course.course_code)}</small>`;
    
    if (course.section_name) {
        html += `<small class="d-block" style="font-size: 0.65rem;">Sec ${escapeHtml(course.section_name)}</small>`;
    }
    
    html += '</div>';
    return html;
}

function closePopover() {
    if (currentPopover) {
        currentPopover.remove();
        currentPopover = null;
    }
}

function attachShowMoreEvents() {
    $(document).off('click', '.show-more-courses').on('click', '.show-more-courses', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        closePopover();
        
        const $link = $(this);
        const cellId = $link.data('cell-id');
        const courses = $link.data('courses');
        const day = $link.data('day');
        const fullDate = $link.data('full-date');
        const period = $link.data('period');
        const time = $link.data('time');
        const $cell = $('#' + cellId);
        
        // Get cell position
        const cellOffset = $cell.offset();
        const cellWidth = $cell.outerWidth();
        
        // Build popover content - matching FullCalendar style exactly
        let popoverContent = '';
        courses.forEach((course) => {
            popoverContent += `
                <div class="fc-daygrid-event-harness" style="margin-bottom: 3px;">
                    <a tabindex="0" class="fc-event fc-event-start fc-event-end fc-daygrid-event fc-daygrid-block-event" style="
                        display: block;
                        text-decoration: none;
                        color: #3788d8;
                        background-color: rgba(55, 136, 216, 0.1);
                        border-left: 3px solid #3788d8;
                        padding: 3px 6px;
                        border-radius: 2px;
                        cursor: pointer;
                    ">
                        <div class="fc-event-main" style="display: flex; flex-direction: column;">
                            <div class="fc-event-title" style="font-weight: 500; font-size: 11px; margin-bottom: 1px;">
                                ${escapeHtml(course.course_name)}
                            </div>
                            <div style="font-size: 10px; color: #666; margin-bottom: 1px;">
                                ${escapeHtml(course.course_code)}
                            </div>
            `;
            
            if (course.section_name) {
                popoverContent += `
                    <div style="font-size: 10px; color: #666; margin-bottom: 1px;">
                        Sec: ${escapeHtml(course.section_name)}
                    </div>
                `;
            }
            
            if (course.teacher_name) {
                popoverContent += `
                    <div style="font-size: 10px; color: #666; margin-bottom: 1px;">
                        <i class="ti ti-user" style="font-size: 9px;"></i> ${escapeHtml(course.teacher_name)}
                    </div>
                `;
            }
            
            if (course.room_name) {
                popoverContent += `
                    <div style="font-size: 10px; color: #666;">
                        <i class="ti ti-map-pin" style="font-size: 9px;"></i> ${escapeHtml(course.room_name)}
                    </div>
                `;
            }
            
            popoverContent += `
                        </div>
                    </a>
                </div>
            `;
        });
        
        // Create popover with FullCalendar styling
        const popover = $(`
            <div class="timetable-popover fc-popover fc-more-popover fc-day" style="
                position: absolute;
                z-index: 9999;
                background: white;
                border: 1px solid rgba(0, 0, 0, 0.15);
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
                min-width: 220px;
                max-width: 280px;
                border-radius: 3px;
                font-size: 12px;
            ">
                <div class="fc-popover-header" style="
                    padding: 6px 10px;
                    background: #f8f9fa;
                    border-bottom: 1px solid #e9ecef;
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    border-radius: 3px 3px 0 0;
                ">
                    <span class="fc-popover-title" style="font-size: 12px; font-weight: 600; color: #333;">
                        ${fullDate}
                    </span>
                    <span class="fc-popover-close" title="Close" style="
                        cursor: pointer;
                        font-size: 16px;
                        line-height: 1;
                        color: #999;
                        font-weight: 300;
                        padding: 0 4px;
                    ">&times;</span>
                </div>
                <div class="fc-popover-body" style="
                    padding: 6px;
                    max-height: 300px;
                    overflow-y: auto;
                ">
                    <div style="margin-bottom: 6px; padding: 3px 6px; background: #e8f4f8; border-radius: 2px;">
                        <div style="font-size: 11px; font-weight: 500; color: #333;">${period}</div>
                        <div style="font-size: 10px; color: #666;">${time}</div>
                    </div>
                    ${popoverContent}
                </div>
            </div>
        `);
        
        // Position popover
        $('body').append(popover);
        
        // Position below the cell (from the top of the cell)
        let top = cellOffset.top;
        let left = cellOffset.left;
        
        // Adjust if popover goes off screen
        const popoverWidth = popover.outerWidth();
        const popoverHeight = popover.outerHeight();
        const windowWidth = $(window).width();
        const windowHeight = $(window).height();
        const scrollTop = $(window).scrollTop();
        
        // Adjust horizontal position if goes off right side of screen
        if (left + popoverWidth > windowWidth - 15) {
            left = windowWidth - popoverWidth - 15;
        }
        
        // Check if there's enough space below the cell
        if (top + popoverHeight > scrollTop + windowHeight - 20) {
            // Not enough space below, position above the cell
            top = cellOffset.top - popoverHeight - 2;
        }
        
        popover.css({
            top: top + 'px',
            left: left + 'px'
        });
        
        currentPopover = popover;
        
        // Close button handler
        popover.find('.fc-popover-close').on('click', function() {
            closePopover();
        });
    });
}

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

function escapeHtml(text) {
    if (!text) return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, m => map[m]);
}