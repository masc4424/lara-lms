@extends(view_teacher.'/layouts.master')
@section('title', $title)
@section('body')

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>Date</th>
          <th>Section</th>
          <th>Program</th>

          <th>Start Time</th>

          <th>End Time</th>        
          <th>Number of Attendance</th>
          <th>Details</th>

         
          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->date}}</td>

          <td>{{$value->section}}</td>
          <td>{{$value->program}}</td>

          <td>{{$value->start_time}}</td>
          <td>{{$value->end_time}}</td>

 
          <td>{{$value->number_student}}</td>
          <td>

             <a href="{{route('teacher.reports.course.routine_attendance',$value->routine_id)}}"><i class="ti ti-eye-off me-1"></i></a>
            
          </td>
     
          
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
  var columns = [0,1,2,3,4];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection