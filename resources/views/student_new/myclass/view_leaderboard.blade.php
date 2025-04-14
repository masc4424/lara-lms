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
      <h4>
        <a href="{{ route('student.routine.completed_lesson_plan', $routine_id) }}"><i class="ti ti-arrow-left text-black"></i></a>  
        Leaderboard 
      </h4>
    </div>
    <div class="d-flex justify-content-between mt-xl-n3">
      <h6 class="mx-4">Concrete & Raw Materials</h6>
    </div>
    <div class="card mt-3 p-2">
      <table class="w-100">
        <tbody>
          <tr class="align-items-center">
            <td class="w-px-75">5th</td>
            <td class="d-flex align-items-center">
              <img 
                src="{{ asset('images/default/user.png') }}" 
                alt="You" 
                class="rounded-circle me-2" 
                style="width: 24px; height: 24px; object-fit: cover;">
              <span>You</span>
            </td>
            <td class="text-end">96%</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div id="dataTableCard" class="card mt-3">
      <div class="card-datatable table-responsive">
        <table id="studentTable" class="datatables-basic table">
          <thead>
                <tr>
                    <th>Rank</th>
                    <th>Student</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                  <td>1st</td>
                  <td class="d-flex align-items-center">
                    <img 
                    src="{{ asset('images/default/user.png') }}" 
                    alt="Theresa Webb" 
                    class="rounded-circle me-3" 
                    style="width: 20px; height: 20px; object-fit: cover;">
                    <div>
                    <div>Theresa Webb</div>
                    </div>
                  </td>
                  <td>96%</td>
                </tr>
                <tr>
                  <td>2nd</td>
                  <td class="d-flex align-items-center">
                    <img 
                    src="{{ asset('images/default/user.png') }}" 
                    alt="Theresa Webb" 
                    class="rounded-circle me-3" 
                    style="width: 20px; height: 20px; object-fit: cover;">
                    <div>
                    <div>Theresa Webb</div>
                    </div>
                  </td>
                  <td>96%</td>
                </tr>
                <tr>
                  <td>3rd</td>
                  <td class="d-flex align-items-center">
                    <img 
                    src="{{ asset('images/default/user.png') }}" 
                    alt="Theresa Webb" 
                    class="rounded-circle me-3" 
                    style="width: 20px; height: 20px; object-fit: cover;">
                    <div>
                    <div>Theresa Webb</div>
                    </div>
                  </td>
                  <td>96%</td>
                </tr>
            </tbody>
        </table>
      </div>
    </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/view_leaderboard.js")}}'></script>
@endsection