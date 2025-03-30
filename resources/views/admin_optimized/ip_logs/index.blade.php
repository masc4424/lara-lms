@extends(theme_admin.'/layouts.master')

@section('breadcrumbs')
@endsection

@section('title', __('User Logs'))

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
      <h5 class="card-header">User Logs</h5>
    </div>
  </div>
</div>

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
            
            <div class="col-md-3 mb-4">
              <label for="created_at" class="form-label">Category</label>
              <select id="category" name="category" class="form-select select2" data-allow-clear="true" data-placeholder="All Categories">
                <option value="">Category</option>
                @foreach($categories as $category)
                  <option value="{{ $category->category }}">{{ $category->category }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-4">
              <label for="created_at" class="form-label">Created By</label>
              <select id="user_id" name="user_id" class="form-select select2" data-allow-clear="true" data-placeholder="All Users">
                <option value="">Created By</option>
                @foreach($users as $user)
                  <option value="{{ $user->id }}">{{ $user->full_name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3 mb-4 form-group">
              <label for="created_at" class="form-label">Created At </label>
              <div class="input-group datepicker " id="datepickerEnd">
                <input type="text" id="created_at" name="created_at" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y H:i:s', strtotime($row->created_at)) : ''}}" autocomplete="off" data-input>
                <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
              </div>
            </div>
            <div class="col-md-3 mb-4 form-group">
              <label for="updated_at" class="form-label">Updated At </label>
              <div class="input-group datepicker " id="datepickerEnd">
                <input type="text" id="updated_at" name="updated_at" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y H:i:s', strtotime($row->updated_at)) : ''}}" autocomplete="off" data-input>
                <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
              </div>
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
  <div class="card-datatable table-responsive" data-ajax-url="{{route('ip_logs.index')}}" data-page="{{__('adminstaticword.User')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>ID</th>
          <th>USER</th>
          <th>DATE & TIME</th>
          <th>ACTION TAKEN</th>
          <th>CATEGORY</th>
          <th>IP ADDRESS</th>
          <th>LOCATION</th>
          <th>USER AGENT</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection

@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/iplogs.js?v=".RELEASE_VERSION)}}'></script>
@endsection
