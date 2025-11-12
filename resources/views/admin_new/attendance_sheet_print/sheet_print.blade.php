@extends(view_admin.'/layouts.master')

@section('breadcrumbs')
@endsection
@section('title',$title)
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{ Session::get('success') }}</h5>
    @if(Session::has('success_details'))
      <p class="mb-0 text-black-50">{{ Session::get('success_details') }}</p>
      @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

<div class="card">
  <div class="card-body">
    <!-- Attendance Sheet -->
    <div class="attendance-sheet container bg-white p-4 pt-0">
      
      <!-- Header Section -->
      <div class="row mb-4 align-items-center">
        <div class="col-2 text-center">
          <div class="d-inline-block p-1">
            <img title="{{ $project_title }}" src="@if($client_info->logomark && file_exists(AWS_PATH.'/client_logo/'.$client_info->logomark)) {{url('lms_media/client_logo/'.$client_info->logomark)}}?v={{RELEASE_VERSION}} @else {{url('images/logo/'.$gsetting->logo)}}?v={{RELEASE_VERSION}} @endif" alt="{{ $project_title }}"/>
          </div>
        </div>
        <div class="col-10 text-center">
          <h4 class="fw-bold mb-1">RCC INSTITUTE OF INFORMATION TECHNOLOGY</h4>
          <h5 class="m-0">(An Autonomous Engineering Collage)</h5>
          <h5 class="mb-0 fw-bold">Course Affiliated to MAKAUT, WB, Approved By AICTE</h5>
          <h5 class="mb-0">Theory Exam Attendance Sheet of Even Semester Examination 2024-25</h5>
        </div>
      </div>

      <!-- Info Grid -->
      <table class="table table-borderless mb-3">
        <tbody>
          <tr>
            <td class="col-3 px-2 py-0"><strong>Serial No.</strong></td>
            <td class="col-3 px-2 py-0">: 1 &nbsp;&nbsp;&nbsp;&nbsp;To&nbsp;&nbsp;&nbsp;&nbsp; {{ $total_students }}</td>
            <td class="col-1 px-2 py-0"><strong>Room No.</strong></td>
            <td class="col-2 px-2 py-0"><strong>: {{$venue_name}}</strong></td>
          </tr>
          <tr>
            <td class="col-3 px-2 py-0"><strong>Course Name</strong></td>
            <td class="col-9 px-2 py-0" colspan="5">: B.TECH (CSE)</td>
          </tr>
          <tr>
            <td class="col-3 px-2 py-0"><strong>Semester</strong></td>
            <td class="col-9 px-2 py-0" colspan="5">: {{$semester_name}}</td>
          </tr>
          <tr>
            <td class="col-3 px-2 py-0"><strong>Paper Name</strong></td>
            <td class="col-3 px-2 py-0">: {{$course_name}}</td>
            <td class="col-3 px-2 py-0"><strong>Paper Code</strong></td>
            <td class="col-3 px-2 py-0" colspan="3"><strong>: {{$course_code}}</strong></td>
          </tr>
          <tr>
            <td class="col-3 px-2 py-0"><strong>Date of Exam</strong></td>
            <td class="col-3 px-2 py-0"><strong>: {{$formatted_exam_date}}</strong></td>
            <td class="col-3 px-2 py-0"><strong>Half</strong></td>
            <td class="col-3 px-2 py-0" colspan="3"><strong>: 1ST</strong></td>
          </tr>
        </tbody>
      </table>

      <!-- Attendance Table -->
      <div class="table-responsive">
        <table class="table table-bordered border-dark mb-4 table-sm text-center">
          <thead>
            <tr>
              <th>Sl. No.</th>
              <th>Roll No.</th>
              <th>Candidate Name</th>
              <th>Answer Script No.</th>
              <th>Signature with Date</th>
            </tr>
          </thead>
          <tbody>
            @foreach($schedule_array as $key=>$schedule)
            <tr>
              <td>{{$key+1}}</td>
              <td>{{ $schedule->registration_no }}</td>
              <td>{{ $schedule->full_name }}</td>
              <td></td>
              <td></td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Footer Section -->
      <div class="row mt-5" style="margin-bottom: 100px;">
        <div class="col-3">
          <div class="d-flex align-items-center">
            <span class="me-3"><strong>Present:</strong></span>
            <div class="border border-dark border-2" style="width: 80px; height: 40px;"></div>
          </div>
        </div>
        <div class="col-3">
          <div class="d-flex align-items-center">
            <span class="me-3"><strong>Absent:</strong></span>
            <div class="border border-dark border-2" style="width: 80px; height: 40px;"></div>
          </div>
        </div>
      </div>

      <div class="row mt-5 position-relative">
        <div class="col-6">
          <p class="mb-0"><strong>Full Signature of Invigilators</strong></p>
        </div>
        <div class="col-6">
          <p class="mb-0" style="position: absolute; left: 47%;"><strong>Full Signature of OIC</strong></p>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection

@section('scripts')
@endsection
