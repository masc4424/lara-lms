@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.custommarks'))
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
<div class="row g-2 mb-2">
  <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
    <div class="col-md-6">
      <div class="d-flex justify-content-start gap-2">
        <i class="fa fa-arrow-left my-2"></i> 
        <div class="">
          <h5 class="mb-0">VIVA</h5>
          <small class="text-muted">{{$courseName}}</small>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <select name="" id="" class="form-select select2">
        <option value="">Select Section</option>
      </select>
    </div>
    {{-- <div class="col-md-3"> --}}
      <a href="javascript:(0)" class="btn btn-primary waves-effect waves-light"><i class="ti ti-upload me-1"></i> {{ __('adminstaticword.Bulk') }} upload marks</a>
    {{-- </div> --}}
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive" data-page="{{__('adminstaticword.course')}}">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th class="w-50">Student</th>          
          <th class="w-50">Enter Marks</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Aman Verma</td>
          <td>
            <input type="text" name="" id="" class="form-control" placeholder="0">
          </td>
        </tr>
        <tr>
          <td>Aman Verma</td>
          <td>
            <input type="text" name="" id="" class="form-control" placeholder="0">
          </td>
        </tr>
        <tr>
          <td>Aman Verma</td>
          <td>
            <input type="text" name="" id="" class="form-control" placeholder="0">
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/assessment_student.js")}}'></script>
@endsection