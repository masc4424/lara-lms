@extends(view_admin.'/layouts.master')
@section('title', 'User Absent List')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'SMS Absent Data Exchange')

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
      <h5 class="card-header">User Absent List</h5>
    </div>
  </div>
</div>

<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>User Id</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Class Name</th>
          <th>Section Name</th>
          <th>Exam Name</th>
        </tr>
      </thead>
      <tbody>
        @php
        $ch = 1;
        @endphp

        @foreach($student as $key=>$value)      
          <tr>
            <td> {{$value->user_id}}</td>
            <td> {{$value->full_name}}</td>
            <td> {{$value->email}}</td>
            <td> {{$value->class_name}}</td>
            <td> {{$value->section_name}}</td>
            <td> {{$value->exam_name}}</td>
          </tr>
        @endforeach

 
      </tbody>
    </table>
  </div>
</div>

@endsection
@section('scripts')
<script>
  var title = 'User Absent List';
  var columns = [0,1,2,3,4,5];
</script>
<script src='{{asset(theme."assets/page/sms_data_excenge.js?v=".time())}}'></script>
@endsection