@extends(view_admin.'/layouts.master')
@section('title', 'Course Teachers')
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
      <h5 class="card-header">Course Teachers</h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('reports.course_teachers')}}" enctype="multipart/form-data">
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="term_id" name="term_id" class="form-select select2" data-allow-clear="true" data-placeholder="Term">
        <option value="">Term</option>
        @foreach($terms as $term)
        <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>{{$term->term_name}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-2">
    <div class="form-group">
      <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="Programme">
        <option value="">Programme</option>
        @foreach($programs as $program)
        <option value="{{$program->program_id}}" {{($program->program_id==$program_id) ? 'selected' : ''}}>{{$program->name}}</option>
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
          <th>Course Name</th>
          <th>Assigned Teachers</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Media & Communication</td>
          <td>
            <div class="d-flex align-items-center avatar-group">
              <div class="avatar avatar-sm"><img src="{{AWS_PATH_SHOW}}/profile_img/1697194250.jpg" alt="Avatar" class="rounded-circle pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy"></div>
              <div class="avatar avatar-sm"><img src="{{AWS_PATH_SHOW}}/profile_img/1697207536.png" alt="Avatar" class="rounded-circle pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy"></div>
              <div class="avatar avatar-sm"><img src="{{AWS_PATH_SHOW}}/profile_img/1697194250.jpg" alt="Avatar" class="rounded-circle pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy"></div>
              <div class="avatar avatar-sm"><img src="{{AWS_PATH_SHOW}}/profile_img/1697207536.png" alt="Avatar" class="rounded-circle pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy"></div>
            </div>
          </td>
        </tr>
        <tr>
          <td>Media & Communication</td>
          <td>
            <div class="d-flex align-items-center avatar-group">
              <div class="avatar avatar-sm"><img src="{{AWS_PATH_SHOW}}/profile_img/1697194250.jpg" alt="Avatar" class="rounded-circle pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy"></div>
              <div class="avatar avatar-sm"><img src="{{AWS_PATH_SHOW}}/profile_img/1697207536.png" alt="Avatar" class="rounded-circle pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy"></div>
              <div class="avatar avatar-sm"><img src="{{AWS_PATH_SHOW}}/profile_img/1697194250.jpg" alt="Avatar" class="rounded-circle pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy"></div>
              <div class="avatar avatar-sm"><img src="{{AWS_PATH_SHOW}}/profile_img/1697207536.png" alt="Avatar" class="rounded-circle pull-up" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" aria-label="Vinnie Mostowy" data-bs-original-title="Vinnie Mostowy"></div>
            </div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script>
  var columns = [0,1];
  var title = '';
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection