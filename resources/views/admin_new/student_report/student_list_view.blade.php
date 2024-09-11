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
{{Request::input('identification_number')}}
<form class="row g-2" id="validation-form" method="get" action="{{route('reports.student_list')}}" enctype="multipart/form-data">  
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item active">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse show"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-3 mb-2">
              <input type="text" name="identification_number" class="form-control" id="identification_number" value="{{ isset($request->identification_number) ? $request->identification_number : '' }}" placeholder="ERP Id">
            </div>
            <div class="col-md-3 mb-2">
              <input type="text" name="full_name" class="form-control" id="full_name" value="{{ isset($request->full_name) ? $request->full_name : '' }}" placeholder="Student Name">
            </div>
            <div class="col-md-3 mb-2">
              <input type="text" name="email" class="form-control" id="email" value="{{ isset($request->email) ? $request->email : '' }}" placeholder="Email">
            </div>


            <div class="col-md-3 mb-3">
               <input type="text" name="class" class="form-control" id="class" value="{{ isset($request->class) ? $request->class : '' }}" placeholder="Class">
            </div>
            <div class="col-md-3 mb-3">
              <input type="text" name="school_type" class="form-control" id="school_type" value="{{ isset($request->school_type) ? $request->school_type : '' }}" placeholder="School Type">
            </div>
            <div class="col-md-3 mb-3">
              <input type="text" name="section" class="form-control" id="section" value="{{ isset($request->section) ? $request->section : '' }}" placeholder="Section">
            </div>
            <div class="col-md-3 mb-3">
              <input type="text" name="stream" class="form-control" id="stream" value="{{ isset($request->stream) ? $request->stream : '' }}" placeholder="Stream">
            </div>




          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="{{route('reports.student_list')}}" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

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