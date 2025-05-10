@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.api_configuration') }}">Api Configuration</a> 
</li>
@endsection
@section('title',$title)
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
      <h5 class="card-header">{{$title}}</h5>
      
    </div>
  </div>
</div>



<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.BulkActionFilesUploaded') }}</th>
          <th>{{ __('adminstaticword.Total') }}  {{ __('adminstaticword.Rows') }}/{{ __('adminstaticword.Errors') }}/{{ __('adminstaticword.Uploaded') }}</th>
          <th>{{ __('adminstaticword.BulkActionUploadedBy') }}</th>
          <th>{{ __('adminstaticword.BulkActionFilesUploadedOn') }}</th>
          <th>{{ __('adminstaticword.BulkActionDataStatus') }}</th>          
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection

@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}";
   
    
</script>
<script src='{{asset(theme."assets/page/api_configuration_view_log.js")}}'></script>

@endsection