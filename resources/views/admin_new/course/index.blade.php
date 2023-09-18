@extends(view_admin.'/layouts.master')
@section('title',__('adminstaticword.Active') .' '.__('adminstaticword.Course'))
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
      <h5 class="card-header">{{__('adminstaticword.list')}}</h5>

      
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="{{route('course.choose_term')}}" data-title="{{ __('adminstaticword.Choose') }} {{ __('adminstaticword.Terms') }}">
        <i class="ti ti-plus me-1"></i>{{__('adminstaticword.Active')}} {{ __("adminstaticword.Course") }}
      </a>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Code') }}</th>
          <th>{{ __('adminstaticword.Name') }}</th>
          <th>{{ __('adminstaticword.Program') }}</th>
          <th>{{ __('adminstaticword.Instructors') }}</th>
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
var page = "{{__('adminstaticword.Course')}}",
    ajaxUrl = "{{route('course.index')}}",
    ajaxUpdateStatusUrl = "{{route('course.change_status')}}";
   
</script>
<script src='{{asset(theme."assets/page/course.js")}}'></script>
@endsection