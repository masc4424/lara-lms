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

          <th>SL.</th>

          <th>Name</th>
         
          <th>EMAIL</th>

          <th>School Type</th>
          <th>Section</th>
          <th>Stream</th>

          @foreach($result_details[0]['result_details'] as $key1=>$value1)

          <th>{{$value1->group_name}}
          </br><b>({{$value1->total_marks}})</b>
          </th>


          @endforeach



          <th>Full Marks</th>
          <th>Score</th>

          <th>Rank</th>
       
        </tr>
      </thead>
      <tbody>
        @php
        $ch = 1;
        @endphp

        @foreach($result_details as $key1=>$value1)
      
          <tr>
            <td>{{$ch=$ch+1}}</td>
            <td> {{$value1['result_samary']->full_name}}</td>
            <td>{{$value1['result_samary']->email}}</td>

            

            <td>{{$value1['result_samary']->school_name}}</td>
            <td>{{$value1['result_samary']->section_name}}</td>
            <td>{{$value1['result_samary']->stream}}</td>

            @foreach($value1['result_details'] as $key2=>$value2)

            <td>{{$value2->get_marks}}</td>


            @endforeach
          
            <td>{{round($examination_info->total_marks)}}</td>
            <td>{{$value1['result_samary']->actual_total_get_marks}}</td>

            <td>{{$value1['result_samary']->rank_}}</td>
           
           

          </tr>
        @endforeach

 
      </tbody>
    </table>
  </div>
</div>

@endsection

@php
$array = json_decode($export_table_array, true);
$array[] = 12;
$array[] = 13;
$array[] = 14;
$array[] = 15;
$array[] = 16;
$export_table_array = json_encode($array);
@endphp

@section('scripts')
<script>
  var jsArray = '{{$export_table_array}}';
  var columns = JSON.parse(jsArray);
  var title = '';
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection