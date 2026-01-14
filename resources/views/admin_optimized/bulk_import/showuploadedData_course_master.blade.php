@extends(view_admin.'/layouts.master')
@section('parent_url', $bulk_action_url)
@section('parent_title', 'Bulk Action')
@section('title',"$title")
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

@if(Session::has('error'))
<div class="alert alert-warning alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-warning me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ $title }}</h5>
      
    </div>
  </div>
</div>



<form action="{{route('bulkimport.blukImportIndividualData')}}" method="post">
  @csrf
<input type="hidden" name="bulk_import_header_id" value="{{ $bulk_import_header_id }}">
<input type="hidden" name="slug" value="{{ $title }}">
  <div class="card">

    <div class="row">
      <div class="col-12">
        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <div class="col-md-6">
          
          </div>

          
          
          
        </div>
      </div>
    </div>

    <div class="card-datatable table-responsive">
      <table class="datatables-ajax table">
        <thead>
          <tr>
            <th></th>
            <th>{{ __('adminstaticword.course') }} {{ __('adminstaticword.Title') }}</th>

           <th>{{ __('adminstaticword.course') }} {{ __('adminstaticword.Code') }}</th>

           <th>{{ __('adminstaticword.course') }} {{ __('adminstaticword.Credits') }}</th>

           <th>{{ __('adminstaticword.Template') }}</th>

           <th>{{ __('adminstaticword.Level') }}</th>

           <th>{{ __('adminstaticword.course') }} {{ __('adminstaticword.Type') }}</th>

           <th>{{ __('adminstaticword.BulkActionUploadeddataError') }}</th>

           <th class="text-center">{{ __('adminstaticword.Action') }}</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
  <div class="col-12">
        
          {{-- @if(permissionCheck(['exam_setup.exam.create'])) --}}
          <button class="btn btn-primary waves-effect waves-light mt-3 float-end" >
            {{ __("adminstaticword.Submit") }}
          </button>
          {{-- @endif --}}

        <a href="{{ route('bulkimport.index') }}" class="btn btn-default waves-effect waves-light float-end mt-3 me-3">{{ __("adminstaticword.cancel") }}</a>
  </div>
</form>
@endsection

@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}";
   
    
</script>
<script src='{{asset(theme."assets/page/showuploadeddata_course_master.js")}}'></script>

@endsection