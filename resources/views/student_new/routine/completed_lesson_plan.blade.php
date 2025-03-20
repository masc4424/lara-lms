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
      <h4><a href="{{ route('student.myclass.completed.index') }}"><i class="fas fa-arrow-left text-black"></i></a>  12th Feb, 2025 at 2:30PM </h4>
      <a href="{{route('student.routine.view_leaderboard')}}" class="btn bg-label-primary">
        <img src="{{ asset('images/default/G2.svg') }}" class="img-fluid">
        View Leaderboard</a>

    </div>
    <div class="d-flex justify-content-between mt-0 mx-4">
      <h6>Concrete & Raw Materials &bull; Offline &bull; <b><span class="text-primary">2 Sections</span></b></h6>
    </div>
  
    <div class="card">
      <div class="card-body">
          <h5 class="mb-4">Module Title Here (Dynamic)</h5>
          <h6>LEARNING OUTCOME</h6>
          <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
            Cover Zeroth Law: If two systems are each in thermal equilibrium with a third system, they are in thermal equilibrium with each other. This forms the basis for the definition of temperature.
            First Law (Law of Energy Conservation): Energy cannot be created or destroyed, only transferred or converted from one form to another. Mathematically, it is expressed as:
              <br>
              <br>
              ΔU=Q−W\Delta U = Q - WΔU=Q−W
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
                      <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> 5 questions</span>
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
                      <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> 5 questions</span>
                      <div class="mt-3 d-flex">
                          <a href="javascript:void(0)" class="btn btn-label-primary btn-sm w-100 waves-effect waves-light">View Results</a>
                      </div>
                  </div>
              </div>
            </div>
          </div>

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
                      <span class="mb-1"><i class="text-primary ti ti-book mb-1"></i> 30 marks</span>
                      <div class="mt-3 d-flex">
                          <a href="javascript:void(0)" class="btn btn-secondary btn-sm w-100 waves-effect waves-light">View Result</a>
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