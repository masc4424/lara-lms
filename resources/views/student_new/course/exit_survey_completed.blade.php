@extends(view_student.'/layouts.master')
{{-- @section('title', $title) --}}
@section('parent_url', route('teacher.course.index'))
@section('parent_title', __('adminstaticword.Course'))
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

<div class="mb-3">
    <span class="text-body d-flex justify-content-between">
        <span class="d-flex gap-3">
            <a href="{{ route('student.course.index') }}">
                <img src="{{ asset('images/discussion/arrow-left.svg') }}" alt="arrow" class="me-1">
            </a>
            <h4 class="mb-0">Exit survey</h4>
        </span>
 
    </span>  
    <p class="px-3 ms-4">Media & Communication  &bull;  <small class="text-success"><b>Submitted</b></small> </p>
</div>
<div class="card text-center mt-3">
    <div class="card-body d-flex flex-column align-items-center justify-content-center pb-2">
        
        <img src="{{ asset('images/discussion/survey_complete.svg') }}" alt="survey_complete" class="img-fluid mb-4" >
        <h6><img src="{{ asset('images/discussion/done.svg') }}" alt="survey_complete" class="img-fluid me-1" >Your response has been recorded on 14th of April, 2025</h6>
        
    </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/student/exit_survey.js")}}'></script>
@endsection
