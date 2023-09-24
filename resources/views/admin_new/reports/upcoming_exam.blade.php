@extends(view_admin.'/layouts.master')
@section('title', $title)
@section('body')

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Exam Name</th>
          <th>Attended (Students)</th>
          <th>Completed (Students)</th>
          <th>In Progress (Students)</th>
          <th>Incomplete (Students)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Half Yearly Exam 2023</td>
          <td>50</td>
          <td>40</td>
          <td>45</td>
          <td>10</td>
        </tr>
        <tr>
          <td>Annual Exam 2023</td>
          <td>50</td>
          <td>40</td>
          <td>45</td>
          <td>10</td>
        </tr>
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