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
loadSelect2()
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
        on_exam: 'success',
      },
      offcanvasTitle = document.querySelector('.offcanvas-title'),
      btnToggleSidebar = document.querySelector('.btn-toggle-sidebar'),
      btnSubmit = document.querySelector('button[type="submit"]'),
      // btnDeleteEvent = document.querySelector('.btn-delete-event'),
      btnCancel = document.querySelector('.btn-cancel'),
      eventTitleHtml = document.querySelector('#eventTitleHtml'),
      eventTitle = document.querySelector('#eventTitle'),
      eventStartDate = document.querySelector('#eventStartDate'),
      eventTime=document.querySelector('#eventTime'),
      eventUrl = document.querySelector('#eventURL'),
      eventCourse = document.querySelector('#eventCourse'),
      eventLabel = $('#eventLabel'), // ! Using jquery vars due to select2 jQuery dependency
      eventGuests = $('#eventGuests'), // ! Using jquery vars due to select2 jQuery dependency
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
        offcanvasTitle.innerHTML = 'My Exam Routine';
      }

      eventTitleHtml.innerHTML = eventToUpdate.title;
      //var routineCategory = eventToUpdate.extendedProps.routine_categories=='exam' ? 'Exam' : 'Class';
      // eventType.innerHTML = eventToUpdate.extendedProps.routine_type=='on' ? '<small class="badge bg-label-success">Online '+routineCategory+'</small>' : '<small class="badge bg-label-secondary">Offline '+routineCategory+'</small>';
      let startDiff = moment().diff(eventToUpdate.start, 'minutes');
      let endDiff = moment().diff(eventToUpdate.end, 'minutes');

      eventTime.innerHTML = moment(eventToUpdate.start).format('DD MMMM YYYY')+' '+moment(eventToUpdate.start).format('h:mm a')      
      eventCourse.innerHTML = '';
      if(eventToUpdate.extendedProps.course_name) {
        eventCourse.innerHTML = eventToUpdate.extendedProps.course_name;
      }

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
      // Fetch Events from API endpoint reference
      var examinationScheduleId = $('#examinationScheduleId').val();

      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: APP_URL+'/student/exam-routine/fetch-events',
        type:"get",
        data:{examination_schedule_id:examinationScheduleId},
        dataType : "json",
        success: function (result) {
          var calendars = selectedCalendars();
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
        // let date = moment(info.date).format('YYYY-MM-DD');
        // let createURL = APP_URL+'/routine/create?start-date='+date;
        // if (createURL) {
        //   info.jsEvent.preventDefault();
        //   window.open(createURL, '_blank');
        // }
        // resetValues();
        // bsAddEventSidebar.show();

        // // For new event set offcanvas title text: Add Event
        // if (offcanvasTitle) {
        //   offcanvasTitle.innerHTML = 'Add Event';
        // }
        // btnSubmit.innerHTML = 'Add';
        // btnSubmit.classList.remove('btn-update-event');
        // btnSubmit.classList.add('btn-add-event');
        // btnDeleteEvent.classList.add('d-none');
        // eventStartDate.value = date;
        // eventEndDate.value = date;
      },
      eventClick: function (info) {
        eventClick(info);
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
            // Set a maximum length for truncation
            var maxLength = 16;
            var truncatedHname = item.hname.length > maxLength ? item.hname.substring(0, maxLength) + '...' : item.hname;
            hname.textContent = truncatedHname;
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
            if(info.event.extendedProps.instructor_name)
            {
              var instructorInfo = document.createElement('div');
              instructorInfo.classList.add('fc-event-instructor', 'fc-sticky');
              instructorInfo.append(info.event.extendedProps.instructor_name);
              eventElement.childNodes[1].append(instructorInfo);
            }
          }
          eventElement = eventElement.childNodes[0];
        }
      },
    });
    // Init FullCalendar
    // ------------------------------------------------

    // Render calendar
    calendar.render();
    // Modify sidebar toggler
    modifyToggler();

    // Sidebar Toggle Btn
    if (btnToggleSidebar) {
      btnToggleSidebar.addEventListener('click', e => {
        btnCancel.classList.remove('d-none');
      });
    }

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

    }

    // Remove Event
    // ------------------------------------------------

    // function removeEvent(eventId) {
    //   // ? Delete existing event data to current events object and refetch it to display on calender
    //   // ? You can write below code to AJAX call success response
    //   Swal.fire({
    //     title: 'Are you sure you want to remove this schedule ?',
    //     icon: 'warning',
    //     showCancelButton: true,
    //     confirmButtonText: 'Yes',
    //     cancelButtonText: 'No',
    //     customClass: {
    //       confirmButton: 'btn btn-primary me-3',
    //       cancelButton: 'btn btn-label-secondary'
    //     },
    //     buttonsStyling: false
    //   }).then(function (result) {
    //     if (result.value) {
    //       $.ajax({
    //         headers: {
    //           'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    //         },
    //         url: APP_URL+'/exam-routine/delete',
    //         data: {id:eventId},
    //         type: 'POST',
    //         success: function(response) {
    //           if(response.error) {
    //             toastr.error(response.error);
    //           } else {
    //             calendar.refetchEvents();
    //             Swal.fire({
    //               title: response.success,
    //               text:  response.success_details,
    //               icon: 'success',
    //               customClass: {
    //                 confirmButton: 'btn btn-primary'
    //               },
    //               buttonsStyling: false
    //             }); 
    //           }
    //         },
    //         error: function(XMLHttpRequest, textStatus, errorThrown) {
    //           toastr.error("Something went wrong! Please try again");
    //         }
    //       });
    //     }
    //   });
      
    // }

    // (Update Event In Calendar (UI Only)
    // ------------------------------------------------
    const updateEventInCalendar = (updatedEventData, propsToUpdate, extendedPropsToUpdate) => {
      const existingEvent = calendar.getEventById(updatedEventData.id);

      // --- Set event properties except date related ----- //
      // ? Docs: https://fullcalendar.io/docs/Event-setProp
      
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
    // btnSubmit.addEventListener('click', e => {
    //   if (btnSubmit.classList.contains('btn-add-event')) {
    //     if (isFormValid) {
    //       let newEvent = {
    //         id: calendar.getEvents().length + 1,
    //         title: eventTitle.value,
    //         start: eventStartDate.value,
    //         startStr: eventStartDate.value,
    //         display: 'block',
    //         extendedProps: {
    //           calendar: eventLabel.val(),
    //         }
    //       };
    //       if (eventUrl.value) {
    //         newEvent.url = eventUrl.value;
    //       }
    //       if (allDaySwitch.checked) {
    //         newEvent.allDay = true;
    //       }
    //       addEvent(newEvent);
    //       bsAddEventSidebar.hide();
    //     }
    //   } else {
    //     // Update event
    //     // ------------------------------------------------
    //     if (isFormValid) {
    //       let eventData = {
    //         id: eventToUpdate.id,
    //         title: eventTitle.value,
    //         start: eventStartDate.value,
    //         url: eventUrl.value,
    //         extendedProps: {
    //           calendar: eventLabel.val(),
    //         },
    //         display: 'block',
    //         allDay: allDaySwitch.checked ? true : false
    //       };

    //       updateEvent(eventData);
    //       bsAddEventSidebar.hide();
    //     }
    //   }
    // });

    // Call removeEvent function
    // btnDeleteEvent.addEventListener('click', e => {
    //   removeEvent(parseInt(eventToUpdate.id));
    //   // eventToUpdate.remove();
    //   bsAddEventSidebar.hide();
    // });

    // Reset event form inputs values
    // ------------------------------------------------
    function resetValues() {
      // eventEndDate.value = '';
      // eventUrl.value = '';
      // eventStartDate.value = '';
      // eventTitle.value = '';
      // eventLocation.value = '';
      // allDaySwitch.checked = false;
      // eventGuests.val('').trigger('change');
      // eventDescription.value = '';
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
    //   btnDeleteEvent.classList.add('d-none');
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

    $('.filter_calendar_data').on('change', function() {
      calendar.refetchEvents();
    })


  })();

  $(function () {
    loadSelect2()
  })
});