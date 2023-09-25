@extends(view_teacher.'/layouts.master')
@section('title', $title)
@section('body')

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>Exam Name</th>

          <th>Exam TYpe</th>
          <th>Start Time</th>
          <th>End At</th>

          <th>Expected (Student)</th>
          <th>Attending (Student)</th>
          <th>In Progress Exam</th>
          
          <th>completed Exam</th>
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->name}}</td>
          <td>{{$value->exam_type}}</td>
          <td>{{$value->start_time}}</td>
          <td>{{$value->end_at}}</td>

          <td>{{$value->espacted_student}}</td>
          <td>{{$value->attending_student}}</td>
          <td>{{$value->attending_student - $value->complted_student}}</td>
          <td>{{$value->complted_student}}</td>
        </tr>
       @endforeach 
       
      </tbody>
    </table>
  </div>
</div>



@endsection

@section('scripts')
<script>
  var title = '{{$title}}';
  var columns = [0,1,2,3,4,5,6,7];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection