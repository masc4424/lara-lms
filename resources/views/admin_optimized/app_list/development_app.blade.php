@extends(theme_admin.'/layouts.master')
@section('title', $title)
@section('stylesheets')
<link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
@endsection

@section('body')
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
      <h5 class="card-header mb-0"> {{$title}}</h5>
    </div>
  </div>
</div>

<!-- App Type Tabs -->
<div class="row">
  <div class="col-12">
    <div class="nav-align-top nav-tabs-shadow mb-3 mt-4">
      <ul class="nav nav-tabs nav-fill" role="tablist" id="appTypeTabs">
        @foreach($appTypes as $appType)
        <li class="nav-item">
          <a href="javascript:void(0)" 
             class="nav-link {{ $appType == $selectedAppType ? 'active' : '' }}" 
             data-app-type="{{ $appType }}" 
             role="tab">
            {{ strtoupper($appType) }} App
          </a>
        </li>
        @endforeach
      </ul>
    </div>
  </div>
</div>

<!-- Sender/Receiver Filter -->
<div class="row">
  <div class="col-12 mb-3">
    <div class="d-flex justify-content-between align-items-center">
      <!-- Sender/Receiver Buttons -->
      <div id="typeFilter">
        <a href="javascript:void(0)" data-type="s" 
           class="btn rounded-pill {{ $selectedType == 's' ? 'btn-primary' : 'btn-outline-primary' }} waves-effect waves-light btn-duration me-2 type-filter">
          <small>Sender</small>
        </a>
        <a href="javascript:void(0)" data-type="r" 
           class="btn rounded-pill {{ $selectedType == 'r' ? 'btn-primary' : 'btn-outline-primary' }} waves-effect waves-light btn-duration me-2 type-filter">
          <small>Receiver</small>
        </a>
      </div>

      <!-- Add New App Button -->
        <div id="addNewApp" style="display: none;">
            <a href="javascript:void(0);" class="btn btn-primary" id="newAppButton" data-type="{{ $selectedType }}" data-apptype="{{ $selectedAppType }}">
                <i class="ti ti-plus me-1"></i>New
            </a>
        </div>
    </div>
  </div>
</div>

<!-- Apps Container -->
<div class="row" id="appsContainer">
  @include(theme_admin . '.app_list.app_cards', ['apps' => $apps])
</div>

@endsection

@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/app_list.js?v=".time())}}'></script>
<script>
  var fetchFilteredApps = '{{ route("fetchFilteredApps") }}';
  var currentAppType = '{{ $selectedAppType }}';
  var currentType = '{{ $selectedType }}';
  var registerApp = '{{ route("registerApp") }}';
  var deleteApp = "{{ route('deleteApp') }}";
  var test_api_route = "{{ route('oauth.checkApiConfiguration') }}";
  var getAppDetailsRoute = "{{ route('app.details') }}";
  var updateAppRoute = "{{ route('app.update') }}";
  var hasSenderApp = @json($hasSenderApp);
</script>
@endsection