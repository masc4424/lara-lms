@extends(view_admin.'/layouts.master')
@section('title', 'Lists')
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
    <div class="d-flex align-items-sm-start justify-content-start flex-md-row flex-column gap-2 mb-3">
      <a href="{{route('reports.course_students')}}"><i class="ti ti-arrow-left text-muted"></i></a>
      <h5 class="card-header">{{ $course->title }} ({{ $course->course_code }}) student list</h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('reports.course_student_lists',$course_id)}}" enctype="multipart/form-data">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Section" required>
        <option value="">Section</option>
        @foreach($course_sections as $course_section)
        <option value="{{$course_section->section_id}}" {{($course_section->section_id==$section_id) ? 'selected' : ''}}>{{$course_section->name}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div>
</form>
<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Student</th>
          <th>Email</th>
          <th>Mobile No.</th>
        </tr>
      </thead>
      <tbody>
        @foreach($report_data as $r_data)
        <tr>
          <td>
            <div class="d-flex justify-content-start align-items-center user-name">
              <div class="avatar-wrapper">
                <div class="avatar me-2">
                  @if(!empty($r_data->student_image))
                  <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$r_data->student_image)}}" alt="Avatar" class="rounded-circle">
                  @else
                  <span class="avatar-initial rounded-circle bg-label-success">{{strtoupper($r_data->student_short_name)}}</span>
                  @endif
                </div>
              </div>
              <div class="d-flex flex-column"><span class="emp_name text-truncate">{{$r_data->student_name}}</span><small class="emp_post text-truncate text-muted">{{$r_data->roll_no}}</small></div>
            </div>
          </td>
          <td>{{$r_data->email}}</td>
          <td>{{$r_data->mobile}}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var columns = [0,1,2];
  var title = '';
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection