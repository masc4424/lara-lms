@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.custommarks'))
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
<div class="row g-2 mb-2">
  <div class="d-flex justify-content-start gap-2">
    <a href="{{route('teacher.custom-marks.index')}}">
      <i class="fa fa-arrow-left my-2 text-muted"></i> 
    </a>
    <h5>Introduction to Computer Science (UQU 2SEC 1T)</h5>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{ route('teacher.custom-marks.assessment', ['cid' => $cid, 'mshid' => $mshid]) }}" data-page="{{__('adminstaticword.course')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>Assessment</th>
          <th>{{ __('adminstaticword.Status') }}</th>          
          <th>{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/custom_marks_assessments.js")}}'></script>
@endsection