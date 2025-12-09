'use strict';

/**
 * Calendar Timetable Implementation
 * Author: Based on App Calendar by Sampurna Ghosh
 * Provides a week-view timetable with periods and subjects
 */

$(document).ready(function() {
  (function () {
    // Configuration
    const config = {
      periods: 9, // Default number of periods
      daysOfWeek: ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
      colors: [
        '#E8E3FF', '#FFE8E3', '#E3F5FF', '#FFE3F5', '#E3FFE8', 
        '#FFF5E3', '#F5E3FF', '#E3FFFF', '#FFE3E3'
      ]
    };

    // DOM Elements
    const calendarEl = document.getElementById('calendar');
    const addEventSidebar = document.getElementById('addEventSidebar');
    const btnDeleteEvent = document.querySelector('.btn-delete-event');
    const eventTitleHtml = document.querySelector('#eventTitleHtml');
    const eventTime = document.querySelector('#eventTime');
    const eventType = document.querySelector('#eventType');
    const eventCenter = document.querySelector('#eventCenter');
    const eventInstructor = document.querySelector('#eventInstructor');
    const eventProgram = document.querySelector('#eventProgram');
    const eventCourse = document.querySelector('#eventCourse');
    const eventSection = document.querySelector('#eventSection');
    const eventGroup = document.querySelector('#eventGroup');
    const eventProgram_parent = document.querySelector('.eventProgram_parent');
    const eventCourse_parent = document.querySelector('.eventCourse_parent');
    const eventSection_parent = document.querySelector('.eventSection_parent');
    const eventGroup_parent = document.querySelector('.eventGroup_parent');
    const btnJoin = document.querySelector('.btn-join');
    const markAttendance = document.querySelector('.mark-attendance');

    // State
    const state = {
      currentWeek: null,
      selectedFilters: {},
      timetableData: [],
      periodSchedule: [], // Store period schedule data
      currentEventToUpdate: null
    };

    // Init Bootstrap Offcanvas
    let bsAddEventSidebar;
    if (addEventSidebar) {
      bsAddEventSidebar = new bootstrap.Offcanvas(addEventSidebar);
    }

    /**
     * Initialize Calendar Timetable
     */
    function initCalendar() {
      setCurrentWeek();
      setupEventListeners();
      
      // Auto-load timetable data on page load with initial filters
      loadTimetableData();
    }

    /**
     * Set Current Week
     */
    function setCurrentWeek() {
      const now = new Date();
      const startOfWeek = new Date(now);
      const day = now.getDay();
      const diff = day === 0 ? -6 : 1 - day; // Adjust for Monday start
      startOfWeek.setDate(now.getDate() + diff);
      startOfWeek.setHours(0, 0, 0, 0);
      
      const endOfWeek = new Date(startOfWeek);
      endOfWeek.setDate(startOfWeek.getDate() + 6);
      endOfWeek.setHours(23, 59, 59, 999);
      
      state.currentWeek = {
        start: startOfWeek,
        end: endOfWeek
      };
    }

    /**
     * Setup Event Listeners
     */
    function setupEventListeners() {
      // Filter change listeners - auto-load data when filters change
      $('#term_id_1, #university_program, #program, #course, #section, #teacher, #department').on('change', function() {
        // Check if required fields are filled
        const term = $('#term_id_1').val();
        const uniProgram = $('#university_program').val();
        const program = $('#program').val();
        
        // Only auto-load if required fields are filled
        if (term && uniProgram && program) {
          loadTimetableData();
        }
      });

      // Search button
      $('.calender_filter_data').on('click', loadTimetableData);

      // Clear filters button
      $('#clearFilters').on('click', clearFilters);

      // Delete event
      if (btnDeleteEvent) {
        btnDeleteEvent.addEventListener('click', function() {
          if (state.currentEventToUpdate) {
            removeEvent(state.currentEventToUpdate.id);
          }
        });
      }

      // Setup week navigation
      setupWeekNavigation();
    }

    /**
     * Clear all filters
     */
    function clearFilters() {
      // Reset all select2 dropdowns
      $('#term_id_1, #university_program, #program, #course, #section, #teacher').val(null).trigger('change');
      
      // Re-enable search button
      $('#search').prop('disabled', false);
      
      // Clear calendar
      $('.period-cell').html('<div class="period-placeholder text-center text-muted">-</div>');
      state.timetableData = [];
      state.periodSchedule = [];
      
      // Load with empty filters
      loadTimetableData();
    }

    /**
     * Setup Week Navigation
     */
    function setupWeekNavigation() {
      // Initialize Flatpickr for date range
      const weekRangePicker = document.getElementById('weekRangePicker');
      if (weekRangePicker && typeof flatpickr !== 'undefined') {
        flatpickr(weekRangePicker, {
          mode: 'range',
          dateFormat: 'd M Y',
          defaultDate: [state.currentWeek.start, state.currentWeek.end],
          onChange: function(selectedDates) {
            if (selectedDates.length === 2) {
              state.currentWeek.start = selectedDates[0];
              state.currentWeek.end = selectedDates[1];
              renderCalendar();
              // Reload data when week changes
              loadTimetableData();
            }
          }
        });
      }

      updateWeekDisplay();
    }

    /**
     * Update Week Display
     */
    function updateWeekDisplay() {
      const weekRangePicker = document.getElementById('weekRangePicker');
      if (weekRangePicker && weekRangePicker._flatpickr) {
        weekRangePicker._flatpickr.setDate([state.currentWeek.start, state.currentWeek.end]);
      }
    }

    /**
     * Render Calendar
     */
    function renderCalendar() {
      if (!calendarEl) return;

      const tableHTML = `
        <div class="table-responsive">
          <table class="table table-bordered timetable-calendar mb-0" style="table-layout: fixed;">
            <thead>
              <tr>
                <th class="text-center align-middle bg-light" style="width: 120px; padding: 12px 8px; position: sticky; left: 0; z-index: 10; background-color: #f8f9fa !important;">
                  <div class="fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px; margin-bottom: 4px;">DAY</div>
                  <small class="text-muted d-block" style="font-size: 0.7rem;">DATE</small>
                </th>
                ${generatePeriodHeaders()}
              </tr>
            </thead>
            <tbody id="timetableBody">
              ${generateDayRows()}
            </tbody>
          </table>
        </div>
      `;

      calendarEl.innerHTML = tableHTML;
      loadTooltip();
    }

    /**
     * Generate Period Headers dynamically from period schedule
     */
    function generatePeriodHeaders() {
      let html = '';
      
      // Use period schedule if available, otherwise use default
      if (state.periodSchedule && state.periodSchedule.length > 0) {
        state.periodSchedule.forEach((period, index) => {
          html += `
            <th class="text-center align-middle bg-light" style="min-width: 140px; padding: 12px 8px;">
              <div class="fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px; margin-bottom: 4px;">${period.period_name || `PERIOD ${index + 1}`}</div>
              <small class="text-muted d-block" style="font-size: 0.7rem;">${period.display_time || `${index + 1} hour(s)`}</small>
            </th>
          `;
        });
      } else {
        // Fallback: generate default period headers
        for (let period = 1; period <= config.periods; period++) {
          html += `
            <th class="text-center align-middle bg-light" style="min-width: 140px; padding: 12px 8px;">
              <div class="fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px; margin-bottom: 4px;">PERIOD ${period}</div>
              <small class="text-muted d-block" style="font-size: 0.7rem;">${period} hour(s)</small>
            </th>
          `;
        }
      }
      return html;
    }

    /**
     * Generate Day Rows
     */
    function generateDayRows() {
      return config.daysOfWeek.map((day, dayIndex) => {
        const date = new Date(state.currentWeek.start);
        date.setDate(date.getDate() + dayIndex);
        const dateStr = moment(date).format('Do MMM YYYY');
        
        return `
          <tr>
            <td class="text-center align-middle bg-light" style="padding: 12px 8px; position: sticky; left: 0; z-index: 5; background-color: #f8f9fa !important; border-right: 2px solid #dee2e6;">
              <div class="fw-bold" style="font-size: 0.85rem;">${day}</div>
              <small class="text-muted d-block" style="font-size: 0.7rem;">${dateStr}</small>
            </td>
            ${generatePeriodCells(dayIndex)}
          </tr>
        `;
      }).join('');
    }

    /**
     * Generate Period Cells for a Day
     */
    function generatePeriodCells(dayIndex) {
      let html = '';
      // Determine number of periods based on period schedule
      const periodCount = state.periodSchedule && state.periodSchedule.length > 0 
        ? state.periodSchedule.length 
        : config.periods;
      
      for (let period = 1; period <= periodCount; period++) {
        html += `
          <td class="period-cell p-2" 
              data-period="${period}" 
              data-day="${dayIndex}"
              style="min-height: 90px; vertical-align: top;">
            <div class="period-placeholder text-center text-muted">-</div>
          </td>
        `;
      }
      return html;
    }

    /**
     * Load Timetable Data
     */
    function loadTimetableData() {
      // Get all filter values
      const filters = {
        term_id: $('#term_id_1').val(),
        university_program_id: $('#university_program').val(),
        program_id: $('#program').val(),
        course_id: $('#course').val(),
        section_id: $('#section').val(),
        teacher_id: $('#teacher').val(),
        department_id: $('#department').val(),
        start_date: moment(state.currentWeek.start).format('YYYY-MM-DD'),
        end_date: moment(state.currentWeek.end).format('YYYY-MM-DD')
      };

      // Validate required fields
      if (!filters.term_id || !filters.university_program_id || !filters.program_id) {
        // Show error message
        toastr.error('Please select Term, Program, and Semester to view timetable');
        return;
      }

      showLoading();

      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: fetch_events,
        type: 'GET',
        data: filters,
        dataType: 'json',
        success: function(response) {
          hideLoading();
          
          // Store period schedule
          if (response.period_schedule) {
            state.periodSchedule = response.period_schedule;
          } else {
            state.periodSchedule = [];
          }
          
          // Handle both response formats
          const data = response.success ? response.data : response.events;
          
          if (data && Array.isArray(data)) {
            state.timetableData = data;
            // Re-render calendar with updated period headers
            renderCalendar();
            populateTimetable(data);
          } else {
            toastr.error('Failed to load timetable data');
            console.error('Invalid response format:', response);
          }
        },
        error: function(xhr, status, error) {
          hideLoading();
          console.error('Error loading timetable:', error);
          toastr.error('Failed to load timetable data');
        }
      });
    }

    /**
     * Populate Timetable with Data
     */
    function populateTimetable(data) {
      // Clear existing data
      $('.period-cell').html('<div class="period-placeholder text-center text-muted">-</div>');

      if (!data || !Array.isArray(data) || data.length === 0) {
        // Show empty state
        $('.period-cell').html('<div class="period-placeholder text-center text-muted">No classes scheduled</div>');
        return;
      }

      data.forEach((item, index) => {
        const eventDate = moment(item.start);
        const dayIndex = eventDate.day() - 1; // Adjust for Monday start (0-5)
        
        // Handle Sunday (day 0 in moment, which becomes -1 after -1)
        if (dayIndex < 0 || dayIndex >= config.daysOfWeek.length) {
          return; // Skip if not in our week range (Sunday or out of range)
        }

        const period = item.period || 1;
        const cell = $(`.period-cell[data-period="${period}"][data-day="${dayIndex}"]`);
        
        if (cell.length) {
          const color = config.colors[index % config.colors.length];
          const eventHTML = createEventCard(item, color);
          cell.html(eventHTML);
        } else {
          // Log if cell not found (for debugging)
          console.warn(`Cell not found for period ${period}, day ${dayIndex}`);
        }
      });

      loadTooltip();
    }

    /**
     * Create Event Card HTML
     */
    function createEventCard(event, bgColor) {
      const title = event.title || event.subject_name || 'Class';
      const courseName = event.extendedProps?.course_name || event.course_name || '';
      const sectionName = event.extendedProps?.section_name || event.section_name || '';
      const instructorName = event.extendedProps?.instructor_name || event.instructor_name || '';
      const startTime = moment(event.start).format('h:mm A');
      const endTime = moment(event.end).format('h:mm A');
      
      // Get period time from schedule if available
      let periodInfo = '';
      if (state.periodSchedule && state.periodSchedule.length > 0 && event.period) {
        const periodIndex = event.period - 1;
        if (state.periodSchedule[periodIndex]) {
          periodInfo = state.periodSchedule[periodIndex].display_time;
        }
      }
      
      return `
        <div class="event-card p-2 rounded h-100" 
             style="background-color: ${bgColor}; cursor: pointer; min-height: 80px; border: 1px solid rgba(0,0,0,0.05);"
             data-event-id="${event.id}"
             onclick="window.showEventDetails(${event.id})">
          <div class="fw-bold text-primary mb-1" 
               style="font-size: 0.8rem; line-height: 1.2;"
               data-bs-toggle="tooltip" 
               title="${title}">
            ${truncateText(title, 18)}
          </div>
          ${sectionName ? `<div class="small text-dark mb-1" style="font-size: 0.75rem; line-height: 1.2;">${truncateText(sectionName, 15)}</div>` : ''}
          <div class="small text-muted" style="font-size: 0.7rem; line-height: 1.2;">
            <div>${truncateText(courseName, 20)}</div>
            <div class="mt-1"><i class="ti ti-clock"></i> ${startTime}${periodInfo ? ` (${periodInfo})` : ''}</div>
          </div>
        </div>
      `;
    }

    /**
     * Truncate Text
     */
    function truncateText(text, maxLength) {
      if (!text) return '';
      return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
    }

    /**
     * Show Event Details
     */
    window.showEventDetails = function(eventId) {
      const event = state.timetableData.find(e => e.id == eventId);
      if (!event || !bsAddEventSidebar) return;

      state.currentEventToUpdate = event;

      // Populate event details
      if (eventTitleHtml) eventTitleHtml.textContent = event.title || 'Event';
      
      // Event Type
      if (eventType) {
        const routineCategory = event.extendedProps?.routine_categories === 'exam' ? 'Exam' : 'Class';
        const routineType = event.extendedProps?.routine_type || 'off';
        const typeClass = routineType === 'on' ? 'bg-label-warning' : 'bg-label-primary';
        const typeText = routineType === 'on' ? 'Online' : 'Offline';
        eventType.innerHTML = `<small class="badge ${typeClass}">${typeText} ${routineCategory}</small>`;
      }

      // Event Time
      if (eventTime) {
        const startMoment = moment(event.start);
        const endMoment = moment(event.end);
        
        if (startMoment.format('DD MMMM YYYY') === endMoment.format('DD MMMM YYYY')) {
          eventTime.innerHTML = `${startMoment.format('DD MMMM YYYY')} (${startMoment.format('h:mm A')} - ${endMoment.format('h:mm A')})`;
        } else {
          eventTime.innerHTML = `${startMoment.format('DD MMMM YYYY')} - ${endMoment.format('DD MMMM YYYY')} (${startMoment.format('h:mm A')} - ${endMoment.format('h:mm A')})`;
        }
      }

      // Join Button and Recording
      if (btnJoin) {
        btnJoin.innerHTML = '';
        const startDiff = moment().diff(event.start, 'minutes');
        const endDiff = moment().diff(event.end, 'minutes');
        const routineCategory = event.extendedProps?.routine_categories === 'exam' ? 'Exam' : 'Class';
        
        if (event.extendedProps?.routine_type === 'on') {
          if (startDiff >= 0 && endDiff <= 0) {
            btnJoin.innerHTML = `<button class="btn btn-primary btn-sm waves-effect waves-light me-2" id="adminZoomMeet" data-routine_id="${event.id}">Join</button>`;
          } else if (endDiff > 0 && routineCategory === 'Class') {
            if (event.extendedProps?.is_conducted === 'n') {
              btnJoin.innerHTML = '<button class="btn btn-secondary btn-sm waves-effect waves-light me-2 disabled">View Recording</button>';
            } else if (event.extendedProps?.downloadRecordingLink) {
              btnJoin.innerHTML = `<button class="btn btn-primary btn-sm btn-download-recording-event waves-effect waves-light me-2" data-id="${event.id}" data-action="${event.extendedProps.downloadRecordingLink}">Download Recording</button>`;
            }
          }
        }
      }

      // Mark Attendance
      if (markAttendance) {
        markAttendance.innerHTML = '';
        const startDiff = moment().diff(event.start, 'minutes');
        const routineCategory = event.extendedProps?.routine_categories === 'exam' ? 'Exam' : 'Class';
        
        if (startDiff >= 0 && routineCategory === 'Class' && event.extendedProps?.attandenceLink) {
          markAttendance.innerHTML = `<a class="btn btn-primary btn-sm me-2" href="${event.extendedProps.attandenceLink}">Mark Attendance</a>`;
        }
      }

      // Event Center/Location
      if (eventCenter) {
        eventCenter.innerHTML = '';
        if (event.extendedProps?.location && event.extendedProps?.routine_type !== 'on') {
          eventCenter.innerHTML = `<hr style="opacity:0.5"><h6><i class="ti ti-map-pin me-1"></i> ${event.extendedProps.location}</h6>`;
        }
      }

      // Event Instructor
      if (eventInstructor) {
        eventInstructor.innerHTML = '';
        if (event.extendedProps?.instructor_full_name) {
          eventInstructor.innerHTML = `<hr style="opacity:0.5"><h6><i class="ti ti-user me-1"></i> ${event.extendedProps.instructor_full_name} (Organizer)</h6>`;
        }
      }

      // Program/Term
      if (eventProgram && eventProgram_parent) {
        if (event.extendedProps?.term_name) {
          eventProgram_parent.style.display = 'block';
          eventProgram.textContent = event.extendedProps.term_name;
        } else {
          eventProgram_parent.style.display = 'none';
        }
      }

      // Course
      if (eventCourse && eventCourse_parent) {
        if (event.extendedProps?.course_name) {
          eventCourse_parent.style.display = 'block';
          eventCourse.textContent = event.extendedProps.course_name;
        } else {
          eventCourse_parent.style.display = 'none';
        }
      }

      // Section
      if (eventSection && eventSection_parent) {
        if (event.extendedProps?.section_name) {
          eventSection_parent.style.display = 'block';
          eventSection.textContent = event.extendedProps.section_name;
        } else {
          eventSection_parent.style.display = 'none';
        }
      }

      // Group
      if (eventGroup && eventGroup_parent) {
        if (event.extendedProps?.group_name) {
          eventGroup_parent.style.display = 'block';
          eventGroup.textContent = event.extendedProps.group_name;
        } else {
          eventGroup_parent.style.display = 'none';
        }
      }

      bsAddEventSidebar.show();
    };

    /**
     * Remove Event
     */
    function removeEvent(eventId) {
      Swal.fire({
        title: 'Are you sure you want to remove this Event?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        customClass: {
          confirmButton: 'btn btn-primary me-3',
          cancelButton: 'btn btn-label-secondary'
        },
        buttonsStyling: false
      }).then(function(result) {
        if (result.value) {
          $.ajax({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: APP_URL + '/routine/delete',
            data: { id: eventId },
            type: 'POST',
            success: function(response) {
              if (response.error) {
                toastr.error(response.error);
              } else {
                loadTimetableData();
                bsAddEventSidebar.hide();
                Swal.fire({
                  title: response.success,
                  text: response.success_details,
                  icon: 'success',
                  customClass: {
                    confirmButton: 'btn btn-primary'
                  },
                  buttonsStyling: false
                });
              }
            },
            error: function() {
              toastr.error('Something went wrong! Please try again');
            }
          });
        }
      });
    }

    /**
     * Show Loading State
     */
    function showLoading() {
      if (calendarEl) {
        $(calendarEl).css({ opacity: 0.5, pointerEvents: 'none' });
      }
    }

    /**
     * Hide Loading State
     */
    function hideLoading() {
      if (calendarEl) {
        $(calendarEl).css({ opacity: 1, pointerEvents: 'auto' });
      }
    }

    /**
     * Load Tooltips
     */
    function loadTooltip() {
      const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
      tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
      });
    }

    // Initialize calendar
    initCalendar();

    // Download Recording Handler
    $(document).on('click', '.btn-download-recording-event', function() {
      const thisObj = $(this);
      thisObj.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Downloading...');
      
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: thisObj.data('action'),
        type: 'POST',
        success: function(response) {
          thisObj.prop('disabled', false).html('Download Recording');
          if (response.error) {
            toastr.error(response.error);
          } else {
            Swal.fire({
              title: response.success,
              text: response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          }
        },
        error: function() {
          thisObj.prop('disabled', false).html('Download Recording');
          toastr.error('Something went wrong! Please try again');
        }
      });
    });

  })();
});