@extends(view_admin.'/layouts.master')
@section('title', $title)
@section('body')

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead class="bg-body bg-label-primary btn-gray">
        <tr>
          <th>Course Name</th>
          <th>Section</th>
          <th>Program</th>
          <th>Teacher Number</th>
          <th>Teacher Name</th>
         
          
        </tr>
      </thead>
      <tbody>

        @foreach($running_exam_list as $key=>$value)
        <tr>
          <td>{{$value->title}}</td>
          <td>{{$value->section}}</td>
          <td>{{$value->program}}</td>
          <td>{{$value->teacher}}</td>
          <td>{{$value->teacher_name}}</td>
          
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