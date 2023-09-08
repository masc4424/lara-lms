@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.ExamTemplate'))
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

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.ExamTemplate')}} </h5>

      <a href="{{route('exam_template.create')}}" class="btn btn-primary waves-effect waves-light">
        <i class="ti ti-plus me-1"></i>{{ __("adminstaticword.Template") }}
      </a>
      
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <div class="col-md-6">
        <div class="row">
          <div class="col-md-5">
            <select id="schedule_type" name="schedule_type" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Sort By" style="width:100%">
              <option value="">Schedule Type</option>
              <option value="npt">Time Doesn't Pause</option>
              <option value="pt">Time cant be Paused</option>
              <option value="nt">No Timer</option>
            </select>
          </div>
          <div class="col-md-5">
            <select id="exam_template_type" name="exam_template_type" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Results" style="width:100%">
              <option value="">Exam Type</option>
              <option value="ns">Non-Sectional</option>
              <option value="snt">Sectional whith No Time Limit</option>
              <option value="nt">Sectional with Time Limit</option>
            </select>
          </div>
        </div>
      </div>
      
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th><input type="checkbox" name=""></th>
          <th>{{ __('adminstaticword.ExamTemplate') }} {{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
     
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.ExamTemplate')}}",
    ajaxUrl = "{{route('exam_template')}}",
    ajaxUpdateStatusUrl = "";
</script>
<script src='{{asset(theme."assets/page/exam_template_new.js")}}'></script>
@endsection