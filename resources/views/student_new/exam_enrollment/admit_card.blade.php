@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Admit') . ' ' . __('adminstaticword.Card'))
@section('body')

<div class="container-fluid bg-white p-3 p-md-4">
  <!-- ===== Header Section ===== -->
  <div class="border border-dark p-3 p-md-4">
    <div class="text-center pb-2">
      <div class="row align-items-center">
        <!-- Left Logo -->
        <div class="col-3 col-md-2 text-start text-md-center mb-3 mb-md-0">
          <img title="{{ $project_title }}" 
            src="@if($client_details->logomark && file_exists(AWS_PATH.'/client_logo/'.$client_details->logomark)) 
              {{url('lms_media/client_logo/'.$client_details->logomark)}}?v={{RELEASE_VERSION}} 
            @else 
              {{url('images/logo/'.$gsetting->logo)}}?v={{RELEASE_VERSION}} 
            @endif" 
            alt="{{ $project_title }}" 
            class="img-fluid">
        </div>

        <!-- Center Text -->
        <div class="col-9 col-md-8 text-center">
          <h4 class="mb-1 text-uppercase fw-bold">{{ $client_details->name }}</h4>
          <h6 class="mb-0">(Autonomous w.e.f Academic Year: 2024 – 2025)</h6>
          <h6 class="fw-light mb-0">Run by a Society of Higher Education Department, Govt. of West Bengal</h6>
          <h6 class="fw-light mb-0">All Courses Approved by AICTE and Affiliated to MAKAUT</h6>
          <h4 class="mt-2 mb-0">ADMIT CARD</h4>
          <h6 class="mb-0">(REGULAR EVEN Semester Examinations 2024 – 2025)</h6>
          <h6 class="mb-0">(For Confidential and Individual Use Only)</h6>
        </div>

        <!-- Spacer Right -->
        <div class="d-none d-md-block col-md-2"></div>
      </div>
    </div>

    <hr class="mt-0 text-black">

    <!-- ===== Candidate Details ===== -->
    <div class="">
      <div class="row">
        <!-- Candidate Info -->
        <div class="col-12 col-md-9 mb-3 mb-md-0">
          <h5 class="ms-3">Candidate Details</h5>
          <div class="table-responsive">
            <table class="table table-borderless table-sm mb-0">
              <tr><td class="fw-bold">Srl. No.:</td><td>RCCT/S2/R/1170012079</td></tr>
              <tr><td class="fw-bold">Name of the Candidate:</td><td>{{ $schedule['full_name']}}</td></tr>
              <tr><td class="fw-bold">Roll Number:</td><td class="fw-bold">1170012079</td></tr>
              <tr><td class="fw-bold">Registration No.:</td><td>{{ $schedule['registration_no']}} OF 2024 – 2025</td></tr>
              <tr><td class="fw-bold">To be Examination for:</td><td>B.Tech – CSE</td></tr>
              <tr><td class="fw-bold">Semester:</td><td>SEM – 2</td></tr>
            </table>
          </div>
        </div>

        <!-- Photo + Signature -->
        <div class="col-12 col-md-3 text-center">
          <div class="border border-dark mb-3 d-flex justify-content-center align-items-center overflow-hidden" style="aspect-ratio: 3/4;">
            @php
              $profileImg = $schedule['user_img'] ?? null;
              $instructorName = $schedule->full_name ?? 'User';
            @endphp

            @if($profileImg && App\Helpers\ImageHelper::file_exists_check('profile_img/' . $profileImg))
              @php
                $imagePath = App\Helpers\ImageHelper::file_get_path('profile_img/' . $profileImg);
              @endphp
              <img src="{{ $imagePath }}" alt="Avatar" class="w-100 h-100 object-fit-cover">
            @else
              @php
                $shortName = strtoupper(substr($instructorName, 0, 1));
                $imagePath = default_user_profile_image($shortName, "");
              @endphp
              <div class="w-100 h-100 d-flex justify-content-center align-items-center bg-light text-dark fw-bold" style="font-size: 2rem;">
                {!! $imagePath !!}
              </div>
            @endif
          </div>

          <div class="border border-dark" style="aspect-ratio: 3/1;">
            <img src="{{ url('images/default/signature.png') }}"
              alt="Signature" class="img-fluid h-100 w-100">
          </div>
        </div>
      </div>

      <!-- ===== Signatures Section ===== -->
      <div class="row mt-5">
        <div class="col-6 text-center">
          <img src="{{ url('images/default/signature.png') }}" 
            alt="Signature" class="img-fluid mb-1" style="max-height: 50px;">
          <p class="border-top border-dark">Asst. Controller of Examinations</p>
        </div>
        <div class="col-6 text-center">
          <img src="{{ url('images/default/signature.png') }}" 
            alt="Signature" class="img-fluid mb-1" style="max-height: 50px;">
          <p class="border-top border-dark">Controller of Examinations</p>
        </div>
      </div>
    </div>

    <hr class="mt-0 text-black">

    <!-- ===== Papers Table ===== -->
    <h5>Papers to be Appeared For:</h5>
    <div class="table-responsive">
      <table class="table table-bordered border-dark mb-4">
        <thead class="text-center">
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
    </div>

    <!-- ===== Footer Note ===== -->
    <p class="small mt-5 mb-0 text-wrap">
      Invigilator Signature is mandatory during all the examinations.<br>
      For discrepancies contact the Examination Office immediately.<br>
      Please keep a copy of this Admit Card for future reference. After the Examination, Admit Cards will not be available on the Portal.
    </p>
  </div>
</div>

<div class="layout-demo-info text-end mt-3">
  <button class="btn btn-primary" id="print_button">
    {{__('adminstaticword.Print') }}
  </button>
</div>
@endsection