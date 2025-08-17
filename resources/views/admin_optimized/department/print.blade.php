@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Individual').' '.__('adminstaticword.Print'))
@section('body')
<body class="p-4">

<div class="text-center mb-4">
  <h3>RCC Institute of Information Technology, Kolkata</h3>
  <p class="mb-1">(Autonomous from Academic Session: 2024 – 2025)</p>
  <p><strong>Syllabus:</strong> B. Tech. in Computer Science and Engineering (Artificial Intelligence and Machine Learning)</p>
</div>

<div class="table-responsive mb-4 w-100">
  <table class="table table-bordered">
    <tbody>
      <tr>
        <td><strong>Course Name</strong></td>
        <td>Theory</td>
        <td><strong>Course Code</strong></td>
        <td>C001</td>
      </tr>
      <tr>
        <td><strong>Semester</strong></td>
        <td>3rd</td>
        <td><strong>Program Name</strong></td>
        <td>BCA</td>
      </tr>
      <tr>
        <td><strong>L:T:P</strong></td>
        <td>0:0:4</td>
        <td><strong>Total Hours</strong></td>
        <td>2hr</td>
      </tr>
    </tbody>
  </table>
</div>

<p class="w-100 mb-5"><strong>Course Pre-requisite:</strong></p>


<p class="w-100"><strong>Course Outcome (CO):</strong></p>
<div class="table-responsive mb-4 w-100">
  <table class="table table-bordered table-striped align-middle">
    <thead class="table-light">
      <tr>
        <th>CO Number</th>
        <th>Statement</th>
        <th>Knowledge Level</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>RCC-PCC-AIML-391.CO1</td>
        <td></td>
        <td>Understanding (Level - II)</td>
      </tr>
      <tr>
        <td>RCC-PCC-AIML-391.CO2</td>
        <td></td>
        <td>Apply (Level - III)</td>
      </tr>
      <tr>
        <td>RCC-PCC-AIML-391.CO3</td>
        <td></td>
        <td>Apply (Level - III)</td>
      </tr>
      <tr>
        <td>RCC-PCC-AIML-391.CO4</td>
        <td></td>
        <td>Apply (Level - III)</td>
      </tr>
      <tr>
        <td>RCC-PCC-AIML-391.CO5</td>
        <td></td>
        <td>Apply (Level - III)</td>
      </tr>
      <tr>
        <td>RCC-PCC-AIML-391.CO6</td>
        <td></td>
        <td>Apply (Level - III)</td>
      </tr>
    </tbody>
  </table>
</div>

<p class="w-100"><strong>Detailed Syllabus:</strong></p>

@if($categories === 'theory')
<!-- Theory -->
<div class="table-responsive w-100">
  <table class="table table-bordered align-middle">
    <thead class="table-light">
      <tr>
        <th>Module</th>
        <th>Module Name</th>
        <th>Experiment</th>
        <th>No of Labs Required</th>
        <th>CO Linked</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
        <td></td>
        <td></td>
        <td></td>
        <td>C01</td>
      </tr>
      <tr>
        <td>2</td>
        <td></td>
        <td></td>
        <td></td>
        <td>C02</td>
      </tr>
    </tbody>
  </table>
</div>
@else
<!-- Practical -->
<div class="table-responsive w-100">
  <table class="table table-bordered align-middle">
    <thead class="table-light">
      <tr>
        <th>Module</th>
        <th>Contents</th>
        <th>Contact Hours</th>
        <th>CO Linked</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>1</td>
        <td></td>
        <td></td>
        <td>C01</td>
      </tr>
      <tr>
        <td>2</td>
        <td></td>
        <td></td>
        <td>C02</td>
      </tr>
    </tbody>
  </table>
</div>
@endif
@endsection