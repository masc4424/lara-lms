@extends(view_admin.'/layouts.master')
@section('title', 'Live Examinations')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Examinations')
@section('body') 
 
<div class="card">
<div class="card-datatable table-responsive">
<table class="datatables-basic table">
<thead class="bg-body bg-label-primary btn-gray">
<tr>
<th>Student Details</th>
<th>Status</th>
<th>Start Time</th>
<th>End Time</th>
<th>Upload Time</th>
<th>Invigilator</th>
<th>Answer Sheet Re-upload</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
        @foreach($running_exam_list as $key=>$value)
<tr>
<td>
<div>
<span>{{ $value->{'Student Name'} }}</span><br>
<small class="text-muted">{{ $value->{'Student ID'} }}</small>
</div>
</td>
<td><span class="badge  {{lebale_color[$value->exam_status]}}">{{lable[$value->exam_status]}}</span></td>
<td>
            @if($value->{'Student Start'})
<div>
<small class="fs-5">{{ date('h:i A', strtotime($value->{'Student Start'})) }}</small><br>
<small class="text-muted">{{ date('Y-m-d', strtotime($value->{'Student Start'})) }}</small>
</div>
            @else
<span>N/A</span>
            @endif
</td>
<td>
            @if($value->{'Student End Time'})
<div>
<small class="fs-5">{{ date('h:i A', strtotime($value->{'Student End Time'})) }}</small><br>
<small class="text-muted">{{ date('Y-m-d', strtotime($value->{'Student End Time'})) }}</small>
</div>
            @else
            <span>N/A</span>
            @endif
</td>
<td>
            @if($value->{'Upload Answer Sheet'} == 'Yes')
<div class="">
<small class="fs-5">{{ date('h:i A', strtotime($value->{'Student End Time'})) }}</small><br>
<small class="text-muted">
                  @if($value->{'Student End Time'})
                    {{ date('Y-m-d', strtotime($value->{'Student End Time'})) }}
                  @else
                  <span>N/A</span>
                  @endif
</small>
</div>
            @else
<span class="badge bg-label-warning">Not Uploaded</span>
            @endif
</td>
<td>
<div>
{{ $value->{'Invigilator Name'} }}
</div>
</td>
<td>
  @if($value->{'Student Answer Sheet Upload'} == 'y' && $value->{'Student Answer Sheet Reupload'} == 'y')
      <span class="badge bg-label-success">Allowed</span>
  @else
      <span class="badge bg-label-danger">Not Allowed</span>
  @endif
</td>
<td>
  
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
  var columns = [0,1,2,3,4]; // Updated for 5 columns
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection