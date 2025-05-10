@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.LessonPlan'))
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
@if($lesson_plan == 0)
    <div class="card text-center mb-3">
        <div class="card-body d-flex flex-column align-items-center justify-content-center">
            <h5>No courses found where lesson plans will be created.</h5>
            <img src="{{ asset('images/lesson_plan/Group.png') }}" alt="No {{ __('adminstaticword.Discussions') }} found" class="img-fluid mb-4" style="width: 100px;">
            <p class="mt-2 mb-4">You can create lesson plans for</p>
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/lesson_plan/fi_1271773.svg') }}" alt="Q&A" class="me-1">
                    <small>Structuring Learning</small>
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/lesson_plan/question-2 1.svg') }}" alt="Q&A" class="me-1">
                    Meeting Learning Objectives
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/lesson_plan/fi_8916410.svg') }}" alt="Q&A" class="me-1">
                    Enhanced Student Understanding
                </span>  
            </div> 
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/lesson_plan/fi_18739995.svg') }}" alt="Q&A" class="me-1">
                    Efficient Time Management
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                    <img src="{{ asset('images/lesson_plan/fi_10433945.svg') }}" alt="Q&A" class="me-1">
                    Measurable Learning Progress
                </span>  
            </div>
            @if(permissionCheck(['lesson_plan_choose_course','All Permission'])) 
                <a href="{{route('teacher.lesson_plan.course_selection')}}" class="btn btn-primary mt-xxl-n4">
                    <i class="fas fa-plus"></i> Create
                </a>
            @endif
        </div>
    </div>
@else
    <div class="row mb-2">
        <div class="col-md-6"><h4 class="mb-2">Lesson Plan</h4></div>
        <div class="col-md-6 text-end mb-2">
        @if(permissionCheck(['lesson_plan_choose_course','All Permission'])) 
            <a href="{{route('teacher.lesson_plan.course_selection')}}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create
            </a>
        @endif
        </div>
    </div>
    <div class="row">
        @foreach($courses as $course)
            <div class="col-md-4 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <span class="badge btn bg-label-info mb-2">{{ $course->lesson_plan_count }} Plans</span>
                            <div class="d-flex justify-content-end gap-2">   

                                <form class="course-lesson-form-delete mt-md-n1" id="form_delete_{{$course->teacher_lesson_plan_course_id}}" data-title="{{ $course->course_name }}" action="{{ route('teacher.lesson_plan.delete_course_lesson_plan',$course->teacher_lesson_plan_course_id) }}" method="post">
                                 @csrf
                                  <button type="submit" class="dropdown-item"><i class="ti ti-trash"></i></button>
                                </form>


                            </div>
                        </div>
                        <h6 class="card-title">{{ $course->course_name }}</h6>
                        <span class="mb-1"><i class="ti ti-book mb-1 text-primary"></i> {{ $course->course_code }}</span>
                        <div class="mt-3">
                            @if($course->session_count > 0)
                                @if(permissionCheck(['lesson_plan_view_plan','All Permission'])) 
                                    <a href="{{ route('teacher.lesson_plan.lesson_plan_index', $course->teacher_lesson_plan_course_id) }}" class="btn bg-label-primary btn-sm w-100">
                                        View Plans <i class="ti ti-eye me-1"></i>
                                    </a>
                                @endif
                            @else
                                @if(permissionCheck(['lesson_plan_create','All Permission'])) 
                                    <a href="{{ route('teacher.lesson_plan.create_lesson_plan', $course->teacher_lesson_plan_course_id) }}" class="btn btn-primary btn-sm w-100">
                                        <i class="ti ti-plus me-1 mb-1"></i> Plan
                                    </a>
                                @endif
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
  <script src='{{asset(theme."assets/page/teacher/course_lesson_plan_index.js")}}'></script>
@endsection