@extends(view_admin.'/layouts.master')


@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
	<a href={{route('testGuard')}}>{{'TestGUARD Exam'}}</a>
</li>
@endsection

@section('title', __('adminstaticword.paper'))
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

<div class="chatify-d-flex chatify-justify-content-between chatify-align-items-center">
  <a href="{{route('testGuard')}}" class="show-listView"><i class="fas fa-arrow-left"></i></a>
</div>
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">IBPS PO - Institute of Banking Personnel Selection Probationary Officer Exam</h5>
      @if(permissionCheck(['permission_button','All Permission']))
      <a href="javascript:void(0);" class="btn btn-secondary waves-effect waves-light form-open" data-action="" data-title=""> Publish Paper</a>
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
      <div id="accordionTwo" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-12">
              <input type="text" name="student_name" id="student_name" value="" placeholder="Search students here" class="form-control" maxlength="15">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="" data-page="exam paper">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>Slot</th>
          <th>Status</th>
          <th>{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/testGuard_paper.js?v=".time())}}'></script>
@endsection
