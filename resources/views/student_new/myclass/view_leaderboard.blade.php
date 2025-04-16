@extends(view_student.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')
@php
use Carbon\Carbon;
@endphp

@php
function getOrdinalSuffix($number) {
    $ends = ['th','st','nd','rd','th','th','th','th','th','th'];
    if ((($number % 100) >= 11) && (($number % 100) <= 13))
        return 'th';
    else
        return $ends[$number % 10];
}
@endphp


<div class="row invoice-preview mt-3 mb-0">
    <div class="d-flex justify-content-between">
      <h4>
        <a href="{{ route('student.routine.completed_lesson_plan', $routine_id) }}"><i class="ti ti-arrow-left text-black"></i></a>  
        Leaderboard 
      </h4>
    </div>
    <div class="d-flex justify-content-between mt-xl-n3">
      <h6 class="mx-4">{{ $course_title }}</h6>
    </div>
    @if(!empty($lesson_details['your_rank']))
      <div class="card mt-3 p-2">
        <table class="w-100">
          <tbody>
            <tr class="align-items-center">
              <td class="w-px-75">
                {{ $lesson_details['your_rank']['rank'] }}{{ getOrdinalSuffix($lesson_details['your_rank']['rank']) }}
              </td>
              <td class="d-flex align-items-center">
                <img 
                  src="{{ asset('images/default/user.png') }}" 
                  alt="You" 
                  class="rounded-circle me-2" 
                  style="width: 24px; height: 24px; object-fit: cover;">
                <span>{{ $lesson_details['your_rank']['student_name'] }}</span>
              </td>
              <td class="text-end">{{ number_format($lesson_details['your_rank']['score'], 2) }}%</td>
            </tr>
          </tbody>
        </table>
      </div>
    @endif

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
            @foreach($lesson_details['leaderboard'] as $student)
            <tr>
              <td>{{ $student['rank'] }}{{ getOrdinalSuffix($student['rank']) }}</td>
              <td class="d-flex align-items-center">
                <img 
                  src="{{ asset('images/default/user.png') }}" 
                  alt="{{ $student['student_name'] }}" 
                  class="rounded-circle me-3" 
                  style="width: 20px; height: 20px; object-fit: cover;">
                <div>
                  <div>{{ $student['student_name'] }}</div>
                </div>
              </td>
              <td>{{ number_format($student['score'], 2) }}%</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/view_leaderboard.js")}}'></script>
@endsection