@extends(view_admin.'/layouts.master')
@section('title', 'Examinations Report')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')

@section('body')




<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Examinations Report</h5>
    </div>
  </div>
</div>

<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>

          <th>Student ID</th>
          <th>EMAIL</th>
          <th>{{__('adminstaticword.Sectional')}}</th>
          <th>{{__('adminstaticword.marks')}}</th>
          <th>Full Marks</th>
          <th>Correct</th>
          <th>Incorrect</th>
          <th>Not Attempted</th>
          <th>Total Questions</th>
       
        </tr>
      </thead>
      <tbody>
        @php
        $ch = 1;
        @endphp
      	@foreach($result_details as $key1=>$value1)	
          @foreach($value1['result_details'] as $key=>$value)
        
            <tr>
              <td>{{$value1['result_samary']->identification_number}}</td>
              <td> {{$value1['result_samary']->email}}</td>
              <td>{!!$value->group_name ? $value->group_name : $value->configuration_name!!}</td>
              <td>{{$value->get_marks}}</td>
              <td>{{$value->total_marks}}</td>
            
              <td>{{$value->get_correct}}</td>
              <td>{{$value->get_incorrect}}</td>
              <td>{{$value->not_attempted}}</td>
              <td>{{$value->total_question}}</td>
            
            

            </tr>
          @endforeach
        @endforeach
 
      </tbody>
    </table>
  </div>
</div>

@endsection
@section('scripts')
<script>
  var columns = [0,1,2,3,4,5,6,7,8];
  var title = '';
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection