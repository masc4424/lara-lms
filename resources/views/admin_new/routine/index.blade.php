@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Routine'))
@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/css/pages/app-calendar.css")}}' />
@endsection

@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row g-2">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="program" name="program" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Program">
        <option value="">Program</option>
        @foreach($programs as $program)
        <option value="{{$program->program_id}}">{{$program->name}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="course" name="course" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Course">

        <option value="">Course</option>

        @foreach($courses as $key=>$value)

        <option value="{{$value->id}}">{{$value->title}}</option>

        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="section" name="section" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Section" >
        <option value="">Section</option>

        @foreach($sections as $key=>$value)
        
        <option value="{{$value->section_id}}">{{$value->name}}</option>

        @endforeach

      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="teacher" name="teacher" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Teacher">
        <option value="">Teacher</option>
        @foreach($teachers as $teacher)
        <option value="{{$teacher->id}}">{{$teacher->full_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
</div>

<div class="card app-calendar-wrapper">
  <div class="row g-0">
    <!-- Calendar Sidebar -->
    <div class="col app-calendar-sidebar" id="app-calendar-sidebar">
      <div class="border-bottom p-4 my-sm-0 mb-3">
        <div class="d-grid">
          <a class="btn btn-primary btn-toggle-sidebar" href="{{route('routine.create')}}"><i class="ti ti-plus me-1"></i> {{ __('adminstaticword.create')}} {{ __('adminstaticword.Routine')}}</a>
          <!-- <button class="btn btn-primary btn-toggle-sidebar" data-bs-toggle="offcanvas" data-bs-target="#addEventSidebar" aria-controls="addEventSidebar">
            <i class="ti ti-plus me-1"></i>
            <span class="align-middle">{{ __('adminstaticword.Add') }} {{ __('adminstaticword.Routine') }}</span>
          </button> -->
        </div>
      </div>
      <div class="p-3">
        <!-- inline calendar (flatpicker) -->
        <div class="inline-calendar"></div>

        <hr class="container-m-nx mb-4 mt-3" />

        <!-- Filter -->
        <div class="mb-3 ms-3">
          <small class="text-small text-muted text-uppercase align-middle">Filter</small>
        </div>

        <div class="form-check mb-2 ms-3">
          <input
            class="form-check-input select-all"
            type="checkbox"
            id="selectAll"
            data-value="all"
            checked />
          <label class="form-check-label" for="selectAll">View All</label>
        </div>

        <div class="app-calendar-events-filter ms-3">
          <div class="form-check form-check-warning mb-2">
            <input
              class="form-check-input input-filter"
              type="checkbox"
              id="select-classes"
              data-value="classes"
              checked />
            <label class="form-check-label" for="select-classes">Classes</label>
          </div>
          <div class="form-check form-check-info mb-2">
            <input
              class="form-check-input input-filter"
              type="checkbox"
              id="select-exams"
              data-value="exams"
              checked />
            <label class="form-check-label" for="select-exams">Exams</label>
          </div>
          <!-- <div class="form-check form-check-success mb-2">
            <input
              class="form-check-input input-filter"
              type="checkbox"
              id="select-holiday"
              data-value="holiday"
              checked />
            <label class="form-check-label" for="select-holiday">Holiday</label>
          </div> -->
        </div>
      </div>
    </div>
    <!-- /Calendar Sidebar -->

    <!-- Calendar & Modal -->
    <div class="col app-calendar-content">
      <div class="card shadow-none border-0">
        <div class="card-body pb-0">
          <!-- FullCalendar -->
          <div id="calendar"></div>
        </div>
      </div>
      <div class="app-overlay"></div>
      <!-- FullCalendar Offcanvas -->
      <div
        class="offcanvas offcanvas-end event-sidebar"
        tabindex="-1"
        id="addEventSidebar"
        aria-labelledby="addEventSidebarLabel">
        <div class="offcanvas-header my-1">
          <h5 class="offcanvas-title" id="addEventSidebarLabel">Add Event</h5>
          <button
            type="button"
            class="btn-close text-reset"
            data-bs-dismiss="offcanvas"
            aria-label="Close"></button>
        </div>
        <div class="offcanvas-body pt-0">
          <div class="card-body p-0">
            <h5 class="card-title" id="eventTitle"></h5>
            <p class="card-text">10 October 2023 14:00 - 14:30</p>
            <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light" id="eventUrl">Join</a>
            <p class="card-text mt-3"><i class="ti ti-map-pin ti-md"></i> Zoom Meeting</p>
          </div>
          <!-- <form class="event-form pt-0" id="eventForm" onsubmit="return false">
            <div class="mb-3">
              <label class="form-label" for="eventTitle">Title</label>
              <input
                type="text"
                class="form-control"
                id="eventTitle"
                name="eventTitle"
                placeholder="Event Title" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventLabel">Label</label>
              <select class="select2 select-event-label form-select" id="eventLabel" name="eventLabel">
                <option data-label="warning" value="Classes" selected>Classes</option>
                <option data-label="info" value="Exams">Exams</option>
                <option data-label="success" value="Holiday">Holiday</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventStartDate">Start Date</label>
              <input
                type="text"
                class="form-control"
                id="eventStartDate"
                name="eventStartDate"
                placeholder="Start Date" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventEndDate">End Date</label>
              <input
                type="text"
                class="form-control"
                id="eventEndDate"
                name="eventEndDate"
                placeholder="End Date" />
            </div>
            <div class="mb-3">
              <label class="switch">
                <input type="checkbox" class="switch-input allDay-switch" />
                <span class="switch-toggle-slider">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
                <span class="switch-label">All Day</span>
              </label>
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventURL">Event URL</label>
              <input
                type="url"
                class="form-control"
                id="eventURL"
                name="eventURL"
                placeholder="https://www.google.com" />
            </div>
            <div class="mb-3 select2-primary">
              <label class="form-label" for="eventGuests">Add Guests</label>
              <select
                class="select2 select-event-guests form-select"
                id="eventGuests"
                name="eventGuests"
                multiple>
                <option data-avatar="1.png" value="Jane Foster">Jane Foster</option>
                <option data-avatar="3.png" value="Donna Frank">Donna Frank</option>
                <option data-avatar="5.png" value="Gabrielle Robertson">Gabrielle Robertson</option>
                <option data-avatar="7.png" value="Lori Spears">Lori Spears</option>
                <option data-avatar="9.png" value="Sandy Vega">Sandy Vega</option>
                <option data-avatar="11.png" value="Cheryl May">Cheryl May</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventLocation">Location</label>
              <input
                type="text"
                class="form-control"
                id="eventLocation"
                name="eventLocation"
                placeholder="Enter Location" />
            </div>
            <div class="mb-3">
              <label class="form-label" for="eventDescription">Description</label>
              <textarea class="form-control" name="eventDescription" id="eventDescription"></textarea>
            </div>
            <div class="mb-3 d-flex justify-content-sm-between justify-content-start my-4">
              <div>
                <button type="submit" class="btn btn-primary btn-add-event me-sm-3 me-1">Add</button>
                <button
                  type="reset"
                  class="btn btn-label-secondary btn-cancel me-sm-0 me-1"
                  data-bs-dismiss="offcanvas">
                  Cancel
                </button>
              </div>
              <div><button class="btn btn-label-danger btn-delete-event d-none">Delete</button></div>
            </div>
          </form> -->
        </div>
      </div>
    </div>
    <!-- /Calendar & Modal -->
  </div>
</div>

@endsection

@section('scripts')
<script>
/**
 * App Calendar Events
 */
'use strict';

let date = new Date();
let nextDay = new Date(new Date().getTime() + 24 * 60 * 60 * 1000);
// prettier-ignore
let nextMonth = date.getMonth() === 11 ? new Date(date.getFullYear() + 1, 0, 1) : new Date(date.getFullYear(), date.getMonth() + 1, 1);
// prettier-ignore
let prevMonth = date.getMonth() === 11 ? new Date(date.getFullYear() - 1, 0, 1) : new Date(date.getFullYear(), date.getMonth() - 1, 1);

let events = [];

// let events = [
//   {
//     id: 1,
//     url: '',
//     title: 'Design Review',
//     start: date,
//     end: nextDay,
//     allDay: false,
//     extendedProps: {
//       calendar: 'Classes'
//     }
//   },
//   {
//     id: 2,
//     url: '',
//     title: 'Meeting With Client',
//     start: new Date(date.getFullYear(), date.getMonth() + 1, -11),
//     end: new Date(date.getFullYear(), date.getMonth() + 1, -10),
//     allDay: true,
//     extendedProps: {
//       calendar: 'Classes'
//     }
//   },
//   {
//     id: 3,
//     url: '',
//     title: 'Holiday Trip',
//     allDay: true,
//     start: new Date(date.getFullYear(), date.getMonth() + 1, -9),
//     end: new Date(date.getFullYear(), date.getMonth() + 1, -9),
//     extendedProps: {
//       calendar: 'Holiday'
//     }
//   },
//   {
//     id: 4,
//     url: '',
//     title: "Doctor's Appointment",
//     start: new Date(date.getFullYear(), date.getMonth() + 1, -11),
//     end: new Date(date.getFullYear(), date.getMonth() + 1, -10),
//     extendedProps: {
//       calendar: 'Exams'
//     }
//   },
//   {
//     id: 5,
//     url: '',
//     title: 'Dart Game?',
//     start: new Date(date.getFullYear(), date.getMonth() + 1, -13),
//     end: new Date(date.getFullYear(), date.getMonth() + 1, -12),
//     allDay: true,
//     extendedProps: {
//       calendar: 'Exams'
//     }
//   },
//   {
//     id: 6,
//     url: '',
//     title: 'Meditation',
//     start: new Date(date.getFullYear(), date.getMonth() + 1, -13),
//     end: new Date(date.getFullYear(), date.getMonth() + 1, -12),
//     allDay: true,
//     extendedProps: {
//       calendar: 'Exams'
//     }
//   },
//   {
//     id: 7,
//     url: '',
//     title: 'Dinner',
//     start: new Date(date.getFullYear(), date.getMonth() + 1, -13),
//     end: new Date(date.getFullYear(), date.getMonth() + 1, -12),
//     extendedProps: {
//       calendar: 'Holiday'
//     }
//   },
//   {
//     id: 8,
//     url: '',
//     title: 'Product Review',
//     start: new Date(date.getFullYear(), date.getMonth() + 1, -13),
//     end: new Date(date.getFullYear(), date.getMonth() + 1, -12),
//     allDay: true,
//     extendedProps: {
//       calendar: 'Classes'
//     }
//   },
//   {
//     id: 9,
//     url: '',
//     title: 'Monthly Meeting',
//     start: nextMonth,
//     end: nextMonth,
//     allDay: true,
//     extendedProps: {
//       calendar: 'Classes'
//     }
//   },
//   {
//     id: 10,
//     url: '',
//     title: 'Monthly Checkup',
//     start: prevMonth,
//     end: prevMonth,
//     allDay: true,
//     extendedProps: {
//       calendar: 'Exams'
//     }
//   },
//   {
//     id: 11,
//     url: '',
//     title: 'Math Class',
//     allDay: false,
//     start: new Date(date.getFullYear(), date.getMonth() + 1, -9),
//     end: new Date(date.getFullYear(), date.getMonth() + 1, -9),
//     extendedProps: {
//       calendar: 'Classes'
//     }
//   }
// ];

// let events = [
//   {
//     id: "1",
//     title: "MATH",
//     start: "2023-08-12T14:00:00",
//     end: "2023-08-12T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "2",
//     title: "MATH",
//     start: "2023-08-14T14:00:00",
//     end: "2023-08-14T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "3",
//     title: "MATH",
//     start: "2023-08-15T14:00:00",
//     end: "2023-08-15T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "4",
//     title: "MATH",
//     start: "2023-08-16T14:00:00",
//     end: "2023-08-16T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "5",
//     title: "MATH",
//     start: "2023-08-17T14:00:00",
//     end: "2023-08-17T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "6",
//     title: "MATH",
//     start: "2023-08-18T14:00:00",
//     end: "2023-08-18T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "7",
//     title: "MATH",
//     start: "2023-08-21T14:00:00",
//     end: "2023-08-21T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "8",
//     title: "MATH",
//     start: "2023-08-22T14:00:00",
//     end: "2023-08-22T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "9",
//     title: "MATH",
//     start: "2023-08-23T14:00:00",
//     end: "2023-08-23T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "10",
//     title: "MATH",
//     start: "2023-08-24T14:00:00",
//     end: "2023-08-24T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "11",
//     title: "MATH",
//     start: "2023-08-27T14:00:00",
//     end: "2023-08-27T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "12",
//     title: "MATH",
//     start: "2023-08-28T14:00:00",
//     end: "2023-08-28T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "13",
//     title: "MATH",
//     start: "2023-08-29T14:00:00",
//     end: "2023-08-29T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "14",
//     title: "MATH",
//     start: "2023-08-30T14:00:00",
//     end: "2023-08-30T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   },
//   {
//     id: "15",
//     title: "MATH",
//     start: "2023-08-31T14:00:00",
//     end: "2023-08-31T25:15:00",
//     routine_categories: "Classes",
//     extendedProps: {
//       calendar: "Classes"
//     }
//   }
// ]
</script>
<script src='{{asset(theme."assets/page/calendar.js?v=".time())}}'></script>
@endsection
