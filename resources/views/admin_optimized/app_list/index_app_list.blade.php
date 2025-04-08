@extends(view_admin.'/layouts.master')

@section('title', $title)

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
          <th>Client Secret</th>
          <th>Callback URL</th>
          <th>Action</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/app_list.js?v=".time())}}'></script>
<script>
  applistajax = "{{ route('get_app_list') }}"
  delete_app_route = "{{ route('deleteClientApp') }}";
  app_list_route = "{{ route('app_list') }}";
</script>
@endsection
