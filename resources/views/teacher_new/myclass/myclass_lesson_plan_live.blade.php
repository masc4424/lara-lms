@extends(view_teacher.'/layouts.master')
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
<div class="d-flex justify-content-between align-items-center mb-2">
  <div>
    <span class="d-flex">
      <a href="{{ route('teacher.myclass.scheduled.index') }}" class="text-dark me-2">
        <i class="fas fa-arrow-left"></i>
      </a>
      <small class="mb-0">12th Feb, 2025 at 2:30PM</small>
    </span>
    <span class="d-block mt-1">
      <small>Concrete & Raw Materials</small> &bull; <small class="ms-2">Offline</small> &bull; 
      <small class="waves-light mt-2" data-bs-toggle="tooltip" data-bs-placement="right" title="2 section Section A Section B">2 sections</small>
    </span>
  </div>
  <div>
    <!-- <button class="btn bg-label-primary">Incomplete</button> -->
    <a href="javascript:void(0)" data-title="Routine Incomplete" data-action="{{route('teacher.course.routine_incomplete')}}" class="btn bg-label-primary incompletemodal">
     Incomplete
    </a>
    <button class="btn btn-success ms-2">Mark as Complete</button>
  </div>
</div>


<div class="card mt-3">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5>Understanding basics of physics and its potential</h5>
    <a href="" class="btn bg-label-danger btn-sm"><i class="ti ti-trash mt-xl-n1"></i>Remove</a>
  </div>
  <div class="card-body">
    <p>3 Topics & 2 Quizzes</p>
    <div class="mb-3">
      <span class="badge bg-label-warning text-dark rounded-pill">Rotational Kinetic Energy</span>
      <span class="badge bg-label-warning text-dark rounded-pill">Mass & Velocity</span>
      <span class="badge bg-label-warning text-dark rounded-pill">Vibrational Kinetic Energy</span>
    </div>

    <h6>GOAL</h6>
    <p class="text-muted">Cover Zeroth Law: If two systems are each in thermal equilibrium with a third system, they are in thermal equilibrium with each other. This forms the basis for the definition of temperature.</p>
    <p  class="text-muted">First Law (Law of Energy Conservation): Energy cannot be created or destroyed, only transferred or converted from one form to another. Mathematically, it is expressed as:</p>
    <small>ΔU = Q - W, Delta U = Q - W, Q-U-W</small>

    <h6>ASSIGNMENTS</h6>
    <div class="row mt-3">
      <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <span class="badge btn bg-label-info mb-2">3 COs & 4 BLs</span>
            </div>
            <h6 class="card-title">Assignment Title</h6>
            <a href="#" class="text-muted mb-1"><i class="ti ti-book mb-1"></i> 30 marks</a>
            <div class="mt-3">
              <a href="{{ route('teacher.view_quiz_review') }}" class="btn bg-label-primary btn-sm w-100"><i class="ti ti-eye mb-sm-1"></i> Details </a>
            </div>
          </div>
        </div>
      </div>
     
    </div>
    <h6>POP QUIZZES</h6>
    <div class="row mt-3">
      <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <span class="badge btn bg-label-info mb-2">3 COs & 4 BLs</span>
            </div>
            <h6 class="card-title">Quiz Title A</h6>
            <a href="#" class="text-muted mb-1"><i class="ti ti-book mb-1"></i> 2 Questions</a>
            <div class="mt-3">
              <!-- <a href="javascript:void(0)" class="btn btn-primary btn-sm w-100">Start</a> -->
              <a href="javascript:void(0)" data-title="Revision Quiz for Thermodynamics & Kinetic Energy" data-action="{{route('teacher.course.end_quiz')}}" class="btn bg-label-primary btn-sm w-100 my_class_first_modal">
               1:59
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <span class="badge btn bg-label-info mb-2">0 COs & 0 BLs</span>
            </div>
            <h6 class="card-title">Quiz Title B</h6>
            <a href="#" class="text-muted mb-1"><i class="ti ti-book mb-1"></i> 5 Questions</a>
            <div class="mt-3">
              <a href="javascript:void(0)" class="btn btn-primary btn-sm w-100">Start</a>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-sm-12 mb-4">
        <div class="card">
          <div class="card-body">
            <div class="d-flex justify-content-between">
              <span class="badge btn bg-label-info mb-2">0 COs & 0 BLs</span>
            </div>
            <h6 class="card-title">Quiz Title B</h6>
            <a href="#" class="text-muted mb-1"><i class="ti ti-book mb-1"></i> 5 Questions</a>
            <div class="mt-3">
              <a href="javascript:void(0)" data-title="Revision Quiz for Thermodynamics & Kinetic Energy" data-action="{{route('teacher.course.view_response')}}" class="btn bg-label-primary btn-sm w-100 response_first_modal">
                View Response
              </a>
            </div>
          </div>
        </div>
      </div>
      
    </div>

    <h6>CLASS OUTCOMES</h6>
    <div class="card">
      <div class="card-body p-1">
        <div class="accordion" id="accordionCO2">
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingCO2">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCO2" aria-expanded="true" aria-controls="collapseCO2">
                CO2
              </button>
            </h2>
            <div id="collapseCO2" class="accordion-collapse collapse show" aria-labelledby="headingCO2">
              <div class="accordion-body">
                Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-bodyteacer.p p-0">
        <div class="accordion" id="accordionCO4">
          <div class="accordion-item">
            <h2 class="accordion-header" id="headingCO4">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCO4" aria-expanded="false" aria-controls="collapseCO4">
                CO4
              </button>
            </h2>
            <div id="collapseCO4" class="accordion-collapse collapse" aria-labelledby="headingCO4">
              <div class="accordion-body">
                Description for CO4 goes here.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <h6 class="mt-2">BLOOMS TAXONOMY LEVELS</h6>
    <span class="badge bg-secondary rounded-pill">Analyzing: RL1</span>
    <span class="badge bg-secondary rounded-pill">Learning: RL3</span>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/myclass_lesson_plan_live.js")}}'></script>
@endsection
