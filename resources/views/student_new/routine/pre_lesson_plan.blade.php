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
      <h4><a href="{{ route('student.myclass.scheduled.index') }}"><i class="fas fa-arrow-left text-black"></i></a>  12th Feb, 2025 at 2:30PM </h4>
    </div>
    <div class="d-flex justify-content-between mt-0 mx-4">
      <h6>Concrete & Raw Materials &bull; Offline</h6>
    </div>
    <div class="card">
      <div class="card-body">
          <h5 class="mb-0">Understanding basics of physics and its potential</h5>
          <small class="mt-0 text-muted">3 Topics & 0 quizzes</small>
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

          <h6 class="mt-4">UNITS</h6>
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
</div>
@endsection
@section('scripts')   
@endsection