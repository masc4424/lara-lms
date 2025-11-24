@extends(view_admin.'/layouts.master')
@section('title', 'Course Students')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Course Students</h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('reports.course_students')}}" enctype="multipart/form-data">


  
  <div class="col-md-3 mb-2">
    <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}"  data-allow-clear="true" data-placeholder="Select Term" style="width:100%" >
      <option value="">Select Term</option>
      @foreach($terms as $key=>$value)
      <option value="{{$value->term_id}}" {{request()->term_id == $value->term_id ? 'selected' : ''}}>{{$value->term_name}}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-3 mb-2">
    <select id="program_id" name="program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}" style="width:100%">
      <option value="">Select {{ __('adminstaticword.Semester') }}</option>
    </select>
  </div>
  



  <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div>
</form>
@if($term_id && $program_id)
<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Course Name</th>
          <th>Section</th>
          <th>No. of Students</th>
          <th>View Students</th>
        </tr>
      </thead>
      <tbody>
        @foreach($report_data as $r_data)
        <tr>
          <td>{{$r_data->course_name}} ({{$r_data->course_code}})</td>
          <td>{{$r_data->section_name}}</td>
          <td>{{$r_data->total_students}}</td>
          <td>
          @if(permissionCheck(['admin_report_course_student_lists', 'All Permission']))
            <a href="{{route('reports.course_student_lists',[$r_data->course_id])}}?section_id={{$r_data->section_id}}" class="btn btn-icon btn-label-primary waves-effect d-flex">
              <span class="ti ti-arrow-right"></span>
            </a>
          @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@else
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <h5 class="card-title">No Course report lined up!</h5>
    <p class="card-text">Please select a Term & {{ __('adminstaticword.Semester') }} to view your exam reports !</p>
  </div>
</div>
@endif
@endsection
@section('scripts')
<script>
  var columns = [0,1];
  var title = '';
</script>
<script src='{{asset(theme."assets/page/report_course_students.js?v=".time())}}'></script>
@endsection