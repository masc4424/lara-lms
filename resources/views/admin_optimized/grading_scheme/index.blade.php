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

<div class="card">
  <div class="card-header d-flex justify-content-between pb-0">
    <div class="card-title d-flex align-items-center">
      <div>10 Point</div>
      <div><i class="fa fa-circle me-1 ms-1 align-content-around" style="font-size:4px;vertical-align: middle;"></i></div>
      <div>Applied to 0 Programs</div>
    </div>
    <a href="{{route('grading-certificate.grading-scheme.edit')}}" class=""><i class="ti ti-pencil ti-sm"></i></a>
  </div>
  <div class="card-header pt-0"><span class="badge rounded-pill bg-label-primary"><i class="ti ti-check ti-sm"></i> 32 Programs</span></div>
  <div class="card-body">
    <div class="table-responsive text-nowrap">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Grade</th>
            <th>Scale</th>
            <th>Point</th>
            <th>Description</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>O</td>
            <td>95-100</td>
            <td>10</td>
            <td>Outstanding</td>
          </tr>
          <tr>
            <td>A+</td>
            <td>80-94</td>
            <td>9</td>
            <td>Excellent</td>
          </tr>
          <tr>
            <td>A</td>
            <td>70-79</td>
            <td>8</td>
            <td>Very Good</td>
          </tr>
          <tr>
            <td>B+</td>
            <td>60-69</td>
            <td>7</td>
            <td>Good</td>
          </tr>
          <tr>
            <td>B</td>
            <td>50-59</td>
            <td>6</td>
            <td>Above Average</td>
          </tr>
          <tr>
            <td>C</td>
            <td>40-49</td>
            <td>5</td>
            <td>Average</td>
          </tr>
          <tr>
            <td>P</td>
            <td>30-39</td>
            <td>4</td>
            <td>Pass</td>
          </tr>
          <tr>
            <td>F</td>
            <td><i class="ti ti-math-lower ti-xs"></i>30</td>
            <td>3-0</td>
            <td>Fail</td>
          </tr>
          <tr>
            <td>Ab</td>
            <td>Absent</td>
            <td>Absent</td>
            <td>Absent</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
