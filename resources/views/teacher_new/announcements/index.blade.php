@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.Announcement'))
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
      <h5 class="card-header">{{ __("adminstaticword.Announcement") }}</h5>
    </div>
  </div>
</div>

<div class="row"> 
  <div class="col-md-3">
    <select id="sort_by" name="sort_by" class="form-select select2 filter_dt" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
      <option value="">{{ __('adminstaticword.SortBy') }}</option>
      <option value="id_desc">{{ __('adminstaticword.Relevance') }}</option>
      <option value="date_asc">{{ __('adminstaticword.Date') }} ({{ __('adminstaticword.OldToRecent') }})</option>
      <option value="date_desc">{{ __('adminstaticword.Date') }} ({{ __('adminstaticword.RecentToOld') }})</option>
    </select>
  </div>
  <!-- <div class="col-md-3">
    <select id="section_id" name="section_id" class="form-select select2 filter_dt"  data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Section') }}">
      <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Section') }}</option>
      @foreach($sections_list as $key=>$value)
      <option value="{{$value->name}}">{{$value->name}}</option>
      @endforeach 
    </select>
  </div> -->
</div>

<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Announcement') }} {{ __('adminstaticword.Title') }}</th>
          {{-- <th>{{ __('adminstaticword.SectionsInvolved') }}</th> --}}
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
var page = "{{__('adminstaticword.Announcement')}}",
    ajaxUrl = "{{route('teacher.announcement.index')}}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/teacher/announcements.js?v=".time())}}'></script>
@endsection