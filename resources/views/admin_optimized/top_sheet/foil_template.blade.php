@extends(theme_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Individual').' '.__('adminstaticword.Print'))
@section('body')

<style>
  @media print {
    #print_button, .layout-demo-info, .navbar, .footer {
      display: none !important;
    }
    body {
      margin: 0;
      padding: 0;
      -webkit-print-color-adjust: exact !important;
      color-adjust: exact !important;
    }
    @page {
      size: A4;
      margin: 10mm;
    }
    .print-container {
      page-break-inside: avoid;
      border: none !important;
    }
  }
</style>

<div class="container bg-white p-4 border border-dark print-container" style="max-width: 800px; font-family:'Times New Roman', serif;">
  <!-- ===== Header Section ===== -->
  <div class="text-center text-black mb-3">
    <div class="text-center mb-3">
      <div class="d-flex justify-content-center align-items-center mb-2">
        <h6 class="fw-bold mb-0 me-3">HALF</h6>

        <img 
          src="@if($client_details->full_logo) {{ url('lms_media/client_logo/'.$client_details->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif"
          alt="Logo"
          class="mx-3"
          style="height:80px;"
        >

        <h6 class="fw-bold mb-0 ms-3">SEMESTER</h6>
      </div>

      <div class="d-flex justify-content-md-start" style="margin-left: 222px;">
        <div class="border border-dark rounded-circle d-flex justify-content-center align-items-center me-3" style="width:50px; height:50px;">
          <strong>1</strong>
        </div>
        <div class="border border-dark rounded-circle d-flex justify-content-center align-items-center" style="width:50px; height:50px;">
          <strong>2</strong>
        </div>
      </div>
    </div>

    <h5 class="fw-bold text-uppercase mb-1">RCC Institute of Information Technology</h5>
    <p class="mb-0 small">(An Autonomous Engineering College)</p>
    <p class="mb-0 small">Courses Affiliated to MAKAUT, WB; Approved by AICTE</p>
  </div>

  <!-- ===== Officer Section ===== -->
  <p class="fw-bold text-black text-center mb-2">TO BE FILLED UP BY THE OFFICER-IN-CHARGE OF EXAMINATIONS</p>

  <table class="table table-bordered border-dark text-center text-black align-middle table-sm mb-2">
    <thead>
      <tr>
        <th>SEMESTER</th>
        <th>DEGREE</th>
        <th>COURSE</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>2ND</td>
        <td>BCA</td>
        <td>BCA</td>
      </tr>
    </tbody>
  </table>

  <table class="table table-bordered border-dark text-center text-black align-middle table-sm mb-3">
    <thead>
      <tr>
        <th>PAPER NAME</th>
        <th>PAPER CODE</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>DATA STRUCTURE THROUGH C</td>
        <td>RCC-BCA201</td>
      </tr>
    </tbody>
  </table>

  <!-- ===== Roll Number Table ===== -->
  <table class="table table-bordered border-dark text-center text-black align-middle table-sm mb-3">
    <thead>
      <tr>
        <th colspan="4" class="text-uppercase small fw-bold">
          ROLL NOS OF THE ANSWER STUDENTS WHOSE ANSWER SCRIPTS ARE ENCLOSED IN THIS PACKET
        </th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>
          11701224001<br>
          TO<br>
          11701224031
        </td>
        <td>
          11701224032<br>
          TO<br>
          11701224046
        </td>
        <td></td>
        <td>
          ABSENT ROLL<br>
          11701224013
        </td>
      </tr>
    </tbody>
  </table>

  <!-- ===== Instruction Section ===== -->
  <p class="mb-1 fw-bold">PLEASE INSERT UP TO 60 ANSWER SCRIPTS</p>

  <div class="d-flex align-items-center mb-2">
    <span class="fw-bold me-2">TOTAL NUMBER OF USED ANSWER SCRIPTS:</span>
    <div class="border border-dark text-center fw-bold d-flex justify-content-center align-items-center" style="width:100px; height:35px;">
      45
    </div>
  </div>

  <!-- ===== Certification Section ===== -->
  <p class="small mt-3 mb-4">
    This is to certify that this envelope was sealed after ascertaining that the Answer Scripts as indicated above have been placed inside this envelope.
  </p>

  <!-- ===== Signature Section ===== -->
  <div class="row mt-5">
    <div class="col-6">
      <p class="mb-1">Date:</p>
    </div>
    <div class="col-6 text-end">
      <p class="fw-bold border-top border-dark pt-2 d-inline-block">
        Signature of officer-in-charge with seal
      </p>
    </div>
  </div>
</div>

<!-- ===== Print Button ===== -->
<div class="layout-demo-info text-end mt-3">
  <button class="btn btn-primary" id="print_button">
    {{__('adminstaticword.Print') }} {{ __('adminstaticword.Foil') }}
  </button>
</div>
@endsection
