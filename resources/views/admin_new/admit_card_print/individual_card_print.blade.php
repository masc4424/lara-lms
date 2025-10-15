@extends(view_admin.'/layouts.master_admit_card')
@section('title', 'Admit Card')
@section('body')
<div class="container-fluid bg-white p-4" style="max-width: 800px; border:1px solid #000; font-family:'Times New Roman', serif;">

  <!-- ===== Header Section ===== -->
  <div class="text-center border-bottom border-2 pb-2 mb-3">
    <div class="d-flex justify-content-between align-items-center">
      <div style="width:90px;">
        <img src="@if($client_details->full_logo) {{ url('lms_media/client_logo/'.$client_details->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif">
      </div>
      <div class="flex-grow-1">
        <h5 class="fw-bold mb-1 text-uppercase">RCC Institute of Information Technology</h5>
        <p class="fw-bold mb-0 small">(Autonomous w.e.f Academic Year: 2024 – 2025)</p>
        <p class="mb-0 small">Run by a Society of Higher Education Department, Govt. of West Bengal</p>
        <p class="mb-0 small">All Courses Approved by AICTE and Affiliated to MAKAUT</p>
        <h6 class="fw-bold mt-2 mb-1">ADMIT CARD</h6>
        <h6 class="fw-bold mb-0 small">(REGULAR EVEN Semester Examinations 2024 – 2025)</h6>
        <h6 class="fw-bold mb-0 small fw-bold">(For Confidential and Individual Use Only)</h6>
      </div>
      <div style="width:90px;"></div>
    </div>
  </div>

  <!-- ===== Candidate Details ===== -->
  <div class="p-3 mb-3">
    <div class="row">
      <div class="col-9">
        <h5 class="fw-bold">Candidate Details</h5>
        <table class="table table-borderless table-sm mb-0">
          <tr>
            <td class="fw-bold">Srl. No.:</td>
            <td> RCCT/S2/R/1170012079</td>
          </tr>
          <tr>
            <td class="fw-bold">Name of the Candidate:</td>
            <td> SOHOM ROY</td>
          </tr>
          <tr>
            <td class="fw-bold">Roll Number:</td>
            <td> 1170012079</td>
          </tr>
          <tr>
            <td class="fw-bold">Registration No.:</td>
            <td> 241170112079 OF 2024 – 2025</td>
          </tr>
          <tr>
            <td class="fw-bold">To be Examination for:</td>
            <td> B.Tech – CSE</td>
          </tr>
          <tr>
            <td class="fw-bold">Semester:</td>
            <td> SEM – 2</td>
          </tr>
        </table>
      </div>
      <div class="col-3 text-center">
        <div class="border" style="height:120px; width:100px; margin:auto;">
          <img src="{{ url('images/student_photo_placeholder.png') }}" alt="Candidate Photo" class="img-fluid h-100 w-100">
        </div>
        <p class="small mt-1 mb-0">(Signature of Candidate)</p>
      </div>
    </div>
  </div>

  <!-- ===== Signatures Section ===== -->
  <div class="row mt-5">
    <div class="col-6 text-center">
      <p class="border-top border-dark fw-bold pt-3">Asst. Controller of Examinations</p>
    </div>
    <div class="col-6 text-center">
      <p class="border-top border-dark fw-bold pt-3">Controller of Examinations</p>
    </div>
  </div>

  <hr>

  <!-- ===== Papers Table ===== -->
  <h5 class="fw-bold">Papers to be Appeared For:</h5>
  <table class="table table-bordered align-middle mb-4">
    <thead>
      <tr>
        <th>Sl.No</th>
        <th>Paper Code</th>
        <th>Paper Name</th>
        <th>Signature of Invigilator</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>1</td><td>RCC-BSC-EE-201</td><td>Basic Electrical Engineering</td><td></td></tr>
      <tr><td>2</td><td>RCC-BSC-PH-201</td><td>Physics</td><td></td></tr>
      <tr><td>3</td><td>RCC-HSMC-201</td><td>UHV – II Understanding Harmony</td><td></td></tr>
      <tr><td>4</td><td>RCC-BSM-MA-201</td><td>Mathematics – II A</td><td></td></tr>
      <tr><td>5</td><td>RCC-BSC-PH-291</td><td>Physics Laboratory</td><td></td></tr>
      <tr><td>6</td><td>RCC-BSC-EE-291</td><td>Basic Electrical Engineering Laboratory</td><td></td></tr>
      <tr><td>7</td><td>RCC-ESC-ME-292</td><td>Workshop / Manufacturing Practices</td><td></td></tr>
      <tr><td>8</td><td>RCC-AU-282</td><td>NSS & Yoga</td><td></td></tr>
    </tbody>
  </table>

  

  <!-- ===== Footer Note ===== -->
  <p class="small mt-5 mb-0">
    Invigilator Signature is mandatory during all the examinations.<br>
    For discrepancies contact the Examination Office immediately.<br>
    Please keep a copy of this Admit Card for future reference. After the Examination, Admit Cards will not be available on the Portal
  </p>
</div>

<div class="layout-demo-info">
  <button class="btn btn-primary mt-3 waves-effect waves-light float-right" id="print_button">
    Print Admit Card
  </button>
</div>
@endsection