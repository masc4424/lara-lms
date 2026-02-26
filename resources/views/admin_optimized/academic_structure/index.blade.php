@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Account Management</a>
</li>
@endsection
@section('title', __('adminstaticword.Accounts'))
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection
@section('body')
<style>
.accordion-button::before {
    flex-shrink: 0;
    width: var(--bs-accordion-btn-icon-width);
    height: var(--bs-accordion-btn-icon-width);
    content: "";
    margin-right:5px;
    background-image: var(--bs-accordion-btn-icon);
    background-repeat: no-repeat;
    background-size: var(--bs-accordion-btn-icon-width);
    transition: var(--bs-accordion-btn-icon-transition);
}
.accordion-button:not(.collapsed)::before {
    background-image: var(--bs-accordion-btn-active-icon);
    transform: var(--bs-accordion-btn-icon-transform);
}
.accordion-button::after {
  display:none
}
.accordion.accordion-without-arrow .accordion-button::before {
  background-image: none !important;
  width: 0px;
}
.accordion-body {
    padding-left: 47px !important;
}
</style>
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{$client_name}}
        <span id="totalparentAccount">
          @if($total_parent_account>0) ( {{ $total_parent_account }} ) @endif
        </span> 
      </h5>
      @if(permissionCheck(['academic_structure_create','All Permission']))
      <div id="addAccountButton" class="@if($total_parent_account==0) d-none @endif">
        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-type="add" data-action="{{route('academic_structure.create')}}" data-structure="0" data-parent-structure="0" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.Account') }}">
          <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Account") }}
        </a>
      </div>
      @endif
    </div>
  </div>
</div>
<div id="account_hierarchy">
  {!! $account_hierarchy !!}
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
  <script>
    var accountURL = '{{route("academic_structure.group.index")}}';
  </script>
  <script src='{{asset(theme."assets/page/academic_structure.js?v=".RELEASE_VERSION)}}'></script>
@endsection