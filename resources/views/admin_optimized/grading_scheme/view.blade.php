@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Result')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('grading-certificate.grading-scheme.index')}}" class="text-black">{{__('adminstaticword.Grading_Scheme')}}</a>
</li>
@endsection
@section('title', $grading_scheme->name)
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

<div class="card">
  <div class="card-header d-flex justify-content-between pb-0">
    <div class="card-title d-flex align-items-center">
      <div>{{$grading_scheme->name}}</div>
      <div><i class="fa fa-circle me-2 ms-2 align-content-around" style="font-size:3px;vertical-align: middle;"></i></div>
      <div>Applied to 0 Programs</div>
    </div>
    <a href="{{route('grading-certificate.grading-scheme.edit', $grading_scheme->result_formate_header_id)}}" class=""><i class="ti ti-pencil ti-sm"></i></a>
  </div>
  <div class="card-header pt-0"><span class="badge rounded-pill bg-label-primary"><i class="ti ti-check ti-sm"></i> 32 Programs</span></div>
  <div class="card-body">
    <div class="table-responsive text-nowrap">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>{{ __('adminstaticword.Grade') }}</th>
            <th>{{ __('adminstaticword.Scale') }}</th>
            <th>{{ __('adminstaticword.Point') }}</th>
            <th>{{ __('adminstaticword.Description') }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach($marks_divisions as $marks_division)
          <tr>
            <td>{{$marks_division->name}}</td>
            <td>{{ rtrim(rtrim($marks_division->marks_from, '0'), '.') }}-{{ rtrim(rtrim($marks_division->marks_to, '0'), '.') }}</td>
            <td>{{ rtrim(rtrim($marks_division->credit, '0'), '.') }}</td>
            <td>{{$marks_division->description}}</td>
          </tr>
          @endforeach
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
