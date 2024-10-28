@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Routine Management</a>
</li>
@endsection
@section('title', __('adminstaticword.Holiday'))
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
      <h5 class="card-header">{{__('adminstaticword.Holiday')}}</h5>
      <div class="col-md-2">
        <!-- <select id="sort_by" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
          <option value="">Sort By</option>
          <option value="id_desc">Relevance</option>
          <option value="date_asc">Date (Old to Recent)</option>
          <option value="date_desc">Date (Recent to Old)</option>
        </select> -->
      </div>
      <div class="create-button2">
        @if(permissionCheck(['holiday_create']))
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('holiday.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Holiday') }}">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Holiday") }}
        </a>
        @endif
        <!-- @if(permissionCheck(['bulkimport','All Permission']))
        <a href="{{route('bulkimport.index')}}" class="btn btn-label-primary waves-effect waves-light"><i class="ti ti-upload me-1"></i> Bulk Upload</a>
          -- <button type="button" class="btn btn-label-primary waves-effect waves-light form-open" data-action="{{route('bulkimport.blukImportForm','holiday')}}" data-title='Bulk Import - {{ __("adminstaticword.Holiday") }}'><i class="ti ti-upload me-1"></i> Bulk Upload</button> --
        @endif -->
      </div>
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
  <!-- <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div> -->
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">

          

            <div class="col-md-4 mb-4">
              <input type="text" name="name" id="name" value="" placeholder="Name" class="form-control" maxlength="15">
            </div>

           
         
           
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('holiday.index')}}" data-page="{{__('adminstaticword.Holiday')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <!-- <th></th> -->
          <th>{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Date') }}</th>
          <th>{{ __('adminstaticword.End') }} {{ __('adminstaticword.Date') }}</th>
          <th>{{ __('adminstaticword.Holiday') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Type') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th>{{ __('adminstaticword.Action') }}</th>
        
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/holiday.js?v=".time())}}'></script>
@endsection