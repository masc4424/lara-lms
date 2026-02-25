@extends(theme_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Individual').' '.__('adminstaticword.Print'))
@section('body')

<style>
  @media print {
    .header-section {
      position: relative;
      margin-bottom: 20px;
    }

    .circle-numbers {
      position: absolute;
      left: 10%;
      top: 100%;
      transform: translate(-50%, -50%);
      display: flex;
      gap: 15px;
      margin-left: 90px;
      margin-top: -10px;
    }

    .print-button-container {
      display: none !important;
    }

    body {
      margin: 0;
      padding: 0;
      -webkit-print-color-adjust: exact !important;
      color-adjust: exact !important;
    }
  }

  @media screen {
    .header-section {
      position: relative;
      margin-bottom: 20px;
    }

    .circle-numbers {
      position: absolute;
      left: 27%;
      top: 100%;
      transform: translate(-50%, -50%);
      display: flex;
      gap: 15px;
      margin-left: 90px;
      margin-top: -10px;
    }
  }

  .circle-box {
    width: 50px;
    height: 50px;
    border: 2px solid #000;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: white;
  }

  /* === Responsiveness without layout change === */
  @media (max-width: 767.98px) {
    .container {
      padding: 1rem !important;
    }

    .table {
      font-size: 0.85rem;
    }

    .header-section img {
      max-width: 100%;
      height: auto;
    }

    .header-section h3 {
      font-size: 1.2rem;
    }

    .circle-numbers {
      position: static !important;
      justify-content: center !important;
      margin-top: 10px !important;
    }

    .table-responsive {
      overflow-x: auto;
    }

    .print-button-container {
      text-align: center;
    }
  }
</style>

<div class="container bg-white p-4 print-container">
  <!-- ===== Header Section ===== -->
  <div class="text-center text-black">
    <div class="text-center mb-3 header-section">
      <div class="d-flex flex-column flex-md-row justify-content-center align-items-center mb-2">
        <h3 class="fw-bold mb-0 me-md-3">HALF</h3>
        <img
          title="{{ $project_title }}"
          src="@if($client_details->logomark && file_exists(AWS_PATH.'/client_logo/'.$client_details->logomark))
                {{ url('lms_media/client_logo/'.$client_details->logomark) }}?v={{ RELEASE_VERSION }}
              @else
                {{ url('images/logo/'.$gsetting->logo) }}?v={{ RELEASE_VERSION }}
              @endif"
          alt="{{ $project_title }}"
          style="max-height: 120px;">
        <h3 class="fw-bold mb-0 ms-md-3">SEMESTER</h3>
      </div>

      <div class="circle-numbers">
        <div class="circle-box"><strong>1</strong></div>
        <div class="circle-box"><strong>2</strong></div>
      </div>
    </div>

    <h3 class="text-uppercase mt-2 mb-1">RCC Institute of Information Technology</h3>
    <h5 class="mb-0">(An Autonomous Engineering College)</h5>
    <h5 class="mb-0">Courses Affiliated to MAKAUT, WB; Approved by AICTE</h5>
  </div>

  <!-- ===== Officer Section ===== -->
  <h5 class="text-black text-center mt-5 mb-2">
    TO BE FILLED UP BY THE OFFICER-IN-CHARGE OF EXAMINATIONS
  </h5>

  <div class="table-responsive">
    <table class="table table-bordered border-dark text-center text-black align-middle table-sm mb-4">
      <thead>
        <tr>
          <th>{{__('adminstaticword.semester')}}</th>
          <th>{{__('adminstaticword.Degree')}}</th>
          <th>{{__('adminstaticword.Course')}}</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>{{ $student['semester_name'] }}</td>
          <td>{{ $student['program_name'] }}</td>
          <td>{{ $student['program_name'] }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered border-dark text-center text-black align-middle table-sm mb-4">
      <thead>
        <tr>
          <th>{{__('adminstaticword.Paper')}} {{__('adminstaticword.Name')}}</th>
          <th>{{__('adminstaticword.Paper')}} {{__('adminstaticword.Code')}}</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>{{ $student['course_name'] }}</td>
          <td>{{ $student['course_code'] }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- ===== Roll Number Table ===== -->
  <div class="table-responsive">
    <table class="table table-bordered border-dark text-center text-black align-middle table-sm mb-3">
      <thead>
        <tr>
          <th colspan="4" class="text-uppercase fs-5 fw-bold">
            ROLL NOS OF THE ANSWER STUDENTS WHOSE ANSWER SCRIPTS ARE ENCLOSED IN THIS PACKET
          </th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="height: 300px; width: 200px;">
            11701224001<br>TO<br>11701224031
          </td>
          <td style="height: 300px; width: 200px;">
            11701224032<br>TO<br>11701224046
          </td>
          <td style="height: 300px; width: 200px;"></td>
          <td style="height: 300px; width: 200px;">
            ABSENT ROLL<br>11701224013
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- ===== Instruction Section ===== -->
  <h6 class="mb-1">PLEASE INSERT UP TO 60 ANSWER SCRIPTS</h6>

  <div class="d-flex flex-wrap align-items-center mb-2">
    <h6 class="me-2">TOTAL NUMBER OF USED ANSWER SCRIPTS:</h6>
    <div class="border border-dark text-center fw-bold d-flex justify-content-center align-items-center ms-2" style="width:100px; height:35px;">45</div>
  </div>

  <!-- ===== Certification Section ===== -->
  <h6 class="mt-3 mb-4">
    This is to certify that this envelope was sealed after ascertaining that the Answer Scripts as indicated above have been placed inside this envelope.
  </h6>

  <!-- ===== Signature Section ===== -->
  <div class="row mt-5">
    <div class="col-6">
      <h6 class="mb-1">Date:</h6>
    </div>
    <div class="col-6 text-end">
      <h6 class="pt-2 d-inline-block">
        Signature of officer-in-charge with seal
      </h6>
    </div>
  </div>
</div>
@endsection