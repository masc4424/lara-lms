@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.LessonPlan')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ $course->course_name }} ({{ $course->course_code }})</a>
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
<div class="d-flex align-items-center">
  <h4>
    <a href="{{ route('teacher.lesson_plan.edit_lesson_plan', [$tlpc_id, $lesson_plan_id]) }}" class="text-dark">
      <i class="ti ti-arrow-left"></i>
    </a>
    {{__('adminstaticword.InteractiveActivity')}}
  </h4>
</div>
<p class="mt-xl-n3 mx-4">{{ $module_title }}</p>
<div class="card">
  <div class="card-body px-5">    
    <ul class="nav nav-tabs" id="lessonTab" role="tablist">
      <li class="nav-item" role="presentation">
        <a href="{{ route('teacher.lesson_plan.pop_quiz', ['tlpc_id' => $tlpc_id, 'lesson_plan_id' => $lesson_plan_id]) }}" class="nav-link {{ $tab == 'pop_quiz' ? 'active' : '' }}" role="tab">
          Pop Quiz
        </a>
      </li>
      <li class="nav-item">
        <a href="{{ route('teacher.lesson_plan.assignment', ['tlpc_id' => $tlpc_id, 'lesson_plan_id' => $lesson_plan_id]) }}" class="nav-link {{ $tab == 'assignment' ? 'active' : '' }}" role="tab">
          Assignment
        </a>
      </li>
    </ul>

    <div class="tab-content px-0">
      {!! $tab_page !!}
    </div> 
  </div>    
</div>

{{-- 
<div class="mt-2 mb-3 float-end">
  <button type="button" class="btn btn-label-primary waves-effect">Cancel</button>
  <button type="submit" id="saveButton" name="submit" value="submit" class="btn btn-primary waves-effect">Save</button>
</div>
--}}

@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/interactive_activity.js")}}'></script>
<script src='{{asset(theme."assets/page/teacher/pop_quiz_and_assignment_lesson_plan.js")}}'></script>
@endsection