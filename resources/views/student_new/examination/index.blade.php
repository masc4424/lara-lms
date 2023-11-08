@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.Examination'))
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

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('myexams.show')}}" data-page="{{__('adminstaticword.Examination')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.ExaminationName') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.Category') }}</th>
          <th>{{ __('adminstaticword.Schedule') }}</th>
          <th>{{ __('adminstaticword.Duration') }}</th>
          <th>{{ __('adminstaticword.Marks') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Examination')}}",
    ajaxUrl = "{{route('myexams.show')}}",
    ajaxUpdateStatusUrl = "{{route('course.change_status')}}";
</script>
<script src='{{asset(theme."assets/page/student/examination.js")}}'></script>
@endsection

