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
      <h4><a href="{{ route('student.myclass.scheduled.index') }}"><i class="fas fa-arrow-left text-black"></i></a>  Started 5 mins ago </h4>
      <a href="" class="btn btn-primary">Join</a>
    </div>
    <div class="d-flex justify-content-between mt-0 mx-4">
      <h6>Concrete & Raw Materials &bull; Offline</h6>
    </div>
    <div class="card">
      <div class="card-body">
          <h5 class="mb-0">Understanding basics of physics and its potential</h5>
          <small class="mt-0 text-muted">3 Topics & 2 quizzes</small>
          <div class="d-flex flex-wrap gap-2 mb-4 mt-2">
            Cover Zeroth Law: If two systems are each in thermal equilibrium with a third system, they are in thermal equilibrium with each other. This forms the basis for the definition of temperature.
            First Law (Law of Energy Conservation): Energy cannot be created or destroyed, only transferred or converted from one form to another. Mathematically, it is expressed as:
              <br>
              <br>
              ΔU=Q−W\Delta U = Q - WΔU=Q−W
          </div>

          <div class="mt-2 mb-4">
            <small>POP QUIZZES</small>
          </div>
          
          <div class="row">
            <div class="col-md-4 col-sm-12 mb-4">
              <div class="border-1 card">
                  <div class="card-body">
                      <div class="d-flex">
                        <img src="{{ asset('images/default/fi_191.jpg') }}" alt="" class="img-fluid mb-2">
                      </div>
                      <small class="">You can attempt pop quizzes only from your mobile.</small>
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