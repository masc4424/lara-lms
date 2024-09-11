@extends(view_admin.'/layouts.master')


@section('parent_title', __('adminstaticword.Examinations'))
@section('parent_url', __('#'))


@section('title', __('adminstaticword.testGuard'))
<li class="breadcrumb-item"> __('adminstaticword.slots')</li>
@section('body')


<style type="text/css">
@media (min-width: 1400px) {
    .container-xxl, .container-xl, .container-lg, .container-md, .container-sm, .container {
        max-width: 100%;
    }
}
</style>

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

@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('error')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card text-center mb-3">
  <div class="card-body">
    <div class="d-flex flex-column align-items-center justify-content-center vh-50">
      <h5 class="card-text">No Slots added yet !</h5>
      <img src="{{ asset('images/default/no_slot.png') }}" alt="No Courses Assigned" class="img-fluid w-20 mb-4">
    </div>
    
    @if(permissionCheck(['program_update','All Permission']))
      <a href="" class="btn btn-primary waves-effect waves-light form-open" data-title="Add Slot" data-action="{{route('testGuard.tabs.slot.create')}}" data-bs-toggle="modal"> 
          <i class="ti ti-plus me-1"></i> Slot 
      </a>
    @endif
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.slots')}}</h5>
      @if(permissionCheck(['terms_create','All Permission']))
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('testGuard.tabs.slot.create')}}" data-title="Add Slot">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.slots") }}
      </a>
      @endif
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
  <!-- <div class="col-md-2 mb-2">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>Show Report
    </button>
  </div> -->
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
            <div class="col-md-4 mb-4">
              <input type="text" name="term_name" id="term_name" value="" placeholder="Name" class="form-control" maxlength="15">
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
  <div class="card-datatable table-responsive" data-ajax-url="" data-page="{{__('adminstaticword.slots')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>SR. NO.</th>
          <th>{{ __('adminstaticword.Name') }}</th>
          <th>Date</th>
          <th>Time</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td style="width: 15%;">1</td>
          <td style="width: 15%;">Slot 1</td>
          <td style="width: 15%;">24/05/2024</td>
          <td style="width: 15%;">9AM-12PM</td>
          <td class="text-center" style="width: 15%;">
            <i class="text-primary ti ti-trash"></i>
            <i class="text-primary ti ti-pencil"></i>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>


@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/testGuard_slot.js?v=".time())}}'></script>
@endsection
