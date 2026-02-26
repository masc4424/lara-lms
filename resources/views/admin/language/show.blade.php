@extends(view_admin.'/layouts.master')
@section('title', 'Language - Admin')
@section('body')
@include('admin.message')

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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">     
      <h5 class="card-header">{{ __('adminstaticword.Language') }}</h5>
    </div>
  </div>
</div>

<!-- TAB NAVIGATION -->
<div class="col-xl-12">
  <div class="nav-align-top nav-tabs-shadow">
    <ul class="nav nav-tabs nav-fill" id="nav-tab" role="tablist">
      <li class="nav-item" role="presentation">
        <a href="#home" class="nav-link active" aria-controls="home" role="tab" data-bs-toggle="tab">
          Language
        </a>
      </li>
      <li class="nav-item" role="presentation">
        <a href="#profile" class="nav-link" aria-controls="profile" role="tab" data-bs-toggle="tab">
          Front Static Word Translation
        </a>
      </li>
      <li class="nav-item" role="presentation">
        <a href="#admin" class="nav-link" aria-controls="admin" role="tab" data-bs-toggle="tab">
          Admin Static Word Translation
        </a>
      </li>
      <li class="nav-item" role="presentation">
        <a href="#flash" class="nav-link" aria-controls="flash" role="tab" data-bs-toggle="tab">
          Flash Message Translation
        </a>
      </li>
      <li class="nav-item" role="presentation">
        <a href="#email" class="nav-link" aria-controls="email" role="tab" data-bs-toggle="tab">
          Email Translation
        </a>
      </li>
    </ul>
  </div>
</div>

<!-- TAB CONTENT -->
<div class="col-xl-12">
  <div class="tab-content px-0">
    <div role="tabpanel" class="tab-pane show active" id="home">
      @include('admin.language.index')
    </div>
    <div role="tabpanel" class="tab-pane d-none" id="profile">
      @include('admin.language.frontstatic.index')
    </div>
    <div role="tabpanel" class="tab-pane d-none" id="admin">
      @include('admin.language.adminstatic.index')
    </div>
    <div role="tabpanel" class="tab-pane d-none" id="flash">
      @include('admin.language.flashmsg.index')
    </div>
    <div role="tabpanel" class="tab-pane d-none" id="email">
      @include('admin.language.emailstatic.index')
    </div>
  </div>
</div>

@endsection
@section('scripts')
<script src='{{asset(theme."assets/language/language.js?v=".time())}}'></script>
@endsection