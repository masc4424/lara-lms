@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.LessonPlan')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.New'))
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
<div class="d-flex mb-2">
  <span>
    <a href="{{ route('teacher.lesson_plan.index') }}" class="text-dark d-flex align-items-center">
      <i class="ti ti-arrow-left me-2"></i>
    </a>
  </span>
</div>
<span>
  <small>CHOOSE A COURSE FOR CREATING LESSON PLANS</small>
</span>
<div class="card row p-4 mt-2">
  <div class="col-6 mb-3">
    <label for="course" class="form-label">Course<span class="text-danger">*</span></label>
    <select id="course" class="form-select select2">
      <option selected>Select</option>
      <option value="1">Course A</option>
      <option value="2">Course B</option>
    </select>
  </div>
</div>
<div class="d-flex justify-content-end mt-3">
  <a href="{{ route('teacher.lesson_plan.index') }}" class="btn bg-label-danger me-2">Cancel</a>
  <a href="{{route('teacher.lesson_plan.lesson_plan_index', '1')}}" class="btn btn-primary">Next</a>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/course_selection.js")}}'></script>
@endsection
