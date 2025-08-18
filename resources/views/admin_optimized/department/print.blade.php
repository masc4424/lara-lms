@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Individual').' '.__('adminstaticword.Print'))
@section('body')
<body class="p-4">

<div class="text-center mb-4">
  <h3>{{ $client_name }}</h3>
  <p class="fs-5">
    ({{ $terms->term_name ?? 'N/A' }} : 
    {{ \Carbon\Carbon::parse($terms->start_date)->format('d-m-Y') ?? '' }} to 
    {{ \Carbon\Carbon::parse($terms->end_date)->format('d-m-Y') ?? '' }})
  </p>
  <p><strong>Syllabus:</strong> {{ $course->program_name ?? '-' }}</p>
  <h5> {{ __("adminstaticword.Course") }} Details for {{ $course->semester_name ?? '-' }} [{{ $course->program_name ?? '-' }}]</h5>
</div>

<div class="table-responsive mb-4 w-100">
  <table class="table table-bordered">
    <tbody>
      <tr>
        <td><strong>{{ __("adminstaticword.Course") }} Name</strong></td>
        <td>{{ $course->course_name ?? '-' }}</td>
        <td><strong>{{ __("adminstaticword.Course") }} Code</strong></td>
        <td>{{ $course->course_code ?? '-' }}</td>
      </tr>
      <tr>
        <td><strong>Semester</strong></td>
        <td>{{ $course->semester_name ?? '-' }}</td>
        <td><strong>Program Name</strong></td>
        <td>{{ $course->program_name ?? '-' }}</td>
      </tr>
      <tr>
        <td><strong>L:T:P</strong></td>
        <td>{{ ($course->l ?? 0) . ':' . ($course->t ?? 0) . ':' . ($course->p ?? 0) }}</td>
        <td><strong>Total Hours</strong></td>
        <td>{{ $course->duration ? $course->duration . ' ' . $course->duration_type : 'NA' }}</td>
      </tr>
    </tbody>
  </table>
</div>

<p class="w-100 mb-5"><strong>{{ __("adminstaticword.Course") }} Pre-requisite:</strong></p>

{{-- ================= CO Table ================= --}}
<p class="w-100"><strong>{{ __("adminstaticword.Course") }} Outcome (CO):</strong></p>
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
      @forelse($courseCOs as $co)
        <tr>
          <td>{{ $co->co_order }}</td>
          <td>{{ $co->co_description }}</td>
          <td>{{ $co->blooms_level ?? '-' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="3" class="text-center">No COs found for this course.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

{{-- ================= Detailed Syllabus ================= --}}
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
<div class="table-responsive w-100 mb-2">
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

<div class="w-100 mt-2">
  <p>Text Books:</p>
  <ol>
    <li></li>
    <li></li>
    <li></li>
  </ol>
</div>
<div class="w-100 mt-2">
  <p>Reference Books:</p>
  <ol>
    <li></li>
    <li></li>
    <li></li>
  </ol>
</div>
<div class="w-100 mt-2">
  <p>Web Resource:</p>
  <ol>
    <li></li>
    <li></li>
    <li></li>
  </ol>
</div>
@endsection