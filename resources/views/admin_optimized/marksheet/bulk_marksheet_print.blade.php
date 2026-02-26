@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Student').' '.__('adminstaticword.Marksheet').' '.__('adminstaticword.Print'))
@section('body')

@section('stylesheets')
<style>
.layout-demo-placeholder-new {
    width: 100% !important;
}
.table > :not(caption) > * > * {
    padding: 0.10rem 0.25rem !important;
    }
.container-p-y:not([class^=pt-]):not([class*=" pt-"]) {
    padding-top: 0.1rem !important;
}
td.text-right.user-profile-info {
    text-align: right;
}
.header-logo-section .table > :not(caption) > * > * {
    border-bottom-width: 0px !important;
}
</style>
@endsection
@php
$client_info = App\ClientModel::getPerInfo();
@endphp


@foreach($final_result as $student_id => $student_program_value)
  @php
    $student_info = $student_program_value['student_info'];
    $gradecardprint = $student_program_value['gradecardprint'];
  @endphp

  <div class="container bg-white p-3 p-md-4 mb-5">
    <div class="text-center mb-4">
      <img src="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" 
           class="w-px-100" alt="Logo">
      <h2>{{ $client_info->name }}</h2>
      <h4 class="text-decoration-underline">PROVISIONAL GRADE CARD</h4>
    </div>

    <table class="table table-bordered">
      <tbody>
        <tr>
          <td><b>Programme:</b> {{ $program->name ?? 'N/A' }}</td>
          <td><b>{{ __('adminstaticword.Semester') }}:</b> {{ $semester->name ?? 'N/A' }}</td>
        </tr>
        <tr>
          <td><b>Name:</b> {{ $student_info->user_name ?? 'N/A' }}</td>
          <td><b>Roll No:</b> {{ $student_info->roll_no ?? 'N/A' }}</td>
          {{-- <td><b>Enrollment ID:</b> {{ $marksheet->enroll_no ?? 'N/A' }}</td> --}}
        </tr>
        <tr>
          <td><b>Exam Held In:</b> {{ $student_info->exam_held_in ?? 'N/A' }}</td>
          <td><b>Session:</b> {{ $student_info->term_name ?? 'N/A' }}</td>
          {{-- <td><b>Roll No:</b> {{ $marksheet->roll_no ?? 'N/A' }}</td> --}}
        </tr>
      </tbody>
    </table>

    <table class="table table-bordered text-center fw-bold">
      <thead>
        <tr>
          <th>Course Code</th>
          <th>Credits</th>
          <th>Course Name</th>
          <th>Grade</th>
        </tr>
      </thead>
      <tbody> 
        @foreach($student_program_value['marksheets'] as $marksheet)    
          <tr>
            <td>{{ $marksheet->course_code }}</td>
            <td>{{ $marksheet->credit }}</td>
            <td>{{ $marksheet->course_name }}</td>
            <td>{{ $marksheet->grade }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
    
    <table class="table table-bordered text-center fw-bold">
      <thead>
        <tr>
          <th>TOTAL CREDITS</th>
          <th>SGP</th>
          <th>SGPA</th>
          <th>CGPA</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>{{ $gradecardprint['total_credits'] ?? 'N/A' }}</td>
          <td>{{ $gradecardprint['sgp'] ?? 'N/A' }}</td>
          <td>{{ $gradecardprint['sgpa'] ?? 'N/A' }}</td>
          <td>{{ $gradecardprint['cgpa'] ?? 'N/A' }}</td>
        </tr>
        <tr>
          <td>DATE: {{ now()->format('d/m/Y') }}</td>
          <td>CHECKED BY</td>
          <td colspan="2">CONTROLLER OF EXAMINATION</td>
        </tr>
      </tbody>
    </table>

    <div class="mt-2">
      <p class="text-black">Disclaimer: This is an electronically generated document and does not require a physical signature.</p>
    </div>

    <div style="page-break-after: always;"></div>
  </div>
@endforeach


<div class="layout-demo-info">
  <button class="btn btn-primary mt-3 waves-effect waves-light float-right" id="print_button">
    Print
  </button>
</div>
@endsection