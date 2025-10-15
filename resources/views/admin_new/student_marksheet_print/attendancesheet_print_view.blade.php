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
    <div class="attendance-sheet container bg-white p-4">
      
      <!-- Header Section -->
      <div class="row mb-4 align-items-center">
        <div class="col-2 text-center">
          <div class="border border-2 d-inline-block p-1">
            <img title="{{ $project_title }}" src="@if($client_info->logomark && file_exists(AWS_PATH.'/client_logo/'.$client_info->logomark)) {{url('lms_media/client_logo/'.$client_info->logomark)}}?v={{RELEASE_VERSION}} @else {{url('images/logo/'.$gsetting->logo)}}?v={{RELEASE_VERSION}} @endif" alt="{{ $project_title }}"/>
          </div>
        </div>
        <div class="col-10 text-center">
          <h4 class="fw-bold mb-1">RCC INSTITUTE OF INFORMATION TECHNOLOGY</h4>
          <p class="mb-0 small">Canal South Road, Kolkata - 700015 <strong>(Estd. - 1999)</strong></p>
          <p class="mb-0 small fw-bold">Course Affiliated to MAKAUT, WB, Approved By AICTE</p>
          <p class="mb-0 small">Theory Exam Attendance Sheet of Even Semester Examination 2024-25</p>
        </div>
      </div>

      <!-- Info Grid -->
      <table class="table table-borderless mb-3">
        <tbody>
          <tr>
            <td class="col-3 p-2"><strong>Serial No.</strong></td>
            <td class="col-3 p-2">: 1 To 17</td>
            <td class="col-1 p-2"><strong>Room No.</strong></td>
            <td class="col-2 p-2"><strong>: N006</strong></td>
          </tr>
          <tr>
            <td class="col-3 p-2"><strong>Course Name</strong></td>
            <td class="col-9 p-2" colspan="5">: B.TECH (CSE)</td>
          </tr>
          <tr>
            <td class="col-3 p-2"><strong>Semester</strong></td>
            <td class="col-9 p-2" colspan="5">: (M-3)</td>
          </tr>
          <tr>
            <td class="col-3 p-2"><strong>Paper Name</strong></td>
            <td class="col-3 p-2">: Physics</td>
            <td class="col-3 p-2"><strong>Paper Code</strong></td>
            <td class="col-3 p-2" colspan="3"><strong>: RCC-BSC-PH-201</strong></td>
          </tr>
          <tr>
            <td class="col-3 p-2"><strong>Date of Exam</strong></td>
            <td class="col-3 p-2"><strong>: 03.06.2025</strong></td>
            <td class="col-3 p-2"><strong>Half</strong></td>
            <td class="col-3 p-2" colspan="3"><strong>: 1ST</strong></td>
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
            <tr>
              <td>1.</td>
              <td>1170012001</td>
              <td>ADRSH MAJI</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>2.</td>
              <td>1170012003</td>
              <td>ADINYA MALLICK</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>3.</td>
              <td>1170012003</td>
              <td>AISNIC MONDAL</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>4.</td>
              <td>1170012004</td>
              <td>AKASH BANERJEE</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>5.</td>
              <td>1170012005</td>
              <td>ALIPYA GHOSH</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>6.</td>
              <td>1170012006</td>
              <td>AMIT MONDAL</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>7.</td>
              <td>1170012007</td>
              <td>ANKAN KARAN</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>8.</td>
              <td>1170012008</td>
              <td>ANKITA BHAKTA</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>9.</td>
              <td>1170012009</td>
              <td>ANKUR BASAK</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>10.</td>
              <td>1170012010</td>
              <td>ANUPAM MONDAL</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>11.</td>
              <td>1170012011</td>
              <td>ANSHKA RAY CHAUDHURI</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>12.</td>
              <td>1170012012</td>
              <td>APARAJITA MAZUMDAR</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>13.</td>
              <td>1170012013</td>
              <td>ARPAN SARKAR</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>14.</td>
              <td>1170012014</td>
              <td>ARPITA DAS</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>15.</td>
              <td>1170012015</td>
              <td>ARUNITA GANGULY</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>16.</td>
              <td>1170012016</td>
              <td>ASMITA DAS</td>
              <td></td>
              <td></td>
            </tr>
            <tr>
              <td>17.</td>
              <td>1170012017</td>
              <td>AYANIKA CHATTERJEE</td>
              <td></td>
              <td></td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Footer Section -->
      <div class="row mt-5 mb-5">
        <div class="col-6">
          <div class="d-flex align-items-center">
            <span class="me-2"><strong>Present:</strong></span>
            <div class="border border-dark border-2 p-3"></div>
          </div>
        </div>
        <div class="col-6">
          <div class="d-flex align-items-center justify-content-end">
            <span class="me-2"><strong>Absent:</strong></span>
            <div class="border border-dark border-2 p-3"></div>
          </div>
        </div>
      </div>

      <div class="row mt-5">
        <div class="col-6">
          <p class="mb-0"><strong>Full Signature of Invigilators</strong></p>
        </div>
        <div class="col-6 text-end">
          <p class="mb-0"><strong>Full Signature of OIC</strong></p>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection

@section('scripts')
@endsection
