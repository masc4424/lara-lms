@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
    <span class="text-black">{{ __("adminstaticword.Setup") }} </span>
</li>
@endsection
@section('title', 'TimeTable Template')

@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />

  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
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
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @else
        <div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
            <span class="alert-icon alert-icon-lg text-danger me-2">
                <i class="fa-solid fa-xmark"></i>
            </span>
            <div class="d-flex flex-column ps-1">
                <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif
    @php Session::forget('success'); Session::forget('error'); @endphp
@endif
  @if ( $count <= 0)
    <div class="card text-center p-5 mb-5">
      <div class="card-body d-flex flex-column align-items-center justify-content-center m-5 p-5">
        <h5 class="mb-1">{{ __('adminstaticword.Time') }}{{ __('adminstaticword.Table') }} {{ __('adminstaticword.Template') }}</h5>
        <p class="mt-2 mb-4">Define a Time Table</p>
        <a href="{{ route('time_table_template.create') }}" class="btn btn-primary">
          <i class="fas fa-plus"></i> {{ __('adminstaticword.Time') }}{{ __('adminstaticword.Table') }} {{ __('adminstaticword.Template') }}
        </a>
      </div>
    </div>
  @endif
  @if ( $count > 0)
    <div class="row">
      <div class="col-12">
        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h5 class="card-header">{{ __('adminstaticword.Time') }}{{ __('adminstaticword.Table') }} {{ __('adminstaticword.Template') }}</h5>
          {{-- @if(permissionCheck(['route_schedule.create'])) --}}
          <a href="{{ route('time_table_template.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> {{ __('adminstaticword.Time') }}{{ __('adminstaticword.Table') }} {{ __('adminstaticword.Template') }}
          </a>
          {{-- @endif --}}
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-datatable table-responsive" data-ajax-url="{{route('routine.route_schedule')}}" data-page="{{__('adminstaticword.Routine')}} {{__('adminstaticword.Schedule')}}">
        <table class="datatables-ajax table">
          <thead>
            <tr>
              <th>{{ __('adminstaticword.Name') }}</th>
              <th>No. OF WORKING DAYS</th>
               <th>SLOTS</th>
              <th>STATUS</th>
              <th>ACTIONS</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  @endif
@endsection


@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
@endsection
@section('scripts')
 <script src='{{asset(theme."assets/page/time_table_template.js")}}'></script>

  
@endsection

