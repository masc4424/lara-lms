@extends('admin/layouts.master')
@section('title', __('adminstaticword.Routine').' - Admin')
@section('body')
<link href="{{ asset('admin/plugins/zCalendar/css/fullcalendar.min.css') }}" rel="stylesheet">
<style>
  #calendar .fc-center h2{
    font-size:22px;
  }
</style>

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Routine') }} {{ __('adminstaticword.Dashboard') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.Routine') }} {{ __('adminstaticword.Dashboard') }}</li>
  </ol>
</section>


<section class="content">
@include('admin.message')
<div class="row">
  <div class="col-xs-12">
    @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif
    <div class="box box-primary">
      <div class="box-header with-border">
        <h3 class="box-title">{{ __('adminstaticword.Routine') }} {{ __('adminstaticword.Calendar') }}</h3>
      </div>
      <!-- /.box-header -->
      <div class="box-body">
        <div class="row mb-10">
          <div class="col-md-8 d-inline-flex px-2">
            <select class="form-control js-example-basic-single select-radius" id="program_id">
              <option value="" selected >Class 10</option>               
            </select>
            <select class="form-control js-example-basic-single select-radius" id="subject_id">
              <option value="" selected >Chemistry</option>   
            </select>
            <select class="form-control js-example-basic-single select-radius" id="section_id">
              <option value="" selected >Section C</option>               
            </select>
            <select class="form-control js-example-basic-single select-radius" id="teacher_id">
              <option value="" selected >Abhay Singh(10923)</option>               
            </select>
          </div>
        </div>
        <div class="row">
          <div class="col-md-10">
            <div class="form-group input-group">
              <input class="form-control master-search" type="text" data-id="#Routine" placeholder="{{ __('adminstaticword.Search') }} {{ __('adminstaticword.Routine') }} By {{ __('adminstaticword.Name')}}">
              <span class="input-group-btn">
                <button type="button" class="btn btn-primary routine_search_btn"><i class="fa fa-search"></i></button>
              </span>
            </div>
          </div>
          <div class="col-md-2">
            <a class="btn btn-block btn-primary py-4" href="{{route('routine.create')}}"><i class="fa fa-plus"></i> {{ __('adminstaticword.create')}} {{ __('adminstaticword.Routine')}}</a>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div id="calendar"></div>
          </div>
        </div>
      </div>
      <!-- /.box-body -->
    </div>
    <!-- /.box -->
  </div>
  <!-- /.col -->
</div>	
</section>
@endsection
@section('script')
<script type="text/javascript" src="{{ asset('admin/plugins/zCalendar/js/fullcalendar.min.js') }}"></script>
<script>
  var calendar;
  var defaultView = 'agendaWeek';
  calendar = $('#calendar').fullCalendar({
    editable:false,
    header:{
      left:'today',
      center:'prev, title, next',
      right:'month,agendaWeek,agendaDay,listMonth'
    },
    events: [
      {
        id: 'a1',
        title: 'XI-Mathematics',
        start: "2023-07-10T04:00:00",
        end: "2023-07-10T05:00:00",
        description: 'By - Mr. Abhay Singh'
      },
      {
        id: 'a3',
        title: 'XI-Biology',
        start: "2023-07-12T05:00:00",
        end: "2023-07-12T06:00:00",
        description: 'By - Mr. Abhay Singh'
      },
      {
        id: 'a2',
        title: 'XI-Physics',
        start: "2023-07-13T02:00:00",
        end: "2023-07-13T03:00:00",
        description: 'By - Mr. Abhay Singh'
      }
    ],
    eventLimit: true, /* for all non-agenda views */
    selectable:true,
    selectHelper:true,
    // firstDay: firstDay,
    defaultView:defaultView,
    yearColumns: 4,
    timeFormat: 'hh:mm a',
    allDaySlot: false,
    buttonText: {
        today: "Today",
        prevYear: "Prev Year",
        nextYear: "Next year",
        year: "Year",
    },
    eventRender: function (event, element, view) {
      event.description?element.find('.fc-title').append('<div class="hr-line-solid-no-margin"></div><span style="font-size: 10px">' + event.description + '</span></div>'):'';
    },
  })
</script>




@endsection
  