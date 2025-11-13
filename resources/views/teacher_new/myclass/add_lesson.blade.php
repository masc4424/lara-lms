@extends(view_teacher.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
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
@php
use Illuminate\Support\Str;
@endphp

<div class="d-flex justify-content-between align-items-center">
  <div class="row">
    <div class="d-flex justify-content-between">
      <h4>
        <a href="{{ route('teacher.myclass.scheduled.index') }}">
          <i class="ti ti-arrow-left text-black"></i>
        </a>  
        {{ \Carbon\Carbon::parse($routine_details->date)->format('d M, Y') }} at 
        {{ \Carbon\Carbon::parse($routine_details->start_time)->format('h:i A') }}
      </h4>
    </div>
    <div class="d-flex justify-content-between">
      <h6 class="mx-4 mt-xl-n3 text-muted">
        {{ $routine_details->class_name }} &bull; 
        {{ $routine_details->mode }} &bull;
        <span class="text-primary" 
            data-bs-toggle="popover" data-bs-placement="right" data-bs-html="true" 
            data-bs-content="<div style='display: flex; gap: 10px;'>{{ implode('</div><div>', explode(',', $routine_details->section_names)) }}</div>" 
            data-bs-trigger="hover focus">
          <b>{{ $routine_details->section_count }} Sections</b>
        </span>
      </h6>
    </div>
  </div>
</div>
<div class="row">
  @if($lesson_plans->isEmpty())
    <div class="card text-center mb-2">
      <div class="card-body d-flex flex-column align-items-center justify-content-center">
        @if(!empty($lesson_plan_course))
          <h5>No plans yet. Please create a plan first.</h5>
          <img src="{{ asset('images/default/8961448_3973477 1.svg') }}" alt="No {{ __('adminstaticword.lessonplan') }} found" class="img-fluid mb-4" style="width: 100px;">
          <a href="{{ route('teacher.lesson_plan.lesson_plan_index', ['tlpc_id' => $lesson_plan_course->teacher_lesson_plan_course_id]) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Lesson Plan
          </a>
        @else
          <h5>No lesson plan found. Please create a lesson plan first.</h5>
          <img src="{{ asset('images/default/8961448_3973477 1.svg') }}" alt="No {{ __('adminstaticword.lessonplan') }} found" class="img-fluid mb-4" style="width: 100px;">
          <a href="{{ route('teacher.lesson_plan.index') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Lesson Plan
          </a>
        @endif
      </div>
    </div>
  @else
    <h6 class="mb-3">Choose a lesson plan</h6>
    @foreach($lesson_plans as $lesson)
      <div class="col-md-4 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <span class="badge btn bg-label-info mb-2">
                {{ count($lesson['details']['classOutcomes']) }} COs & {{ count($lesson['details']['bloomsTaxonomyLevels']) }} BLs</span>
            </div>
            <h6 class="card-title" style="font-size: 16px;">{{ $lesson['details']['title'] }}</h6>
            <span class="text-black mb-1"> 
              @if($lesson['details']['partial_status'] == 'p' && isset($lesson['details']['topicsLeft'][0]['reason']))
                {{ $lesson['details']['topicsLeft'][0]['reason'] }}
              @else
                {{ Str::limit($lesson['details']['learningOutcomes'], 25) }}
              @endif
            </span>

            <div class="mt-2 d-flex gap-2">
              @php
                $status = $lesson['details']['partial_status'] ?? '';
                $btnClass = in_array($status, ['p']) ? 'bg-label-warning' : 'bg-label-primary';
              @endphp
              <a href="javascript:void(0)" aria-controls="offcanvasEnd" data-action="{{ route('teacher.course.add_lesson_modal', ['tlpc_id' => $lesson['lessonPlanCourseSessionId'], 'lesson_plan_id' => $lesson['lessonPlanId']]) }}" class="btn {{ $btnClass }} flex-fill side_modal_open">
                <small>{{ __('adminstaticword.View') }} {{ __('adminstaticword.Detail') }}</small>
              </a>
              {{-- <form action="{{ route('teacher.lesson_plan.add_lesson', $routine_id) }}" method="POST" class="flex-fill">
                @csrf
                <input type="hidden" name="teacher_lesson_plan_course_session_id" value="{{ $lesson['lessonPlanCourseSessionId'] }}">
                <button type="submit" class="btn btn-primary w-100">
                  <small>Add this lesson</small>
                </button>
              </form> --}}

              <a href="javascript:void(0)" aria-controls="offcanvasEnd"
                data-action="{{ route('teacher.course.add_unit_lesson_modal', [
                  'tlpc_id' => $lesson['lessonPlanCourseSessionId'],
                  'lesson_plan_id' => $lesson['lessonPlanId'],
                  'routine_id' => $routine_id
                ])}}"
                class="btn btn-primary flex-fill side_modal_open">
                <small>{{ __('adminstaticword.Add') }} this lesson</small>
              </a>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  @endif
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/myclass_add_lesson.js")}}'></script>
@endsection
