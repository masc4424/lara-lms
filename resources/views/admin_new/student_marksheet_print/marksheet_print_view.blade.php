@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <span class="text-black">{{ __("adminstaticword.Post") }} {{ __("adminstaticword.Examination") }}</span>
</li>
<li class="breadcrumb-item">
  <span class="text-black">{{ __("adminstaticword.Print") }}</span>
</li>
@endsection
@section('title',$title)
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

<div class="card">
  <div class="card-body p-4">
    <!-- Header -->
    <div class="border border-2 border-dark p-2 mb-4 text-center">
      <h6 class="mb-0 fw-bold">
        1ST YEAR 1ST SEMESTER EXAMINATION OF 2024-2025
      </h6>
    </div>

    <!-- Student Information Table -->
    {{-- <table class="table table-bordered border-dark border-2 mb-0">
      <tbody>
        <tr>
          <td class="py-2 px-3 border border-2 border-dark w-75">
            <strong>Name:</strong> ADRISH MAJI
          </td>
          <td class="py-2 px-3 w-25 border-2 border-dark">
            <strong>Roll No:</strong> 1170012440/01
          </td>
        </tr>
        <tr>
          <td class="py-2 px-3 border-top border-2 border-dark" colspan="2">
            <strong>Registration No:</strong> 241176110001 OF 2024-2025
          </td>
        </tr>
        <tr>
          <td class="py-2 px-3 border-top border-2 border-dark" colspan="2">
            <strong>Program:</strong> Bachelor of Technology in Computer Science and Engineering
          </td>
        </tr>
      </tbody>
    </table> --}}

    <table class="table table-bordered border-dark border-2 mb-0">
      <tbody>
        <tr>
          <td class="py-2 px-3 border border-2 border-dark w-75">
            <strong>{{ __('adminstaticword.Name') }}:</strong> {{ $student_data->full_name ?? 'N/A' }}
          </td>
          <td class="py-2 px-3 w-25 border-2 border-dark">
            <strong>{{ __('adminstaticword.roll_no') }}:</strong> {{ $student_data->admit_card_number ?? 'N/A' }}
          </td>
        </tr>
        <tr>
          <td class="py-2 px-3 border-top border-2 border-dark" colspan="2">
            <strong>{{ __('adminstaticword.Registration') }} {{ __('adminstaticword.No') }}:</strong> {{ $student_data->registration_no ?? 'N/A' }} OF {{ $student_data->identification_number_of ?? 'N/A' }} 
          </td>
        </tr>
        <tr>
          <td class="py-2 px-3 border-top border-2 border-dark" colspan="2">
            <strong>{{ __('adminstaticword.Program') }}:</strong> {{ $student_data->program_name ?? 'N/A' }}
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Results Table -->
    {{-- <table class="table mb-0 mt-4 border border-dark border-2">
      <thead>
        <tr>
          <th class="py-2 px-3 text-center border border-bottom border-dark border-2">Subject Code</th>
          <th class="py-2 px-3 border border-dark border-2">Subjects Offered</th>
          <th class="py-2 px-3 text-center border border-dark border-2">Letter Grade</th>
          <th class="py-2 px-3 text-center border border-dark border-2">Points</th>
          <th class="py-2 px-3 text-center border border-dark border-2">Credits</th>
          <th class="py-2 px-3 text-center border-bottom border-dark border-2">Credit Points</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">RCC-BSC-CH-101</td>
          <td class="py-2 px-3 border border-top border-dark border-2">Chemistry</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">E</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">9</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">4</td>
          <td class="py-2 px-3 text-center border-top border-dark border-2">36</td>
        </tr>
        <tr>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">RCC-BSC-M-101</td>
          <td class="py-2 px-3 border border-top border-dark border-2">Mathematics - I-A</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">O</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">10</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">4</td>
          <td class="py-2 px-3 text-center border-top border-dark border-2">40</td>
        </tr>
        <tr>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">RCC-ESC-CS-101</td>
          <td class="py-2 px-3 border border-top border-dark border-2">Programming for Problem Solving</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">E</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">9</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">2</td>
          <td class="py-2 px-3 text-center border-top border-dark border-2">18</td>
        </tr>
        <tr>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">RCC-ESC-EC-101</td>
          <td class="py-2 px-3 border border-top border-dark border-2">Basic Electronics Engineering</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">O</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">10</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">2</td>
          <td class="py-2 px-3 text-center border-top border-dark border-2">20</td>
        </tr>
        <tr>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">RCC-HSMC-191</td>
          <td class="py-2 px-3 border border-top border-dark border-2">English and Technical Communication Laboratory</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">E</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">9</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">2</td>
          <td class="py-2 px-3 text-center border-top border-dark border-2">18</td>
        </tr>
        <tr>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">RCC-ESC-ME-181</td>
          <td class="py-2 px-3 border border-top border-dark border-2">Engineering Graphics & Design Laboratory</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">O</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">10</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">2</td>
          <td class="py-2 px-3 text-center border-top border-dark border-2">20</td>
        </tr>
        <tr>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">RCC-BSC-CH-191</td>
          <td class="py-2 px-3 border border-top border-dark border-2">Chemistry Laboratory</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">O</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">10</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">1</td>
          <td class="py-2 px-3 text-center border-top border-dark border-2">10</td>
        </tr>
        <tr>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">RCC-ESC-CS-191</td>
          <td class="py-2 px-3 border border-top border-dark border-2">Programming for Problem Solving Laboratory</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">O</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">10</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">2</td>
          <td class="py-2 px-3 text-center border-top border-dark border-2">20</td>
        </tr>
        <tr>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">RCC-ESC-EC-191</td>
          <td class="py-2 px-3 border border-top border-dark border-2">Basic Electronics Engineering Laboratory</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">O</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">10</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">1</td>
          <td class="py-2 px-3 text-center border-top border-dark border-2">10</td>
        </tr>
        <tr>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">RCC-AU-181</td>
          <td class="py-2 px-3 border border-top border-dark border-2">Idea and Entrepreneurship</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">O</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">0</td>
          <td class="py-2 px-3 text-center border border-top border-dark border-2">0</td>
          <td class="py-2 px-3 text-center border-top border-dark border-2">0</td>
        </tr>
        <tr>
          <td class="py-2 px-3 border-top border border-dark border-2" colspan="2"></td>
          <td class="py-2 px-3 text-center border-top border border-dark border-2"></td>
          <td class="py-2 px-3 text-center fw-bold border-top border border-dark border-2">Total</td>
          <td class="py-2 px-3 text-center fw-bold border-top border border-dark border-2">20</td>
          <td class="py-2 px-3 text-center fw-bold border-top border-dark border-2">192</td>
        </tr>
      </tbody>
    </table> --}}

    @php
      $totalCredits = 0;
      $totalCreditPoints = 0;
    @endphp

    <table class="table mb-0 mt-4 border border-dark border-2">
      <thead>
        <tr>
          <th class="py-2 px-3 text-center border border-dark border-2">{{ __('adminstaticword.Subject') }} {{ __('adminstaticword.Code') }} </th>
          <th class="py-2 px-3 text-center border border-dark border-2">{{ __('adminstaticword.Subjects') }} {{ __('adminstaticword.Offered') }}</th>
          <th class="py-2 px-3 text-center border border-dark border-2">{{ __('adminstaticword.Letter') }} {{ __('adminstaticword.Grade') }}</th>
          <th class="py-2 px-3 text-center border border-dark border-2">{{ __('adminstaticword.Points') }}</th>
          <th class="py-2 px-3 text-center border border-dark border-2">{{ __('adminstaticword.Credits') }}</th>
          <th class="py-2 px-3 text-center border border-dark border-2">{{ __('adminstaticword.Credit') }} {{ __('adminstaticword.Points') }}</th>
        </tr>
      </thead>
      <tbody>
        @foreach($subjects as $index => $subject)
          @php
            $points = $subject['points'] ?? 9;
            $credits = $subject['credits'] ?? 4;
            $creditPoints = $points * $credits;

            $totalCredits += $credits;
            $totalCreditPoints += $creditPoints;
          @endphp
          <tr>
            <td class="py-2 px-3 text-center border border-dark border-2">{{ $subject['code'] ?? '-' }}</td>
            <td class="py-2 px-3 text-center border border-dark border-2">{{ $subject['name'] ?? '-' }}</td>
            <td class="py-2 px-3 text-center border border-dark border-2">{{ $subject['grade'] ?? 'O' }}</td>
            <td class="py-2 px-3 text-center border border-dark border-2">{{ $points }}</td>
            <td class="py-2 px-3 text-center border border-dark border-2">{{ $credits }}</td>
            <td class="py-2 px-3 text-center border border-dark border-2">{{ $creditPoints }}</td>
          </tr>
        @endforeach
        <tr>
          <td class="py-2 px-3 border-top border border-dark border-2" colspan="2"></td>
          <td class="py-2 px-3 text-center border-top border border-dark border-2"></td>
          <td class="py-2 px-3 text-center fw-bold border-top border border-dark border-2">Total</td>
          <td class="py-2 px-3 text-center fw-bold border-top border border-dark border-2">{{ $totalCredits }}</td>
          <td class="py-2 px-3 text-center fw-bold border-top border-dark border-2">{{ $totalCreditPoints }}</td>
        </tr>
      </tbody>
    </table>

    <!-- SGPA Section -->
    <table class="table table-bordered border-dark border-2 mb-4" style="margin-top:100px">
      <tbody>
        <tr>
          <td class="py-2 px-3 border-top border-2 border-dark">
            <strong>SGPA: 9.60</strong>
          </td>
        </tr>
        <tr>
          <td class="py-2 px-3 border-top border-2 border-dark">
            <strong>Result:</strong> P
          </td>
        </tr>
        <tr>
          <td class="py-2 px-3 border-top border-2 border-dark">
            <strong>Publication Date:</strong> 3/17/2025
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Footer Section -->
    <div class="position-relative d-flex justify-content-between align-items-center" style="margin-top: 35px">
      <!-- Date on the left -->
      <div class="text-start" style="padding-left: 170px; position: absolute; left: 0;">
        14/10/2025
      </div>

      <!-- QR in the center -->
      <div class="text-center mx-auto">
        <div class="d-inline-block">
          {{-- <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode('Student: ADRISH MAJI, Roll: 1170012440/01, Registration: 241176110001, SGPA: 9.60') }}" alt="QR Code"> --}}
          <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($qrData) }}" alt="QR Code">
        </div>
      </div>

      <!-- Signature on the right -->
      <div class="text-end" style="padding-right: 110px; position: absolute; right: 0; top: -30px;">
        <img src="https://img.freepik.com/premium-vector/abstract-fake-signature-documents-contracts-isolated-white-background_608189-1150.jpg" 
            alt="Signature" 
            style="width: 150px; height: auto;">
      </div>
    </div>
  </div>
</div>
@endsection