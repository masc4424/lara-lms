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

          <th>Schedule Type</th>
          <th>Exam Template Type</th>

          <th>Duration</th>
          <th>Pass Marks</th>
          <th>Total Marks</th>
          <th> Max Attempt Question</th>
          <th>Total Number Question</th>



          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->name}}</td>
          <td>{{$value->exam_type}}</td>
          <td>{{$value->start_time}}</td>
          <td>{{$value->end_at}}</td>

          <td>{{$value->schedule_type}}</td>
          <td>{{$value->exam_template_type}}</td>
          <td>{{$value->duration}}</td>
          <td>{{$value->pass_marks}}</td>
          <td>{{$value->total_marks}}</td>

          <td>{{$value->max_attempt_question}}</td>
          <td>{{$value->total_number_question}}</td>

     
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
  var columns = [0,1,2,3,4,5,6,7,8,9,10];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection