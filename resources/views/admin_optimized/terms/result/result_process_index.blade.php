@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('terms.index')}}"> {{ __('adminstaticword.Terms')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Result') . ' ' . __('adminstaticword.Process'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-start flex-md-row flex-column mb-3">   
      <a href="{{route('terms.index')}}"><i class="ti ti-arrow-left me-1 mb-1 text-muted"></i></a>
      <h4 class="card-header">{{__('adminstaticword.Summary')}} {{__('adminstaticword.of')}} {{__('adminstaticword.Term')}} {{__('adminstaticword.Result')}} {{__('adminstaticword.Process')}}</h4>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('terms.result_process', $term_id)}}" data-page="{{__('adminstaticword.Result')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Process') }}</th>
          <th>{{ __('adminstaticword.No') }} {{ __('adminstaticword.of') }} {{ __('adminstaticword.Processed') }} {{ __('adminstaticword.Student') }}</th>
          <th>{{ __('adminstaticword.No') }} {{ __('adminstaticword.of') }} {{ __('adminstaticword.Provisional') }} {{ __('adminstaticword.Student') }}</th>
          <th>{{ __('adminstaticword.No') }} {{ __('adminstaticword.of') }} {{ __('adminstaticword.Finalized') }} {{ __('adminstaticword.Student') }}</th>
          <th>{{ __('adminstaticword.No') }} {{ __('adminstaticword.of') }} {{ __('adminstaticword.Published') }} {{ __('adminstaticword.Student') }}</th>
          {{-- <th class="d-none">{{ __('adminstaticword.Status') }}</th>
          <th class="d-none text-center">{{ __('adminstaticword.Action') }}</th> --}}
        </tr>
      </thead>
    </table>
  </div>
</div>
<div class="row mt-3">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="nav-align-top">
          <ul class="nav nav-tabs nav-fill me-0 ms-0" role="tablist">
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new == 'prrp' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-prrp"
                data-table="1"
                data-url="{{ route('terms.provisitionalResultListAjax', $term_id) }}"
                aria-controls="nav-prrp"
                aria-selected="{{$is_new == 'prrp' ? 'true' : 'false'}}">
                {{ __('adminstaticword.ProvisionalResultProcess')}}
              </button>
            </li>
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new == 'frp' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-frp"
                data-table="2"
                data-url="{{ route('terms.finalizeResultListAjax', $term_id) }}"
                aria-controls="nav-frp"
                aria-selected="{{$is_new == 'frp' ? 'true' : 'false'}}">
                {{ __('adminstaticword.Finalize') }} {{__('adminstaticword.Result')}} {{__('adminstaticword.Process')}}
              </button>
            </li>
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new == 'parp' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-parp"
                data-table="3"
                data-url="{{ route('terms.partiallyResultListAjax', $term_id) }}"
                aria-controls="nav-parp"
                aria-selected="{{$is_new == 'parp' ? 'true' : 'false'}}">
                {{ __('adminstaticword.Partially') }} {{__('adminstaticword.Result')}} {{__('adminstaticword.Process')}}
              </button>
            </li>
            <li class="nav-item">
              <button
                type="button"
                class="nav-link {{$is_new == 'twrp' ? 'active' : ''}}"
                role="tab"
                data-bs-toggle="tab"
                data-bs-target="#nav-twrp"
                data-table="4"
                data-url="{{ route('terms.termwiseResultListAjax', $term_id) }}"
                aria-controls="nav-twrp"
                aria-selected="{{$is_new == 'twrp' ? 'true' : 'false'}}">
                {{ __('adminstaticword.Term') }} {{__('adminstaticword.wise')}} {{__('adminstaticword.Result')}} {{__('adminstaticword.Process')}}
              </button>
            </li>
          </ul>
          <div class="tab-content px-0">
            <div class="tab-pane fade {{$is_new == 'prrp' ? 'show active' : ''}}" id="nav-prrp" role="tabpanel">
            </div>

            <div class="tab-pane fade {{$is_new == 'frp' ? 'show active' : ''}}" id="nav-frp" role="tabpanel">
            </div>

            <div class="tab-pane fade {{$is_new == 'parp' ? 'show active' : ''}}" id="nav-parp" role="tabpanel">
            </div>

            <div class="tab-pane fade {{$is_new == 'twrp' ? 'show active' : ''}}" id="nav-twrp" role="tabpanel">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/result_process_index.js?v=".RELEASE_VERSION)}}'></script>
@endsection