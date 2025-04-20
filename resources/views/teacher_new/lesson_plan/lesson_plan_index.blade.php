@extends(view_teacher.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.LessonPlan')}}</a>
</li>
@endsection
@section('title', $course->course_name)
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
@if($lesson_plan_count == 0)
  <div class="d-flex justify-content-start align-items-center">
    <h4>
      @if(permissionCheck(['lesson_plan_choose_course','All Permission'])) 
        <a href="{{route('teacher.lesson_plan.course_selection', $course->mst_courses_id)}}" class="text-dark">
          <i class="ti ti-arrow-left mt-xxl-n1"></i>
        </a>
      @endif
      {{ $course->course_name }}
    </h4>
  </div>
  <div class="card text-center mb-3">
    <div class="card-body d-flex flex-column align-items-center justify-content-center">
      <h5>Add your first lesson plan for this course</h5>
      <img src="{{ asset('images/lesson_plan/Group.png') }}" alt="No {{ __('adminstaticword.Discussions') }} found" class="img-fluid mb-4" style="width: 100px;">
      <p class="mt-2 mb-4">You can create lesson plans for</p>
      <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
        <span class="badge rounded-pill bg-label-secondary text-body">
          <img src="{{ asset('images/lesson_plan/fi_1271773.svg') }}" alt="Q&A" class="me-1">Structuring Learning
        </span>
        <span class="badge rounded-pill bg-label-secondary text-body">
          <img src="{{ asset('images/lesson_plan/question-2 1.svg') }}" alt="Q&A" class="me-1">Meeting Learning Objectives
        </span>
        <span class="badge rounded-pill bg-label-secondary text-body">
          <img src="{{ asset('images/lesson_plan/fi_8916410.svg') }}" alt="Q&A" class="me-1">Enhanced Student Understanding
        </span>  
      </div>
      <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
        <span class="badge rounded-pill bg-label-secondary text-body">
          <img src="{{ asset('images/lesson_plan/fi_18739995.svg') }}" alt="Q&A" class="me-1">Efficient Time Management
        </span>
        <span class="badge rounded-pill bg-label-secondary text-body">
          <img src="{{ asset('images/lesson_plan/fi_10433945.svg') }}" alt="Q&A" class="me-1">Measurable Learning Progress
        </span>
      </div>
      @if(permissionCheck(['lesson_plan_create','All Permission'])) 
        <a href="{{route('teacher.lesson_plan.create_lesson_plan', $course->mst_courses_id)}}" class="btn btn-primary">
          <i class="fas fa-plus"></i> Lesson Plan
        </a>
      @endif
    </div>
  </div>
@else
<div class="row mb-2">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center">
        <h4>
          @if(permissionCheck(['lesson_plan_choose_course','All Permission'])) 
            <a href="{{route('teacher.lesson_plan.course_selection')}}" class="text-dark">
              <i class="ti ti-arrow-left mt-xxl-n1"></i>
            </a>
          @endif
          {{ $course->course_name }}
        </h4>
      </div>
      <div>
        @if(permissionCheck(['lesson_plan_create','All Permission'])) 
          <a href="{{route('teacher.lesson_plan.create_lesson_plan', $course->mst_courses_id)}}" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> Lesson Plan
          </a>
        @endif
      </div>
    </div>
  </div>
</div>
<div class="row">
  @foreach($lesson_plans as $lesson)
  <div class="col-md-4 col-sm-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <span class="badge btn bg-label-info mb-2">{{ $lesson->cos_count }} COs & {{ $lesson->blooms_count }} BLs</span>
          <div class="d-flex justify-content-end">
            @if(permissionCheck(['lesson_plan_edit','All Permission'])) 
              <a href="{{ route('teacher.lesson_plan.edit_lesson_plan', ['mst_courses_id' => $course->mst_courses_id, 'id' => $lesson->lesson_plan_id]) }}" class="text-black">
                <i class="ti ti-pencil"></i>
              </a>
            @endif
            <!-- <form class="form-delete" action="{{ route('teacher.lesson_plan.delete_lesson_plan', $lesson->lesson_plan_id) }}" method="POST" data-title="Lesson Plan" style="display: inline;">
              @csrf
              <button type="submit" class="text-black border-0 bg-transparent">
                <i class="text-black ti ti-trash ti-sm"></i>
              </button>
            </form> -->
            @if(permissionCheck(['lesson_plan_delete','All Permission'])) 

                <form class="lesson-form-delete mt-md-n1" id="form_delete_{{$lesson->teacher_lesson_plan_course_session_id}}" data-title="{{ $lesson->module_title }}" action="{{ route('teacher.lesson_plan.delete_lesson_plan',$lesson->teacher_lesson_plan_course_session_id) }}" method="post">
                 @csrf
                  <button type="submit" class="dropdown-item"><i class="ti ti-trash"></i></button>
                </form>


            @endif
          </div>
        </div>
        <h6 class="card-title">{{ $lesson->module_title }}</h6>
        <span class="mb-1"><i class="ti ti-clock mb-1"></i> {{ $lesson->unit_count }} Units</span>
        <div class="mt-3">
          @if(permissionCheck(['lesson_plan_view_details','All Permission'])) 
            <a href="javascript:void(0)" aria-controls="offcanvasEnd" data-action="{{route('teacher.course.add_lesson_modal', ['mst_courses_id' => $mst_courses_id, 'lesson_plan_id' => $lesson->lesson_plan_id])}}" class="btn bg-label-primary me-2 side_modal_open w-100">
            {{ __('adminstaticword.View') }} {{ __('adminstaticword.Detail') }}
            </a>
          @endif
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endif
@endsection
@section('scripts')
  <script src='{{asset(theme."assets/page/teacher/lesson_plan_index.js")}}'></script>
@endsection
