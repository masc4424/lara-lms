@extends(theme_admin.'/layouts.master')
@section('title', 'Slot')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Examination')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
@endsection
@section('body')
@if(Session::has('success') || Session::has('error'))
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
	@else
    <div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
    <span class="alert-icon alert-icon-lg text-danger me-2">

    <i class="fa-solid fa-xmark"></i>
    </span>
    <div class="d-flex flex-column ps-1">
        <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
        @if(Session::has('error_details'))
        <p class="mb-0 text-black-50">
        {{Session::get('error_details')}}
        </p>
        @php Session::forget('error_details'); @endphp
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
</div>
@php Session::forget('success');  Session::forget('error'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.slot')}}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('slot.create')}}" data-title="{{ __('adminstaticword.Create') }} {{ __('adminstaticword.slot') }}">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Create") }} {{__('adminstaticword.slot')}}
        </a>      
      </div>
    </div>
  </div>
</div>

<div class="card">
  <!-- Tabs Navigation -->
  <div class="card-header">
    <ul class="nav nav-tabs" role="tablist">
      <li class="nav-item">
        <button class="nav-link active" id="today-tab" data-bs-toggle="tab" data-bs-target="#today" type="button" role="tab" aria-controls="today" aria-selected="true" data-filter="today">
          <i class="ti ti-calendar-event"></i>
          Today
        </button>
      </li>
      <li class="nav-item">
        <button class="nav-link" id="upcoming-tab" data-bs-toggle="tab" data-bs-target="#upcoming" type="button" role="tab" aria-controls="upcoming" aria-selected="false" data-filter="upcoming">
          <i class="ti ti-calendar-plus me-1"></i>
          Upcoming
        </button>
      </li>
      <li class="nav-item">
        <button class="nav-link" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab" aria-controls="completed" aria-selected="false" data-filter="completed">
          <i class="ti ti-calendar-check me-1"></i>
          Completed
        </button>
      </li>
    </ul>
  </div>

  <!-- Tab Content -->
  <div class="tab-content">
    <div class="tab-pane fade show active" id="today" role="tabpanel" aria-labelledby="today-tab">
      <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('slot')}}" data-page="{{__('adminstaticword.slot')}}" data-filter="today">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th>{{ __('adminstaticword.slot') }} {{ __('adminstaticword.name') }}</th>
              <th>{{ __('adminstaticword.start_date') }} & {{ __('adminstaticword.Time') }}</th>
              <th>{{ __('adminstaticword.end_date') }} & {{ __('adminstaticword.Time') }}</th>
              <th>{{ __('adminstaticword.Invigilator') }} {{ __('adminstaticword.Assigned') }}</th>
              <th>{{ __('adminstaticword.Action') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
    
    <div class="tab-pane fade" id="upcoming" role="tabpanel" aria-labelledby="upcoming-tab">
      <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('slot')}}" data-page="{{__('adminstaticword.slot')}}" data-filter="upcoming">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th>{{ __('adminstaticword.slot') }} {{ __('adminstaticword.name') }}</th>
              <th>{{ __('adminstaticword.start_date') }} & {{ __('adminstaticword.Time') }}</th>
              <th>{{ __('adminstaticword.end_date') }} & {{ __('adminstaticword.Time') }}</th>
              <th>{{ __('adminstaticword.Invigilator') }} {{ __('adminstaticword.Assigned') }}</th>
              <th>{{ __('adminstaticword.Action') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
    
    <div class="tab-pane fade" id="completed" role="tabpanel" aria-labelledby="completed-tab">
      <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('slot')}}" data-page="{{__('adminstaticword.slot')}}" data-filter="completed">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th>{{ __('adminstaticword.slot') }} {{ __('adminstaticword.name') }}</th>
              <th>{{ __('adminstaticword.start_date') }} & {{ __('adminstaticword.Time') }}</th>
              <th>{{ __('adminstaticword.end_date') }} & {{ __('adminstaticword.Time') }}</th>
              <th>{{ __('adminstaticword.Invigilator') }} {{ __('adminstaticword.Assigned') }}</th>
              <th>{{ __('adminstaticword.Action') }}</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/slot.js?v=".time())}}'></script>
@endsection