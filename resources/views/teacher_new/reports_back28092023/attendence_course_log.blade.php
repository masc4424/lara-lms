@extends(view_teacher.'/layouts.master')
@section('title', $title)
@section('body')

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>Student Name</th>
          <th>Email</th>
          <th>Attendance Status</th>
          

         
          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->fname}} {{$value->mname}} {{$value->lname}}</td>

          <td>{{$value->email}}</td>
          <td>{{$value->attendence_satus}}</td>

     
          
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