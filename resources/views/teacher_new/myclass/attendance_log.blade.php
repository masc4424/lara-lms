@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('teacher.myclass.completed.index') }}" class="text-black">{{ __('adminstaticword.myclass')}}</a>
</li>
@endsection

@section('title', 'Attendance Log')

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


{{-- <div class="row">
  <div class="col-12">
    <p class="text-warning">Note: Attendance log for the selected routine.</p>
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      
      <h5 class="card-header">{{ __('adminstaticword.Routine') }} : {{$routine_details->name}}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        @if(permissionCheck(['attendance.view','All Permission']))
          <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('attendance.add',$routine_details->routine_id)}}" data-title="{{ __('adminstaticword.Add') }} {{ __('adminstaticword.Attendance') }}">
            <i class="ti ti-plus me-1"></i>{{ __('adminstaticword.Add') }} {{ __('adminstaticword.Attendance') }}
          </a>
        @endif
      </div>
    </div>
  </div>
</div> --}}

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="" data-page="Attendance Log">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          {{-- <th>SlNo</th> --}}
          <th>Name</th>
          <th>Join Time</th>
          <th>Leave Time</th>
          <th>Duration</th>
          {{-- <th class="text-center">{{ __('adminstaticword.Action') }}</th> --}}
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection

@section('scripts')
{{-- <script>
var page = "Attendance Log",
    ajaxUrl = "{{ route('teacher.myclass.completed.attendance_log', $routine_details->routine_id) }}",
    ajaxUpdateStatusUrl = "";

</script> --}}
<script src="{{ asset(theme.'assets/page/teacher/attendance_log.js?v='.time()) }}"></script>
@endsection
