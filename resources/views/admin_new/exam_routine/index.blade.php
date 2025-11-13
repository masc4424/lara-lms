@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
@endsection
@section('title', __('adminstaticword.Examination').' '. __('adminstaticword.Routine'))
@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/css/pages/app-calendar.css")}}' />
<style>
  .fc-disabled-day {
    background: #e4dddd;
    opacity: .6;
  }
</style>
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
  <div class="col-md-4 mb-3">
    <div class="form-group">
      <select id="examinationScheduleId" class="form-select select2 filter_calendar_data" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Schedule') }}">
        <option value="">{{ __('adminstaticword.Schedule') }}</option>
        @foreach($schedules as $value)
        <option value="{{$value->examination_schedule_id}}">{{$value->schedule_title}}</option>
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
        <div class="d-flex justify-content-between">
          @if(permissionCheck(['examination_routine_auto_create']))
          <!-- <a class="btn btn-primary btn-toggle-sidebar mb-1" href="{{route('exam_routine.create')}}"><i class="ti ti-plus me-1"></i> {{ __('adminstaticword.Auto')}} {{ __('adminstaticword.create')}} {{ __('adminstaticword.Routine')}}</a> -->
          @endif

          @if(permissionCheck(['examination_routine_manual_create']))
          <div>
          <a class="btn btn-primary btn-toggle-sidebar btn-sm" href="{{route('exam_routine.manual_create')}}"><i class="ti ti-plus me-1"></i> Routine </a>
          </div>
          @endif 
          <div>
          <a class="btn btn-primary btn-toggle-sidebar btn-sm" href="{{route('exam_room.index')}}"><i class="ti ti-link me-1"></i> Venue </a>
          </div>
        </div>
      </div>
      <div class="p-3">
        <!-- inline calendar (flatpicker) -->
        <div class="inline-calendar"></div>
        <hr class="container-m-nx mb-4 mt-3" />

        <!-- Filter -->
        
        <div class="app-calendar-events-filter ms-3 d-none">
          <div class="form-check form-check-success mb-2">
            <input
              class="form-check-input input-filter"
              type="checkbox"
              id="select-onlineclasses"
              data-value="on_exam"
              checked />
            <label class="form-check-label" for="select-classes">Examination</label>
          </div>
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
        <div class="offcanvas-header bg-body">
          <h5 class="offcanvas-title" id="addEventSidebarLabel">My Exam Routine</h5>
          <button
            type="button"
            class="btn-close text-reset"
            data-bs-dismiss="offcanvas"
            aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mt-4 pt-0">
          <div class="card-body p-0">
            <h5 class="card-title mb-2 float-start" id="eventTitleHtml"></h5>
            <div class="clearfix"></div>
            <div class="text-muted" id="eventTime"></div>
            <div class="mb-3 d-flex justify-content-start my-3">
              <div class="btn-join"></div>
              <div><button class="btn btn-label-danger btn-sm btn-delete-event">Delete</button></div>
            </div>
            <hr style="opacity:0.5">
            <h6><i class="menu-icon tf-icons ti ti-book-2"></i>  <span id="eventCourse"></span></h6>
          </div>
          <div class="clearfix"></div>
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

    let events = [];
    let holidays = JSON.parse('<?php echo addslashes($holidays); ?>');  
  </script>
  <script src='{{asset(theme."assets/page/exam_calendar.js?v=".time())}}'></script>
@endsection
