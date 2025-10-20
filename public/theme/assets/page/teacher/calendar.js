/**
 * App Calendar
 * Author : Avik Basak (Senior Software Engineer)
 */

/**
 * ! If both start and end dates are same Full calendar will nullify the end date value.
 * ! Full calendar will end the event on a day before at 12:00:00AM thus, event won't extend to the end date.
 * ! We are getting events from a separate file named app-calendar-events.js. You can add or remove events from there.
 *
 **/

'use strict';

let direction = 'ltr';

if (isRtl) {
  direction = 'rtl';
}

$( document ).ready(function() {
  (function () {
    const calendarEl = document.getElementById('calendar'),
      appCalendarSidebar = document.querySelector('.app-calendar-sidebar'),
      addEventSidebar = document.getElementById('addEventSidebar'),
      appOverlay = document.querySelector('.app-overlay'),
      calendarsColor = {
        on_classes: 'warning',
        off_classes: 'primary',
        on_exam: 'success',
        holiday: 'danger',
        // on_mentorship: 'gray',
        // off_mentorship: 'info',
      },
      offcanvasTitle = document.querySelector('.offcanvas-title'),
      btnToggleSidebar = document.querySelector('.btn-toggle-sidebar'),
      btnSubmit = document.querySelector('button[type="submit"]'),
      btnDeleteEvent = document.querySelector('.btn-delete-event'),
      btnCancel = document.querySelector('.btn-cancel'),
      btnJoin = document.querySelector('.btn-join'),
      markAttendance = document.querySelector('.mark-attendance'),
      btnLessonPlan = document.querySelector('.btn-lesson-plan'),
      eventTitleHtml = document.querySelector('#eventTitleHtml'),
      eventTitle = document.querySelector('#eventTitle'),
      eventStartDate = document.querySelector('#eventStartDate'),
      eventEndDate = document.querySelector('#eventEndDate'),
      eventTime=document.querySelector('#eventTime'),
      eventUrl = document.querySelector('#eventURL'),
      eventType = document.querySelector('#eventType'),
      eventCenter = document.querySelector('#eventCenter'),
      eventInstructor = document.querySelector('#eventInstructor'),
      eventProgram = document.querySelector('#eventProgram'),
      eventCourse = document.querySelector('#eventCourse'),
      eventSection = document.querySelector('#eventSection'),
      eventGroup = document.querySelector('#eventGroup'),
      eventLabel = $('#eventLabel'), // ! Using jquery vars due to select2 jQuery dependency
      eventGuests = $('#eventGuests'), // ! Using jquery vars due to select2 jQuery dependency
      eventLocation = document.querySelector('#eventLocation'),
      eventDescription = document.querySelector('#eventDescription'),
      allDaySwitch = document.querySelector('.allDay-switch'),
      selectAll = document.querySelector('.select-all'),
      filterInput = [].slice.call(document.querySelectorAll('.input-filter')),
      inlineCalendar = document.querySelector('.inline-calendar');

    let eventToUpdate,
      currentEvents = events, // Assign app-calendar-events.js file events (assume events from API) to currentEvents (browser store/object) to manage and update calender events
      isFormValid = false,
      inlineCalInstance;

    // Init event Offcanvas
    const bsAddEventSidebar = new bootstrap.Offcanvas(addEventSidebar);

    //! TODO: Update Event label and guest code to JS once select removes jQuery dependency
    // Event Label (select2)
    if (eventLabel.length) {
      function renderBadges(option) {
        if (!option.id) {
          return option.text;
        }
        var $badge =
          "<span class='badge badge-dot bg-" + $(option.element).data('label') + " me-2'> " + '</span>' + option.text;

        return $badge;
      }
      eventLabel.wrap('<div class="position-relative"></div>').select2({
        placeholder: 'Select value',
        dropdownParent: eventLabel.parent(),
        templateResult: renderBadges,
        templateSelection: renderBadges,
        minimumResultsForSearch: -1,
        escapeMarkup: function (es) {
          return es;
        }
      });
    }

    // Event Guests (select2)
    if (eventGuests.length) {
      function renderGuestAvatar(option) {
        if (!option.id) {
          return option.text;
        }
        var $avatar =
          "<div class='d-flex flex-wrap align-items-center'>" +
          "<div class='avatar avatar-xs me-2'>" +
          "<img src='" +
          assetsPath +
          'img/avatars/' +
          $(option.element).data('avatar') +
          "' alt='avatar' class='rounded-circle' />" +
          '</div>' +
          option.text +
          '</div>';

        return $avatar;
      }
      eventGuests.wrap('<div class="position-relative"></div>').select2({
        placeholder: 'Select value',
        dropdownParent: eventGuests.parent(),
        closeOnSelect: false,
        templateResult: renderGuestAvatar,
        templateSelection: renderGuestAvatar,
        escapeMarkup: function (es) {
          return es;
        }
      });
    }

    // Event start (flatpicker)
    if (eventStartDate) {
      var start = eventStartDate.flatpickr({
        enableTime: true,
        altFormat: 'Y-m-dTH:i:S',
        onReady: function (selectedDates, dateStr, instance) {
          if (instance.isMobile) {
            instance.mobileInput.setAttribute('step', null);
          }
        }
      });
    }

    // Event end (flatpicker)
    if (eventEndDate) {
      var end = eventEndDate.flatpickr({
        enableTime: true,
        altFormat: 'Y-m-dTH:i:S',
        onReady: function (selectedDates, dateStr, instance) {
          if (instance.isMobile) {
            instance.mobileInput.setAttribute('step', null);
          }
        }
      });
    }
    let dateRangePicker;
    if (document.getElementById('flatpickr-multi')) {
      dateRangePicker = flatpickr("#flatpickr-multi", {
        mode: "range",
        dateFormat: "Y-m-d",
        defaultDate: [new Date(), new Date(Date.now() + 30 * 24 * 60 * 60 * 1000)], 
        onChange: function(selectedDates, dateStr, instance) {
          console.log('Date range changed:', dateStr);
          debouncedRefreshCalendar();
        }
      });
    }

    // Inline sidebar calendar (flatpicker)
    if (inlineCalendar) {
      inlineCalInstance = inlineCalendar.flatpickr({
        monthSelectorType: 'static',
        inline: true
      });
    }

    // Event click function
    function eventClick(info) {
      eventToUpdate = info.event;
      if (eventToUpdate.url) {
        info.jsEvent.preventDefault();
        window.open(eventToUpdate.url, '_blank');
      }
      bsAddEventSidebar.show();
      // For update event set offcanvas title text: Update Event
      if (offcanvasTitle) {
        offcanvasTitle.innerHTML = 'My Calendar';
      }
      // btnSubmit.innerHTML = 'Update';
      // btnSubmit.classList.add('btn-update-event');
      // btnSubmit.classList.remove('btn-add-event');
      // btnDeleteEvent.classList.remove('d-none');
      eventTitleHtml.innerHTML = eventToUpdate.title;
      var routineCategory = eventToUpdate.extendedProps.routine_categories=='exam' ? 'Exam' : 'Class';
      eventType.innerHTML = eventToUpdate.extendedProps.routine_type=='on' ? '<small class="badge bg-label-warning">Online '+routineCategory+'</small>' : '<small class="badge bg-label-primary">Offline '+routineCategory+'</small>';
      btnJoin.innerHTML = '';
      let startDiff = moment().diff(eventToUpdate.start, 'minutes');
      let endDiff = moment().diff(eventToUpdate.end, 'minutes');
      if(eventToUpdate.extendedProps.routine_type=='on') {
        if(startDiff>=0 && endDiff<=0) {
          btnJoin.innerHTML = '<button href="" class="btn btn-primary btn-sm btn-toggle-sidebar waves-effect waves-light me-2" id="joinMeetZoomcalender" data-routine_id="'+eventToUpdate.id+'">Join</button>';
        } else if(endDiff>0 && routineCategory=='Class') {
          if(eventToUpdate.extendedProps.is_conducted=='n') {
            // btnJoin.innerHTML = '<button class="btn btn-primary btn-sm waves-effect waves-light me-2">Not Conducted</button>';
            btnJoin.innerHTML = '<button class="btn btn-secondary btn-sm waves-effect waves-light me-2 disabled">View Recording</button>'; //As per QA Teacher bug number 376
          } else {
            btnJoin.innerHTML = '<button class="btn btn-primary btn-sm btn-view-recording-event waves-effect waves-light me-2" data-id="'+eventToUpdate.id+'">View Recording</button>';
          }
        }
      }

      markAttendance.innerHTML = '';
      if((startDiff>=0) && (routineCategory=='Class')) {
        if(eventToUpdate.extendedProps.teacher_routine_mark_attendance_button == 'y')
        {
          if(eventToUpdate.extendedProps.teacher_routine_graceday_over == 'n')
          {
            markAttendance.innerHTML = '<a class="btn btn-primary btn-sm me-2" href="'+ eventToUpdate.extendedProps.attandenceLink +'">Mark Attendance</a>';
          }
          else
          {
            markAttendance.innerHTML = '<a data-bs-toggle="popover" data-bs-placement="bottom" data-bs-content="Grace period expired" data-action="" data-title="Grace period expired" class="btn btn-label-secondary btn-sm me-2" href="javascript:void(0)">Mark Attendance</a>';
          }
        }
      }


      btnLessonPlan.innerHTML = '';
      if(eventToUpdate) {
        var lessonPlanUrl = lessonplan.replace(':routine_id', eventToUpdate.id);
        btnLessonPlan.innerHTML = '<a href="' + lessonPlanUrl + '" class="btn btn-primary"> <i class="ti ti-subtask"></i> Lesson Plan</a>';
      }

      if(moment(eventToUpdate.start).format('DD MMMM YYYY') == moment(eventToUpdate.end).format('DD MMMM YYYY')) {
        eventTime.innerHTML = moment(eventToUpdate.start).format('DD MMMM YYYY')+' ('+moment(eventToUpdate.start).format('h:mm a')+' - '+moment(eventToUpdate.end).format('h:mm a')+')'
      } else {
        eventTime.innerHTML = moment(eventToUpdate.start).format('DD MMMM YYYY')+' - '+moment(eventToUpdate.end).format('DD MMMM YYYY')+' ('+moment(eventToUpdate.start).format('h:mm a')+' - '+moment(eventToUpdate.end).format('h:mm a')+')'
      }
      if(eventToUpdate.extendedProps.location && eventToUpdate.extendedProps.routine_type == 'off') {
        eventCenter.innerHTML = '<hr style="opacity:0.5"><h6><i class="ti ti-map-pin me-1"></i> '+eventToUpdate.extendedProps.location+'</h6>';
      }
      eventInstructor.innerHTML = '';
      if(eventToUpdate.extendedProps.instructor_full_name) {
        eventInstructor.innerHTML = '<hr style="opacity:0.5"><h6><i class="ti ti-user me-1"></i> '+eventToUpdate.extendedProps.instructor_full_name+' (Organizer)</h6>';
      }
      eventProgram.innerHTML = '';
      if(eventToUpdate.extendedProps.term_name) {
        eventProgram.innerHTML = eventToUpdate.extendedProps.term_name;
      }
      eventCourse.innerHTML = '';
      if(eventToUpdate.extendedProps.course_name) {
        eventCourse.innerHTML = eventToUpdate.extendedProps.course_name;
      }
      eventSection.innerHTML = '';
      if(eventToUpdate.extendedProps.section_name) {
        eventSection.innerHTML = eventToUpdate.extendedProps.section_name;
      }

      eventGroup.innerHTML = '';
      if(eventToUpdate.extendedProps.group_name) {
        eventGroup.innerHTML = eventToUpdate.extendedProps.group_name;
      }

      // start.setDate(eventToUpdate.start, true, 'Y-m-d');
      // eventToUpdate.allDay === true ? (allDaySwitch.checked = true) : (allDaySwitch.checked = false);
      // eventToUpdate.end !== null
      //   ? end.setDate(eventToUpdate.end, true, 'Y-m-d')
      //   : end.setDate(eventToUpdate.start, true, 'Y-m-d');
      // eventLabel.val(eventToUpdate.extendedProps.calendar).trigger('change');
      // eventToUpdate.extendedProps.location !== undefined
      //   ? (eventLocation.value = eventToUpdate.extendedProps.location)
      //   : null;
      eventToUpdate.extendedProps.guests !== undefined
        ? eventGuests.val(eventToUpdate.extendedProps.guests).trigger('change')
        : null;
      eventToUpdate.extendedProps.description !== undefined
        ? (eventDescription.value = eventToUpdate.extendedProps.description)
        : null;

      // // Call removeEvent function
      // btnDeleteEvent.addEventListener('click', e => {
      //   removeEvent(parseInt(eventToUpdate.id));
      //   // eventToUpdate.remove();
      //   bsAddEventSidebar.hide();
      // });
    }

    // Modify sidebar toggler
    function modifyToggler() {
      const fcSidebarToggleButton = document.querySelector('.fc-sidebarToggle-button');
      fcSidebarToggleButton.classList.remove('fc-button-primary');
      fcSidebarToggleButton.classList.add('d-lg-none', 'd-inline-block', 'ps-0');
      while (fcSidebarToggleButton.firstChild) {
        fcSidebarToggleButton.firstChild.remove();
      }
      fcSidebarToggleButton.setAttribute('data-bs-toggle', 'sidebar');
      fcSidebarToggleButton.setAttribute('data-overlay', '');
      fcSidebarToggleButton.setAttribute('data-target', '#app-calendar-sidebar');
      fcSidebarToggleButton.insertAdjacentHTML('beforeend', '<i class="ti ti-menu-2 ti-sm text-heading"></i>');
    }

    // Filter events by calender
    function selectedCalendars() {
      let selected = [],
        filterInputChecked = [].slice.call(document.querySelectorAll('.input-filter:checked'));

      filterInputChecked.forEach(item => {
        selected.push(item.getAttribute('data-value'));
      });

      return selected;
    }

    // --------------------------------------------------------------------------------------------------
    // AXIOS: fetchEvents
    // * This will be called by fullCalendar to fetch events. Also this can be used to refetch events.
    // --------------------------------------------------------------------------------------------------
    function fetchEvents(info, successCallback) {
      

      var termId = null;
      var universityProgram = null;
      var programId = null;
    
      var course = null;
      var section = null;
      var group_id = null;
      var department = null;
      var dateRange = $('#flatpickr-multi').val();
      var startDate = null;
      var endDate = null;

      if (dateRange && dateRange.includes(' to ')) {
        var dates = dateRange.split(' to ');
        startDate = dates[0];
        endDate = dates[1];
      }


      
        termId = $('#term_id_1').val();
        universityProgram = $('#university_program').val();
        programId = $('#program').val();
        course = $('#course').val();
        section = $('#section').val();
        group_id = $('#group_id').val();
      
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: APP_URL+'/teacher/routine/fetch-events',
        type:"get",
        data: {
          termId: termId,
          programId: programId,
        
          course: course,
          section: section,
          group_id: group_id,
          department: department,
          start_date: startDate,
          end_date: endDate
        },
        dataType : "json",
        success: function (result) {
          var calendars = selectedCalendars();
          calendars.includes("holiday")?$(".fc-day-holiday").addClass("fc-holiday"):$(".fc-day-holiday").removeClass("fc-holiday");
          // We are reading event object from app-calendar-events.js file directly by including that file above app-calendar file.
          // You should make an API call, look into above commented API call for reference
          var selectedEvents = result.events.filter(function (event) {
            // console.log(event.extendedProps.calendar.toLowerCase());
            return calendars.includes(event.extendedProps.calendar.toLowerCase());
          });
          // if (selectedEvents.length > 0) {
          successCallback(selectedEvents);
          // }
          // console.log(result.events);
          // //Get requested calendars as Array
          // var calendars = selectedCalendars();
          // let selectedEvents = [result.events.filter(event => calendars.includes(event.extendedProps.calendar))];
          // successCallback(selectedEvents);
        },
        error: function (error) {
          console.log(error);
        }
      });

      // let calendars = selectedCalendars();
      // // We are reading event object from app-calendar-events.js file directly by including that file above app-calendar file.
      // // You should make an API call, look into above commented API call for reference
      // let selectedEvents = currentEvents.filter(function (event) {
      //   // console.log(event.extendedProps.calendar.toLowerCase());
      //   return calendars.includes(event.extendedProps.calendar.toLowerCase());
      // });
      // // if (selectedEvents.length > 0) {
      // successCallback(selectedEvents);
      // // }
    }
    function refreshCalendar() {
      // if(typeof calendar !== 'undefined' && calendar && typeof fetchEvents === 'function') {
      //   var info = {
      //     start: calendar.view.activeStart, 
      //     end: calendar.view.activeEnd
      //   };
      //   fetchEvents(info, function(events) {
      //     calendar.removeAllEvents(); 
      //     calendar.addEventSource(events);
      //   });
      // }

      if(typeof calendar !== 'undefined' && calendar && typeof fetchEvents === 'function') {
        calendar.removeAllEvents(); // Move it here instead
        calendar.refetchEvents(); // Use refetchEvents instead of manual fetch
       }
    }

    // Debounce function to prevent multiple rapid calls
    var calendarRefreshTimeout;
    function debouncedRefreshCalendar() {
      clearTimeout(calendarRefreshTimeout);
      calendarRefreshTimeout = setTimeout(refreshCalendar, 300);
    }

    // Init FullCalendar
    // ------------------------------------------------
    let calendar = new Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      events: fetchEvents,
      plugins: [dayGridPlugin, interactionPlugin, listPlugin, timegridPlugin],
      editable: false,
      dragScroll: true,
      dayMaxEvents: 2,
      eventResizableFromStart: true,
      customButtons: {
        sidebarToggle: {
          text: 'Sidebar'
        }
      },
      headerToolbar: {
        start: 'sidebarToggle, prev,next, title',
        end: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
      },
      eventTimeFormat: { // For event rendering
        hour: 'numeric',
        minute: '2-digit',
        meridiem: 'short'
      },
      direction: direction,
      initialDate: new Date(),
      navLinks: true, // can click day/week names to navigate views
      eventClassNames: function ({ event: calendarEvent }) {
        const colorName = calendarsColor[calendarEvent._def.extendedProps.calendar];
        // Background Color
        return ['fc-event-' + colorName];
      },
      dateClick: function (info) {
        let date = moment(info.date).format('YYYY-MM-DD');
        resetValues();
        bsAddEventSidebar.show();

        // For new event set offcanvas title text: Add Event
        if (offcanvasTitle) {
          offcanvasTitle.innerHTML = 'Add Event';
        }
        btnSubmit.innerHTML = 'Add';
        btnSubmit.classList.remove('btn-update-event');
        btnSubmit.classList.add('btn-add-event');
        //btnDeleteEvent.classList.add('d-none');
        eventStartDate.value = date;
        eventEndDate.value = date;
      },
      eventClick: function (info) {
        eventClick(info);
        loadPophover();
      },
      datesSet: function () {
        modifyToggler();
      },
      viewDidMount: function () {
        modifyToggler();
      },
      dayCellDidMount: function(info) {
        if(typeof(info.el) != "undefined" && holidays.find(item => item.hdate === info.el.getAttribute('data-date')))
        {
          var item = holidays.find(item => item.hdate === info.el.getAttribute('data-date'));
          var dayFrame = info.el.querySelector('.fc-daygrid-day-frame');
          if(dayFrame) {
            dayFrame.classList.add('fc-day-holiday','fc-holiday');
            var hname = document.createElement('div');
            hname.classList.add('fc-day-holiday-name', 'text-center');
            hname.setAttribute('data-bs-toggle','tooltip');
            hname.setAttribute('data-bs-placement','bottom');
            hname.setAttribute('data-bs-original-title',item.hname);
            var maxLength = 20;
            var truncatedName = item.hname.length > maxLength ? item.hname.substring(0, maxLength) + '...' : item.hname;
            hname.textContent = truncatedName;
            dayFrame.append(hname);
          }
        }
      },
      eventDidMount: function (info) {
        var eventElement = info.el;
        while(eventElement.childNodes.length>0)
        {
          if(eventElement.classList.contains('fc-event-main-frame'))
          {
            var instructorInfo = document.createElement('div');
                instructorInfo.classList.add('fc-event-instructor', 'fc-sticky');
                instructorInfo.append(info.event.extendedProps.instructor_name);
                eventElement.childNodes[1].append(instructorInfo);
          }
          eventElement = eventElement.childNodes[0];
        }
      }
    });

    // Render calendar
    calendar.render();
    // Modify sidebar toggler
    modifyToggler();
    // loadTooltip
    loadTooltip();
    // Sidebar Toggle Btn
    if (btnToggleSidebar) {
      btnToggleSidebar.addEventListener('click', e => {
        btnCancel.classList.remove('d-none');
      });
    }
    // $(document).on('change select2:select select2:clear', '#term_id_1, #course, #section, #group_id, #flatpickr-multi', function() {
    //   console.log('Dropdown changed:', $(this).attr('id'), $(this).val());
    //   debouncedRefreshCalendar();
    // });

    // // Only for cascading dropdowns that might not be covered above
    // $(document).on('change', 'select.filter_data, select.filter_multi', function() {
    //   var id = $(this).attr('id');
    //   if (['term_id_1', 'course', 'section', 'group_id'].includes(id)) {
    //     console.log('Filter dropdown changed:', id, $(this).val());
    //     debouncedRefreshCalendar();
    //   }
    // });

    $(document).on('change select2:select select2:clear', '#term_id_1, #course, #section, #group_id, #flatpickr-multi', function() {
      if (!window.isCalendarInitializing && !window.isAutoSelecting) {
        console.log('User action - triggering refresh:', $(this).attr('id'));
        debouncedRefreshCalendar();
      } else {
        console.log('Auto-selection - skipping refresh:', $(this).attr('id'));
      }
    });
    $(document).on('change', 'select.filter_data, select.filter_multi', function() {
      var id = $(this).attr('id');
      if (['term_id_1', 'course', 'section', 'group_id'].includes(id)) {
        if (!window.isCalendarInitializing && !window.isAutoSelecting) {
          console.log('Filter dropdown changed:', id, $(this).val());
          debouncedRefreshCalendar();
        }
      }
    });

    // Add Event
    // ------------------------------------------------
    function addEvent(eventData) {
      // ? Add new event data to current events object and refetch it to display on calender
      // ? You can write below code to AJAX call success response

      currentEvents.push(eventData);
      calendar.refetchEvents();

      // ? To add event directly to calender (won't update currentEvents object)
      // calendar.addEvent(eventData);
    }

    // Update Event
    // ------------------------------------------------
    function updateEvent(eventData) {
      // ? Update existing event data to current events object and refetch it to display on calender
      // ? You can write below code to AJAX call success response
      eventData.id = parseInt(eventData.id);
      currentEvents[currentEvents.findIndex(el => el.id === eventData.id)] = eventData; // Update event by id
      calendar.refetchEvents();

      // ? To update event directly to calender (won't update currentEvents object)
      // let propsToUpdate = ['id', 'title', 'url'];
      // let extendedPropsToUpdate = ['calendar', 'guests', 'location', 'description'];

      // updateEventInCalendar(eventData, propsToUpdate, extendedPropsToUpdate);
    }

    // Remove Event
    // ------------------------------------------------

    function removeEvent(eventId) {
      // ? Delete existing event data to current events object and refetch it to display on calender
      // ? You can write below code to AJAX call success response
      currentEvents = currentEvents.filter(function (event) {
        return event.id != eventId;
      });
      calendar.refetchEvents();

      // ? To delete event directly to calender (won't update currentEvents object)
      // removeEventInCalendar(eventId);
    }

    // (Update Event In Calendar (UI Only)
    // ------------------------------------------------
    const updateEventInCalendar = (updatedEventData, propsToUpdate, extendedPropsToUpdate) => {
      const existingEvent = calendar.getEventById(updatedEventData.id);

      // --- Set event properties except date related ----- //
      // ? Docs: https://fullcalendar.io/docs/Event-setProp
      // dateRelatedProps => ['start', 'end', 'allDay']
      // eslint-disable-next-line no-plusplus
      for (var index = 0; index < propsToUpdate.length; index++) {
        var propName = propsToUpdate[index];
        existingEvent.setProp(propName, updatedEventData[propName]);
      }

      // --- Set date related props ----- //
      // ? Docs: https://fullcalendar.io/docs/Event-setDates
      existingEvent.setDates(updatedEventData.start, updatedEventData.end, {
        allDay: updatedEventData.allDay
      });

      // --- Set event's extendedProps ----- //
      // ? Docs: https://fullcalendar.io/docs/Event-setExtendedProp
      // eslint-disable-next-line no-plusplus
      for (var index = 0; index < extendedPropsToUpdate.length; index++) {
        var propName = extendedPropsToUpdate[index];
        existingEvent.setExtendedProp(propName, updatedEventData.extendedProps[propName]);
      }
    };

    // Remove Event In Calendar (UI Only)
    // ------------------------------------------------
    function removeEventInCalendar(eventId) {
      calendar.getEventById(eventId).remove();
    }

    // Add new event
    // ------------------------------------------------
    btnSubmit.addEventListener('click', e => {
      if (btnSubmit.classList.contains('btn-add-event')) {
        if (isFormValid) {
          let newEvent = {
            id: calendar.getEvents().length + 1,
            title: eventTitle.value,
            start: eventStartDate.value,
            end: eventEndDate.value,
            startStr: eventStartDate.value,
            endStr: eventEndDate.value,
            display: 'block',
            extendedProps: {
              location: eventLocation.value,
              guests: eventGuests.val(),
              calendar: eventLabel.val(),
              description: eventDescription.value
            }
          };
          if (eventUrl.value) {
            newEvent.url = eventUrl.value;
          }
          if (allDaySwitch.checked) {
            newEvent.allDay = true;
          }
          addEvent(newEvent);
          bsAddEventSidebar.hide();
        }
      } else {
        // Update event
        // ------------------------------------------------
        if (isFormValid) {
          let eventData = {
            id: eventToUpdate.id,
            title: eventTitle.value,
            start: eventStartDate.value,
            end: eventEndDate.value,
            url: eventUrl.value,
            extendedProps: {
              location: eventLocation.value,
              guests: eventGuests.val(),
              calendar: eventLabel.val(),
              description: eventDescription.value
            },
            display: 'block',
            allDay: allDaySwitch.checked ? true : false
          };

          updateEvent(eventData);
          bsAddEventSidebar.hide();
        }
      }
    });

    // Call removeEvent function
    // btnDeleteEvent.addEventListener('click', e => {
    //   removeEvent(parseInt(eventToUpdate.id));
    //   // eventToUpdate.remove();
    //   bsAddEventSidebar.hide();
    // });

    // Reset event form inputs values
    // ------------------------------------------------
    function resetValues() {
      eventEndDate.value = '';
      eventUrl.value = '';
      eventStartDate.value = '';
      eventTitle.value = '';
      eventLocation.value = '';
      allDaySwitch.checked = false;
      eventGuests.val('').trigger('change');
      eventDescription.value = '';
    }

    // When modal hides reset input values
    addEventSidebar.addEventListener('hidden.bs.offcanvas', function () {
      resetValues();
    });

    // Hide left sidebar if the right sidebar is open
    // btnToggleSidebar.addEventListener('click', e => {
    //   if (offcanvasTitle) {
    //     offcanvasTitle.innerHTML = 'Add Event';
    //   }
    //   btnSubmit.innerHTML = 'Add';
    //   btnSubmit.classList.remove('btn-update-event');
    //   btnSubmit.classList.add('btn-add-event');
    //   //btnDeleteEvent.classList.add('d-none');
    //   appCalendarSidebar.classList.remove('show');
    //   appOverlay.classList.remove('show');
    // });

    // Calender filter functionality
    // ------------------------------------------------
    if (selectAll) {
      selectAll.addEventListener('click', e => {
        if (e.currentTarget.checked) {
          document.querySelectorAll('.input-filter').forEach(c => (c.checked = 1));
        } else {
          document.querySelectorAll('.input-filter').forEach(c => (c.checked = 0));
        }
        calendar.refetchEvents();
      });
    }

    if (filterInput) {
      filterInput.forEach(item => {
        item.addEventListener('click', () => {
          document.querySelectorAll('.input-filter:checked').length < document.querySelectorAll('.input-filter').length
            ? (selectAll.checked = false)
            : (selectAll.checked = true);
          calendar.refetchEvents();
        });
      });
    }

    // Jump to date on sidebar(inline) calendar change
    inlineCalInstance.config.onChange.push(function (date) {
      calendar.changeView(calendar.view.type, moment(date[0]).format('YYYY-MM-DD'));
      modifyToggler();
      appCalendarSidebar.classList.remove('show');
      appOverlay.classList.remove('show');
    });

    $('.filter_data').on('change', function() {
      calendar.refetchEvents();
    })


  })();

  // View Recording
  // ------------------------------------------------
  $(document).on('click', '.btn-view-recording-event', function() {
    var routineId = $(this).data('id'); // Get routine ID
    console.log(routineId);

    if (!routineId) {
        toastr.error("Sorry! Recorded video does not exist");
    } else {
        // Redirect to the play recording route
        window.location.href = '/teacher/myclass/completed/play_recording/' + routineId;
    }
  });

  $(function () {
    loadSelect2()
  })
 
});
  

$(document).ready(function () {
    window.isCalendarInitializing = true;
    window.isAutoSelecting = false;

    function autoSelect($select) {
        setTimeout(function () {
            if ($select.length > 0 && $select.find("option").length > 1) {
                window.isAutoSelecting = true;
                $select.val($select.find("option:eq(1)").val()).trigger("change");
                return true;
            }
        }, 400);
        return false;
    }

    $("#term_id_1").on("change", function () {
        window.isAutoSelecting = true;
        
        setTimeout(function () {
            if (autoSelect($("#university_program"))) {
                $("#university_program").one("change", function () {
                    setTimeout(function () {
                        if (autoSelect($("#course"))) {
                            $("#course").one("change", function () {
                                setTimeout(function () {
                                    autoSelect($("#section"));
                                    
                                    setTimeout(function() {
                                        window.isAutoSelecting = false;
                                        console.log('All auto-selections complete - refreshing calendar');
                                        // refreshCalendar();
                                    }, 600);
                                }, 400);
                            });
                        } else {
                            autoSelect($("#section"));
                            
                            setTimeout(function() {
                                window.isAutoSelecting = false;
                                console.log('Auto-selections complete - refreshing calendar');
                                // refreshCalendar();
                            }, 600);
                        }
                    }, 400);
                });
            } else {
                autoSelect($("#program"));
                autoSelect($("#course"));
                autoSelect($("#section"));
                
                setTimeout(function() {
                    window.isAutoSelecting = false;
                    console.log('Auto-selections complete - refreshing calendar');
                    // refreshCalendar();
                }, 600);
            }
        }, 400);
    });

    if ($("#term_id_1").val()) {
        window.isCalendarInitializing = true;
        $("#term_id_1").trigger("change");

        setTimeout(function() {
            window.isCalendarInitializing = false;
            window.isAutoSelecting = false;
            console.log('Initial load complete - fetching events');
            // refreshCalendar();
        }, 2500);
    }
});