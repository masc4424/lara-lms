@extends(theme_admin.'/layouts.master')
@section('title', $title)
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
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
      <h5 class="card-header mb-0"> App Credentials</h5>
      <a href="{{ route('clientAppForm') }}" class="btn btn-primary">
        <i class="ti ti-plus me-1"></i> Add New App
      </a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="table" id="ssoAppsTable">
      <thead>
        <tr>
          <th>Client Name</th>
          <th>App Name</th>
          <th>API Key</th>
          <th>Callback URL</th>
          <th>Action</th>
        </tr>
      </thead>
    </table>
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
<script>
  var applistajax = "{{ route('get_app_list') }}"
  var delete_app_route = "{{ route('deleteClientApp') }}";
  var app_list_route = "{{ route('app_list') }}";
  var test_api_route = "{{ route('oauth.checkApiConfiguration') }}";
</script>
<script src='{{asset(theme."assets/page/app_list.js?v=".time())}}'></script>
@endsection
