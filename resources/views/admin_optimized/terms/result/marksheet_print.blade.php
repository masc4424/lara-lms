@php
$client_details = App\ClientModel::getPerInfo();
$marksheet = $marksheets->first();
@endphp

<!-- Header Section -->
<div class="text-center mb-3">
  <h4 class="mb-1">{{ strtoupper($client_details->name) }}</h4>
  <p class="mb-0">(AN AUTONOMOUS INSTITUTE UNDER M.A.K.A.U.T)</p>
  <img title="{{ $project_title }}" 
    src="@if($client_details->logomark && file_exists(AWS_PATH.'/client_logo/'.$client_details->logomark)) 
          {{url('lms_media/client_logo/'.$client_details->logomark)}}?v={{RELEASE_VERSION}} 
        @else 
          {{url('images/logo/'.$gsetting->logo)}}?v={{RELEASE_VERSION}} 
        @endif" 
    alt="{{ $project_title }}" class="img-fluid">

  <h5 class="mt-xl-n4">GRADE CARD</h5>
</div>

@if($marksheet)
  <div class="text-center mb-2">
    <h6 class="mb-1">For the <b>{{ $marksheet->program_name ?? 'N/A' }} {{ $marksheet->semester_name ?? 'N/A' }} {{ $marksheet->term_name ?? 'N/A' }} </b> of </h6>
    <Registration class="mb-1">Name: <b>{{ strtoupper($marksheet->student_name ?? 'N/A') }}</b> Roll No: <b>{{ $marksheet->roll_no ?? 'N/A' }}</b> Registration No: <b>{{ $marksheet->roll_no ?? 'N/A' }}</b> </h6>
  </div>

  <div class="mb-5">
    <table class="table table-bordered">
      <thead class="text-center">
        <tr>
          <th style="padding: 6px 8px; width: 15%;">COURSE CODE</th>
          <th style="padding: 6px 8px; width: 50%;">COURSE NAME</th>
          <th style="padding: 6px 8px; width: 10%;">GRADE</th>
          <th style="padding: 6px 8px; width: 10%;">POINTS</th>
        </tr>
      </thead>
      <tbody>
        @foreach($marksheets as $course)
          <tr>
            <td style="padding: 4px 8px;">{{ $course->course_code }}</td>
            <td style="padding: 4px 8px;">{{ strtoupper($course->course_name) }}</td>
            <td class="text-center" style="padding: 4px 8px;">{{ $course->grade}}</td>
            <td class="text-center" style="padding: 4px 8px;">{{ $course->get_score}}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endif

<!-- Footer Section -->
<div class="d-flex justify-content-between align-items-end mt-5">
  <div>
    <p class="mb-0"><b>Date:</b> {{ date('d-m-Y') }}</p>
  </div>
  <div class="text-center">
    <div style="border-top: 1px solid #000; width: 181px; margin-bottom: 2px;"></div>
    <p class="mb-0"><b>Controller of Examination</b></p>
  </div>
</div>
