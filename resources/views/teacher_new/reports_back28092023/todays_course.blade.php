@extends(view_teacher.'/layouts.master')
@section('title', $title)
@section('body')

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>Course Name</th>

          <th>Section</th>

          <th>Start Time</th>
          <th>End Time</th>
          <th>Routine Type</th>

          <th>Location</th>
          <th>Teacher</th>
          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->title}}</td>
          <td>{{$value->section }}</td>
          <td>{{$value->start_time}}</td>
          <td>{{$value->end_time}}</td>
          <td>{{$value->routine_type}}</td>

          <td>{{$value->location}}</td>
          <td>{{$value->fname}} {{$value->mname}} {{$value->lname}}</td>
         
     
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
  var columns = [0,1,2,3,4,5,6];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection