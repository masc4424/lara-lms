@extends(view_student.'/layouts.master')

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

<!-- <div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <div class="col-md-2">
        <select id="sort_by" name="sort_by" class="form-select select2" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
          <option value="">Sort By</option>
          <option value="id_desc">Relevance</option>
          <option value="date_asc">Date (Old to Recent)</option>
          <option value="date_desc">Date (Recent to Old)</option>
        </select>
      </div>
     
    </div>
  </div>
</div> -->

<!-- ========================= -->

{{--
<div class="row g-2 mb-2">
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
          {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          
          <form class="row g-2" method="get" action="#" enctype="multipart/form-data">
            <div class="col-md-2 mb-3">
              <div class="form-group">
                <input type="search" class="form-control" placeholder="{{ __('adminstaticword.Title') }}" name="announcement_name" id="announcement_name" aria-controls="DataTables_Table_0" maxlength="100">
              </div>
            </div>
            
            <div class="col-md-2 mb-3">
              <button class="btn btn-primary waves-effect waves-light" type="button" id="filter">
                <i class="ti ti-eye me-1"></i>{{ __('adminstaticword.Search') }}
              </button>
              <a href="" class="btn btn-label-primary waves-effect">
              {{ __('adminstaticword.Reset') }}
              </a>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
!--}}
<!-- ====================== -->

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Announcement') }} {{ __('adminstaticword.Title') }}</th>
          <th>{{ __('adminstaticword.CreatedBy') }}</th>
          <th>{{ __('adminstaticword.Courses') }}</th>
          <th>{{ __('adminstaticword.Sections') }} {{ __('adminstaticword.Involved') }}</th>
        {{--   <th>{{ __('adminstaticword.Publish') }} {{ __('adminstaticword.ON') }}</th>
          <th>{{ __('adminstaticword.ExpiresOn') }}</th>
         <th>{{ __('adminstaticword.Status') }}</th> !--}}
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
    ajaxUrl = "{{route('student.announcement.index')}}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/student/announcements.js")}}'></script>
@endsection