@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Routine Management</a>
</li>
@endsection
@section('title', __('adminstaticword.OMP'))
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
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">{{__('adminstaticword.OMP')}}</h5>
      <div class="col-md-2">
        <!-- <select id="sort_by" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
          <option value="">Sort By</option>
          <option value="id_desc">Relevance</option>
          <option value="date_asc">Date (Old to Recent)</option>
          <option value="date_desc">Date (Recent to Old)</option>
        </select> -->
      </div>
      <div class="create-button d-none">
        @if(permissionCheck(['omp.create']))
        <a href="{{route('omp.create')}}" class="btn btn-primary waves-effect waves-light" data-action="{{route('omp.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.OMP') }}">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.OMP") }}
        </a>
        @endif
      </div>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('omp.index')}}" data-page="{{__('adminstaticword.O.M.P')}} {{__('adminstaticword.details')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <!-- <th></th> -->
          <th>{{ __('adminstaticword.Meetings') }} {{ __('adminstaticword.Type') }}</th>
          <th>{{ __('adminstaticword.AccountId') }}</th>
          <th>{{ __('adminstaticword.ClientID') }}</th>
          <th>{{ __('adminstaticword.ClientSecret') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/omp.js?v=".time())}}'></script>
@endsection