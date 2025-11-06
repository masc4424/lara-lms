@extends(view_admin.'/layouts.master')
@section('title', 'Professional Result Check')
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


<div class="card mt-3">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('reports.professional_result_check_course_details')}}" data-page="Student Grade Report">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>COURSE</th>
          <th>CUSTOM MARKS</th>
          <th>GRADE</th>
          <th>ACTION</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection
@section('scripts')
<script>

</script>
<script src='{{asset(theme."assets/page/personal_result_check_course_details.js?v=".time())}}'></script>
@endsection