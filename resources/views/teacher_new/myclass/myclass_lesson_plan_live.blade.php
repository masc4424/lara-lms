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
{{-- <div class="d-flex justify-content-between align-items-center mb-2">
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
  
</div> --}}

<div class="d-flex align-items-center justify-content-between mb-3">
  <div class="d-flex align-items-center">
    <a href="{{ route('teacher.myclass.scheduled.index') }}" class="text-dark me-2">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div>
      <h4 class="mb-0">12th Feb, 2025 at 2:30PM</h4>
      <small class="text-muted">Concrete & Raw Materials &bull; Offline &bull; 
        <b>
          <span class="text-primary" 
                data-bs-toggle="popover" 
                data-bs-placement="right" 
                data-bs-html="true"
                data-bs-content="<div style='display: flex; gap: 10px;'>
                                  <div>Section A</div>
                                  <div>Section B</div>
                                </div>"
                data-bs-trigger="hover focus">
            2 sections
          </span>
        </b>
      </small>

    </div>
  </div>
  <div>
    <a href="javascript:void(0)" data-title="Routine Incomplete" data-action="{{route('teacher.course.routine_incomplete')}}" class="btn bg-label-primary incompletemodal me-2">
      Incomplete
    </a>
    <button class="btn btn-success">Mark as complete</button>
  </div>
</div>


<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between">
      <b><h5 class="mb-0 my-xl-2">Understanding basics of physics and its potential</h5></b>
      <a href="{{route('teacher.lesson_plan.add_lesson')}}" class="btn btn-label-danger"><i class="ti ti-trash"></i> Remove </a>
    </div>
    <small class="mt-0 text-muted">3 Topics & 2 quizzes</small>


    <div class="d-flex flex-wrap gap-3 mb-4 mt-4">
      <span class="badge rounded-pill bg-label-danger text-black p-2 px-3">
          Rotational Kinetic Energy
      </span>
      <span class="badge rounded-pill bg-label-danger text-black p-2 px-3">
          Meeting Learning Objectives
      </span>
      <span class="badge rounded-pill bg-label-danger text-black p-2 px-3">
          Enhanced Student Understanding
      </span>   
    </div>

    <div class="mt-2 mb-4">
      <small>GOAL</small>
    </div>
    
    <div class="row mb-4">
      <small class="text-muted">
        Cover Zeroth Law: If two systems are each in thermal equilibrium with a third system, they are in thermal equilibrium with each other. This forms the basis for the definition of temperature.
        First Law (Law of Energy Conservation): Energy cannot be created or destroyed, only transferred or converted from one form to another. Mathematically, it is expressed as:
        <br>
        <br>
        ΔU=Q−W\Delta U = Q - WΔU=Q−W
      </small>
    </div>

    <div class="mt-2 mb-4">
      <small> ASSIGNMENTS</small>
    </div>

    <div class="row">
      <div class="col-md-4 col-sm-12 mb-4">
        <div class="border-1 card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                  <span class="badge btn bg-label-info mb-2">2 days</span>
                </div>
                <h6 class="card-title">Assignment Title</h6>
                <span class="text-black mb-1"><i class="ti ti-book mb-1 text-primary"></i> 30 marks</span>
                <div class="mt-3 d-flex">
                  <a href="javascript:void(0)" class="btn btn-label-primary btn-sm w-100 waves-effect waves-light me-1"><i class="ti ti-eye mb-1"></i> Details</a>
                </div>
            </div>
        </div>
      </div>
    </div>

    <div class="mt-2 mb-4">
      <small> POP QUIZZES</small>
    </div>

    <div class="row">
      <div class="col-md-4 col-sm-12 mb-4">
        <div class="border-1 card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">2 mins</span>
                </div>
                <h6 class="card-title">Quiz Title A</h6>
                <span class="text-black mb-1"><i class="ti ti-book mb-1 text-primary"></i> 5 questions</span>
                <div class="mt-3 d-flex">
                  <a href="javascript:void(0)" class="btn btn-label-primary btn-sm w-100 waves-effect waves-light my_class_first_modal" data-action="{{route('teacher.course.end_quiz')}}" data-title="Revision Quiz for Thermodynamics & Kinetic Energy">1:59</a>
                </div>
            </div>
        </div>
      </div>

      <div class="col-md-4 col-sm-12 mb-4">
        <div class="border-1 card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <span class="badge btn bg-label-info mb-2">2 mins</span>
                </div>
                <h6 class="card-title">Quiz Title A</h6>
                <span class="text-black mb-1"><i class="ti ti-book mb-1 text-primary"></i> 5 questions</span>
                <div class="mt-3 d-flex">
                  <a href="" class="btn btn-primary btn-sm w-100 waves-effect waves-light">Start Quiz</a>
                </div>
            </div>
        </div>
      </div>

      <div class="col-md-4 col-sm-12 mb-4">
        <div class="border-1 card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                  <span class="badge btn bg-label-info mb-2">2 days</span>
                </div>
                <h6 class="card-title"> Quiz Title A</h6>
                <span class="text-black mb-1"><i class="ti ti-book mb-1 text-primary"></i> 5 questions</span>
                <div class="mt-3 d-flex">
                  <a href="{{ route('teacher.view_quiz_review') }}" class="btn btn-label-primary btn-sm w-100 waves-effect waves-light me-1"> <i class="ti ti-eye mb-1"></i> View Response</a>

                  <!-- <a href="javascript:void(0)" class="btn btn-label-primary btn-sm w-100 waves-effect waves-light me-1 response_first_modal" data-action="{{route('teacher.course.view_response')}}" data-title="Revision Quiz for Thermodynamics & Kinetic Energy"><i class="ti ti-eye mb-1"></i> View Response</a> -->
                </div>
            </div>
        </div>
      </div>
    </div>

    <div class="mt-2 mb-4">
      <small> CLASS OUTCOMES</small>
    </div>
    
    <div class="col-md mb-4 mb-md-2">
      <div class="accordion mt-3" id="accordionExample">
        <div class="card accordion-item ">
          <h2 class="accordion-header" id="headingOne">
            <button
              type="button"
              class="accordion-button collapsed"
              data-bs-toggle="collapse"
              data-bs-target="#accordionOne"
              aria-expanded="true"
              aria-controls="accordionOne">
              <span>CO2</span>
            </button>
          </h2>
  
          <div
            id="accordionOne"
            class="accordion-collapse collapse "
            data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="row justify-content-center1">
              <div class="col-md-12 mb-3">
                <small class="text-muted">DESCRIPTION</small>
              </div>
              <div class="col-md-12 mb-3">
                <small class="text-muted">Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.</small>
              </div>
            </div>
            
            </div>
          </div>
        </div>
      </div>
    </div> 

    <div class="col-md mb-4 mb-md-2">
      <div class="accordion mt-3" id="accordionExample">
        <div class="card accordion-item ">
          <h2 class="accordion-header" id="headingOne">
            <button
              type="button"
              class="accordion-button collapsed"
              data-bs-toggle="collapse"
              data-bs-target="#accordionOne"
              aria-expanded="true"
              aria-controls="accordionOne">
              <span>CO4</span>
            </button>
          </h2>
  
          <div
            id="accordionOne"
            class="accordion-collapse collapse "
            data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="row justify-content-center1">
              <div class="col-md-12 mb-3">
                <small class="text-muted">DESCRIPTION</small>
              </div>
              <div class="col-md-12 mb-3">
                <small class="text-muted">Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.</small>
              </div>
            </div>
            
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="mt-4 mb-4">
      <small> BLOOMS TAXONOMY LEVELS</small>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
      <span class="badge rounded-pill bg-label-secondary text-black">
        Analysing - BL1
      </span>
      <span class="badge rounded-pill bg-label-secondary text-black">
        Learning - BL3
      </span>
    </div>


    <h6>UNITS</h6>
    <div class="col-md mb-4 mb-md-2">
      <div class="accordion mt-3" id="accordionExample">
        <div class="card accordion-item ">
          <h2 class="accordion-header" id="headingOne">
            <button
              type="button"
              class="accordion-button collapsed"
              data-bs-toggle="collapse"
              data-bs-target="#accordionOne"
              aria-expanded="true"
              aria-controls="accordionOne">
              <span>Units Tittle here</span>
            </button>
          </h2>
  
          <div
            id="accordionOne"
            class="accordion-collapse collapse "
            data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div class="row justify-content-center1">
              <div class="col-md-12 mb-3">
                <small class="text-muted">DESCRIPTION</small>
              </div>
              <div class="col-md-12 mb-3">
                <small class="text-muted">Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.</small>
              </div>
              <div class="col-md-12 mb-3">
                <span class="badge rounded-pill bg-label-secondary text-black">
                  Analysing - BL1
                </span>
                <span class="badge rounded-pill bg-label-secondary text-black">
                  Learning - BL3
                </span>
              </div>
            </div>
            
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/myclass_lesson_plan_live.js")}}'></script>
@endsection