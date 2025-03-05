@extends(view_student.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')
@php
use Carbon\Carbon;
@endphp

<div class="row invoice-preview mt-3 mb-0">
    <div class="d-flex justify-content-between">
      <h5><a href="{{ route('student.myclass.completed.index') }}"><i class="fas fa-arrow-left"></i></a>  12th Feb, 2025 at 2:30PM </h5>
      <a href="{{route('student.routine.view_leaderboard')}}" class="btn bg-label-primary">View Leaderboard</a>

    </div>
    <div class="d-flex justify-content-between mt-0">
      <h6>Concrete & Raw Materials &bull; Offline &bull; <span class="text-primary">2 Sections</span></h6>
    </div>
  
    <div class="card">
      <div class="card-body">
          <h5 class="mb-0">Understanding basics of physics and its potential</h5>
          <small class="mt-0 text-muted">3 Topics & 2 quizzes</small>
          <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
            <span class="badge rounded-pill bg-label-danger text-black">
                Rotational Kinetic Energy
            </span>
            <span class="badge rounded-pill bg-label-danger text-black">
                Meeting Learning Objectives
            </span>
            <span class="badge rounded-pill bg-label-danger text-black">
                Enhanced Student Understanding
            </span>   
          </div>

          {{-- <div class="mt-2 mb-4">
            <small>GOALS</small>
          </div>
          
          <div class="row mb-4">
            <small class="text-muted">
              Cover Zeroth Law: If two systems are each in thermal equilibrium with a third system, they are in thermal equilibrium with each other. This forms the basis for the definition of temperature.
              First Law (Law of Energy Conservation): Energy cannot be created or destroyed, only transferred or converted from one form to another. Mathematically, it is expressed as:

              ΔU=Q−W\Delta U = Q - WΔU=Q−W
            </small>
          </div> --}}

          <div class="mt-2 mb-4">
            <small> ASSIGNMENTS</small>
          </div>

          <div class="row">
            <div class="col-md-4 col-sm-12 mb-4">
              <div class="border-1 card">
                  <div class="card-body">
                      <div class="d-flex justify-content-between">
                        <span class="badge btn bg-label-danger mb-2">Expiring in 15 hrs</span>
                      </div>
                      <h6 class="card-title">Assignment Title</h6>
                      <a href="#" class="text-muted mb-1"><i class="ti ti-book mb-1"></i> 30 marks</a>
                      <div class="mt-3 d-flex">
                          <a href="javascript:void(0)" class="btn btn-secondary btn-sm w-100 waves-effect waves-light">View Result</a>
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
                      <a href="#" class="text-muted mb-1"><i class="ti ti-book mb-1"></i> 5 questions</a>
                      <div class="mt-3 d-flex">
                          <a href="javascript:void(0)" class="btn btn-label-primary btn-sm w-100 waves-effect waves-light">View Results</a>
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
                      <a href="#" class="text-muted mb-1"><i class="ti ti-book mb-1"></i> 5 questions</a>
                      <div class="mt-3 d-flex">
                          <a href="javascript:void(0)" class="btn btn-label-primary btn-sm w-100 waves-effect waves-light">View Results</a>
                      </div>
                  </div>
              </div>
            </div>
          </div>

          <div class="mt-2 mb-4">
            <small> COURSE OUTCOMES</small>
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
      </div>
    </div>
</div>
@endsection
@section('scripts')   
@endsection