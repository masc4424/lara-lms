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
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Professional Result Check</h5>
      
        <button type="button" 
            class="btn btn-label-primary waves-effect form-export" 
            data-action=""
            data-title="Export {{ $title }} as XLS file">
          <i class="ti ti-file-export me-1"></i> Export {{ $title }}
        </button>    

    </div>
  </div>
</div>

<div class="card mt-3">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('reports.professional_result_check')}}" data-page="Student Grade Report">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>STUDENT NAME</th>
          <th>CREDIT SCORE</th>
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
<script src='{{asset(theme."assets/page/professional_result_check.js?v=".time())}}'></script>
@endsection