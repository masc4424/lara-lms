@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', $schedule_detaisl->schedule_name)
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

@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
      <a href="{{route('testGuard.exam_series.assessment',$schedule_detaisl->rapa_schedule_id)}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
      <div>
        <h5 class="mb-1">Slots</h5>
        <h6>{{$schedule_detaisl->schedule_name}} - {{$schedule_detaisl->rpa_ra_type}}, {{$schedule_detaisl->type_name}}</h6>
      </div>
    </div>
  </div>
</div>

@if($slot_count == 0)
 @php
  $empty_class = "d-block";
  $slot_class = "d-none";
 @endphp
@else
 @php
  $slot_class = "d-block";
  $empty_class = "d-none";
 @endphp
@endif

<div class="card text-center mb-3 {{$empty_class}}" id="slot-empty">
  <div class="card-body">
    <div class="d-flex flex-column align-items-center justify-content-center vh-50">
      <h5 class="card-text">No Slots added yet !</h5>
      <img src="{{ asset('images/default/no_slot.png') }}" alt="No Courses Assigned" class="img-fluid w-20 mb-4">
    </div>
    
    <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('testGuard.exam_series.slots.create',['exam_xonfig_id' => $schedule_dtls_id])}}" data-title="Add Slots">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.slots") }}
      </a>
  </div>
</div>


<div id="slottable-div" class="{{$slot_class}}">
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.slots')}}</h5>
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('testGuard.exam_series.slots.create',['exam_xonfig_id' => $schedule_dtls_id])}}" data-title="Add Slots">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.slots") }}
      </a>
    </div>
  </div>
</div>

<div class="card" >
  <div class="card-datatable table-responsive" data-ajax-url="" data-page="{{__('adminstaticword.slots')}}">
    <table class="datatables-ajax table">
      <thead>
         <tr>
          <th>SR. NO.</th>
          <th>{{ __('adminstaticword.Name') }}</th>
          <th>Start Date & Time</th>
          <th>End Date & Time</th>
          <th>{{ __('adminstaticword.Student') }}</th>
          <th>{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
</div>


@endsection
@section('scripts')
<script>
  var addmore_url = "{{ $add_slot_url }}";
  var slot_count = 0;
</script>
<script src='{{asset(theme."assets/page/exam_series_slot.js?v=".time())}}'></script>
@endsection
