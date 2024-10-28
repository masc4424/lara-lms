@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Post-Examination</a>
</li>

@endsection
@section('title', 'Result Templates')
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
      <h5 class="card-header">Result {{ __("adminstaticword.Template") }} List</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        
          <a href="{{route('result_template.create')}}" class="btn btn-primary waves-effect waves-light" 
            data-bs-toggle="popover"
            data-bs-placement="bottom"
            data-bs-content='Click here to add'
            title='{{ __("adminstaticword.Template") }} {{ __("adminstaticword.Add") }}'>
            <i class="ti ti-plus me-1"></i> {{ __("adminstaticword.Add") }} {{ __("adminstaticword.Template") }}
          </a>

        
      </div>
    </div>
  </div>
</div>



<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th></th>
          <th>{{ __('adminstaticword.Formate') }}</th>
          <th>{{ __('adminstaticword.Template') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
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
    ajaxUrl = "{{ $route_list }}",
    ajaxUrlAccountRole = "{{ $route_list }}",
    ajaxUpdateStatusUrl = "{{ $route_change_status }}";
    
    
</script>
<script src='{{asset(theme."assets/page/result_template.js?v=".time())}}'></script>
@endsection