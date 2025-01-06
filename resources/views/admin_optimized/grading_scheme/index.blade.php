@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Result')}}</a>
</li>
@endsection
@section('title', __('adminstaticword.Grading_Scheme'))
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Grading_Scheme')}}</h5>
    </div>
  </div>
</div>

@if(count($grading_schemes)>0)
<div class="row">
  @foreach($grading_schemes as $grading_scheme)
  <div class="col-md-4 col-sm-12 mb-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between">
          <h6 class="card-title">{{$grading_scheme->name}}</h6>
          <div class="d-flex justify-content-end gap-2">
            <a href="{{route('grading-certificate.grading-scheme.edit',$grading_scheme->result_formate_header_id)}}" class="text-muted"><i class="ti ti-pencil"></i></a>
            <!-- <a href="javascript:void(0);" class="text-muted form-open"><i class="ti ti-trash"></i></a> -->
          </div>
        </div>
        <span class="text-muted mb-1"> 0 Program Assigned</span>
        <div class="mt-3">
          <a href="{{route('grading-certificate.grading-scheme.view',$grading_scheme->result_formate_header_id)}}" class="btn btn-primary btn-sm w-100 waves-effect waves-light">View Scheme <i class="ti ti-chevron-right me-1"></i></a>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>
@else
<div class="card">
  <div class="card-body text-center d-flex flex-column align-items-center justify-content-center vh-50">
    <h5>No Grading Schemes found.</h5>
    <img src="{{ asset('images/default/grading_illustration.png') }}" alt="No exam series assigned" class="img-fluid w-20 mb-4">
    <a href="{{route('master_setup.index')}}?code=master_setup_result_formate_header" class="btn btn-primary waves-effect waves-light">
      <i class="ti ti-plus me-1"></i>Create
    </a>
  </div>
</div>
@endif
@endsection
