@extends(view_admin.'/layouts.master')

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

<div class="d-flex justify-content-between align-items-center mb-4">
  <div class="d-flex">
    <span>
      <a href='javascript:history.back();' class='me-2'>
        <i class='ti ti-arrow-left'></i>
      </a>
    </span>
   <span>
    <h6 class="mb-0">Media and Communication</h6>
    <small class="fs-tiny">23492 • Course Progress</small>
   </span>
    
  </div>
  <div>
    <select class="form-select">
      <option selected>Abhishek Singh</option>
    </select>
  </div>
</div>


<div class="card" role="tabpanel">
  <div class="align-items-center d-flex ms-4 mt-3 position-absolute">
      <div class="me-3">
          <input type="text" class="form-control" placeholder="Search course here" aria-label="Search">
      </div>
  </div>
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
            <th>Lesson Plan</th>
            <th>Routine</th>
            <th>Status</th>
        </tr>
      </thead>
      <tbody>
          <tr>
            <td>Understanding of Physics and its potential</td>
            <td>12th Feb 2025 at 2:30PM</td>
            <td><span class="badge bg-label-warning">Pending</span></td>
          </tr>
          <tr>
            <td>Understanding of Physics and its potential</td>
            <td>-</td>
            <td><span class="badge bg-label-danger">Not Mapped</span></td>
          </tr>
          <tr>
            <td>Understanding of Physics and its potential</td>
            <td>-</td>
            <td><span class="badge bg-label-danger">Not Mapped</span></td>
          </tr>
          <tr>
            <td>Understanding of Physics and its potential</td>
            <td>12th Feb 2025 at 2:30PM</td>
            <td><span class="badge bg-label-success">Completed</span></td>
          </tr>
          <tr>
            <td>Understanding of Physics and its potential</td>
            <td>-</td>
            <td><span class="badge bg-label-danger">Not Mapped</span></td>
          </tr>
        </tbody>
    </table>
  </div>
</div>


@endsection
@section('scripts')
<script>
  var columns = [0,1,2,3];
</script>
<script src='{{asset(theme."assets/page/report_teacher_activity.js?v=".time())}}'></script>
@endsection


