@extends(view_teacher.'/layouts.master')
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ __("adminstaticword.Holiday") }}</h5>
      
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-2 mt-1">
    <select id="sort_by" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
      <option value="">Sort By</option>
      <option value="id_desc">Relevance</option>
      <option value="date_asc">Date (Old to Recent)</option>
      <option value="date_desc">Date (Recent to Old)</option>
    </select>
  </div>
  <div class="col-md-2 mb-1">
    <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search</button>
  </div>
</div>



<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Start') }} {{ __('adminstaticword.Date') }}</th>
          <th>{{ __('adminstaticword.End') }} {{ __('adminstaticword.Date') }}</th>
          <th>{{ __('adminstaticword.Holiday') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Type') }}</th>
        
        </tr>
      </thead>
    </table>
  </div>
</div>









@endsection




@section('scripts')
<script>
var page = "{{__('adminstaticword.Holiday')}}",
    ajaxUrl = "{{route('teacher.holiday.index')}}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/teacher/holiday.js")}}'></script>
@endsection