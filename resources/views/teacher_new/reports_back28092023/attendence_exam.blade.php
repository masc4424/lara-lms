@extends(view_teacher.'/layouts.master')
@section('title', $title)
@section('body')

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>Student Id</th>

          <th>Name</th>
          <th>Email</th>
          <th>Log Time</th>

          <th>End Exam</th>
          <th>Status</th>
          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->id}}</td>
          <td>{{$value->fname}} {{$value->mname}} {{$value->lname}}</td>
          <td>{{$value->email}} </td>
          <td>{{$value->start_time}}</td>
          <td>{{$value->end_at}}</td>

          <td>{{$value->exam_status}}</td>

     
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
  var columns = [0,1,2,3,4,5];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection