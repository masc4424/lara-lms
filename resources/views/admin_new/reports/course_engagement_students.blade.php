@extends(view_admin.'/layouts.master')
@section('title', 'Course Engagement')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('stylesheets')
<style>
  .dataTables_filter {margin-top:0rem !important}
</style>
@endsection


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
      <div class="d-flex">
        <div><a href="{{route('reports.course_engagement_student_activity')}}{{$qparam}}" class="me-2 text-body"><i class="ti ti-arrow-left ti-sm"></i></a></div>
        <div>
        <h5 class="card-header">No. of students who opened the course</h5>
        <h6 class="mt-1">{!! implode('<i class="ti ti-point-filled ti-sm ps-2 pe-2 text-secondary fs-tiny"></i> ', $qparam_name) !!}</h6>
        </div>
      </div>
    </div>
  </div>
</div>
<input type="hidden" id="student_summary" value="{{$student_summary}}" />
<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Student</th>
          <th>Email</th>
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
              <div class="d-flex flex-column"><span class="emp_name text-truncate">{{$r_data->student_name}}</span><small class="emp_post text-truncate text-muted">{{$r_data->identification_number}}</small></div>
            </div>
          </td>
          <td>{{$r_data->email}}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var columns = [0,1];
</script>
<script src='{{asset(theme."assets/page/report_course_engagement.js?v=".time())}}'></script>

@endsection

