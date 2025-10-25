@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __('adminstaticword.MentorshipDiary') }}</a>
</li>
@endsection
@section('title', __('adminstaticword.Mentors'))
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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h4 class="card-header">{{__('adminstaticword.Mentor')}}</h4>
      <div class="d-flex justify-content-md-between gap-2">
        @if(permissionCheck(['mentor_add','All Permission']))
          <a href="{{ route('mentors.mentor_add')}}" class="btn btn-outline-primary waves-effect waves-light">
            <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Mentor") }}
          </a>
        @endif
        @if(permissionCheck(['under_development','All Permission']))
          <a href="{{ route('bulkimport.index')}}" class="btn btn-primary waves-effect waves-light">
            {{ __("adminstaticword.bulk_upload") }}
          </a>
        @endif
      </div>
    </div>
  </div>
</div>

@if($mentor == 0)
  <div class="card d-flex align-items-center justify-content-center mb-2">
    <h5 class="text-center mb-2 mt-4">{{ __("adminstaticword.no_mentor") }}</h5>
    <div class="text-center mb-1 mt-2">      
      <img class="h-px-250" src="{{ asset('images/mentor/no_mentor.png') }}" alt="no_mentor">
    </div>
    @if(permissionCheck(['mentor_add','All Permission']))
    <a href="{{ route('mentors.mentor_add')}}" class="btn btn-primary waves-effect waves-light mb-5">
      <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Mentor") }}
    </a>
    @endif
  </div>
@else
<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-3 mb-4">
              <input type="text" name="identification_number" id="identification_number" value="" placeholder="Employee ID" class="form-control">
            </div>
            <div class="col-md-3 mb-4">
              <input type="text" name="mobile_no" id="mobile_no" value="" placeholder="{{ __('adminstaticword.Mobile') }}" class="form-control" maxlength="10">
            </div>
            <div class="col-md-3 mb-4">
              <input type="text" name="email" id="email" value="" placeholder="{{ __('adminstaticword.Email') }}" class="form-control">
            </div>
            <div class="col-md-3 mb-4">
              <input type="text" name="full_name" id="full_name" value="" placeholder="Full Name" class="form-control">
            </div>
            <div class="col-md-3 mb-3">
              <select id="account" name="account" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.All') }} {{ __('adminstaticword.Account') }}" style="width:100%">
                <option value="">{{ __('adminstaticword.All') }} {{ __('adminstaticword.Account') }}</option>
                @foreach($accounts as $account)
                <option value="{{$account->academic_struct_id}}">{{$account->struct_name}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">{{ __('adminstaticword.Search') }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
  <div class="card">
    <div class="card-datatable table-responsive overflow-visible" data-ajax-url="{{route('mentors.index')}}" data-page="{{__('adminstaticword.Mentor')}}">
      <table class="datatables-ajax table">
        <thead>
          <tr>
            <th></th>
            <th>{{ __('adminstaticword.Mentor') }} {{ __('adminstaticword.Name') }}</th>
            <th>{{ __('adminstaticword.Account') }}</th>
            <th>{{ __('adminstaticword.Students') }}</th>
            <th class="text-center">{{ __('adminstaticword.Action') }}</th>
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
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/mentor.js?v=".RELEASE_VERSION)}}'></script>
@endsection