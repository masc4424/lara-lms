@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Exam Enrollment</a>
</li>
@endsection
@section('title', 'Allow For Exam Enrollment')
@section('body')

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
            <div class="col-md-6 mb-4">
              <input type="text" name="name" id="name" value="" placeholder="Schedule Name" class="form-control" maxlength="30">
            </div>
            <div class="col-md-6 mb-4">
              <select id="status" name="status" class="form-select select2" data-allow-clear="true" data-placeholder="All Status">
                <option value="">All Status</option>
                <option value="y">Active</option>
                <option value="n">Inactive</option>
                <option value="finalised">Exam Enrollment Finalised</option>
              </select>
              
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
  <div class="card-datatable table-responsive" data-ajax-url="{{route('exam_schedule_allow_for_enrollment')}}" data-page="{{__('adminstaticword.Schedule')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <!-- <th></th> -->
          <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.Title') }}</th>
          <th>{{ __('adminstaticword.Schedule') }} {{ __('adminstaticword.On') }}</th>
          <th>{{ __('adminstaticword.Publish') }} {{ __('adminstaticword.Date') }}</th>
          <th>{{ __('adminstaticword.Term') }}</th>
          {{-- <th>{{ __('adminstaticword.Degree') }}</th> --}}
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/allow_for_enrollment.js?v=".time())}}'></script>
@endsection