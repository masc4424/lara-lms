@extends(view_admin.'/layouts.master')
@section('title', 'Student Course Allocation')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')

@section('body')

<style type="text/css">
@media (min-width: 1400px) {
    .container-xxl, .container-xl, .container-lg, .container-md, .container-sm, .container {
        max-width: 100%;
    }
}
</style>


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Student Course Allocation</h5>
    </div>
  </div>
</div>

<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Sl No</th>
          <th>Student Name</th>
          <th>Email</th>
          <th>Reg No</th>
          <th>Program</th>
          <th>Term</th>
          <th>{{ __('adminstaticword.Semester') }}</th>
          <th>Require Course</th>
          <th>Allocated Course</th>
          <th>Tally result of core</th>
          <th>Require Elective</th>
          <th>Allocated Elective</th>
          <th>Tally Elective</th>
          <th>Record Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @php
        $ch = 1;
        @endphp

        @foreach($student_course as $key=>$value)      
          <tr>
            <td> {{$key+1}}</td>
            <td> {{$value->student_name}}</td>
            <td> {{$value->email}}</td>
            <td> {{$value->identification_number}}</td>
            <td> {{$value->program_name}}</td>
            <td> {{$value->term_name}}</td>
            <td> {{$value->semester_name}}</td>
            <td> </td>
            <td> </td>
            <td> </td>
            <td> </td>
            <td> </td>
            <td> </td>
            <td> </td>
            <td> </td>
          </tr>
        @endforeach

 
      </tbody>
    </table>
  </div>
</div>

@endsection
@section('scripts')
<script>
  var title = 'Student Course Allocation';
  var columns = [0,1,2,3,4,5,6,7,8,9,10,11,12,13];
</script>
<script src='{{asset(theme."assets/page/student_course_allocation.js?v=".time())}}'></script>
@endsection