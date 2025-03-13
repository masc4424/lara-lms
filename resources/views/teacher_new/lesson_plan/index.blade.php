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
<div class="card text-center mb-3">
    <div class="card-body d-flex flex-column align-items-center justify-content-center mb-4">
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
        <a href="{{route('teacher.lesson_plan.course_selection')}}" class="btn btn-primary mt-xxl-n4">
            <i class="fas fa-plus"></i> Create
        </a>
    </div>
</div>
<div class="row mb-2">
    <div class="col-md-6"><h4 class="mb-2">Lesson Plan</h4></div>
    <div class="col-md-6 text-end mb-2">
      <a href="{{route('teacher.lesson_plan.course_selection')}}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create
      </a>
    </div>
</div>
<div class="row">
    <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">16 Plans</span>
                    <div class="d-flex justify-content-end gap-2">   
                        <a href="javascript:void(0);" class="text-black"><i class="ti ti-trash"></i></a>
                    </div>
                </div>
                <h6 class="card-title">Course Name A</h6>
                <span class="mb-1"><i class="ti ti-book mb-1 text-primary"></i> ATC001</span>
                <div class="mt-3">
                    <a href="{{route('teacher.lesson_plan.lesson_plan_index', '1')}}" class="btn bg-label-primary btn-sm w-100">View Plans <i class="ti ti-eye me-1"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">0 Plans</span>
                    <div class="d-flex justify-content-end gap-2">   
                        <a href="javascript:void(0);" class="text-black"><i class="ti ti-trash"></i></a>
                    </div>
                </div>
                <h6 class="card-title">Course Name A</h6>
                <span class="mb-1"><i class="ti ti-book mb-1 text-primary"></i> ATC001</span>
                <div class="mt-3">
                    <a href="{{route('teacher.lesson_plan.lesson_plan_index', '1')}}" class="btn bg-label-primary btn-sm w-100">View Plans <i class="ti ti-eye me-1"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">16 Plans</span>
                    <div class="d-flex justify-content-end gap-2">     
                        <a href="javascript:void(0);" class="text-black"><i class="ti ti-trash"></i></a>
                    </div>
                </div>
                <h6 class="card-title">Course Name A</h6>
                <span class="mb-1"><i class="ti ti-book mb-1 text-primary"></i> ATC001</span>
                <div class="mt-3">
                    <a href="{{route('teacher.lesson_plan.create_lesson_plan', 1)}}" class="btn btn-primary btn-sm w-100"><i class="ti ti-plus me-1 mb-1"></i> Plan</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
</script>
@endsection
