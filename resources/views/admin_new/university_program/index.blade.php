@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Account Management</a>
</li>
@endsection
@section('title', __('adminstaticword.university_program'))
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
      <h5 class="card-header">{{__('adminstaticword.university_program')}}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        @if(permissionCheck(['program_export','All Permission']))
        <button type="button" class="btn btn-label-primary waves-effect form-export" data-title="Export {{__('adminstaticword.university_program')}} as xls file" data-action="{{route('universityprogram.export_criteria')}}"><i class="ti ti-file-export me-1"></i> Export {{__('adminstaticword.university_program')}}</button>
        @endif
        @if($bulk_import)
          @if(permissionCheck(['bulkimport','All Permission']))
            <a href="{{route('bulkimport.index')}}" class="btn btn-label-primary waves-effect waves-light"><i class="ti ti-upload me-1"></i> {{ __('adminstaticword.Bulk') }} {{ __('adminstaticword.Upload') }}</a>
          @endif
        @endif
        @if(permissionCheck(['program_create','All Permission']))
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" 
          data-bs-toggle="popover"
          data-bs-placement="bottom"
          data-bs-content="Click here to add {{ __('adminstaticword.university_program') }} in this organization"
          data-action="{{route('universityprogram.create')}}" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.university_program') }}">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.university_program") }}
        </a>
        @endif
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
          <div class="row">
            
            <div class="col-md-3 mb-4">
              <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="Account">
                <option value="">Account</option>
                @foreach($academic_structure as $strc)
                  <option value="{{$strc->academic_struct_id}}">{{$strc->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-4">
              <select id="award_id" name="award_id" class="form-select select2" data-allow-clear="true" data-placeholder="Level of Study">
                <option value="">Level of Study</option>
                @foreach($awards as $award)
                <option value="{{$award->award_id}}">{{$award->name}}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-4">
              <input type="text" name="name" id="name" value="" placeholder="Name" class="form-control" maxlength="30">
            </div>
            <div class="col-md-3 mb-4">
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="All Statuses">
                <option value="">Status</option>
                <option value="y">Active</option>
                <option value="n">Inactive</option>
              </select>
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
  <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('universityprogram.index')}}" data-page="{{__('adminstaticword.university_program')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <!-- <th></th> -->
          <th>{{ __('adminstaticword.university_program') }} {{ __('adminstaticword.Title') }}</th>
          <th>{{ __('adminstaticword.university_program') }} {{ __('adminstaticword.Code') }}</th>
          <th>{{ __('adminstaticword.Account') }}</th>
          <th>{{ __('adminstaticword.Award') }}</th>
          <th>{{ __('adminstaticword.Duration') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/university_program.js?v=".time())}}'></script>
@endsection