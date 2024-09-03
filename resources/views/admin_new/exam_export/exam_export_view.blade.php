@extends(view_admin.'/layouts.master')
@section('title', 'Exam View')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'SMS Data Exchange')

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
      <h5 class="card-header">Exam View</h5>
    </div>
  </div>
</div>

<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Group Name</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Assign exam student id</th>
          <th>Exam Name</th>
          <th>Exam Subject</th>
          <th>Full Marks</th>
          <th>Score</th>
          <th>Get marks gross</th>
          <th>Negative Marks</th>
          <th>Get correct</th>
          <th>Not attempted</th>
          <th>Total question</th>
          <th>Get incorrect</th>
        </tr>
      </thead>
      <tbody>
        @php
        $ch = 1;
        @endphp

        @foreach($examination_info as $key=>$value)      
          <tr>
            <td> {{$value->group_name}}</td>
            <td> {{$value->full_name}}</td>
            <td> {{$value->email}}</td>
            <td> {{$value->assign_exam_student_id}}</td>
            <td> {{$value->exam_name}}</td>
            <td>  {!! $value->exam_subject !!}</td>
            <td> {{$value->full_mask}}</td>
            <td> {{$value->score}}</td>
            <td> {{$value->get_marks_gross}}</td>
            <td> {{$value->negative_marks}}</td>
            <td> {{$value->get_correct}}</td>
            <td> {{$value->not_attempted}}</td>
            <td> {{$value->total_question}}</td>
            <td> {{$value->get_incorrect}}</td>
          </tr>
        @endforeach

 
      </tbody>
    </table>
  </div>
</div>

@endsection
@section('scripts')
<script>
  var title = 'SMS Data Exchange';
  var columns = [0,1,2,3,4,5,6,7,8,9,10,11,12,13];
</script>
<script src='{{asset(theme."assets/page/sms_data_excenge.js?v=".time())}}'></script>
@endsection