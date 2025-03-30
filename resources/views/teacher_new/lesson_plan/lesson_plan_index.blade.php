@extends(view_teacher.'/layouts.master')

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
{{-- <div class="">
  <div class="d-flex mb-3">
    <span>
      <a href="{{route('teacher.lesson_plan.course_selection')}}" class="text-dark d-flex align-items-center">
        <i class="ti ti-arrow-left me-2"></i>
      </a>
    </span>
    <span>
      <small class="mb-3">Course A</small>
    </span>
  </div>

  <div class="card text-center">
      <div class="card-body d-flex flex-column align-items-center justify-content-center mb-4">
          <h5>Add your first lesson plan for this course</h5>
          <img src="{{ asset('images/default/Group.svg') }}" alt="No {{ __('adminstaticword.Discussions') }} found" class="img-fluid mb-4" style="width: 100px;">
          <p class="mt-2 mb-4">You can create lesson plans for</p>
          <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
              <span class="badge rounded-pill bg-label-secondary text-body">
                  <img src="{{ asset('images/default/fi_1271773.svg') }}" alt="Q&A" class="me-1">
                  <small>Structuring Learning</small>
              </span>
              <span class="badge rounded-pill bg-label-secondary text-body">
                  <img src="{{ asset('images/default/question-2 1.svg') }}" alt="Q&A" class="me-1">
                  Meeting Learning Objectives
              </span>
              <span class="badge rounded-pill bg-label-secondary text-body">
                  <img src="{{ asset('images/default/fi_8916410.svg') }}" alt="Q&A" class="me-1">
                  Enhanced Student Understanding
              </span>
              
          </div>
          
          <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
            <span class="badge rounded-pill bg-label-secondary text-body">
                  <img src="{{ asset('images/default/fi_18739995.svg') }}" alt="Q&A" class="me-1">
                  Efficient Time Management
              </span>
              <span class="badge rounded-pill bg-label-secondary text-body">
                  <img src="{{ asset('images/default/fi_10433945.svg') }}" alt="Q&A" class="me-1">
                  Measurable Learning Progress
              </span>
              
          </div>
      
          <a href="{{route('teacher.lesson_plan.create_lesson_plan')}}" class="btn btn-primary">
              <i class="fas fa-plus"></i> Lesson Plan
          </a>
      </div>
  </div>
</div> --}}


{{-- <div class="row">
  <div class="d-flex justify-content-center mb-3">
    <a href="{{route('teacher.lesson_plan.course_selection')}}" class="text-dark d-flex align-items-center">
      <i class="ti ti-arrow-left me-2"></i>
    </a>
    <h4 class="mb-3">Course A</h4>
    
    <div class="d-flex justify-content-between">
     
      <a href="" class="btn btn-primary">
            <i class="fas fa-plus"></i> Lesson Plan
        </a>
    </div>
   
  </div> --}}

  <div class="row mb-2">
    <div class="col-12">
      <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
          <a href="{{route('teacher.lesson_plan.course_selection')}}" class="me-2">
            <i class="ti ti-arrow-left text-black"></i>
          </a>
          <h4 class="card-header mb-0">Course A</h4>
        </div>
        <div>
          <a href="{{route('teacher.lesson_plan.create_lesson_plan')}}" class="btn btn-primary" data-action="{{route('terms.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Term') }}">
            <i class="ti ti-plus me-1"></i>Lesson Plan
          </a>
        </div>
      </div>
    </div>
  </div>
  
  <div class="row">
    <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">3 COs & 4 BLs</span>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="javascript:void(0)" class="text-black"><i class="ti ti-pencil"></i></a>
                        <a href="javascript:void(0);" class="text-black"><i class="ti ti-trash"></i></a>
                    </div>
                </div>
                <h6 class="card-title">Understanding basics of physics and its potential</h6>
                <span class="mb-1"><i class="ti ti-clock mb-1"></i> 2 Pop Quizzes</span>
                <div class="mt-3">
                    <a href="javascript:void(0)" class="btn bg-label-primary btn-sm w-100">View Details</a>
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">3 COs & 4 BLs</span>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="javascript:void(0)" class="text-muted"><i class="ti ti-pencil"></i></a>
                        <a href="javascript:void(0);" class="text-muted"><i class="ti ti-trash"></i></a>
                    </div>
                </div>
                <h6 class="card-title">Understanding basics of physics and its potential</h6>
                <a href="#" class="text-muted mb-1"><i class="ti ti-clock mb-1"></i> 2 Pop Quizzes</a>
                <div class="mt-3">
                    <a href="javascript:void(0)" class="btn bg-label-primary btn-sm w-100">View Details</a>
                </div>
            </div>
        </div>
    </div> --}}
   
</div>

@endsection

@section('scripts')
<script>
</script>
@endsection
