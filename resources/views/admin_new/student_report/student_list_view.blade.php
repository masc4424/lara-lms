@extends(view_admin.'/layouts.master')
@section('title', 'Student list view')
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
      <h5 class="card-header">Student list view</h5>
    </div>
  </div>
</div>

<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Sl_No</th>
          <th>ERP_Id</th>
          <th>Student_Name</th>
          <th>Email</th>
          <th>Date_of_birth (yyyy-mm-dd)</th>
          <th>Class</th>
          <th>School_Type</th>
          <th>Section</th>
          <th>Stream</th>
        {{--  <th>Action</th> !--}}
        </tr>
      </thead>
      <tbody>
        @php
        $ch = 1;
        @endphp

        @foreach($student_list as $key=>$value)      
          <tr>
            <td> {{$key+1}}</td>
            <td> {{$value->identification_number}}</td>
            <td> {{$value->full_name}}</td>
            <td> {{$value->email}}</td>
            <td> {{$value->dob}}</td>
            <td> {{$value->class}}</td>
            <td> {{$value->school_type}}</td>
            <td> {{$value->section}}</td>
            <td> {{$value->stream}}</td>
            {{--  <td> </td> !--}}
          </tr>
        @endforeach

 
      </tbody>
    </table>
  </div>
</div>

@endsection
@section('scripts')
<script>
  var title = 'Student details';
  var columns = [0,1,2,3,4,5,6,7];
</script>
<script src='{{asset(theme."assets/page/report_student_list_view.js?v=".time())}}'></script>
@endsection