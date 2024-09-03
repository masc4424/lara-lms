@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">{{ __("adminstaticword.Users") }}</a>
</li>
@endsection
@section('title', $title)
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

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ $title }} {{ __('adminstaticword.list') }}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">

      </div>
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
  
</div>

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{ route('reports.deptprogramteacher') }}" data-page="teacher">
    <table class="datatables-ajax table display nowrap">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Email') }}</th>
          <th>Semester</th>
          <th>{{ __('adminstaticword.Role') }}</th>
           <th>{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection

@section('scripts')
<script>
  var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}"
</script>
<script src='{{asset(theme."assets/page/departmentteacheruser.js?v=".time())}}'></script>
@endsection
