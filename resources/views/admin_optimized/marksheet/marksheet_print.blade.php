@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Student').' '.__('adminstaticword.Marksheet').' '.__('adminstaticword.Print'))
@section('body')

@php
$client_info = App\ClientModel::getPerInfo();
@endphp
<div class="container">
  <div class="text-center mb-4">
    <img src="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" class="w-px-100" alt="Bulb in hand" data-app-light-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" data-app-dark-img="@if($client_info->full_logo) {{ url('lms_media/client_logo/'.$client_info->full_logo) }} @else {{ url('images/logo/'.$gsetting->full_logo) }} @endif" style="border-radius: 38%;">
    <h2>ADAMAS UNIVERSITY</h2>
    <p>ADAMAS KNOWLEDGE CITY, BARASAT - BARRACKPORE ROAD<br>BARASAT, KOLKATA - 700126</p>
    <h4 class="text-decoration-underline">PROVISIONAL GRADE CARD</h4>
  </div>
  <table class="table table-bordered">
    <tbody>
      <tr>
        <td colspan="2"><b>Programme:</b> B.Sc (H) in Biotechnology</td>
        <td><b>Semester:</b> IV</td>
      </tr>
      <tr>
        <td colspan="2"><b>Name:</b> Ranadip Ghosh</td>
        <td><b>Enrollment ID:</b> AU/2021/0006685</td>
      </tr>
      <tr>
        <td><b>Exam Held In:</b> June 2023</td>
        <td><b>Session:</b> 2022-23</td>
        <td><b>Roll No:</b> UG/08/BBSIOT/2021/025</td>
      </tr>
    </tbody>
  </table>
  <table class="table table-bordered text-center fw-bold">
    <thead>
      <tr>
        <th class="fw-bold">Course Code</th>
        <th class="fw-bold">Credits</th>
        <th class="fw-bold">Course Name</th>
        <th class="fw-bold">Grade</th>
      </tr>
    </thead>
    <tbody>
      <tr><td>CSE11643</td><td>4</td><td>Elective Computer Science II</td><td>B+</td></tr>
      <tr><td>CSE12644</td><td>2</td><td>Elective Computer Science Lab II</td><td>B+</td></tr>
      <tr><td>PSG11021</td><td>2</td><td>Human Values and Professional Ethics</td><td>A+</td></tr>
      <tr><td>BIT11020</td><td>4</td><td>Molecular Biology</td><td>A</td></tr>
      <tr><td>BIT11021</td><td>4</td><td>Immunology</td><td>A</td></tr>
      <tr><td>BIT11022</td><td>4</td><td>Chemistry 2: Organic Chemistry</td><td>B+</td></tr>
      <tr><td>BIT12023</td><td>2</td><td>Molecular Biology Lab</td><td>A</td></tr>
      <tr><td>BIT12024</td><td>2</td><td>Immunology Lab</td><td>A+</td></tr>
      <tr><td>BIT12025</td><td>2</td><td>Chemistry 2: Organic Chemistry Lab</td><td>A+</td></tr>
      <tr><td>BIT13026</td><td>4</td><td>Enzymology</td><td>A</td></tr>
    </tbody>
  </table>
  
  <table class="table table-bordered text-center fw-bold">
    <thead>
      <tr>
        <th class="fw-bold">TOTAL CREDITS</th>
        <th class="fw-bold">SGP</th>
        <th class="fw-bold">SGPA</th>
        <th class="fw-bold">CGPA</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>30</td>
        <td>236</td>
        <td>7.87</td>
        <td>-</td>
      </tr>
      <tr>
        <td>DATE: 19/07/2023</td>
        <td >CHECKED BY</td>
        <td colspan="2">CONTROLLER OF EXAMINATION</td>
      </tr>
    </tbody>
  </table>

  <div class="mt-2">
    <p class="text-black">Disclaimer: This is an electronically generated information which doesn't have any legal validity.</p>
  </div>
</div>
@endsection