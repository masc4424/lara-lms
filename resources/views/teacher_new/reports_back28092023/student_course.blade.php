@extends(view_teacher.'/layouts.master')
@section('title', $title)
@section('body')

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>Course Name</th>

          <th>Program</th>
          <th>Student Number</th>
         
          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->title}}</td>
          <td>{{$value->program}}</td>
          <td>{{$value->student}}</td>
          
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
  var columns = [0,1,2];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection