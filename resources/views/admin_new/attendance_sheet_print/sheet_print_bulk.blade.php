@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Admit') . ' ' . __('adminstaticword.Card'))

@section('body')

<style>
  .attendance-wrapper {
    min-height: 90vh;
    display: flex;
    flex-direction: column;
  }
  .attendance-content {
    flex: 1;
  }  
  @media print {
    .attendance-wrapper {
      page-break-after: always !important;
      break-after: page !important;
    }

    .attendance-wrapper:last-of-type {
      page-break-after: avoid !important;
    }

    .container-fluid, .attendance-wrapper {
      margin: 0 !important;
      padding: 0 !important;
    }
  }
</style>

<div class="row">
  <div class="col-12 mb-2" style="margin-left: -664px;">
    <a href="{{ route('attendance_sheet_print.index') }}" class="text-black">
      <i class="ti ti-arrow-left me-1 text-muted"></i>
    </a>
  </div>
</div>

@foreach($merged_data as $data)
  @php
    $header = $data['header'];
    $chunks = $data['students'];
  @endphp

  @foreach($chunks as $chunk)
    <div class="bg-white p-3 p-md-4 mb-2 attendance-wrapper">
      <div class="text-center pb-2">
        <div class="row align-items-center">
          <div class="col-3 col-md-2 text-start text-md-center mb-3 mb-md-0">
            <img title="{{ $project_title }}"
              src="@if($client_details->logomark && file_exists(AWS_PATH.'/client_logo/'.$client_details->logomark)) 
                      {{url('lms_media/client_logo/'.$client_details->logomark)}}?v={{RELEASE_VERSION}}
                  @else
                      {{url('images/logo/'.$gsetting->logo)}}?v={{RELEASE_VERSION}}
                  @endif"
              class="img-fluid">
          </div>

          <div class="col-9 col-md-8 text-center">
            <h5 class="mb-1 text-uppercase fw-bold px-1 py-0">{{ $client_details->name ?? 'N/A' }}</h5>
            <h6 class="mb-0 fw-bold px-1 py-0">(An Autonomous Engineering College)</h6>
            <h6 class="fw-bold px-1 py-0 mb-0">Course Affiliated to MAKAUT, WB, Approved By AICTE</h6>
            <h6 class="fw-bold px-1 py-0 mb-0">Theory Exam Attendance Sheet of Even Semester Examination 2024-25</h6>
          </div>
        </div>
      </div>

      <table class="table table-borderless mt-2 mb-2" style="font-size: 14px;">
        <tbody>
          <tr>
            <td class="fw-bold px-1 py-0" style="width: 90px;">Serial No.</td>
            <td class="fw-bold px-1 py-0" style="width: 180px;">: {{ $header['serial_from'] }} to {{ $header['serial_to'] }}</td>
            <td class="fw-bold px-1 py-0" style="width: 80px;">Room No.</td>
            <td class="fw-bold px-1 py-0" style="width: 100px;">: {{ $header['room_no'] }}</td>
          </tr>

          <tr>
            <td class="fw-bold px-1 py-0">Course Name</td>
            <td class="fw-bold px-1 py-0" colspan="3">: {{ $header['course_name'] }}</td>
          </tr>

          <tr>
            <td class="fw-bold px-1 py-0">Semester</td>
            <td class="fw-bold px-1 py-0" colspan="3">: {{ $header['semester'] }}</td>
          </tr>

          <tr>
            <td class="fw-bold px-1 py-0">Paper Name</td>
            <td class="fw-bold px-1 py-0">: {{ $header['paper_name'] }}</td>
            <td class="fw-bold px-1 py-0">Paper Code</td>
            <td class="fw-bold px-1 py-0">: {{ $header['paper_code'] }}</td>
          </tr>

          <tr>
            <td class="fw-bold px-1 py-0">Date of Exam</td>
            <td class="fw-bold px-1 py-0">: {{ $header['date_of_exam'] }}</td>
            <td class="fw-bold px-1 py-0">Half</td>
            <td class="fw-bold px-1 py-0">: {{ $header['half'] }}</td>
          </tr>
        </tbody>
      </table>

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
            @php $sl = 1; @endphp
            @foreach($chunk as $student)
              <tr>
                <td>{{ $sl++ }}</td>
                <td>{{ $student['registration_no'] }}</td>
                <td>{{ $student['student_name'] }}</td>
                <td></td>
                <td></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="row">
        <div class="col-3">
          <div class="d-flex align-items-center">
            <strong class="me-2">Present:</strong>
            <div class="border border-dark border-2" style="width: 80px; height: 40px;"></div>
          </div>
        </div>

        <div class="col-3">
          <div class="d-flex align-items-center">
            <strong class="me-2">Absent:</strong>
            <div class="border border-dark border-2" style="width: 80px; height: 40px;"></div>
          </div>
        </div>
      </div>

      <div class="row d-flex justify-content-between mt-5">
        <div class="col-6">
          <p class="mb-0"><strong>Full Signature of Invigilators</strong></p>
        </div>
        <div class="col-6 text-end">
          <p class="mb-0"><strong>Full Signature of OIC</strong></p>
        </div>
      </div>
    </div>

    @if(!$loop->last)
      <div class="page-break"></div>
    @endif
  @endforeach
@endforeach

<div class="layout-demo-info">
  <button class="btn btn-primary waves-effect waves-light float-right" id="print_button">
    {{__('adminstaticword.Print')}}
  </button>
</div>
@endsection